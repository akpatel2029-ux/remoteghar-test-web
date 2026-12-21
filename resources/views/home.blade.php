@extends('layouts.app')

@section('content')
@php
    $siteName = $settings['site_name'] ?? 'Test Web';
    $logoFile = $settings['logo_file'] ?? 'l.jfif';
    $logoUrl = route('media.show', ['filename' => $logoFile]) . '?v=' . (@filemtime(base_path('Img/' . $logoFile)) ?: time());
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
    $instagramHandle = ltrim($settings['instagram_handle'] ?? 'remotegharai', '@');
    $supportEmailRaw = $settings['support_email'] ?? 'mdsarfraz.remoteghar.com';
    $mailtoAddress = str_contains($supportEmailRaw, '@') ? $supportEmailRaw : 'mdsarfraz@remoteghar.com';
    $testingNotice = $settings['testing_notice'] ?? 'Testing Environment • RemoteGhar AI 2026';

    $slides = [
        [
            'tag' => 'RemoteGhar AI • Built for 100K+ Users',
            'title' => $settings['hero_slide_1_title'] ?? 'RemoteGhar AI — Test Web Portal',
            'desc' => $settings['hero_slide_1_desc'] ?? 'A unified workspace to track live projects, deadlines, upcoming tasks, and dedicated WhatsApp communities across India.',
            'gradient' => 'from-emerald-600 via-teal-600 to-sky-600',
            'cta_text' => 'Explore Projects',
            'cta_url' => route('projects.index'),
        ],
        [
            'tag' => 'Direct Support & Instant Updates',
            'title' => $settings['hero_slide_3_title'] ?? 'Direct Support on WhatsApp, Instagram & Mail',
            'desc' => $settings['hero_slide_3_desc'] ?? 'Need help with a project or task? Reach our team instantly on WhatsApp, post a query, or subscribe for live alerts.',
            'gradient' => 'from-sky-600 via-indigo-600 to-violet-600',
            'cta_text' => 'Queries & Feedback',
            'cta_url' => route('support.index'),
        ],
        [
            'tag' => 'Vendor Onboarding 2026',
            'title' => $settings['hero_slide_2_title'] ?? 'Apply as a Verified Vendor Partner',
            'desc' => $settings['hero_slide_2_desc'] ?? 'Have a team? Submit your experience and team size on our Vendor page and track approval in real time.',
            'gradient' => 'from-teal-600 via-emerald-600 to-amber-500',
            'cta_text' => 'Apply as Vendor',
            'cta_url' => route('vendor.index'),
        ],
    ];
@endphp

