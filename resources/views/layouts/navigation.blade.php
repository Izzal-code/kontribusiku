@php
    $links = [
        ['label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard'), 'icon' => 'M3 10.5 12 3l9 7.5M5.5 9v11h13V9M9 20v-6h6v6'],
        ['label' => 'Projects', 'url' => route('projects.index'), 'active' => request()->routeIs('projects.*'), 'icon' => 'M3 7.5h7l2 2H21v10H3zM3 7.5V5h7l2 2'],
        ['label' => 'Members', 'url' => route('members.index'), 'active' => request()->routeIs('members.*'), 'icon' => 'M16 20v-1.5a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4V20M9.5 10.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM17 11a3 3 0 0 0 0-6M17 14.5a4 4 0 0 1 4 4V20'],
        ['label' => 'Issues', 'url' => route('tasks.index'), 'active' => request()->routeIs('tasks.*') && request('status') !== 'waiting_review', 'icon' => 'M8 5h12M8 12h12M8 19h12M3.5 5h.01M3.5 12h.01M3.5 19h.01'],
        ['label' => 'Review', 'url' => route('tasks.index', ['status' => 'waiting_review']), 'active' => request()->routeIs('tasks.*') && request('status') === 'waiting_review', 'icon' => 'm5 12 4 4L19 6'],
        ['label' => 'Activity', 'url' => route('activities.index'), 'active' => request()->routeIs('activities.*'), 'icon' => 'M12 8v4l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
        ['label' => 'Reports', 'url' => route('reports.index'), 'active' => request()->routeIs('reports.*'), 'icon' => 'M4 19V5M4 19h17M8 16v-4M13 16V8M18 16v-7'],
    ];
@endphp

