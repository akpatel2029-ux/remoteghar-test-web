@php
    $siteName = $settings['site_name'] ?? 'Test Web';
    $brandSubtitle = $settings['brand_subtitle'] ?? 'RemoteGhar AI • Testing Edition';
    $logoFile = $settings['logo_file'] ?? 'l.jfif';
    $logoUrl = route('media.show', ['filename' => $logoFile]) . '?v=' . (@filemtime(base_path('Img/' . $logoFile)) ?: time());
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
    $instagramHandle = ltrim($settings['instagram_handle'] ?? 'remotegharai', '@');
    $supportEmailRaw = $settings['support_email'] ?? 'mdsarfraz.remoteghar.com';
    $mailtoAddress = str_contains($supportEmailRaw, '@') ? $supportEmailRaw : 'mdsarfraz@remoteghar.com';
    $tickerText = $settings['ticker_text'] ?? 'Welcome to Test Web (RemoteGhar AI Testing Edition) • 2026 India';
    $footerText = $settings['footer_text'] ?? 'Testing Website 2026 • India';
    $testingNotice = $settings['testing_notice'] ?? 'Testing Environment • RemoteGhar AI 2026';

    $navItems = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'projects.index', 'label' => 'Projects'],
        ['route' => 'tasks.index', 'label' => 'Upcoming Tasks'],
        ['route' => 'team.index', 'label' => 'Our Team'],
        ['route' => 'support.index', 'label' => 'Queries & Feedback'],
        ['route' => 'vendor.index', 'label' => 'Apply as Vendor'],
    ];
    $notifCount = isset($notifications)
        ? ($notifications['projects']->count() + $notifications['tasks']->count() + $notifications['queries']->count())
        : 0;
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $siteName . ' — ' . $brandSubtitle)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#f0fdf4', 100: '#dcfce7', 200: '#bbf7d0',
                            500: '#10b981', 600: '#059669', 700: '#047857', 800: '#065f46', 900: '#064e3b',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        @keyframes gradient-shift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        .colorful-ticker-bg {
            background: linear-gradient(90deg, #059669, #0d9488, #0284c7, #6366f1, #ec4899, #059669);
            background-size: 300% 300%;
            animation: gradient-shift 9s ease infinite;
        }
        @keyframes marquee-scroll {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .marquee-track { display: flex; width: max-content; animation: marquee-scroll 30s linear infinite; }
        .marquee-wrap:hover .marquee-track { animation-play-state: paused; }
        @keyframes trusted-scroll {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .trusted-track { display: flex; width: max-content; animation: trusted-scroll 26s linear infinite; }
        .trusted-wrap:hover .trusted-track { animation-play-state: paused; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-gradient-to-b from-emerald-50/50 via-white to-sky-50/40 text-slate-800 antialiased">

    {{-- Colorful Unique Running Headline Ticker --}}
    <div class="colorful-ticker-bg text-white text-xs sm:text-sm py-2.5 overflow-hidden shadow-sm">
        <div class="marquee-wrap flex items-center">
            <div class="marquee-track whitespace-nowrap font-semibold tracking-wide items-center">
                <span class="mx-4 inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur text-[11px] font-extrabold uppercase">
                    <span class="w-2 h-2 rounded-full bg-amber-300 animate-ping"></span> LIVE
                </span>
                <span class="mx-4">{{ $tickerText }}</span>
                <span class="mx-3 px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[11px] font-extrabold">{{ $testingNotice }}</span>
                <span class="mx-4">{{ $tickerText }}</span>
                <span class="mx-3 px-2.5 py-0.5 rounded-full bg-emerald-300 text-slate-950 text-[11px] font-extrabold">{{ $testingNotice }}</span>
            </div>
        </div>
    </div>

    {{-- Sticky Navbar (User-First Order, Vendor Last, Admin Hidden) --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-emerald-200/80 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ $logoUrl }}" alt="{{ $siteName }} Logo" class="h-11 w-11 rounded-xl object-cover border-2 border-emerald-300 shadow-sm">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-extrabold bg-gradient-to-r from-emerald-700 via-teal-600 to-sky-600 bg-clip-text text-transparent tracking-tight">{{ $siteName }}</span>
                        <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider bg-gradient-to-r from-amber-100 to-emerald-100 text-emerald-800 rounded-full border border-emerald-200">Testing</span>
                    </div>
                    <p class="text-[11px] text-slate-500 font-semibold leading-none mt-0.5">{{ $brandSubtitle }}</p>
                </div>
            </a>

            <nav class="hidden xl:flex items-center gap-1 text-xs sm:text-sm font-semibold">
                @foreach($navItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="px-3 py-2 rounded-xl transition whitespace-nowrap {{ $active ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-sm' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                {{-- Global Quick Search Trigger (Ctrl+K) --}}
                <button type="button" onclick="openQuickSearch()" title="Quick Search (Ctrl+K)"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-emerald-50 text-slate-600 text-xs font-semibold transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    <span class="hidden md:inline">Search</span>
                    <kbd class="hidden lg:inline px-1.5 py-0.5 text-[10px] bg-white border border-slate-200 rounded">Ctrl K</kbd>
                </button>

                {{-- Live Notifications Bell --}}
                <div class="relative">
                    <button type="button" onclick="document.getElementById('notifMenu').classList.toggle('hidden')" title="Latest Updates"
                            class="relative inline-flex items-center justify-center w-9 h-9 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($notifCount > 0)
                            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-rose-500 text-white text-[10px] font-extrabold flex items-center justify-center">{{ $notifCount }}</span>
                        @endif
                    </button>
                    <div id="notifMenu" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-emerald-200 p-4 z-50">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <span class="text-xs font-extrabold text-slate-900">Live Platform Updates</span>
                            <a href="#subscribe-box" onclick="document.getElementById('notifMenu').classList.add('hidden')" class="text-[11px] font-bold text-emerald-600 hover:underline">Subscribe →</a>
                        </div>
                        <div class="mt-2.5 space-y-2 max-h-64 overflow-y-auto text-xs">
                            @if($notifCount === 0)
                                <p class="text-slate-500 py-3 text-center">No new announcements yet. Subscribe below for instant alerts!</p>
                            @else
                                @foreach($notifications['projects'] as $np)
                                    <a href="{{ route('projects.index') }}" class="block p-2.5 rounded-xl bg-emerald-50/70 hover:bg-emerald-100 transition">
                                        <span class="font-bold text-emerald-800 block">Project: {{ $np->title }}</span>
                                        <span class="text-[11px] text-slate-500">Deadline: {{ $np->deadline->format('d M Y') }}</span>
                                    </a>
                                @endforeach
                                @foreach($notifications['tasks'] as $nt)
                                    <a href="{{ route('tasks.index') }}" class="block p-2.5 rounded-xl bg-sky-50/70 hover:bg-sky-100 transition">
                                        <span class="font-bold text-sky-800 block">Task: {{ $nt->title }}</span>
                                        <span class="text-[11px] text-slate-500">Status: {{ ucfirst(str_replace('_', ' ', $nt->status)) }}</span>
                                    </a>
                                @endforeach
                                @foreach($notifications['queries'] as $nq)
                                    <a href="{{ route('support.index') }}" class="block p-2.5 rounded-xl bg-amber-50/70 hover:bg-amber-100 transition">
                                        <span class="font-bold text-amber-900 block">Query Answered</span>
                                        <span class="text-[11px] text-slate-600 truncate block">{{ $nq->question }}</span>
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Real WhatsApp Logo Button --}}
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName . ' (RemoteGhar AI Testing)') }}"
                   target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white text-xs sm:text-sm font-bold shadow-sm transition">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.328-5.141-4.531-.141-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375s.406 0 .578.016c.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.094.203-.156.328-.313.5-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
                    <span>Help Me</span>
                </a>

                {{-- Real Instagram Logo Icon --}}
                <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener" title="Instagram"
                   class="hidden md:inline-flex items-center justify-center w-9 h-9 rounded-xl bg-gradient-to-tr from-[#f09433] via-[#dc2743] to-[#bc1888] text-white shadow-sm hover:opacity-90 transition">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </a>

                {{-- Real Mail Logo Icon --}}
                <a href="mailto:{{ $mailtoAddress }}?subject={{ urlencode('Support - ' . $siteName) }}" title="Email Support"
                   class="hidden md:inline-flex items-center justify-center w-9 h-9 rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 text-white shadow-sm hover:opacity-90 transition">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                </a>

                <button id="mobileMenuBtn" class="xl:hidden p-2 rounded-xl border border-emerald-200 text-emerald-800" aria-label="Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
        <div id="mobileMenu" class="hidden xl:hidden border-t border-emerald-100 bg-white px-4 py-3 space-y-1.5 text-sm font-semibold text-slate-700">
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}" class="block px-3 py-2 rounded-lg hover:bg-emerald-50 hover:text-emerald-700">{{ $item['label'] }}</a>
            @endforeach
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- World-Class 4-Column Hybrid Sitemap + Trust + Subscribe Footer (No Admin Link) --}}
    <footer id="subscribe-box" class="bg-slate-950 text-slate-300 border-t-4 border-emerald-500 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid sm:grid-cols-2 lg:grid-cols-12 gap-10">
                {{-- Col 1: Brand & System Status --}}
                <div class="lg:col-span-4 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $logoUrl }}" alt="Logo" class="w-12 h-12 rounded-2xl object-cover border-2 border-emerald-400 shadow">
                        <div>
                            <h4 class="text-white font-extrabold text-lg">{{ $siteName }}</h4>
                            <p class="text-xs text-emerald-400 font-semibold">{{ $brandSubtitle }}</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed max-w-sm">
                        Built for remote contributors, teams, and partners across India. Track live projects, upcoming milestones, and get verified community support.
                    </p>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-950 border border-emerald-800 text-xs font-semibold text-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>All Systems Operational • India</span>
                    </div>
                </div>

                {{-- Col 2: User Platform Sitemap --}}
                <div class="lg:col-span-2">
                    <h5 class="text-white font-extrabold text-sm mb-4">Platform</h5>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('home') }}" class="hover:text-emerald-400 transition">Home Overview</a></li>
                        <li><a href="{{ route('projects.index') }}" class="hover:text-emerald-400 transition">Available Projects</a></li>
                        <li><a href="{{ route('tasks.index') }}" class="hover:text-emerald-400 transition">Upcoming Tasks</a></li>
                        <li><a href="{{ route('team.index') }}" class="hover:text-emerald-400 transition">Our Team &amp; Partners</a></li>
                        <li><a href="{{ route('support.index') }}" class="hover:text-emerald-400 transition">Queries &amp; Feedback</a></li>
                        <li><a href="{{ route('vendor.index') }}" class="hover:text-amber-400 transition">Apply as Vendor</a></li>
                    </ul>
                </div>

                {{-- Col 3: Real-Logo Support Channels --}}
                <div class="lg:col-span-3">
                    <h5 class="text-white font-extrabold text-sm mb-4">Official Support</h5>
                    <div class="space-y-3 text-xs">
                        <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName) }}" target="_blank" rel="noopener"
                           class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-800 transition">
                            <span class="w-8 h-8 rounded-lg bg-[#25D366] text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2z"/></svg>
                            </span>
                            <div>
                                <span class="text-white font-bold block">WhatsApp Help</span>
                                <span class="text-slate-400">+91 {{ $whatsappNum }}</span>
                            </div>
                        </a>
                        <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener"
                           class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-800 transition">
                            <span class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#f09433] via-[#dc2743] to-[#bc1888] text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069z"/></svg>
                            </span>
                            <div>
                                <span class="text-white font-bold block">Instagram</span>
                                <span class="text-slate-400">{{ '@' . $instagramHandle }}</span>
                            </div>
                        </a>
                        <a href="mailto:{{ $mailtoAddress }}?subject={{ urlencode('Support - ' . $siteName) }}"
                           class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-800 transition">
                            <span class="w-8 h-8 rounded-lg bg-sky-500 text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                            </span>
                            <div class="min-w-0">
                                <span class="text-white font-bold block">Support Mail</span>
                                <span class="text-slate-400 truncate block">{{ $supportEmailRaw }}</span>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- Col 4: Subscribe for Upcoming Updates --}}
                <div class="lg:col-span-3">
                    <h5 class="text-white font-extrabold text-sm mb-2">Subscribe for Updates</h5>
                    <p class="text-xs text-slate-400 mb-3">Get instant alerts for new projects &amp; upcoming tasks via Email &amp; Mobile.</p>
                    @if(session('subscribe_success'))
                        <div class="mb-3 p-2.5 rounded-xl bg-emerald-900/70 border border-emerald-600 text-emerald-200 text-xs font-semibold">
                            {{ session('subscribe_success') }}
                        </div>
                    @endif
                    <form action="{{ route('subscribe.store') }}" method="POST" class="space-y-2.5">
                        @csrf
                        <input type="email" name="email" required placeholder="Your Email Address *"
                               class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs placeholder-slate-400 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <input type="text" name="mobile" required placeholder="Mobile / WhatsApp Number *"
                               class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs placeholder-slate-400 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 hover:opacity-95 text-white font-bold text-xs shadow transition">
                            Subscribe for Updates →
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p class="font-bold text-emerald-400">{{ $footerText }}</p>
                <div class="flex items-center gap-4">
                    <span>{{ $siteName }} • RemoteGhar AI</span>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-800 text-slate-300 font-semibold">🇮🇳 India (EN / HI / GU)</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- Global Quick Search Modal (Ctrl+K) --}}
    <div id="quickSearchModal" class="fixed inset-0 z-50 hidden bg-slate-950/60 backdrop-blur-sm flex items-start justify-center pt-20 p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-emerald-200 overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                <input id="quickSearchInput" type="text" placeholder="Jump to Projects, Tasks, Team, Support, Vendor..." class="flex-1 text-sm focus:outline-none">
                <button type="button" onclick="closeQuickSearch()" class="text-xs font-bold text-slate-400 hover:text-slate-600">ESC</button>
            </div>
            <div class="p-3 space-y-1 text-sm" id="quickSearchList">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="qs-item flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-emerald-50 font-semibold text-slate-700" data-label="{{ strtolower($item['label']) }}">
                        <span>{{ $item['label'] }}</span>
                        <span class="text-xs text-emerald-600">Open →</span>
                    </a>
                @endforeach
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName) }}" target="_blank" class="qs-item flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-emerald-50 font-semibold text-emerald-700" data-label="whatsapp help support">
                    <span>WhatsApp Instant Support (+91 {{ $whatsappNum }})</span>
                    <span class="text-xs">Chat →</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Floating WhatsApp Quick-Help Widget --}}
    <div class="fixed bottom-5 right-5 z-40">
        <div id="waWidgetMenu" class="hidden mb-3 w-64 bg-white rounded-2xl shadow-xl border border-emerald-200 p-4">
            <p class="text-xs font-extrabold text-emerald-800 mb-2">Quick WhatsApp Help</p>
            <div class="space-y-1.5 text-xs">
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help regarding a Project on ' . $siteName) }}" target="_blank" rel="noopener" class="block p-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 font-semibold text-emerald-900">1. Project Help</a>
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need general support from ' . $siteName) }}" target="_blank" rel="noopener" class="block p-2 rounded-lg bg-sky-50 hover:bg-sky-100 font-semibold text-sky-900">2. General Support</a>
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help with Vendor Application on ' . $siteName) }}" target="_blank" rel="noopener" class="block p-2 rounded-lg bg-amber-50 hover:bg-amber-100 font-semibold text-amber-900">3. Vendor Inquiry</a>
            </div>
        </div>
        <button type="button" onclick="document.getElementById('waWidgetMenu').classList.toggle('hidden')"
                class="flex items-center gap-2 px-4 py-3 rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white shadow-lg font-bold text-xs transition">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2z"/></svg>
            <span>Need Help?</span>
        </button>
    </div>

    <script>
        document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        });
        function openQuickSearch() {
            document.getElementById('quickSearchModal').classList.remove('hidden');
            setTimeout(() => document.getElementById('quickSearchInput').focus(), 50);
        }
        function closeQuickSearch() {
            document.getElementById('quickSearchModal').classList.add('hidden');
        }
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); openQuickSearch(); }
            if (e.key === 'Escape') { closeQuickSearch(); }
        });
        document.getElementById('quickSearchInput')?.addEventListener('input', function() {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('.qs-item').forEach(el => {
                el.classList.toggle('hidden', q !== '' && !el.dataset.label.includes(q));
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
