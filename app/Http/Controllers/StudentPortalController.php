<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Document;
use App\Models\IdRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    /**
     * Show the sign-in page or redirect an authenticated user to their portal.
     */
    public function login(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user?->role === 'admin') {
            return redirect()->route('admin.home');
        }

        if ($user?->role === 'student') {
            return redirect()->route('student.home');
        }

        return view('auth.login');
    }

    /**
     * Authenticate an account using its username, password, and selected role.
     */
    public function signIn(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:student,admin'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['username' => 'These credentials do not match our records.'])
                ->onlyInput('username', 'role');
        }

        $request->session()->regenerate();

        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.home')
            : redirect()->route('student.home');
    }

    /**
     * End the authenticated session and return to sign in.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Show the signed-in student's portal home page.
     */
    public function home(Request $request): View
    {
        $student = $this->studentFor($request->user());

        return view('student.home', [
            'student' => $this->studentViewData($student),
            'hasIdCard' => $student->activeIdCard !== null,
        ]);
    }

    /**
     * Show the signed-in student's active ID card.
     */
    public function myId(Request $request): View
    {
        $student = $this->studentFor($request->user());

        return view('student.my-id', [
            'student' => $this->studentViewData($student),
            'hasIdCard' => $student->activeIdCard !== null,
        ]);
    }

    /**
     * Show the selected application section and the student's request history.
     */
    public function application(Request $request, ?string $section = 'apply'): View
    {
        $student = $this->studentFor($request->user());
        $section = $section ?? 'apply';

        $sectionDetails = [
            'apply' => [
                'title' => 'Apply for ID card',
                'description' => 'Submit your student details and supporting documents.',
            ],
            'modify' => [
                'title' => 'Request a change',
                'description' => 'Choose the card details you need to update.',
            ],
            'status' => [
                'title' => 'Application status',
                'description' => 'Track your ID card requests.',
            ],
        ];

        return view('student.application', [
            'student' => $this->studentViewData($student),
            'section' => $section,
            'pageTitle' => $sectionDetails[$section]['title'],
            'pageDescription' => $sectionDetails[$section]['description'],
            'hasIdCard' => $student->activeIdCard !== null,
            'hasPendingRequest' => $student->idRequests()
                ->whereIn('status', ['submitted', 'under_review'])
                ->exists(),
            'requests' => $student->idRequests()->latest('submitted_at')->get(),
        ]);
    }

    /**
     * Validate, save, and attach a new or modification request.
     */
    public function submitApplication(Request $request, string $requestType): RedirectResponse
    {
        abort_unless(in_array($requestType, ['new', 'modification'], true), 404);

        $student = $this->studentFor($request->user());

        if ($student->idRequests()->whereIn('status', ['submitted', 'under_review'])->exists()) {
            return back()->withErrors([
                'request' => 'You already have a request waiting for review.',
            ]);
        }

        $hasActiveIdCard = $student->activeIdCard !== null;

        if ($requestType === 'new' && $hasActiveIdCard) {
            return back()->withErrors([
                'request' => 'You already have an active ID card.',
            ]);
        }

        if ($requestType === 'modification' && ! $hasActiveIdCard) {
            return back()->withErrors([
                'request' => 'You need an active ID card before requesting changes.',
            ]);
        }

        $validated = $requestType === 'new'
            ? $this->validateNewApplication($request)
            : $this->validateModification($request);

        $details = $requestType === 'new'
            ? $this->newApplicationDetails($validated)
            : $this->modifiedCardDetails($student, $validated);

        DB::transaction(function () use ($request, $student, $requestType, $validated, $details): void {
            $idRequest = IdRequest::query()->create([
                'student_id' => $student->user_id,
                'request_type' => $requestType,
                'full_name' => $details['full_name'],
                'date_of_birth' => $details['date_of_birth'],
                'blood_group' => $details['blood_group'],
                'contact_no' => $details['contact_no'],
                'email' => $details['email'],
                'address' => $details['address'],
                'requested_fields' => $requestType === 'modification'
                    ? $validated['changed_fields']
                    : null,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            foreach ($validated['documents'] as $documentType => $file) {
                $filePath = $file->store('id-requests', 'local');

                Document::query()->create([
                    'request_id' => $idRequest->id,
                    'document_type' => $documentType,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                ]);
            }
        });

        return redirect()
            ->route('student.application', ['section' => 'status'])
            ->with('status', 'Your request has been submitted for review.');
    }

    /**
     * Find the student profile belonging to the authenticated user.
     */
    private function studentFor(User $user): Student
    {
        return Student::query()
            ->with(['user', 'branch', 'activeIdCard'])
            ->findOrFail($user->id);
    }

    /**
     * Convert a student record into the view's existing display structure.
     *
     * @return array<string, string|null>
     */
    private function studentViewData(Student $student): array
    {
        return [
            'name' => $student->user->name,
            'enrollment' => $student->enrollment_no,
            'branch' => $student->branch->name,
            'batch' => $student->admission_year . '–' . $student->course_end_year,
            'date_of_birth' => $student->date_of_birth->format('d F Y'),
            'date_of_birth_input' => $student->date_of_birth->toDateString(),
            'blood_group' => $student->blood_group,
            'phone' => $student->contact_no,
            'email' => $student->user->email,
            'address' => $student->address,
            'card_number' => $student->activeIdCard?->card_no,
        ];
    }

    /**
     * Validate a new ID card application and its required documents.
     *
     * @return array<string, mixed>
     */
    private function validateNewApplication(Request $request): array
    {
        return $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'blood_group' => [
                'required',
                Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            ],
            'contact_no' => ['required', 'string', 'max:20'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($request->user()->id),
            ],
            'address' => ['required', 'string', 'max:2000'],
            'documents' => ['required', 'array'],
            'documents.photograph' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'documents.signature' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'documents.admission_letter' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
            'documents.address_proof' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);
    }

    /**
     * Validate selected field changes and their supporting document.
     *
     * @return array<string, mixed>
     */
    private function validateModification(Request $request): array
    {
        $changeableFields = [
            'full_name',
            'date_of_birth',
            'blood_group',
            'contact_no',
            'email',
            'address',
        ];

        return $request->validate([
            'changed_fields' => ['required', 'array', 'min:1'],
            'changed_fields.*' => ['required', 'string', Rule::in($changeableFields)],
            'fields' => ['required', 'array'],
            'fields.full_name' => ['nullable', 'string', 'max:255'],
            'fields.date_of_birth' => ['nullable', 'date', 'before:today'],
            'fields.blood_group' => [
                'nullable',
                Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            ],
            'fields.contact_no' => ['nullable', 'string', 'max:20'],
            'fields.email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($request->user()->id),
            ],
            'fields.address' => ['nullable', 'string', 'max:2000'],
            'documents.change_proof' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);
    }

    /**
     * Get the validated details for a new ID card application.
     *
     * @param array<string, mixed> $validated
     * @return array<string, string>
     */
    private function newApplicationDetails(array $validated): array
    {
        return [
            'full_name' => $validated['full_name'],
            'date_of_birth' => $validated['date_of_birth'],
            'blood_group' => $validated['blood_group'],
            'contact_no' => $validated['contact_no'],
            'email' => $validated['email'],
            'address' => $validated['address'],
        ];
    }

    /**
     * Merge selected changes with the active card snapshot.
     *
     * @param array<string, mixed> $validated
     * @return array<string, string>
     */
    private function modifiedCardDetails(Student $student, array $validated): array
    {
        $card = $student->activeIdCard;
        $details = [
            'full_name' => $card->full_name,
            'date_of_birth' => $card->date_of_birth->toDateString(),
            'blood_group' => $card->blood_group,
            'contact_no' => $card->contact_no,
            'email' => $card->email,
            'address' => $card->address,
        ];

        foreach ($validated['changed_fields'] as $field) {
            $value = $validated['fields'][$field] ?? null;

            if ($value === null || $value === '') {
                throw ValidationException::withMessages([
                    'fields.' . $field => 'Enter a new value for each selected field.',
                ]);
            }

            $details[$field] = $value;
        }

        return $details;
    }
}
