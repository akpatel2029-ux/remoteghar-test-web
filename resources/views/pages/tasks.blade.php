@extends('layouts.app')

@section('title', 'Upcoming Tasks — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
@php
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
@endphp

<section class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-r from-sky-600 via-blue-600 to-indigo-600 text-white p-7 sm:p-9 shadow-lg mb-8">
            <span class="px-3 py-1 rounded-full bg-white/20 text-xs font-bold uppercase">Action Schedule</span>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold">Upcoming Tasks &amp; Milestones</h1>
            <p class="mt-2 text-sm sm:text-base text-sky-50 max-w-2xl">
                Stay ahead of upcoming deliverables, onboarding sessions, and project milestones.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($upcomingTasks as $task)
                @php
                    $prioColors = [
                        'high' => 'bg-rose-100 text-rose-800 border-rose-200',
                        'medium' => 'bg-amber-100 text-amber-800 border-amber-200',
                        'low' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                    ];
                @endphp
                <div class="p-6 rounded-2xl border border-sky-200 bg-white shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $prioColors[$task->priority] ?? $prioColors['medium'] }}">
                                {{ strtoupper($task->priority) }} PRIORITY
                            </span>
                            <span class="text-xs font-bold text-sky-700">
                                {{ $task->due_date ? $task->due_date->format('d M Y') : 'Flexible' }}
                            </span>
                        </div>
                        <h2 class="font-extrabold text-slate-900 text-lg">{{ $task->title }}</h2>
                        @if($task->project)
                            <p class="text-xs font-bold text-emerald-600 mt-1">{{ $task->project->title }}</p>
                        @endif
                        @if($task->description)
                            <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $task->description }}</p>
                        @endif
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 font-bold text-slate-700 capitalize">{{ str_replace('_', ' ', $task->status) }}</span>
                        <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help with upcoming task: ' . $task->title) }}" target="_blank" rel="noopener" class="text-emerald-600 font-bold hover:underline">Need Help →</a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 p-12 text-center bg-white rounded-3xl border border-sky-200 shadow-sm">
                    <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center mx-auto text-2xl font-extrabold">🗓️</div>
                    <h3 class="mt-4 text-lg font-extrabold text-slate-900">No Upcoming Tasks Scheduled</h3>
                    <p class="mt-1 text-sm text-slate-500">Upcoming tasks will appear here once added for active batches.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