{{-- World-Class Colorful Hero Slideshow --}}
<section class="relative overflow-hidden py-8 lg:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-emerald-200 bg-white">
            <div id="heroSlides">
                @foreach($slides as $idx => $slide)
                    <div class="hero-slide {{ $idx === 0 ? 'block' : 'hidden' }} bg-gradient-to-br {{ $slide['gradient'] }} text-white p-8 sm:p-12 lg:p-14 transition-all duration-500">
                        <div class="grid lg:grid-cols-12 gap-8 items-center">
                            <div class="lg:col-span-8">
                                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/20 backdrop-blur text-xs font-extrabold uppercase tracking-wider">
                                    <span class="w-2 h-2 rounded-full bg-amber-300 animate-pulse"></span>
                                    {{ $slide['tag'] }}
                                </span>
                                <h1 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                                    {{ $slide['title'] }}
                                </h1>
                                <p class="mt-4 text-base sm:text-lg text-white/90 max-w-2xl leading-relaxed">
                                    {{ $slide['desc'] }}
                                </p>
                                <div class="mt-7 flex flex-wrap items-center gap-3">
                                    <a href="{{ $slide['cta_url'] }}" class="px-6 py-3 rounded-xl bg-white text-slate-900 hover:bg-emerald-50 font-extrabold text-sm shadow-md transition">
                                        {{ $slide['cta_text'] }} →
                                    </a>
                                    <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName) }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-sm shadow-md transition">
                                        <span>WhatsApp Help</span>
                                    </a>
                                    <a href="#subscribe-section" class="px-5 py-3 rounded-xl bg-white/15 hover:bg-white/25 border border-white/30 text-white font-bold text-sm backdrop-blur transition">
                                        Subscribe Updates
                                    </a>
                                </div>
                            </div>
                            <div class="lg:col-span-4 flex flex-col items-center justify-center">
                                <div class="bg-white/15 backdrop-blur-md p-6 rounded-3xl border border-white/30 text-center shadow-xl">
                                    <img src="{{ $logoUrl }}" alt="{{ $siteName }} Logo" class="w-32 h-32 sm:w-36 sm:h-36 rounded-2xl object-cover mx-auto border-4 border-white shadow-lg">
                                    <p class="mt-3 font-extrabold text-xl">{{ $siteName }}</p>
                                    <p class="text-xs text-white/85">{{ $testingNotice }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white px-6 py-3.5 flex items-center justify-between border-t border-emerald-100">
                <div class="flex items-center gap-2" id="slideDots">
                    @foreach($slides as $idx => $slide)
                        <button type="button" onclick="goSlide({{ $idx }})" class="slide-dot h-2.5 rounded-full transition-all {{ $idx === 0 ? 'w-8 bg-emerald-600' : 'w-2.5 bg-emerald-200' }}"></button>
                    @endforeach
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="prevSlide()" class="px-3.5 py-1.5 rounded-lg border border-emerald-200 hover:bg-emerald-50 text-emerald-800 text-xs font-bold transition">← Prev</button>
                    <button type="button" onclick="nextSlide()" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">Next →</button>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Trust & Scale Bar (100K-User Platform Pattern) --}}
<section class="py-3">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-white border border-emerald-200 px-6 py-4 shadow-sm flex flex-wrap items-center justify-between gap-4 text-xs sm:text-sm">
            <div class="flex items-center gap-2.5 font-extrabold text-slate-800">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <span>Designed for 100,000+ Remote Users &amp; Contributors Across India</span>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-xs font-bold text-slate-500">
                <span class="text-emerald-700">✓ Direct WhatsApp Groups</span>
                <span class="text-sky-700">✓ Live Deadline Tracking</span>
                <span class="text-violet-700">✓ Admin-Verified Q&amp;A</span>
            </div>
        </div>
    </div>
</section>

{{-- User-First Dashboard Overview Strip --}}
<section class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <a href="{{ route('projects.index') }}" class="p-5 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-md hover:-translate-y-0.5 transition">
                <p class="text-xs font-bold uppercase text-emerald-100">Available Projects</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['available_projects'] }}</p>
                <p class="text-xs text-emerald-50 mt-1">Open Projects →</p>
            </a>
            <a href="{{ route('tasks.index') }}" class="p-5 rounded-2xl bg-gradient-to-br from-sky-500 to-blue-600 text-white shadow-md hover:-translate-y-0.5 transition">
                <p class="text-xs font-bold uppercase text-sky-100">Upcoming Tasks</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['upcoming_tasks'] }}</p>
                <p class="text-xs text-sky-50 mt-1">Task Schedule →</p>
            </a>
            <div class="p-5 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 text-white shadow-md">
                <p class="text-xs font-bold uppercase text-amber-100">Nearest Deadline</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['nearest_days_left'] }}d</p>
                <p class="text-xs text-amber-50 mt-1">Days remaining</p>
            </div>
            <a href="{{ route('team.index') }}" class="p-5 rounded-2xl bg-gradient-to-br from-violet-500 to-purple-600 text-white shadow-md hover:-translate-y-0.5 transition">
                <p class="text-xs font-bold uppercase text-violet-100">Our Team</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['team_count'] }}</p>
                <p class="text-xs text-violet-50 mt-1">Team &amp; Partners →</p>
            </a>
            <a href="{{ route('support.index') }}" class="p-5 rounded-2xl bg-gradient-to-br from-rose-500 to-pink-600 text-white shadow-md hover:-translate-y-0.5 transition col-span-2 md:col-span-1">
                <p class="text-xs font-bold uppercase text-rose-100">Queries Resolved</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['resolved_queries'] }}</p>
                <p class="text-xs text-rose-50 mt-1">Queries &amp; Feedback →</p>
            </a>
        </div>
    </div>
</section>

