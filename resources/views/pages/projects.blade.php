@extends('layouts.app')

@section('title', 'Available Projects — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
@php
    $siteName = $settings['site_name'] ?? 'Test Web';
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
@endphp

<section class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-r from-emerald-600 via-teal-600 to-sky-600 text-white p-7 sm:p-9 shadow-lg mb-8">
            <span class="px-3 py-1 rounded-full bg-white/20 text-xs font-bold uppercase">Projects &amp; Communities</span>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">Available Projects</h1>
            <p class="mt-2 text-sm sm:text-base text-emerald-50 max-w-2xl">
                Track start dates, end dates, deadlines, days remaining, and join project WhatsApp groups directly.
            </p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <input id="projectSearch" type="text" placeholder="Search projects..."
                   class="w-full sm:w-72 px-4 py-2.5 rounded-xl border border-emerald-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <div class="flex flex-wrap gap-1.5" id="projectFilters">
                @foreach(['all' => 'All', 'available' => 'Available', 'in_progress' => 'In Progress', 'upcoming' => 'Upcoming', 'completed' => 'Completed'] as $key => $label)
                    <button type="button" data-filter="{{ $key }}"
                            class="filter-btn px-3.5 py-2 rounded-xl text-xs font-bold border transition {{ $key === 'all' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-600 border-emerald-200 hover:bg-emerald-50' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6" id="projectsGrid">
            @forelse($projects as $project)
                @php
                    $statusStyles = [
                        'available' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                        'in_progress' => 'bg-sky-100 text-sky-800 border-sky-200',
                        'upcoming' => 'bg-amber-100 text-amber-800 border-amber-200',
                        'completed' => 'bg-slate-100 text-slate-600 border-slate-200',
                    ];
                    $badgeClass = $statusStyles[$project->status] ?? $statusStyles['available'];
                    $helpMsg = "Need help regarding project: {$project->title} ({$siteName})";
                    $waHelpLink = "https://wa.me/{$waPrefix}?text=" . urlencode($helpMsg);
                    $modalPayload = [
                        'title' => $project->title,
                        'category' => $project->category,
                        'description' => $project->description,
                        'status' => strtoupper(str_replace('_', ' ', $project->status)),
                        'start' => $project->start_date->format('d M Y'),
                        'end' => $project->end_date->format('d M Y'),
                        'deadline' => $project->deadline->format('d M Y'),
                        'days_left' => $project->days_left,
                        'community' => $project->community_name ?: 'RemoteGhar Community',
                        'positions' => $project->positions_info ?: 'Open for Teams & Individuals',
                        'group_link' => $project->whatsapp_group_link,
                        'help_link' => $waHelpLink,
                    ];
                @endphp
                <article class="project-card bg-white rounded-2xl border border-emerald-200 shadow-sm hover:shadow-md transition p-6 flex flex-col justify-between"
                         data-status="{{ $project->status }}"
                         data-title="{{ strtolower($project->title . ' ' . $project->category . ' ' . $project->description) }}">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $badgeClass }}">
                                {{ strtoupper(str_replace('_', ' ', $project->status)) }}
                            </span>
                            <span class="text-xs font-bold text-teal-700">{{ $project->category }}</span>
                        </div>
                        <h2 class="text-xl font-extrabold text-slate-900">{{ $project->title }}</h2>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $project->description }}</p>

                        <div class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="text-slate-400 block">Start Date</span>
                                <strong class="text-slate-800">{{ $project->start_date->format('d M Y') }}</strong>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="text-slate-400 block">End Date</span>
                                <strong class="text-slate-800">{{ $project->end_date->format('d M Y') }}</strong>
                            </div>
                            <div class="p-2.5 rounded-xl bg-amber-50 border border-amber-100">
                                <span class="text-amber-700 block">Deadline</span>
                                <strong class="text-amber-900">{{ $project->deadline->format('d M Y') }}</strong>
                            </div>
                            <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200">
                                <span class="text-emerald-700 block">Time Left</span>
                                <strong class="text-emerald-900">
                                    @if($project->days_until_start > 0)
                                        Starts in {{ $project->days_until_start }}d
                                    @elseif($project->days_left > 0)
                                        {{ $project->days_left }} Days Left
                                    @else
                                        Due / Closed
                                    @endif
                                </strong>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="flex justify-between text-[11px] font-semibold text-slate-500 mb-1">
                                <span>Timeline Progress ({{ $project->duration_days }} days)</span>
                                <span>{{ $project->progress_percent }}%</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-emerald-100 overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full" style="width: {{ $project->progress_percent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-emerald-100 flex flex-wrap items-center gap-2.5">
                        @if($project->whatsapp_group_link)
                            <a href="{{ $project->whatsapp_group_link }}" target="_blank" rel="noopener"
                               class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                Join Group / Community
                            </a>
                        @endif
                        <a href="{{ $waHelpLink }}" target="_blank" rel="noopener"
                           class="px-4 py-2 rounded-xl bg-[#25D366]/15 hover:bg-[#25D366]/25 text-emerald-900 border border-[#25D366]/40 text-xs font-bold transition">
                            Need Help (WhatsApp)
                        </a>
                        <button type="button"
                                data-project="{{ json_encode($modalPayload) }}"
                                onclick="openProjectModal(JSON.parse(this.dataset.project))"
                                class="ml-auto text-xs font-bold text-teal-700 hover:underline">
                            Details →
                        </button>
                    </div>
                </article>
            @empty
                <div class="col-span-2 p-12 text-center bg-white rounded-3xl border border-emerald-200 shadow-sm">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto text-2xl font-extrabold">📋</div>
                    <h3 class="mt-4 text-lg font-extrabold text-slate-900">No Projects Live Right Now</h3>
                    <p class="mt-1 text-sm text-slate-500 max-w-md mx-auto">New projects and community groups will appear here as soon as they are published. Meanwhile, you can apply as a vendor or reach us on WhatsApp.</p>
                    <div class="mt-5 flex justify-center gap-3">
                        <a href="{{ route('vendor.index') }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">Apply as Vendor</a>
                        <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help regarding upcoming projects on ' . $siteName) }}" target="_blank" class="px-4 py-2 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold">WhatsApp Us</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<div id="projectModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-emerald-200">
        <div class="flex items-start justify-between gap-3">
            <div>
                <span id="mCategory" class="text-xs font-bold uppercase text-emerald-600"></span>
                <h3 id="mTitle" class="text-xl font-extrabold text-slate-900 mt-1"></h3>
            </div>
            <button type="button" onclick="closeProjectModal()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-500">✕</button>
        </div>
        <p id="mDesc" class="mt-3 text-sm text-slate-600 leading-relaxed"></p>
        <div class="mt-4 grid grid-cols-2 gap-3 text-xs bg-emerald-50/70 p-4 rounded-xl border border-emerald-100">
            <div><span class="text-slate-500 block">Status</span><strong id="mStatus" class="text-emerald-800"></strong></div>
            <div><span class="text-slate-500 block">Community</span><strong id="mCommunity" class="text-slate-800"></strong></div>
            <div><span class="text-slate-500 block">Start → End</span><strong id="mDates" class="text-slate-800"></strong></div>
            <div><span class="text-slate-500 block">Deadline</span><strong id="mDeadline" class="text-amber-800"></strong></div>
            <div class="col-span-2"><span class="text-slate-500 block">Openings</span><strong id="mPositions" class="text-slate-800"></strong></div>
        </div>
        <div class="mt-5 flex flex-wrap gap-2.5">
            <a id="mGroupLink" href="#" target="_blank" rel="noopener" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">Join WhatsApp Group</a>
            <a id="mHelpLink" href="#" target="_blank" rel="noopener" class="px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold">Need Help</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let activeFilter = 'all';
    const filterBtns = document.querySelectorAll('.filter-btn');
    const searchInput = document.getElementById('projectSearch');
    const projectCards = document.querySelectorAll('.project-card');

    function applyProjectFilters() {
        const term = (searchInput?.value || '').toLowerCase().trim();
        projectCards.forEach(card => {
            const statusMatch = activeFilter === 'all' || card.dataset.status === activeFilter;
            const textMatch = term === '' || card.dataset.title.includes(term);
            card.classList.toggle('hidden', !(statusMatch && textMatch));
        });
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            activeFilter = btn.dataset.filter;
            filterBtns.forEach(b => {
                const isActive = b === btn;
                b.classList.toggle('bg-emerald-600', isActive);
                b.classList.toggle('text-white', isActive);
                b.classList.toggle('border-emerald-600', isActive);
                b.classList.toggle('bg-white', !isActive);
                b.classList.toggle('text-slate-600', !isActive);
            });
            applyProjectFilters();
        });
    });
    searchInput?.addEventListener('input', applyProjectFilters);

    function openProjectModal(data) {
        document.getElementById('mCategory').textContent = data.category;
        document.getElementById('mTitle').textContent = data.title;
        document.getElementById('mDesc').textContent = data.description;
        document.getElementById('mStatus').textContent = data.status;
        document.getElementById('mCommunity').textContent = data.community;
        document.getElementById('mDates').textContent = data.start + ' → ' + data.end;
        document.getElementById('mDeadline').textContent = data.deadline + ' (' + data.days_left + ' days left)';
        document.getElementById('mPositions').textContent = data.positions;
        const grp = document.getElementById('mGroupLink');
        if (data.group_link) { grp.href = data.group_link; grp.classList.remove('hidden'); }
        else { grp.classList.add('hidden'); }
        document.getElementById('mHelpLink').href = data.help_link;
        document.getElementById('projectModal').classList.remove('hidden');
    }
    function closeProjectModal() { document.getElementById('projectModal').classList.add('hidden'); }
</script>
@endpush
