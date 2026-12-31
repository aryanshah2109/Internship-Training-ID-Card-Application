@extends('layouts.admin', ['title' => 'Admin home'])

@section('content')
    <section class="rounded-3xl border border-blue-100 bg-blue-50 px-6 py-7 sm:px-9 sm:py-9">
        <p class="text-sm font-bold tracking-wide text-blue-900">ADMINISTRATOR PORTAL</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Welcome, Admin</h1>
        <p class="mt-3 max-w-2xl text-slate-600">
            Review student ID cards and submitted requests.
        </p>
    </section>

    <section class="mt-7 grid gap-5 md:grid-cols-2">
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-semibold text-slate-500">ACTIVE ID CARDS</p>
            <p class="mt-3 text-4xl font-bold text-blue-900">{{ $cardCount }}</p>
            <p class="mt-2 text-sm text-slate-600">Student cards available to review.</p>
            <a
                href="{{ route('admin.cards.index') }}"
                class="mt-6 inline-flex rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-bold
                    text-white hover:bg-blue-800"
            >
                View all ID cards
            </a>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-semibold text-slate-500">NEW REQUESTS</p>
            <p class="mt-3 text-4xl font-bold text-blue-900">{{ $requestCount }}</p>
            <p class="mt-2 text-sm text-slate-600">
                New card applications and change requests.
            </p>
            <a
                href="{{ route('admin.requests.index') }}"
                class="mt-6 inline-flex rounded-xl border border-slate-300 px-4 py-2.5 text-sm
                    font-bold text-slate-800 hover:bg-slate-50"
            >
                Review requests
            </a>
        </article>
    </section>

    <p class="mt-5 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
        Counts are read from the student ID database.
    </p>
@endsection
