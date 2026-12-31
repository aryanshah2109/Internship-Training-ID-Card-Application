@extends('layouts.admin', ['title' => 'Requests'])

@section('content')
    <section class="rounded-3xl border border-blue-100 bg-blue-50 px-6 py-7 sm:px-9 sm:py-9">
        <p class="text-sm font-bold tracking-wide text-blue-900">STUDENT ID CARD SYSTEM</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">
            {{ $requestView === 'old' ? 'Request history' : 'New ID requests' }}
        </h1>
        <p class="mt-3 text-slate-600">
            {{ $requestView === 'old'
                ? 'View approved and rejected requests, student details, and uploaded files.'
                : 'Review all pending requests and their uploaded documents.' }}
        </p>
    </section>

    <div class="mx-auto mt-6 grid max-w-xl grid-cols-2 overflow-hidden rounded-xl border
        border-slate-300 bg-white text-center text-sm font-bold">
        <a
            href="{{ route('admin.requests.index') }}"
            @class([
                'px-4 py-3',
                'bg-blue-50 text-blue-900' => $requestView === 'new',
                'text-slate-700 hover:bg-slate-50' => $requestView !== 'new',
            ])
        >
            New
        </a>
        <a
            href="{{ route('admin.requests.index', ['view' => 'old']) }}"
            @class([
                'border-l border-slate-300 px-4 py-3',
                'bg-blue-50 text-blue-900' => $requestView === 'old',
                'text-slate-700 hover:bg-slate-50' => $requestView !== 'old',
            ])
        >
            Old
        </a>
    </div>

    @if (session('status'))
        <p class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm
            text-emerald-900">
            {{ session('status') }}
        </p>
    @endif

    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Reference no.</th>
                        <th class="px-5 py-4 font-semibold">Enrollment no.</th>
                        <th class="px-5 py-4 font-semibold">Name</th>
                        <th class="px-5 py-4 font-semibold">Request type</th>
                        <th class="px-5 py-4 font-semibold">Branch</th>
                        <th class="px-5 py-4 font-semibold">Submitted on</th>
                        <th class="px-5 py-4 font-semibold">Documents</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($requests as $request)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4 font-semibold">
                                {{ $request['reference'] }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $request['enrollment'] }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">{{ $request['name'] }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $request['type'] }}
                            </td>
                            <td class="px-5 py-4">{{ $request['branch'] }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $request['submitted_at'] }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                {{ count($request['documents']) }} files
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span @class([
                                    'rounded-full px-2.5 py-1 text-xs font-bold',
                                    'bg-blue-50 text-blue-900' =>
                                        $request['status'] === 'Submitted',
                                    'bg-amber-100 text-amber-900' =>
                                        $request['status'] === 'Under Review',
                                    'bg-emerald-50 text-emerald-800' =>
                                        $request['status'] === 'Approved',
                                    'bg-red-50 text-red-800' =>
                                        $request['status'] === 'Rejected',
                                ])>
                                    {{ $request['status'] }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <a
                                    href="{{ route(
                                        'admin.requests.show',
                                        ['requestId' => $request['id']],
                                    ) }}"
                                    class="font-bold text-blue-900 hover:underline"
                                >
                                    {{ $requestView === 'old' ? 'View' : 'Review' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-10 text-center text-slate-500">
                                {{ $requestView === 'old'
                                    ? 'There are no completed requests yet.'
                                    : 'There are no requests waiting for review.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
