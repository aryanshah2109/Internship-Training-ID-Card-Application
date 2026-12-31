@extends('layouts.admin', ['title' => 'Review ' . $request['reference']])

@section('content')
    <section class="rounded-3xl border border-blue-100 bg-blue-50 px-6 py-7 sm:px-9">
        <p class="text-sm font-bold tracking-wide text-blue-900">REQUEST REVIEW</p>
        <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">
                    {{ $request['reference'] }} · {{ $request['type'] }}
                </h1>
                <p class="mt-1 text-slate-600">
                    {{ $request['name'] }} · {{ $request['enrollment'] }}
                </p>
            </div>
            <a
                href="{{ route('admin.requests.index', [
                    'view' => in_array($request['status'], ['Approved', 'Rejected'], true)
                        ? 'old'
                        : 'new',
                ]) }}"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold
                    text-slate-800 hover:bg-slate-50"
            >
                Back to requests
            </a>
        </div>
    </section>

    <div class="mt-6 grid gap-5 lg:grid-cols-[1.2fr_0.8fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-bold">Submitted details</h2>
                <span @class([
                    'rounded-full px-3 py-1.5 text-sm font-bold',
                    'bg-blue-50 text-blue-900' => $request['status'] === 'Submitted',
                    'bg-amber-100 text-amber-900' => $request['status'] === 'Under Review',
                ])>
                    {{ $request['status'] }}
                </span>
            </div>
            <dl class="mt-5 divide-y divide-slate-200">
                <div class="grid gap-1 py-3 sm:grid-cols-[150px_1fr] sm:gap-4">
                    <dt class="text-sm text-slate-500">Student name</dt>
                    <dd class="text-sm font-semibold">{{ $request['name'] }}</dd>
                </div>
                <div class="grid gap-1 py-3 sm:grid-cols-[150px_1fr] sm:gap-4">
                    <dt class="text-sm text-slate-500">Enrollment number</dt>
                    <dd class="text-sm font-semibold">{{ $request['enrollment'] }}</dd>
                </div>
                <div class="grid gap-1 py-3 sm:grid-cols-[150px_1fr] sm:gap-4">
                    <dt class="text-sm text-slate-500">Branch</dt>
                    <dd class="text-sm font-semibold">{{ $request['branch'] }}</dd>
                </div>
                <div class="grid gap-1 py-3 sm:grid-cols-[150px_1fr] sm:gap-4">
                    <dt class="text-sm text-slate-500">Request type</dt>
                    <dd class="text-sm font-semibold">{{ $request['type'] }}</dd>
                </div>
                <div class="grid gap-1 py-3 sm:grid-cols-[150px_1fr] sm:gap-4">
                    <dt class="text-sm text-slate-500">Submitted on</dt>
                    <dd class="text-sm font-semibold">{{ $request['submitted_at'] }}</dd>
                </div>
            </dl>

            <h3 class="mt-6 border-t border-slate-200 pt-6 text-lg font-bold">
                Submitted information
            </h3>
            <dl class="mt-3 grid gap-x-6 gap-y-4 sm:grid-cols-2">
                @foreach ($request['details'] as $field => $value)
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            {{ $field }}
                        </dt>
                        <dd class="mt-1 text-sm font-semibold">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-xl font-bold">Submitted documents</h2>
            <p class="mt-1 text-sm text-slate-600">
                {{ count($request['documents']) }} files attached to this request.
            </p>
            <ul class="mt-5 divide-y divide-slate-200 rounded-xl border border-slate-200">
                @foreach ($request['documents'] as $document)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">
                        <span>
                            <span class="block text-sm font-semibold">{{ $document['name'] }}</span>
                            <span class="mt-1 block text-xs text-slate-500">
                                {{ $document['file'] }}
                            </span>
                        </span>
                        <a
                            href="{{ route(
                                'admin.documents.download',
                                ['documentId' => $document['id']],
                            ) }}"
                            class="text-sm font-bold text-blue-900 hover:underline"
                        >
                            Download
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-7 border-t border-slate-200 pt-6">
                <h3 class="font-bold">Decision</h3>
                @if (in_array($request['status'], ['Submitted', 'Under Review'], true))
                    <form
                        method="POST"
                        action="{{ route('admin.requests.reject', ['requestId' => $request['id']]) }}"
                        class="mt-4"
                    >
                        @csrf
                        <label class="block text-sm font-semibold text-slate-700">
                            Rejection reason
                            <textarea
                                name="rejection_reason"
                                rows="3"
                                required
                                maxlength="1000"
                                placeholder="Required when rejecting a request"
                                class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3
                                    text-sm font-normal placeholder:text-slate-400"
                            >{{ old('rejection_reason') }}</textarea>
                        </label>
                        <div class="mt-4 flex flex-wrap justify-end gap-3">
                            <button
                                type="submit"
                                class="rounded-xl border border-red-300 px-5 py-3 text-sm
                                    font-bold text-red-800 hover:bg-red-50"
                            >
                                Reject request
                            </button>
                        </div>
                    </form>
                    <form
                        method="POST"
                        action="{{ route('admin.requests.approve', ['requestId' => $request['id']]) }}"
                        class="mt-3 flex justify-end"
                    >
                        @csrf
                        <button
                            type="submit"
                            class="rounded-xl bg-blue-900 px-5 py-3 text-sm font-bold text-white
                                hover:bg-blue-800"
                        >
                            Approve request
                        </button>
                    </form>
                @else
                    <p class="mt-3 text-sm text-slate-600">
                        This request was {{ strtolower($request['status']) }}.
                        @if ($request['rejection_reason'])
                            Reason: {{ $request['rejection_reason'] }}
                        @endif
                    </p>
                @endif
            </div>
        </section>
    </div>

@endsection
