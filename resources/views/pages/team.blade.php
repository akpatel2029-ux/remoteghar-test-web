@extends('layouts.app')

@section('title', 'Our Team — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-r from-violet-600 via-purple-600 to-fuchsia-600 text-white p-7 sm:p-9 shadow-lg mb-8">
            <span class="px-3 py-1 rounded-full bg-white/20 text-xs font-bold uppercase">People &amp; Partners</span>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">Our Team &amp; Trusted Team</h1>
            <p class="mt-2 text-sm sm:text-base text-violet-50 max-w-2xl">
                Meet the core leadership and our verified trusted team slideshow.
            </p>
        </div>

        <h2 class="text-2xl font-extrabold text-slate-900 mb-5">Our Team</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($ourTeam as $member)
                <div class="bg-white rounded-2xl border border-violet-200 p-6 text-center shadow-sm hover:shadow-md transition">
                    @if($member->image_url)
                        <img src="{{ $member->image_url }}" alt="{{ $member->name }}" class="w-24 h-24 rounded-full object-cover mx-auto border-4 border-violet-100 shadow">
                    @else
                        <div class="w-24 h-24 rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-600 text-white text-2xl font-extrabold flex items-center justify-center mx-auto border-4 border-violet-100 shadow">
                            {{ strtoupper(substr($member->name, 0, 2)) }}
                        </div>
                    @endif
                    <h3 class="mt-4 text-lg font-extrabold text-slate-900">{{ $member->name }}</h3>
                    <p class="text-xs font-bold text-violet-600 uppercase tracking-wide mt-0.5">{{ $member->role }}</p>
                    @if($member->bio)
                        <p class="mt-2 text-xs text-slate-500 leading-relaxed">{{ $member->bio }}</p>
                    @endif
                </div>
            @empty
                <div class="col-span-4 p-10 text-center bg-white rounded-3xl border border-violet-200 shadow-sm">
                    <h3 class="text-lg font-extrabold text-slate-900">Team Members Coming Soon</h3>
                    <p class="mt-1 text-sm text-slate-500">Team member profiles and photos from the <code>Img/</code> folder will appear here once added.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-14">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Verified Network</span>
                    <h2 class="text-2xl font-extrabold text-slate-900">Our Trusted Team Slideshow</h2>
                </div>
                <span class="text-xs text-slate-500 hidden sm:inline">Hover to pause slideshow</span>
            </div>

            @if($trustedTeam->isNotEmpty())
                <div class="trusted-wrap overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-50 via-white to-sky-50 border border-emerald-200 py-5 px-2 shadow-sm">
                    <div class="trusted-track gap-4">
                        @foreach([$trustedTeam, $trustedTeam] as $loopList)
                            @foreach($loopList as $partner)
                                <div class="w-72 shrink-0 mx-2 p-4 rounded-xl bg-white border border-emerald-200 shadow-sm flex items-center gap-3.5">
                                    @if($partner->image_url)
                                        <img src="{{ $partner->image_url }}" alt="{{ $partner->name }}" class="w-12 h-12 rounded-xl object-cover border border-emerald-200 shrink-0">
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white font-extrabold flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($partner->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-slate-900 text-sm truncate">{{ $partner->name }}</h4>
                                        <p class="text-xs font-semibold text-emerald-700 truncate">{{ $partner->role }}</p>
                                        @if($partner->bio)
                                            <p class="text-[11px] text-slate-500 truncate">{{ $partner->bio }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            @else
                <div class="p-8 text-center bg-white rounded-2xl border border-emerald-200 text-sm text-slate-500">
                    No trusted team partners added yet.
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
