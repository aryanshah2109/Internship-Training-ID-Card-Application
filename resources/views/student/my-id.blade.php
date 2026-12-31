@extends('layouts.student', ['title' => 'My ID'])

@section('content')
    @if (! $hasIdCard)
        <section class="rounded-3xl border border-amber-200 bg-amber-50 px-6 py-7 sm:px-9">
            <p class="text-sm font-bold tracking-wide text-amber-900">MY ID CARD</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">
                You do not have an ID card yet
            </h1>
            <p class="mt-3 text-slate-700">
                Your ID card will appear here after your application is approved.
            </p>
            <a
                href="{{ route('student.application', ['section' => 'apply']) }}"
                class="mt-5 inline-flex rounded-xl bg-blue-900 px-5 py-3 text-sm font-bold
                    text-white hover:bg-blue-800"
            >
                Apply for an ID card
            </a>
        </section>
    @else
    <section class="rounded-3xl border border-blue-100 bg-blue-50 px-6 py-7 sm:px-9">
        <p class="text-sm font-bold tracking-wide text-blue-900">MY ID CARD</p>
        <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">{{ $student['name'] }}</h1>
                <p class="mt-1 text-slate-600">
                    ID card {{ $student['card_number'] }} · Active
                </p>
            </div>
            <button
                type="button"
                disabled
                class="cursor-not-allowed rounded-xl bg-blue-900/60 px-5 py-3 text-sm font-bold
                    text-white"
                title="PDF download will be connected in a later phase"
            >
                Download PDF
            </button>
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
                    <dd class="font-bold uppercase">{{ $student['name'] }}</dd>
                    <dt class="text-slate-500">Branch</dt>
                    <dd class="font-semibold">{{ $student['branch'] }}</dd>
                    <dt class="text-slate-500">Enroll no.</dt>
                    <dd class="font-semibold">{{ $student['enrollment'] }}</dd>
                    <dt class="text-slate-500">Birth date</dt>
                    <dd class="font-semibold">{{ $student['date_of_birth'] }}</dd>
                    <dt class="text-slate-500">Valid up to</dt>
                    <dd class="font-semibold">{{ $student['batch'] }}</dd>
                    <dt class="text-slate-500">Blood group</dt>
                    <dd class="font-semibold">{{ $student['blood_group'] }}</dd>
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
                <dd class="font-semibold">{{ $student['address'] }}</dd>
                <dt class="text-slate-500">Contact no.</dt>
                <dd class="font-semibold">{{ $student['phone'] }}</dd>
                <dt class="text-slate-500">Email</dt>
                <dd class="font-semibold">{{ $student['email'] }}</dd>
            </dl>
            <p class="mt-10 text-sm text-slate-600">
                If found, please return this card to the above address.
            </p>
            <div class="mt-6 rounded-xl bg-slate-50 px-4 py-5 text-center">
                <div class="student-card-barcode mx-auto h-12 max-w-sm"></div>
                <p class="mt-2 font-mono text-sm font-bold tracking-widest">
                    {{ $student['enrollment'] }}
                </p>
            </div>
        </section>
    </div>

    <p class="mt-5 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
        This card is sample display data for the demo. The photo, signature, and PDF download
        will be connected in a later phase.
    </p>
    @endif
@endsection
