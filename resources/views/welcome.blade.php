<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f8fafc">
        <title>{{ config('app.name', 'KontribusiKu') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans antialiased">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-900 text-white" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M5 12.5 9.2 17 19 7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="font-bold tracking-tight text-slate-900">KontribusiKu</span>
                </a>
                <nav class="flex items-center gap-4" aria-label="Account">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Sign in</a>
                    <a href="{{ route('register') }}" class="app-button">Create account</a>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold text-blue-700">Project workspace</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Tasks, work evidence, and reviews in one workflow.</h1>
                <p class="mt-4 max-w-xl text-base leading-7 text-slate-600">KontribusiKu helps teams assign work, submit results, and record reviews so project progress stays clear.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="app-button">Sign in</a>
                    <a href="{{ route('register') }}" class="app-button-secondary">Create account</a>
                </div>
            </div>

            <ol class="mt-12 grid grid-cols-1 gap-0 border-y border-slate-200 sm:grid-cols-3">
                <li class="border-b border-slate-200 py-4 sm:border-b-0 sm:pr-6">
                    <p class="text-xs font-semibold text-slate-500">01</p>
                    <h2 class="mt-1 font-semibold text-slate-900">Assign issues</h2>
                    <p class="mt-1 text-sm text-slate-600">Set an owner and due date.</p>
                </li>
                <li class="border-b border-slate-200 py-4 sm:border-b-0 sm:border-l sm:px-6">
                    <p class="text-xs font-semibold text-slate-500">02</p>
                    <h2 class="mt-1 font-semibold text-slate-900">Submit evidence</h2>
                    <p class="mt-1 text-sm text-slate-600">Attach a file or link to your work.</p>
                </li>
                <li class="py-4 sm:border-l sm:pl-6">
                    <p class="text-xs font-semibold text-slate-500">03</p>
                    <h2 class="mt-1 font-semibold text-slate-900">Review results</h2>
                    <p class="mt-1 text-sm text-slate-600">Approve work or request changes.</p>
                </li>
            </ol>
        </main>
    </body>
</html>