<div>
    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" @click="sidebarOpen = false" aria-hidden="true"></div>

    <aside class="fixed inset-y-0 left-0 z-50 hidden w-64 flex-col bg-[#0F172A] text-slate-100 transition-transform duration-200 lg:flex" :class="sidebarCollapsed ? '-translate-x-full' : 'translate-x-0'" :inert="sidebarCollapsed">
        <a href="{{ route('dashboard') }}" class="flex min-h-[5.25rem] items-center gap-3 border-b border-white/10 px-5">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12.5 4.2 4.2L19 7" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <span class="min-w-0">
                <span class="block text-sm font-semibold tracking-tight text-white">KontribusiKu</span>
                <span class="mt-1 block text-[10px] leading-4 text-slate-400">Transparent contributions,<br>better collaboration</span>
            </span>
        </a>
        <nav class="flex-1 overflow-y-auto px-3 py-5" aria-label="Main navigation">
            <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">Workspace</p>
            <div class="space-y-1">
                @foreach ($links as $link)
                    <a href="{{ $link['url'] }}" @class([
                        'flex min-h-10 items-center gap-3 rounded-md px-3 text-[13px] font-medium transition-colors',
                        'bg-blue-600 text-white' => $link['active'],
                        'text-slate-300 hover:bg-white/10 hover:text-white' => ! $link['active'],
                    ]) @if ($link['active']) aria-current="page" @endif>
                        <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $link['icon'] }}"/></svg>
                        {{ $link['label'] }}
                        @if ($link['label'] === 'Review' && ($reviewCount ?? 0) > 0)
                            <span class="ml-auto rounded-full bg-white/15 px-2 py-0.5 text-[11px] tabular-nums">{{ $reviewCount }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </nav>
        <div class="border-t border-white/10 p-3">
            <a href="{{ route('profile.edit') }}" @class([
                'flex min-h-10 items-center gap-3 rounded-md px-3 text-[13px] font-medium transition-colors',
                'bg-blue-600 text-white' => request()->routeIs('profile.*'),
                'text-slate-300 hover:bg-white/10 hover:text-white' => ! request()->routeIs('profile.*'),
            ])>
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z"/><path d="m19.4 15 .1.1a1.7 1.7 0 1 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 1 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 1 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 1 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 1 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 1 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 1 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 1 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9Z"/></svg>
                Settings
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit" class="flex min-h-10 w-full items-center gap-3 rounded-md px-3 text-left text-[13px] font-medium text-slate-300 transition-colors hover:bg-white/10 hover:text-white">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                    Log out
                </button>
            </form>
        </div>
    </aside>

    <aside x-show="sidebarOpen" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-y-0 left-0 z-50 flex w-[min(18rem,85vw)] flex-col bg-[#0F172A] text-slate-100 lg:hidden" aria-label="Main navigation">
        <div class="flex items-center justify-between border-b border-white/10 pr-3">
            <a href="{{ route('dashboard') }}" class="flex min-h-[5.25rem] items-center gap-3 px-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 text-white"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12.5 4.2 4.2L19 7" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span><span class="block text-sm font-semibold text-white">KontribusiKu</span><span class="text-[10px] text-slate-400">Better collaboration</span></span>
            </a>
            <button type="button" class="rounded-md p-2 text-slate-300 hover:bg-white/10" aria-label="Tutup navigasi" @click="sidebarOpen = false">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <nav class="flex-1 overflow-y-auto px-3 py-5">
            <div class="space-y-1">
                @foreach ($links as $link)
                    <a href="{{ $link['url'] }}" @click="sidebarOpen = false" @class([
                        'flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium',
                        'bg-blue-600 text-white' => $link['active'],
                        'text-slate-300 hover:bg-white/10 hover:text-white' => ! $link['active'],
                    ]) @if ($link['active']) aria-current="page" @endif>
                        <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $link['icon'] }}"/></svg>
                        {{ $link['label'] }}
                        @if ($link['label'] === 'Review' && ($reviewCount ?? 0) > 0)<span class="ml-auto rounded-full bg-white/15 px-2 py-0.5 text-[11px]">{{ $reviewCount }}</span>@endif
                    </a>
                @endforeach
            </div>
        </nav>
        <div class="border-t border-white/10 p-3">
            <a href="{{ route('profile.edit') }}" @click="sidebarOpen = false" class="flex min-h-11 items-center gap-3 rounded-md px-3 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z"/><path d="m19.4 15 .1.1a1.7 1.7 0 1 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 1 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 1 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 1 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 1 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 1 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 1 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 1 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9Z"/></svg>
                Settings
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-md px-3 text-left text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                    Log out
                </button>
            </form>
        </div>
    </aside>

    <div class="fixed inset-x-0 top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6 transition-[padding] duration-200" :class="sidebarCollapsed ? 'lg:pl-6' : 'lg:pl-[17rem]'">
        <div class="flex items-center gap-3">
            <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-slate-200 text-slate-600 hover:bg-slate-50" :aria-label="window.innerWidth >= 1024 ? (sidebarCollapsed ? 'Buka navigasi' : 'Tutup navigasi') : (sidebarOpen ? 'Tutup navigasi' : 'Buka navigasi')" :aria-expanded="window.innerWidth >= 1024 ? !sidebarCollapsed : sidebarOpen" @click="if (window.innerWidth >= 1024) { sidebarCollapsed = !sidebarCollapsed } else { sidebarOpen = !sidebarOpen }">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <span class="text-sm font-medium text-slate-500">Ruang kerja</span>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('activities.index') }}" class="relative inline-flex h-9 w-9 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-800" aria-label="View recent activity">
                <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
                @if (($reviewCount ?? 0) > 0)<span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-blue-600 px-1 text-[9px] font-semibold leading-none text-white ring-2 ring-white">{{ $reviewCount }}</span>@endif
            </a>
            <div class="hidden text-right sm:block">
                <p class="text-[13px] font-semibold leading-4 text-slate-800">{{ Auth::user()->name }}</p>
                <p class="mt-1 text-[11px] text-slate-500">{{ ['administrator' => 'Administrator', 'project_leader' => 'Project lead', 'member' => 'Member'][Auth::user()->role] ?? Auth::user()->role }}</p>
            </div>
            <a href="{{ route('profile.edit') }}" class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-800 ring-1 ring-blue-200" aria-label="Account settings">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </a>
        </div>
    </div>
</div>
