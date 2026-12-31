@extends('layouts.student', ['title' => 'Application'])

@section('content')
    <section class="rounded-3xl border border-blue-100 bg-blue-50 px-6 py-7 sm:px-9">
        <p class="text-sm font-bold tracking-wide text-blue-900">STUDENT PORTAL</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight">{{ $pageTitle }}</h1>
        <p class="mt-2 text-slate-600">{{ $pageDescription }}</p>
    </section>

    <nav
        class="mx-auto mt-6 grid max-w-2xl grid-cols-3 overflow-hidden rounded-xl border
            border-slate-300 bg-white text-center text-sm font-bold"
        aria-label="Application sections"
    >
        @foreach (['apply' => 'Apply', 'modify' => 'Modify', 'status' => 'Status'] as $key => $label)
            <a
                href="{{ route('student.application', ['section' => $key]) }}"
                @class([
                    'border-r border-slate-300 px-3 py-3 last:border-r-0',
                    'bg-blue-50 text-blue-900' => $section === $key,
                    'text-slate-700 hover:bg-slate-50' => $section !== $key,
                ])
            >
                {{ $label }}
            </a>
        @endforeach
    </nav>

    @if (session('status'))
        <p class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm
            text-emerald-900">
            {{ session('status') }}
        </p>
    @endif

    @if ($errors->any())
        <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
            <p class="font-bold">Please check the form and try again.</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($section === 'apply')
        <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @if ($hasIdCard)
                <div class="rounded-xl border border-blue-200 bg-blue-50 p-5">
                    <h2 class="font-bold text-blue-950">You already have an active ID card</h2>
                    <p class="mt-2 text-sm leading-6 text-blue-900">
                        You can request changes to your existing card from the Modify section.
                    </p>
                </div>
            @elseif ($hasPendingRequest)
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                    <h2 class="font-bold text-amber-950">Your application is under review</h2>
                    <p class="mt-2 text-sm leading-6 text-amber-900">
                        Wait for the current request to be reviewed before submitting another.
                    </p>
                </div>
            @else
                <form
                    method="POST"
                    action="{{ route('student.requests.store', ['requestType' => 'new']) }}"
                    enctype="multipart/form-data"
                >
                    @csrf
                    <h2 class="text-xl font-bold">Student details</h2>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <label class="block text-sm font-semibold text-slate-700">
                            Full name <span class="text-red-600" aria-label="required">*</span>
                            <input
                                name="full_name"
                                type="text"
                                value="{{ old('full_name', $student['name']) }}"
                                required
                                class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3
                                    font-normal outline-none focus:border-blue-700 focus:ring-4
                                    focus:ring-blue-100"
                            >
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">
                            Enrollment number
                            <input
                                type="text"
                                value="{{ $student['enrollment'] }}"
                                readonly
                                class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50
                                    px-4 py-3 font-normal text-slate-600"
                            >
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">
                            <span class="block text-xs font-normal text-slate-500">
                                Branch comes from your student record and cannot be changed here.
                            </span>
                            Branch
                            <input
                                type="text"
                                value="{{ $student['branch'] }}"
                                disabled
                                class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50
                                    px-4 py-3 font-normal text-slate-600"
                            >
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">
                            Birth date <span class="text-red-600" aria-label="required">*</span>
                            <input
                                name="date_of_birth"
                                type="date"
                                value="{{ old('date_of_birth', $student['date_of_birth_input']) }}"
                                required
                                class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3
                                    font-normal outline-none focus:border-blue-700 focus:ring-4
                                    focus:ring-blue-100"
                            >
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">
                            Blood group <span class="text-red-600" aria-label="required">*</span>
                            <select
                                name="blood_group"
                                required
                                class="mt-2 w-full rounded-xl border border-slate-300 bg-white
                                    px-4 py-3 font-normal"
                            >
                                <option value="">Select blood group</option>
                                @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bloodGroup)
                                    <option
                                        value="{{ $bloodGroup }}"
                                        @selected(old('blood_group') === $bloodGroup)
                                    >
                                        {{ $bloodGroup }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">
                            Contact no. <span class="text-red-600" aria-label="required">*</span>
                            <input
                                name="contact_no"
                                type="tel"
                                value="{{ old('contact_no') }}"
                                required
                                class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3
                                    font-normal outline-none focus:border-blue-700 focus:ring-4
                                    focus:ring-blue-100"
                            >
                        </label>
                        <label class="block text-sm font-semibold text-slate-700 sm:col-span-2">
                            Email <span class="text-red-600" aria-label="required">*</span>
                            <input
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3
                                    font-normal outline-none focus:border-blue-700 focus:ring-4
                                    focus:ring-blue-100"
                            >
                        </label>
                        <label class="block text-sm font-semibold text-slate-700 sm:col-span-2">
                            Residential address
                            <span class="text-red-600" aria-label="required">*</span>
                            <textarea
                                name="address"
                                rows="2"
                                required
                                class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3
                                    font-normal outline-none focus:border-blue-700 focus:ring-4
                                    focus:ring-blue-100"
                            >{{ old('address') }}</textarea>
                        </label>
                    </div>

                    <h2 class="mt-8 text-lg font-bold">Documents</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach ([
                            'photograph' => 'Photograph',
                            'signature' => 'Signature',
                            'admission_letter' => 'Admission letter',
                            'address_proof' => 'Address proof',
                        ] as $documentType => $documentLabel)
                            <label
                                class="rounded-xl border border-dashed border-slate-300 bg-slate-50
                                    p-4 text-sm font-bold"
                            >
                                {{ $documentLabel }}
                                <span class="text-red-600" aria-label="required">*</span>
                                <input
                                    name="documents[{{ $documentType }}]"
                                    type="file"
                                    required
                                    class="mt-3 block w-full text-xs font-normal text-slate-600"
                                >
                                <span class="mt-2 block text-xs font-normal text-slate-500">
                                    {{ in_array($documentType, ['photograph', 'signature'])
                                        ? 'JPG or PNG, max 2 MB'
                                        : 'PDF, JPG or PNG, max 5 MB' }}
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button
                            type="submit"
                            class="rounded-xl bg-blue-900 px-5 py-3 text-sm font-bold text-white
                                hover:bg-blue-800"
                        >
                            Submit application
                        </button>
                    </div>
                </form>
            @endif
        </section>
    @elseif ($section === 'modify')
        <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @if (! $hasIdCard)
                <h2 class="text-xl font-bold">An active ID card is required</h2>
                <p class="mt-2 text-sm text-slate-600">
                    Apply for your first ID card before requesting changes.
                </p>
            @elseif ($hasPendingRequest)
                <h2 class="text-xl font-bold">A request is already under review</h2>
                <p class="mt-2 text-sm text-slate-600">
                    Wait for its review before submitting another change request.
                </p>
            @else
                <form
                    method="POST"
                    action="{{ route('student.requests.store', ['requestType' => 'modification']) }}"
                    enctype="multipart/form-data"
                >
                    @csrf
                    <h2 class="text-xl font-bold">Select fields to change</h2>
                    <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full min-w-[680px] text-left text-sm">
                            <thead class="bg-slate-100 text-slate-600">
                                <tr>
                                    <th class="px-4 py-3 font-semibold">Field</th>
                                    <th class="px-4 py-3 font-semibold">Current value</th>
                                    <th class="px-4 py-3 font-semibold">New value</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach ([
                                    'full_name' => ['Full name', $student['name'], 'text'],
                                    'date_of_birth' => ['Birth date', $student['date_of_birth'], 'date'],
                                    'blood_group' => ['Blood group', $student['blood_group'], 'text'],
                                    'contact_no' => ['Contact no.', $student['phone'], 'tel'],
                                    'email' => ['Email', $student['email'], 'email'],
                                    'address' => ['Address', $student['address'], 'text'],
                                ] as $field => [$label, $currentValue, $inputType])
                                    <tr>
                                        <td class="px-4 py-3">
                                            <label class="flex items-center gap-3 font-semibold">
                                                <input
                                                    name="changed_fields[]"
                                                    type="checkbox"
                                                    value="{{ $field }}"
                                                    @checked(in_array($field, old('changed_fields', [])))
                                                    class="size-4 rounded border-slate-300
                                                        accent-blue-900"
                                                >
                                                {{ $label }}
                                            </label>
                                        </td>
                                        <td class="px-4 py-3 text-slate-600">{{ $currentValue }}</td>
                                        <td class="px-4 py-3">
                                            <input
                                                name="fields[{{ $field }}]"
                                                type="{{ $inputType }}"
                                                aria-label="New {{ strtolower($label) }}"
                                                value="{{ old('fields.' . $field) }}"
                                                class="w-full rounded-lg border border-slate-300
                                                    px-3 py-2 outline-none focus:border-blue-700
                                                    focus:ring-4 focus:ring-blue-100"
                                            >
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td class="px-4 py-3 font-semibold">Branch</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $student['branch'] }}</td>
                                    <td class="px-4 py-3 text-slate-500">Cannot be modified</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <label class="mt-6 block text-sm font-bold">
                        Proof for selected changes
                        <span class="text-red-600" aria-label="required">*</span>
                        <input
                            name="documents[change_proof]"
                            type="file"
                            required
                            class="mt-2 block w-full max-w-xl rounded-xl border border-slate-300 p-3
                                text-sm font-normal"
                        >
                        <span class="mt-2 block text-xs font-normal text-slate-500">
                            PDF, JPG or PNG, max 5 MB
                        </span>
                    </label>

                    <div class="mt-8 flex justify-end">
                        <button
                            type="submit"
                            class="rounded-xl bg-blue-900 px-5 py-3 text-sm font-bold text-white
                                hover:bg-blue-800"
                        >
                            Submit request
                        </button>
                    </div>
                </form>
            @endif
        </section>
    @else
        <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-xl font-bold">Your requests</h2>
            <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full min-w-[620px] text-left text-sm">
                    <thead class="bg-slate-100 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Reference no.</th>
                            <th class="px-4 py-3 font-semibold">Type</th>
                            <th class="px-4 py-3 font-semibold">Date</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Reason</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($requests as $idRequest)
                            <tr>
                                <td class="px-4 py-4 font-semibold">REQ-{{ $idRequest->id }}</td>
                                <td class="px-4 py-4">
                                    {{ $idRequest->request_type === 'new'
                                        ? 'New ID card'
                                        : 'Change request' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    {{ $idRequest->submitted_at->format('d M Y') }}
                                </td>
                                <td class="px-4 py-4">
                                    <span @class([
                                        'rounded-full px-2.5 py-1 font-bold',
                                        'bg-blue-50 text-blue-900' =>
                                            $idRequest->status === 'submitted',
                                        'bg-amber-100 text-amber-900' =>
                                            $idRequest->status === 'under_review',
                                        'bg-emerald-50 text-emerald-800' =>
                                            $idRequest->status === 'approved',
                                        'bg-red-50 text-red-800' =>
                                            $idRequest->status === 'rejected',
                                    ])>
                                        {{ str($idRequest->status)->replace('_', ' ')->title() }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    {{ $idRequest->rejection_reason ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                    You have not submitted any requests yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
