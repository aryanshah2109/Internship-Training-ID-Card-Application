@extends('layouts.student', ['title' => 'Home'])

@section('content')
    <section class="rounded-3xl border border-blue-100 bg-blue-50 px-6 py-7 sm:px-9 sm:py-9">
        <p class="text-sm font-bold tracking-wide text-blue-900">STUDENT PORTAL</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">
            Hello, {{ $student['name'] }}
        </h1>
        <p class="mt-3 max-w-2xl text-slate-600">
            View your student ID card or manage an application from here.
        </p>
    </section>

    <section class="mt-7 grid gap-5 md:grid-cols-2">
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-slate-500">MY ID CARD</p>
                    <h2 class="mt-2 text-xl font-bold">
                        {{ $student['card_number'] ?? 'No active ID card' }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        {{ $student['name'] }} · {{ $student['enrollment'] }}
                    </p>
                </div>
                @if ($hasIdCard)
                    <span
                        class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold
                            text-emerald-800"
                    >
                        Active
                    </span>
                @endif
            </div>
            @if ($hasIdCard)
                <a
                    href="{{ route('student.my-id') }}"
                    class="mt-6 inline-flex rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-bold
                        text-white hover:bg-blue-800"
                >
                    View my ID
                </a>
            @else
                <a
                    href="{{ route('student.application', ['section' => 'apply']) }}"
                    class="mt-6 inline-flex rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-bold
                        text-white hover:bg-blue-800"
                >
                    Apply for an ID
                </a>
            @endif
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-semibold text-slate-500">APPLICATION</p>
            <h2 class="mt-2 text-xl font-bold">
                {{ $hasIdCard ? 'Your card is active' : 'Apply for your ID card' }}
            </h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">
                @if ($hasIdCard)
                    You can request a change to your card details. A new ID card application is
                    unavailable while you have an active card.
                @else
                    Submit your details and required documents to request your first ID card.
                @endif
            </p>
            <a
                href="{{ route(
                    'student.application',
                    ['section' => $hasIdCard ? 'modify' : 'apply'],
                ) }}"
                class="mt-6 inline-flex rounded-xl border border-slate-300 px-4 py-2.5 text-sm
                    font-bold text-slate-800 hover:bg-slate-50"
            >
                {{ $hasIdCard ? 'Request a change' : 'Apply for an ID card' }}
            </a>
        </article>
    </section>

    <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-bold">Student details</h2>
        <dl class="mt-4 grid gap-x-8 gap-y-4 sm:grid-cols-3">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Enrollment number
                </dt>
                <dd class="mt-1 text-sm font-semibold">{{ $student['enrollment'] }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Branch
                </dt>
                <dd class="mt-1 text-sm font-semibold">{{ $student['branch'] }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Batch
                </dt>
                <dd class="mt-1 text-sm font-semibold">{{ $student['batch'] }}</dd>
            </div>
        </dl>
    </section>
@endsection
