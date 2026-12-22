<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <div class="flex min-h-screen flex-col">
        <nav class="bg-slate-950 text-white shadow-lg shadow-slate-900/10">
            <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
                <a href="/students" class="inline-flex items-center gap-3 rounded-lg font-semibold tracking-tight focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-300">
                    <span class="grid size-10 place-items-center rounded-xl bg-blue-500 text-lg font-bold text-white shadow-md shadow-blue-950/30" aria-hidden="true">T</span>
                    <span class="text-lg sm:text-xl">Training Institute</span>
                </a>

                <div class="flex flex-wrap items-center gap-1.5">
                    @guest
                        <a href="{{ route('login') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300 {{ request()->routeIs('login') ? 'bg-white/10 text-white' : 'text-slate-300 hover:text-white' }}">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                           class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300 {{ request()->routeIs('register') ? 'ring-2 ring-inset ring-white/70' : '' }}">
                            Create account
                        </a>
                    @endguest

                    @auth
                        <a href="/students"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300 {{ request()->routeIs('students.*') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            Students
                        </a>
                        <a href="/courses"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300 {{ request()->routeIs('courses.*') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            Courses
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="ml-1">
                            @csrf
                            <button type="submit"
                                    class="rounded-lg border border-white/15 px-3 py-2 text-sm font-medium text-slate-200 transition hover:border-white/30 hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-300">
                                Logout
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </nav>

        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            @if(session('success'))
                <div role="status" class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                    <span class="mt-0.5 font-bold" aria-hidden="true">✓</span>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-4 text-sm text-rose-800 shadow-sm">
                    <h2 class="font-semibold">Please fix the following errors:</h2>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto w-full max-w-7xl px-4 py-5 text-center text-sm text-slate-500 sm:px-6 lg:px-8">
                Training Institute Management System
            </div>
        </footer>
    </div>
</body>
</html>
