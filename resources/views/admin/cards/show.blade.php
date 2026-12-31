@extends('layouts.admin', ['title' => $card['name'] . ' ID card'])

@section('content')
    <section class="rounded-3xl border border-blue-100 bg-blue-50 px-6 py-7 sm:px-9">
        <p class="text-sm font-bold tracking-wide text-blue-900">ID CARD DETAILS</p>
        <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">{{ $card['name'] }}</h1>
                <p class="mt-1 text-slate-600">
                    ID card {{ $card['card_number'] }} · Active
                </p>
            </div>
            <a
                href="{{ route('admin.cards.index') }}"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold
                    text-slate-800 hover:bg-slate-50"
            >
                Back to list
            </a>
        </div>
    </section>

    <div class="mt-7 grid gap-5 xl:grid-cols-2">
        <section class="overflow-hidden rounded-2xl border border-slate-300 bg-white shadow-sm">
            <div class="border-b border-blue-100 bg-blue-50 px-6 py-4">
                <p class="text-xs font-bold uppercase tracking-widest text-blue-900">
                    Vishwakarma Government Engineering College
                </p>
                <p class="mt-1 text-sm text-slate-600">
                    Visat-Gandhinagar Road, Chandkheda, Ahmedabad
                </p>
            </div>
            <div
                class="bg-slate-900 px-6 py-2 text-center text-sm font-bold tracking-wide
                    text-white"
            >
                STUDENT ID CARD
            </div>
            <div class="grid gap-5 p-6 sm:grid-cols-[120px_1fr]">
                <div
                    class="flex aspect-[4/5] items-center justify-center rounded-xl bg-slate-100
                        text-sm font-semibold text-slate-500"
                >
                    Photo
                </div>
                <dl class="grid content-center gap-3 text-sm sm:grid-cols-[110px_1fr]">
                    <dt class="text-slate-500">Name</dt>
                    <dd class="font-bold uppercase">{{ $card['name'] }}</dd>
                    <dt class="text-slate-500">Branch</dt>
                    <dd class="font-semibold">{{ $card['branch'] }}</dd>
                    <dt class="text-slate-500">Enroll no.</dt>
                    <dd class="font-semibold">{{ $card['enrollment'] }}</dd>
                    <dt class="text-slate-500">Birth date</dt>
                    <dd class="font-semibold">{{ $card['birth_date'] }}</dd>
                    <dt class="text-slate-500">Valid up to</dt>
                    <dd class="font-semibold">{{ $card['batch'] }}</dd>
                    <dt class="text-slate-500">Blood group</dt>
                    <dd class="font-semibold">{{ $card['blood_group'] }}</dd>
                </dl>
            </div>
            <div
                class="flex justify-between border-t border-slate-200 px-6 py-4 text-xs
                    font-semibold text-slate-500"
            >
                <span>Student sign</span>
                <span>Principal sign</span>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-300 bg-white p-6 shadow-sm">
            <p class="text-sm font-bold uppercase tracking-wide text-slate-700">Card back</p>
            <dl class="mt-6 grid gap-5 text-sm sm:grid-cols-[100px_1fr]">
                <dt class="text-slate-500">Address</dt>
                <dd class="font-semibold">{{ $card['address'] }}</dd>
                <dt class="text-slate-500">Contact no.</dt>
                <dd class="font-semibold">{{ $card['contact'] }}</dd>
                <dt class="text-slate-500">Email</dt>
                <dd class="font-semibold">{{ $card['email'] }}</dd>
            </dl>
            <p class="mt-10 text-sm text-slate-600">
                If found, please return this card to the above address.
            </p>
            <div class="mt-6 rounded-xl bg-slate-50 px-4 py-5 text-center">
                <div class="student-card-barcode mx-auto h-12 max-w-sm"></div>
                <p class="mt-2 font-mono text-sm font-bold tracking-widest">
                    {{ $card['enrollment'] }}
                </p>
            </div>
        </section>
    </div>

    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="text-lg font-bold">Submitted documents</h2>
            <p class="mt-1 text-sm text-slate-600">
                Issued {{ $card['issued_at'] }} · Card version {{ $card['version'] }}
            </p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[520px] text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Document</th>
                        <th class="px-5 py-3 font-semibold">File</th>
                        <th class="px-5 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($card['documents'] as $document)
                        <tr>
                            <td class="px-5 py-4">{{ $document['name'] }}</td>
                            <td class="px-5 py-4">{{ $document['file'] }}</td>
                            <td class="px-5 py-4">
                                <a
                                    href="{{ route(
                                        'admin.documents.download',
                                        ['documentId' => $document['id']],
                                    ) }}"
                                    class="font-bold text-blue-900 hover:underline"
                                >
                                    Download
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <p class="mt-4 text-sm text-slate-500">
        The displayed card and files use sample data. Document viewing and PDF download are not
        connected yet.
    </p>
@endsection