{{-- Dedicated Pages Hub (User-First Order, Vendor LAST!) --}}
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold uppercase">User Workspace</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Explore Dedicated Pages</h2>
            </div>
            {{-- Interactive Persona Switcher --}}
            <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200">
                <button type="button" onclick="switchPersona('user')" id="btnPersonaUser" class="px-4 py-1.5 rounded-lg bg-white text-emerald-700 font-bold text-xs shadow-sm transition">For Users</button>
                <button type="button" onclick="switchPersona('vendor')" id="btnPersonaVendor" class="px-4 py-1.5 rounded-lg text-slate-600 font-bold text-xs transition">For Vendors</button>
            </div>
        </div>

        <div id="personaUserNote" class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm text-emerald-900 font-medium">
            <strong>For Contributors &amp; Users:</strong> Browse live projects, check deadlines, join WhatsApp communities, track upcoming tasks, and get direct answers from our team.
        </div>
        <div id="personaVendorNote" class="hidden mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900 font-medium">
            <strong>For Agencies &amp; Vendors:</strong> Managing a team? Head to the <a href="{{ route('vendor.index') }}" class="underline font-bold">Apply as Vendor</a> page at the end to submit your team size and track approval.
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="{{ route('projects.index') }}" class="group p-6 rounded-2xl bg-white border-2 border-emerald-100 hover:border-emerald-400 shadow-sm hover:shadow-md transition">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">1. Projects</span>
                <h3 class="mt-3 text-xl font-extrabold text-slate-900 group-hover:text-emerald-700">Available Projects</h3>
                <p class="mt-1.5 text-sm text-slate-600">Browse active projects, start/end dates, deadlines, days left, and join WhatsApp community groups.</p>
                <span class="mt-4 inline-block text-xs font-bold text-emerald-600">Open Projects Page →</span>
            </a>

            <a href="{{ route('tasks.index') }}" class="group p-6 rounded-2xl bg-white border-2 border-sky-100 hover:border-sky-400 shadow-sm hover:shadow-md transition">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800">2. Tasks</span>
                <h3 class="mt-3 text-xl font-extrabold text-slate-900 group-hover:text-sky-700">Upcoming Tasks</h3>
                <p class="mt-1.5 text-sm text-slate-600">View scheduled milestones, priority levels, due dates, and get task-specific WhatsApp help.</p>
                <span class="mt-4 inline-block text-xs font-bold text-sky-600">Open Tasks Page →</span>
            </a>

            <a href="{{ route('team.index') }}" class="group p-6 rounded-2xl bg-white border-2 border-violet-100 hover:border-violet-400 shadow-sm hover:shadow-md transition">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-violet-100 text-violet-800">3. People</span>
                <h3 class="mt-3 text-xl font-extrabold text-slate-900 group-hover:text-violet-700">Our Team &amp; Trusted Team</h3>
                <p class="mt-1.5 text-sm text-slate-600">Meet our core team and view the live scrolling showcase of trusted partners.</p>
                <span class="mt-4 inline-block text-xs font-bold text-violet-600">Open Team Page →</span>
            </a>

            <a href="{{ route('support.index') }}" class="group p-6 rounded-2xl bg-white border-2 border-rose-100 hover:border-rose-400 shadow-sm hover:shadow-md transition lg:col-span-2">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">4. Support &amp; Reviews</span>
                <h3 class="mt-3 text-xl font-extrabold text-slate-900 group-hover:text-rose-700">Queries Desk &amp; User Feedback</h3>
                <p class="mt-1.5 text-sm text-slate-600">Submit your questions for direct admin answers and resolved status tracking, or share feedback about {{ $siteName }}.</p>
                <span class="mt-4 inline-block text-xs font-bold text-rose-600">Open Queries &amp; Feedback →</span>
            </a>

            {{-- Vendor Card Placed LAST --}}
            <a href="{{ route('vendor.index') }}" class="group p-6 rounded-2xl bg-white border-2 border-amber-100 hover:border-amber-400 shadow-sm hover:shadow-md transition">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">5. Partners (Last)</span>
                <h3 class="mt-3 text-xl font-extrabold text-slate-900 group-hover:text-amber-700">Apply as a Vendor</h3>
                <p class="mt-1.5 text-sm text-slate-600">For agencies &amp; team leads: submit your email, WhatsApp, experience &amp; team size, or check status.</p>
                <span class="mt-4 inline-block text-xs font-bold text-amber-600">Open Vendor Page →</span>
            </a>
        </div>
    </div>
</section>

