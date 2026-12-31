<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Student ID Card System' }} · VGEC</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        <header class="border-b border-slate-200 bg-white">
            <div
                class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-4
                    sm:px-8"
            >
                <a
                    href="{{ route('student.home') }}"
                    class="flex items-center gap-3"
                    aria-label="Student ID Card System home"
                >
                    <span
                        class="flex size-10 items-center justify-center rounded-xl bg-blue-900
                            text-sm font-bold text-white"
                    >
                        VG
                    </span>
                    <span>
                        <span class="block text-sm font-bold tracking-wide text-blue-900">
                            STUDENT ID CARD SYSTEM
                        </span>
                        <span class="block text-xs text-slate-500">
                            Vishwakarma Government Engineering College
                        </span>
                    </span>
                </a>

                <nav
                    class="flex flex-wrap items-center gap-1 text-sm font-semibold"
                    aria-label="Student navigation"
                >
                    <a
                        href="{{ route('student.home') }}"
                        @class([
                            'rounded-lg px-3 py-2 hover:bg-slate-100',
                            'bg-blue-50 text-blue-900' => request()->routeIs('student.home'),
                        ])
                    >
                        Home
                    </a>
                    <a
                        href="{{ route('student.my-id') }}"
                        @class([
                            'rounded-lg px-3 py-2 hover:bg-slate-100',
                            'bg-blue-50 text-blue-900' => request()->routeIs('student.my-id'),
                        ])
                    >
                        My ID
                    </a>
                    <a
                        href="{{ route('student.application') }}"
                        @class([
                            'rounded-lg px-3 py-2 hover:bg-slate-100',
                            'bg-blue-50 text-blue-900' => request()->routeIs('student.application'),
                        ])
                    >
                        Application
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="rounded-lg px-3 py-2 font-semibold text-slate-600
                                hover:bg-slate-100 hover:text-slate-900"
                        >
                            Logout
                        </button>
                    </form>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-10">
            @yield('content')
        </main>

        <footer class="mx-auto max-w-7xl px-5 pb-8 text-xs text-slate-500 sm:px-8">
            Student ID Card System · Demo project
        </footer>
    </body>
</html>
