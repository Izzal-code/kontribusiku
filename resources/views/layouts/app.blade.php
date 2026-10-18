<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="theme-color" content="#f8fafc">
        <title>{{ config('app.name', 'KontribusiKu') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div x-data="{ sidebarOpen: false, sidebarCollapsed: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen transition-[padding] duration-200" :class="sidebarCollapsed ? 'lg:pl-0' : 'lg:pl-64'">
            @include('layouts.navigation')

            <div class="min-h-screen pt-16">
                <main class="pb-10">
                    @if (session('success') || $errors->any())
                        <div class="mx-auto max-w-[1440px] px-4 pt-4 sm:px-6 lg:px-8">
                        @if (session('success'))
                            <div class="rounded-md border-l-2 border-emerald-700 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="rounded-md border-l-2 border-red-700 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
                                <p class="font-semibold">Please review the information you entered.</p>
                                <ul class="mt-1 list-inside list-disc">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        </div>
                    @endif

                    @if (isset($header))
                        <header class="mx-auto max-w-[1440px] px-4 pt-7 sm:px-6 lg:px-8">
                            {{ $header }}
                        </header>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