{{-- Feature: Subscribe for Upcoming Updates (Email + Mobile Number) --}}
<section id="subscribe-section" class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-r from-emerald-600 via-teal-600 to-indigo-600 text-white p-8 sm:p-10 shadow-xl">
            <div class="grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-6">
                    <span class="px-3 py-1 rounded-full bg-white/20 text-xs font-extrabold uppercase">Never Miss a Batch</span>
                    <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold">Subscribe for Upcoming Updates</h2>
                    <p class="mt-2 text-sm text-emerald-50 leading-relaxed">
                        Enter your Email and Mobile / WhatsApp number to get instant notifications whenever new projects, tasks, or community openings go live.
                    </p>
                </div>
                <div class="lg:col-span-6">
                    @if(session('subscribe_success'))
                        <div class="mb-3 p-3.5 rounded-xl bg-white text-emerald-900 text-xs font-bold shadow">
                            {{ session('subscribe_success') }}
                        </div>
                    @endif
                    <form action="{{ route('subscribe.store') }}" method="POST" class="grid sm:grid-cols-2 gap-3 bg-white/15 backdrop-blur p-4 rounded-2xl border border-white/25">
                        @csrf
                        <input type="email" name="email" required placeholder="Your Email Address *"
                               class="px-4 py-3 rounded-xl bg-white text-slate-900 text-sm placeholder-slate-400 focus:outline-none">
                        <input type="text" name="mobile" required placeholder="Mobile / WhatsApp Number *"
                               class="px-4 py-3 rounded-xl bg-white text-slate-900 text-sm placeholder-slate-400 focus:outline-none">
                        <button type="submit" class="sm:col-span-2 py-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold text-sm shadow transition">
                            Subscribe Now for Free Alerts →
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Quick FAQ Accordion + Real-Logo Contact Strip --}}
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="bg-white rounded-3xl border border-emerald-200 p-6 sm:p-8 shadow-sm">
            <h2 class="text-2xl font-extrabold text-slate-900 mb-5">Frequently Asked Questions</h2>
            <div class="grid md:grid-cols-3 gap-4 text-sm">
                <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-100">
                    <h3 class="font-extrabold text-emerald-900">How do I join a project?</h3>
                    <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">Open the Projects page, check the deadline and days left, and click "Join Group / Community" to enter the project's WhatsApp group.</p>
                </div>
                <div class="p-4 rounded-2xl bg-sky-50/70 border border-sky-100">
                    <h3 class="font-extrabold text-sky-900">How can I get fast help?</h3>
                    <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">Click "Help Me" anywhere to open WhatsApp (+91 {{ $whatsappNum }}) with a pre-filled message, or submit a query on Queries &amp; Feedback.</p>
                </div>
                <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-100">
                    <h3 class="font-extrabold text-amber-900">How do I apply as a vendor?</h3>
                    <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">Visit the Apply as Vendor page, submit your team size and experience, and track your status anytime using your email or WhatsApp number.</p>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-5">
            <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName) }}" target="_blank" rel="noopener"
               class="flex items-center gap-4 p-5 rounded-2xl bg-white border border-emerald-200 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-[#25D366] text-white flex items-center justify-center shrink-0 shadow">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.328-5.141-4.531-.141-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375s.406 0 .578.016c.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.094.203-.156.328-.313.5-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase text-emerald-700">WhatsApp Support</p>
                    <p class="text-base font-extrabold text-slate-900">+91 {{ $whatsappNum }}</p>
                    <p class="text-xs text-slate-500">Instant "Need help" redirect</p>
                </div>
            </a>

            <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener"
               class="flex items-center gap-4 p-5 rounded-2xl bg-white border border-pink-200 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#f09433] via-[#dc2743] to-[#bc1888] text-white flex items-center justify-center shrink-0 shadow">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase text-pink-600">Instagram</p>
                    <p class="text-base font-extrabold text-slate-900">{{ '@' . $instagramHandle }}</p>
                    <p class="text-xs text-slate-500">Follow updates &amp; reels</p>
                </div>
            </a>

            <a href="mailto:{{ $mailtoAddress }}?subject={{ urlencode('Support - ' . $siteName) }}"
               class="flex items-center gap-4 p-5 rounded-2xl bg-white border border-sky-200 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-sky-500 to-indigo-600 text-white flex items-center justify-center shrink-0 shadow">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase text-sky-600">Support Email</p>
                    <p class="text-base font-extrabold text-slate-900 truncate">{{ $supportEmailRaw }}</p>
                    <p class="text-xs text-slate-500">Direct mail support</p>
                </div>
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.slide-dot');
    function showSlide(index) {
        currentSlide = (index + slides.length) % slides.length;
        slides.forEach((s, i) => s.classList.toggle('hidden', i !== currentSlide));
        dots.forEach((d, i) => {
            d.classList.toggle('w-8', i === currentSlide);
            d.classList.toggle('bg-emerald-600', i === currentSlide);
            d.classList.toggle('w-2.5', i !== currentSlide);
            d.classList.toggle('bg-emerald-200', i !== currentSlide);
        });
    }
    function nextSlide() { showSlide(currentSlide + 1); }
    function prevSlide() { showSlide(currentSlide - 1); }
    function goSlide(i) { showSlide(i); }
    setInterval(nextSlide, 5000);

    function switchPersona(type) {
        const isUser = type === 'user';
        document.getElementById('personaUserNote').classList.toggle('hidden', !isUser);
        document.getElementById('personaVendorNote').classList.toggle('hidden', isUser);
        document.getElementById('btnPersonaUser').classList.toggle('bg-white', isUser);
        document.getElementById('btnPersonaUser').classList.toggle('text-emerald-700', isUser);
        document.getElementById('btnPersonaUser').classList.toggle('shadow-sm', isUser);
        document.getElementById('btnPersonaVendor').classList.toggle('bg-white', !isUser);
        document.getElementById('btnPersonaVendor').classList.toggle('text-amber-700', !isUser);
        document.getElementById('btnPersonaVendor').classList.toggle('shadow-sm', !isUser);
    }
</script>
@endpush
