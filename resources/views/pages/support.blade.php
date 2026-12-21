@extends('layouts.app')

@section('title', 'Queries & Feedback — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
@php
    $siteName = $settings['site_name'] ?? 'Test Web';
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
@endphp

<section class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="rounded-3xl bg-gradient-to-r from-rose-500 via-pink-600 to-violet-600 text-white p-7 sm:p-9 shadow-lg">
            <span class="px-3 py-1 rounded-full bg-white/20 text-xs font-bold uppercase">Support &amp; Reviews</span>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">Queries Desk &amp; User Feedback</h1>
            <p class="mt-2 text-sm sm:text-base text-rose-50 max-w-2xl">
                Ask any question for direct admin answers &amp; status updates, or share your feedback about {{ $siteName }}.
            </p>
        </div>

        {{-- Queries Section --}}
        <div class="grid lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 bg-white rounded-2xl border border-emerald-200 p-6 shadow-sm">
                <h2 class="text-2xl font-extrabold text-slate-900 mb-1">Submit a Query</h2>
                <p class="text-xs text-slate-500 mb-5">Admin answers queries directly with live Pending / Answered / Resolved status.</p>

                @if(session('query_success'))
                    <div class="mb-4 p-3.5 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-900 text-xs font-semibold">
                        {{ session('query_success') }}
                    </div>
                @endif

                <form action="{{ route('query.store') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Your Name *</label>
                        <input type="text" name="name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp or Email *</label>
                        <input type="text" name="contact" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Related Project</label>
                        <select name="project_name" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            <option value="General Inquiry">General Inquiry</option>
                            @foreach($projects as $p)
                                <option value="{{ $p->title }}">{{ $p->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Your Question *</label>
                        <textarea name="question" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
                    </div>
                    <div class="flex flex-wrap gap-2.5">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">Post Query</button>
                        <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help: I have a query on ' . $siteName) }}" target="_blank" rel="noopener"
                           class="px-4 py-2.5 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white text-sm font-bold transition">Need Help (WhatsApp)</a>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-7">
                <h2 class="text-2xl font-extrabold text-slate-900 mb-4">Queries &amp; Admin Answers</h2>
                <div class="space-y-4">
                    @forelse($queries as $q)
                        @php
                            $qBadge = [
                                'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                                'answered' => 'bg-sky-100 text-sky-800 border-sky-200',
                                'resolved' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            ][$q->status] ?? 'bg-slate-100 text-slate-600';
                        @endphp
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="text-xs font-semibold text-slate-500">
                                    <strong class="text-slate-800">{{ $q->name }}</strong>
                                    @if($q->project_name) • <span class="text-emerald-700">{{ $q->project_name }}</span> @endif
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $qBadge }}">{{ strtoupper($q->status) }}</span>
                            </div>
                            <p class="mt-2 text-sm font-bold text-slate-900">{{ $q->question }}</p>
                            @if($q->admin_answer)
                                <div class="mt-3 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-slate-700">
                                    <span class="font-bold text-emerald-800 block mb-0.5">Admin Response:</span>
                                    {{ $q->admin_answer }}
                                </div>
                            @else
                                <p class="mt-2 text-xs text-slate-400 italic">Awaiting admin response...</p>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 bg-white rounded-2xl border border-slate-200 text-center text-slate-500 text-sm">
                            No queries posted yet. Ask a question using the form!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Feedback Section --}}
        <div id="feedback" class="grid lg:grid-cols-12 gap-8 pt-6 border-t border-slate-200">
            <div class="lg:col-span-7">
                <h2 class="text-2xl font-extrabold text-slate-900 mb-4">Community Feedback</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    @forelse($feedbacks as $fb)
                        <div class="p-5 rounded-2xl bg-white border border-pink-200 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="text-amber-500 text-sm">{{ str_repeat('★', $fb->rating) }}{{ str_repeat('☆', max(0, 5 - $fb->rating)) }}</div>
                                <span class="text-[11px] text-slate-400">{{ $fb->created_at->format('d M Y') }}</span>
                            </div>
                            <p class="text-sm text-slate-700">"{{ $fb->message }}"</p>
                            <div class="mt-3 pt-2 border-t border-slate-100 text-xs">
                                <strong class="text-slate-900">{{ $fb->name }}</strong>
                                @if($fb->role) <span class="text-slate-500"> • {{ $fb->role }}</span> @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 p-8 bg-white rounded-2xl border border-pink-200 text-center text-slate-500 text-sm">
                            No feedback submitted yet. Share yours!
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-5 bg-white rounded-2xl border border-pink-200 p-6 shadow-sm">
                <h3 class="text-xl font-extrabold text-slate-900 mb-4">Share Your Feedback</h3>
                @if(session('feedback_success'))
                    <div class="mb-4 p-3.5 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-900 text-xs font-semibold">
                        {{ session('feedback_success') }}
                    </div>
                @endif
                <form action="{{ route('feedback.store') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Your Name *</label>
                        <input type="text" name="name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Role / City</label>
                            <input type="text" name="role" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Rating *</label>
                            <select name="rating" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:ring-2 focus:ring-pink-500 focus:outline-none">
                                <option value="5">5 ★ Excellent</option>
                                <option value="4">4 ★ Very Good</option>
                                <option value="3">3 ★ Good</option>
                                <option value="2">2 ★ Fair</option>
                                <option value="1">1 ★ Needs Work</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Message *</label>
                        <textarea name="message" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-pink-600 to-rose-600 text-white font-bold text-sm shadow transition">
                        Submit Feedback
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
