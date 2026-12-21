@extends('layouts.app')

@section('title', 'Apply as Vendor — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
@php
    $siteName = $settings['site_name'] ?? 'Test Web';
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
    $instagramHandle = ltrim($settings['instagram_handle'] ?? 'remotegharai', '@');
    $supportEmailRaw = $settings['support_email'] ?? 'mdsarfraz.remoteghar.com';
    $mailtoAddress = str_contains($supportEmailRaw, '@') ? $supportEmailRaw : 'mdsarfraz@remoteghar.com';
@endphp

<section class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="rounded-3xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 text-white p-7 sm:p-9 shadow-xl">
            <span class="px-3 py-1 rounded-full bg-white/20 text-xs font-extrabold uppercase">Optional Partner Program</span>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">Apply as a Vendor (Optional)</h1>
            <p class="mt-2 text-sm sm:text-base text-amber-50 max-w-2xl">
                Regular users can join projects directly. If you manage a team or agency and want bulk allocations, you can optionally apply as a vendor here.
            </p>
            {{-- 3-Step Visual Onboarding Guide --}}
            <div class="mt-6 grid sm:grid-cols-3 gap-3 text-xs">
                <div class="p-3.5 rounded-2xl bg-white/15 backdrop-blur border border-white/25">
                    <strong class="block text-sm">1. Submit Details</strong>
                    <span class="text-amber-50">Fill out your agency/team size &amp; WhatsApp.</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-white/15 backdrop-blur border border-white/25">
                    <strong class="block text-sm">2. Admin Verification</strong>
                    <span class="text-amber-50">Track status live using the Status Checker.</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-white/15 backdrop-blur border border-white/25">
                    <strong class="block text-sm">3. WhatsApp Onboarding</strong>
                    <span class="text-amber-50">Get added to verified vendor project groups.</span>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 bg-white rounded-3xl border border-amber-200 p-6 sm:p-8 shadow-sm">
                <h2 class="text-2xl font-extrabold text-slate-900 mb-5">Vendor Registration Form</h2>

                @if(session('vendor_success'))
                    <div class="mb-5 p-4 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-900 text-sm font-semibold">
                        {{ session('vendor_success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                        @foreach($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('vendor.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Full Name / Agency Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Apex Remote Ops"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="agency@example.com"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp Number *</label>
                            <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="10-digit WhatsApp no."
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Experience *</label>
                            <input type="text" name="experience" value="{{ old('experience') }}" required placeholder="e.g. 2 Years"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Team Size *</label>
                            <input type="text" name="team_size" value="{{ old('team_size') }}" required placeholder="e.g. 10 Members"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Skills / Domain</label>
                        <input type="text" name="skills" value="{{ old('skills') }}" placeholder="e.g. Data Annotation, Catalog QA, Multilingual"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Additional Notes</label>
                        <textarea name="message" rows="3" placeholder="Share availability or past project experience..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="w-full sm:w-auto px-7 py-3 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 hover:opacity-95 text-white font-extrabold text-sm shadow transition">
                        Submit Vendor Application →
                    </button>
                </form>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-3xl border border-emerald-200 p-6 shadow-sm">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Instant Lookup</span>
                    <h3 class="text-xl font-extrabold text-slate-900 mt-1">Check Vendor Status</h3>
                    <p class="text-xs text-slate-500 mt-1 mb-4">Enter your registered Email or WhatsApp number.</p>
                    <div class="flex gap-2">
                        <input id="vendorStatusInput" type="text" placeholder="Email or WhatsApp..."
                               class="flex-1 px-3.5 py-2.5 rounded-xl border border-emerald-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <button type="button" onclick="checkVendorStatus()"
                                class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">
                            Check
                        </button>
                    </div>
                    <div id="vendorStatusResult" class="mt-4 hidden p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm"></div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-3">
                    <h3 class="text-lg font-extrabold text-slate-900">Direct Vendor Support</h3>
                    <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help with Vendor Application on ' . $siteName) }}" target="_blank" rel="noopener"
                       class="flex items-center justify-between p-3 rounded-xl bg-[#25D366]/10 hover:bg-[#25D366]/20 text-emerald-900 font-bold text-sm transition">
                        <span>WhatsApp (+91 {{ $whatsappNum }})</span>
                        <span>Open →</span>
                    </a>
                    <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener"
                       class="flex items-center justify-between p-3 rounded-xl bg-pink-50 hover:bg-pink-100 text-pink-900 font-bold text-sm transition">
                        <span>Instagram ({{ '@' . $instagramHandle }})</span>
                        <span>Visit →</span>
                    </a>
                    <a href="mailto:{{ $mailtoAddress }}?subject={{ urlencode('Vendor Support - ' . $siteName) }}"
                       class="flex items-center justify-between p-3 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-900 font-bold text-sm transition">
                        <span>Email ({{ $supportEmailRaw }})</span>
                        <span>Mail →</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    async function checkVendorStatus() {
        const q = document.getElementById('vendorStatusInput').value.trim();
        const box = document.getElementById('vendorStatusResult');
        box.classList.remove('hidden');
        box.textContent = 'Checking...';
        try {
            const res = await fetch(`{{ route('vendor.status') }}?q=${encodeURIComponent(q)}`);
            const data = await res.json();
            if (!data.found) {
                box.innerHTML = `<span class="text-slate-700 font-medium">${data.message}</span>`;
            } else {
                const badgeColor = data.status === 'Approved'
                    ? 'bg-emerald-100 text-emerald-800 border-emerald-300'
                    : (data.status === 'Rejected' ? 'bg-rose-100 text-rose-800 border-rose-300' : 'bg-amber-100 text-amber-800 border-amber-300');
                box.innerHTML = `
                    <div class="font-extrabold text-slate-900">${data.name} (${data.team_size})</div>
                    <div class="mt-1.5">Status: <span class="px-2.5 py-0.5 rounded-full border font-bold text-xs ${badgeColor}">${data.status}</span></div>
                    <div class="text-xs text-slate-500 mt-1.5">Submitted: ${data.submitted_at}</div>
                    ${data.admin_note ? `<div class="text-xs text-slate-700 mt-1">Admin Note: ${data.admin_note}</div>` : ''}
                `;
            }
        } catch (e) {
            box.textContent = 'Unable to check status right now.';
        }
    }
</script>
@endpush
