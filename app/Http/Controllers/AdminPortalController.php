<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\IdCard;
use App\Models\IdRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminPortalController extends Controller
{
    /**
     * Show database counts for cards and requests awaiting review.
     */
    public function home(): View
    {
        return view('admin.home', [
            'cardCount' => IdCard::query()->where('status', 'active')->count(),
            'requestCount' => IdRequest::query()
                ->whereIn('status', ['submitted', 'under_review'])
                ->count(),
        ]);
    }

    /**
     * Show every active ID card and its student details.
     */
    public function cards(): View
    {
        $cards = IdCard::query()
            ->with([
                'student.user',
                'student.branch',
                'photoDocument',
                'signatureDocument',
                'idRequest.documents',
            ])
            ->whereHas('student')
            ->where('status', 'active')
            ->orderBy('card_no')
            ->get()
            ->map(fn (IdCard $card): array => $this->cardViewData($card))
            ->all();

        return view('admin.cards.index', ['cards' => $cards]);
    }

    /**
     * Show one active ID card and its submitted documents.
     */
    public function card(int $cardId): View
    {
        $card = IdCard::query()
            ->with([
                'student.user',
                'student.branch',
                'idRequest.documents',
                'photoDocument',
                'signatureDocument',
            ])
            ->whereHas('student')
            ->where('status', 'active')
            ->findOrFail($cardId);

        return view('admin.cards.show', [
            'card' => $this->cardViewData($card),
        ]);
    }

    /**
     * Show submitted and in-review requests.
     */
    public function requests(Request $request): View
    {
        $view = $request->query('view') === 'old' ? 'old' : 'new';
        $statuses = $view === 'old'
            ? ['approved', 'rejected']
            : ['submitted', 'under_review'];
        $requests = IdRequest::query()
            ->with(['student.user', 'student.branch', 'documents'])
            ->whereHas('student')
            ->whereIn('status', $statuses)
            ->orderByDesc('submitted_at')
            ->get()
            ->map(fn (IdRequest $idRequest): array => $this->requestViewData($idRequest))
            ->all();

        return view('admin.requests.index', [
            'requests' => $requests,
            'requestView' => $view,
        ]);
    }

    /**
     * Show one request with its submitted details and documents.
     */
    public function reviewRequest(int $requestId): View
    {
        $idRequest = IdRequest::query()
            ->with(['student.user', 'student.branch', 'documents'])
            ->whereHas('student')
            ->findOrFail($requestId);

        return view('admin.requests.show', [
            'request' => $this->requestViewData($idRequest),
        ]);
    }

    /**
     * Approve a pending request and issue a new card version.
     */
    public function approveRequest(Request $request, int $requestId): RedirectResponse
    {
        $idRequest = IdRequest::query()->findOrFail($requestId);

        abort_unless(
            in_array($idRequest->status, ['submitted', 'under_review'], true),
            409,
        );

        DB::transaction(function () use ($request, $idRequest): void {
            $student = Student::query()
                ->with('activeIdCard')
                ->findOrFail($idRequest->student_id);
            $activeCard = $student->activeIdCard;

            if ($idRequest->request_type === 'modification' && $activeCard === null) {
                abort(409, 'This student no longer has an active card to modify.');
            }

            $version = (int) $student->idCards()->max('version') + 1;
            $documents = $idRequest->documents()->get()->keyBy('document_type');

            $photoDocument = $activeCard?->photo_document_id
                ? Document::query()->findOrFail($activeCard->photo_document_id)
                : $documents->get('photograph');
            $signatureDocument = $activeCard?->signature_document_id
                ? Document::query()->findOrFail($activeCard->signature_document_id)
                : $documents->get('signature');

            abort_if(
                $photoDocument === null || $signatureDocument === null,
                422,
                'This request does not have the documents required to issue a card.',
            );

            if ($activeCard !== null) {
                $activeCard->update(['status' => 'superseded']);
            }

            $student->user->update([
                'name' => $idRequest->full_name,
                'email' => $idRequest->email,
            ]);
            $student->update([
                'date_of_birth' => $idRequest->date_of_birth,
                'blood_group' => $idRequest->blood_group,
                'contact_no' => $idRequest->contact_no,
                'address' => $idRequest->address,
            ]);

            IdCard::query()->create([
                'card_no' => sprintf(
                    'VGEC/%s/%s-%d',
                    now()->year,
                    $student->enrollment_no,
                    $version,
                ),
                'version' => $version,
                'student_id' => $student->user_id,
                'request_id' => $idRequest->id,
                'full_name' => $idRequest->full_name,
                'date_of_birth' => $idRequest->date_of_birth,
                'blood_group' => $idRequest->blood_group,
                'contact_no' => $idRequest->contact_no,
                'email' => $idRequest->email,
                'address' => $idRequest->address,
                'photo_document_id' => $photoDocument->id,
                'signature_document_id' => $signatureDocument->id,
                'status' => 'active',
                'issued_at' => now(),
            ]);

            $idRequest->update([
                'status' => 'approved',
                'rejection_reason' => null,
                'reviewed_at' => now(),
                'reviewed_by' => $request->user()->id,
            ]);
        });

        return redirect()
            ->route('admin.requests.index')
            ->with('status', 'The request was approved and the ID card was issued.');
    }

    /**
     * Reject a pending request with an explanation for the student.
     */
    public function rejectRequest(Request $request, int $requestId): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);
        $idRequest = IdRequest::query()->findOrFail($requestId);

        abort_unless(
            in_array($idRequest->status, ['submitted', 'under_review'], true),
            409,
        );

        $idRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.requests.index')
            ->with('status', 'The request was rejected.');
    }

    /**
     * Download a document attached to a request.
     */
    public function downloadDocument(int $documentId): StreamedResponse
    {
        $document = Document::query()->findOrFail($documentId);

        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download(
            $document->file_path,
            $document->file_name,
        );
    }

    /**
     * Convert an ID card record into the existing admin card view structure.
     *
     * @return array<string, mixed>
     */
    private function cardViewData(IdCard $card): array
    {
        $student = $card->student;

        return [
            'id' => $card->id,
            'card_number' => $card->card_no,
            'version' => $card->version,
            'name' => $card->full_name,
            'enrollment' => $student->enrollment_no,
            'branch' => $student->branch->name,
            'batch' => $student->admission_year . '–' . $student->course_end_year,
            'birth_date' => $card->date_of_birth->format('d F Y'),
            'blood_group' => $card->blood_group,
            'contact' => $card->contact_no,
            'email' => $card->email,
            'address' => $card->address,
            'photo' => $card->photoDocument?->file_name,
            'signature' => $card->signatureDocument?->file_name,
            'issued_at' => $card->issued_at->format('d M Y'),
            'documents' => $card->idRequest->documents
                ->map(fn ($document): array => [
                    'id' => $document->id,
                    'name' => str($document->document_type)
                        ->replace('_', ' ')
                        ->title()
                        ->toString(),
                    'file' => $document->file_name,
                ])
                ->all(),
        ];
    }

    /**
     * Convert an ID request into the existing admin request view structure.
     *
     * @return array<string, mixed>
     */
    private function requestViewData(IdRequest $idRequest): array
    {
        $student = $idRequest->student;
        $type = $idRequest->request_type === 'new' ? 'New ID card' : 'Change request';
        $status = str($idRequest->status)->replace('_', ' ')->title()->toString();
        $details = [
            'Full name' => $idRequest->full_name,
            'Birth date' => $idRequest->date_of_birth->format('d F Y'),
            'Blood group' => $idRequest->blood_group,
            'Contact no.' => $idRequest->contact_no,
            'Email' => $idRequest->email,
            'Address' => $idRequest->address,
        ];

        if ($idRequest->requested_fields !== null) {
            $fieldLabels = [
                'full_name' => 'Full name',
                'date_of_birth' => 'Birth date',
                'blood_group' => 'Blood group',
                'contact_no' => 'Contact no.',
                'email' => 'Email',
                'address' => 'Address',
            ];
            $requestedLabels = array_map(
                fn (string $field): ?string => $fieldLabels[$field] ?? null,
                $idRequest->requested_fields,
            );

            $details = array_intersect_key(
                $details,
                array_flip(array_filter($requestedLabels)),
            );
        }

        return [
            'id' => $idRequest->id,
            'reference' => 'REQ-' . $idRequest->id,
            'type' => $type,
            'enrollment' => $student->enrollment_no,
            'name' => $student->user->name,
            'branch' => $student->branch->name,
            'submitted_at' => $idRequest->submitted_at->format('d M Y'),
            'status' => $status,
            'rejection_reason' => $idRequest->rejection_reason,
            'documents' => $idRequest->documents
                ->map(fn ($document): array => [
                    'id' => $document->id,
                    'name' => str($document->document_type)
                        ->replace('_', ' ')
                        ->title()
                        ->toString(),
                    'file' => $document->file_name,
                ])
                ->all(),
            'details' => $details,
        ];
    }
}
