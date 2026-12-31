<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sign in · Student ID Card System</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        <main
            class="mx-auto grid min-h-screen max-w-6xl items-center gap-10 px-5 py-10
                lg:grid-cols-[1.1fr_0.9fr] lg:px-8"
        >
            <section class="hidden rounded-3xl bg-blue-900 p-10 text-white lg:block">
                <span
                    class="inline-flex size-12 items-center justify-center rounded-2xl bg-white/15
                        text-base font-bold"
                >
                    VG
                </span>
                <p class="mt-12 text-sm font-bold tracking-[0.18em] text-blue-200">
                    VISHWAKARMA GOVERNMENT ENGINEERING COLLEGE
                </p>
                <h1 class="mt-4 max-w-lg text-4xl font-bold leading-tight">
                    Your student ID, all in one place.
                </h1>
                <p class="mt-4 max-w-md text-base leading-7 text-blue-100">
                    View your card and manage ID card applications from the student portal.
                </p>
                <div
                    class="mt-12 rounded-2xl border border-white/15 bg-white/10 p-5 text-sm
                        text-blue-50"
                >
                    Demo sign in · Student and admin portal preview
                </div>
            </section>

            <section
                class="mx-auto w-full max-w-md rounded-3xl border border-slate-200 bg-white p-7
                    shadow-sm sm:p-9"
            >
                <a href="{{ route('login') }}" class="flex items-center gap-3 lg:hidden">
                    <span
                        class="flex size-10 items-center justify-center rounded-xl bg-blue-900
                            text-sm font-bold text-white"
                    >
                        VG
                    </span>
                    <span class="text-sm font-bold tracking-wide text-blue-900">
                        STUDENT ID CARD SYSTEM
                    </span>
                </a>
                <p class="mt-8 text-sm font-semibold text-blue-800">Student portal</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight">Welcome back</h1>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Students can use their enrollment number. Admins can use any username.
                </p>

                <div
                    class="mt-5 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm
                        leading-5 text-blue-900"
                >
                    Demo only: use any username and password. This sign-in does not verify an
                    account.
                </div>

                @if ($errors->any())
                    <div
                        class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm
                            text-red-800"
                        role="alert"
                    >
                        {{ $errors->first() }}
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('login.submit') }}"
                    class="mt-6 space-y-5"
                >
                    @csrf
                    <div>
                        <label
                            for="username"
                            class="mb-2 block text-sm font-semibold text-slate-700"
                        >
                            Username
                        </label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            autocomplete="username"
                            value="{{ old('username', '230000116001') }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm
                                outline-none transition placeholder:text-slate-400
                                focus:border-blue-700 focus:ring-4 focus:ring-blue-100"
                        >
                    </div>
                    <div>
                        <label
                            for="password"
                            class="mb-2 block text-sm font-semibold text-slate-700"
                        >
                            Password
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm
                                outline-none transition placeholder:text-slate-400
                                focus:border-blue-700 focus:ring-4 focus:ring-blue-100"
                        >
                    </div>
                    <div>
                        <label
                            for="role"
                            class="mb-2 block text-sm font-semibold text-slate-700"
                        >
                            Role
                        </label>
                        <select
                            id="role"
                            name="role"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3
                                text-sm outline-none focus:border-blue-700 focus:ring-4
                                focus:ring-blue-100"
                        >
                            <option value="student">Student</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-blue-900 px-5 py-3.5 text-sm font-bold
                            text-white transition hover:bg-blue-800 focus:outline-none focus:ring-4
                            focus:ring-blue-200"
                    >
                        Sign in
                    </button>
                </form>
            </section>
        </main>
    </body>
</html>
