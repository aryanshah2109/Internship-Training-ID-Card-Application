@extends('layouts.admin', ['title' => 'ID cards'])

@section('content')
    <section class="rounded-3xl border border-blue-100 bg-blue-50 px-6 py-7 sm:px-9 sm:py-9">
        <p class="text-sm font-bold tracking-wide text-blue-900">STUDENT ID CARD SYSTEM</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">ID cards</h1>
        <p class="mt-3 text-slate-600">Search, view and export approved student ID cards.</p>
    </section>

    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center gap-3 border-b border-slate-200 p-4 sm:p-5">
            <button
                type="button"
                disabled
                class="rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold
                    text-slate-500"
            >
                Filters
            </button>
            <button
                type="button"
                disabled
                class="rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold
                    text-slate-500"
            >
                Sort by
            </button>
            <div class="flex-1"></div>
            <button
                type="button"
                disabled
                class="rounded-full bg-blue-900/60 px-5 py-2.5 text-sm font-bold text-white"
                title="PDF export will be connected in a later phase"
            >
                Export all as PDF
            </button>
            <label class="sr-only" for="card-search">Search name or enrollment number</label>
            <input
                id="card-search"
                type="search"
                disabled
                placeholder="Search name or enrollment no."
                class="w-full rounded-full border border-slate-300 px-4 py-2.5 text-sm
                    placeholder:text-slate-500 sm:w-64"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">ID card no.</th>
                        <th class="px-5 py-4 font-semibold">Enrollment no.</th>
                        <th class="px-5 py-4 font-semibold">Name</th>
                        <th class="px-5 py-4 font-semibold">Branch</th>
                        <th class="px-5 py-4 font-semibold">Batch</th>
                        <th class="px-5 py-4 font-semibold">Blood group</th>
                        <th class="px-5 py-4 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($cards as $card)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4 font-semibold">
                                {{ $card['card_number'] }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $card['enrollment'] }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">{{ $card['name'] }}</td>
                            <td class="px-5 py-4">{{ $card['branch'] }}</td>
                            <td class="whitespace-nowrap px-5 py-4">{{ $card['batch'] }}</td>
                            <td class="whitespace-nowrap px-5 py-4">{{ $card['blood_group'] }}</td>
                            <td class="px-5 py-4">
                                <a
                                    href="{{ route(
                                        'admin.cards.show',
                                        ['cardId' => $card['id']],
                                    ) }}"
                                    class="font-bold text-blue-900 hover:underline"
                                >
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
    <p class="mt-4 text-sm text-slate-500">
        Search, filters, sorting and PDF export are display-only in this demo preview.
    </p>
@endsection
