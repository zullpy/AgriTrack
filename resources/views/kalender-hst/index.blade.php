@php
    $isHss = $isHss ?? (request()->is('kalender-hss*') || request('tipe') === 'hss');
    $labelCode = $isHss ? 'HSS' : 'HST';
    $labelFullName = $isHss ? 'Hari Setelah Semai (HSS)' : 'Hari Setelah Tanam (HST)';
    $labelHari = $isHss ? 'Hari Setelah Semai' : 'Hari Setelah Tanam';
    $labelTanggal = $isHss ? 'Tanggal Semai' : 'Tanggal Tanam';
    $baseUrl = $isHss ? '/kalender-hss' : '/kalender-hst';
@endphp

@extends('layouts.app')

@section('title', $isHss ? 'Kalender HSS (Hari Setelah Semai)' : 'Kalender HST Tanaman')

@section('content')

{{-- ── Switcher HST / HSS ── --}}
<div class="flex items-center gap-2 mb-4 p-1.5 bg-gray-100 rounded-2xl w-fit max-w-full overflow-x-auto no-scrollbar">
    <a href="/kalender-hst"
       class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all {{ !$isHss ? 'bg-white text-emerald-800 shadow-xs' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
        Kalender HST (Hari Setelah Tanam)
    </a>
    <a href="/kalender-hss"
       class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all {{ $isHss ? 'bg-white text-emerald-800 shadow-xs' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
        Kalender HSS (Hari Setelah Semai)
    </a>
</div>

{{-- ── Hero Header ── --}}
<div class="relative mb-6 overflow-hidden rounded-2xl bg-primary-dark p-5 lg:p-7 shadow-sm border border-emerald-900">

    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/15 text-white/90 text-[11px] font-medium mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                {{ $isHss ? 'Persemaian & Bibit' : 'Manajemen Umur & Jadwal' }}
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold text-white leading-tight">
                {{ $isHss ? 'Kalender HSS (Hari Setelah Semai)' : 'Kalender HST Tanaman' }}
            </h1>
            <p class="text-sm text-green-100/80 mt-1.5">
                {{ $isHss ? 'Penghitungan Hari Setelah Semai (HSS) otomatis harian dan timeline perawatan bibit/persemaian.' : 'Penghitungan Hari Setelah Tanam (HST) otomatis harian dan timeline perawatan.' }}
            </p>
        </div>

        <button type="button"
                onclick="openModal('modal-tambah-tanaman')"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white text-primary-dark text-sm font-semibold hover:bg-green-50 active:scale-95 transition-all duration-150 shadow-lg shadow-black/20 self-start shrink-0 cursor-pointer">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            {{ $isHss ? 'Tambah Semai Baru' : 'Tambah Tanaman' }}
        </button>
    </div>

    {{-- Stats Pill Bar --}}
    <!-- <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-6 pt-5 border-t border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-white shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                </svg>
            </div>
            <div>
                <p class="text-[11px] text-green-200/80 font-medium">Tanaman Aktif</p>
                <p class="text-base font-bold text-white leading-tight">{{ $activeCrops->count() }} komoditas</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-white shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-[11px] text-green-200/80 font-medium">Jatuh Tempo</p>
                <p class="text-base font-bold text-white leading-tight">{{ $dueThisWeekCount }} kegiatan</p>
            </div>
        </div>

        <div class="flex items-center gap-3 col-span-2 sm:col-span-1">
            <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-white shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-[11px] text-green-200/80 font-medium">Selesai Dipanen</p>
                <p class="text-base font-bold text-white leading-tight">{{ $harvestedCrops->total() }} riwayat</p>
            </div>
        </div>
    </div> -->
</div>

{{-- ── Flash message ── --}}
@if (session('success'))
    <div class="mb-6 flex items-center gap-3 px-4 py-3.5 rounded-xl bg-primary-light border border-primary/20 text-primary-dark text-sm font-medium shadow-sm">
        <div class="w-7 h-7 rounded-full bg-primary/15 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <span>{{ session('success') }}</span>
    </div>
@endif

{{-- ── Navigation Tabs ── --}}
@php
    $currentTab = request('tab', 'kalender');
@endphp
<div class="flex items-center gap-2 mb-6 border-b border-gray-200/80 pb-3 overflow-x-auto">
    <button type="button"
            onclick="switchTab('kalender')"
            id="tab-btn-kalender"
            class="tab-button inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all {{ $currentTab === 'kalender' ? 'bg-white text-primary-dark shadow-sm border border-gray-200' : 'text-text-secondary hover:text-text hover:bg-gray-100/60' }}">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
        </svg>
        <span>Kalender Bulanan</span>
    </button>

    <button type="button"
            onclick="switchTab('aktif')"
            id="tab-btn-aktif"
            class="tab-button inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all {{ $currentTab === 'aktif' ? 'bg-white text-primary-dark shadow-sm border border-gray-200' : 'text-text-secondary hover:text-text hover:bg-gray-100/60' }}">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
        </svg>
        <span>{{ $isHss ? 'Semai Aktif' : 'Tanaman Aktif' }}</span>
        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-primary-light text-primary-dark">{{ $activeCrops->count() }}</span>
    </button>

    @if (!$isHss)
        <button type="button"
                onclick="switchTab('panen')"
                id="tab-btn-panen"
                class="tab-button inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all {{ $currentTab === 'panen' ? 'bg-white text-primary-dark shadow-sm border border-gray-200' : 'text-text-secondary hover:text-text hover:bg-gray-100/60' }}">
            <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Riwayat Panen</span>
            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">{{ $totalHarvestCount }} Petikan</span>
        </button>
    @endif

    <button type="button"
            onclick="switchTab('riwayat')"
            id="tab-btn-riwayat"
            class="tab-button inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all {{ $currentTab === 'riwayat' ? 'bg-white text-primary-dark shadow-sm border border-gray-200' : 'text-text-secondary hover:text-text hover:bg-gray-100/60' }}">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
        </svg>
        <span>{{ $isHss ? 'Riwayat Semai' : 'Riwayat Tanaman' }}</span>
        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-gray-100 text-text-secondary">{{ $harvestedCrops->total() }}</span>
    </button>

    <button type="button"
            onclick="switchTab('obat')"
            id="tab-btn-obat"
            class="tab-button inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all {{ $currentTab === 'obat' ? 'bg-white text-primary-dark shadow-sm border border-gray-200' : 'text-text-secondary hover:text-text hover:bg-gray-100/60' }}">
        <svg class="w-4 h-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="6" width="18" height="15" rx="3"/>
            <path d="M8 2h8v4H8z"/>
            <path d="M12 10v7m-3.5-3.5h7"/>
        </svg>
        <span>{{ $isHss ? 'Rangkuman Obat Semai' : 'Rangkuman Obat' }}</span>
        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
            {{ $overallMedicineSummary['total_jenis_obat'] }} Obat
        </span>
    </button>
</div>

{{-- ══════════════════════════════════════════════════════════════════════════ --}}
{{-- TAB 1: KALENDER BULANAN                                                   --}}
{{-- ══════════════════════════════════════════════════════════════════════════ --}}
<div id="tab-content-kalender" class="tab-pane {{ $currentTab === 'kalender' ? '' : 'hidden' }}">
    <div class="bg-surface rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
        {{-- Calendar Header Bar --}}
        <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50">
            <div class="flex items-center gap-3">
                <a href="{{ $baseUrl }}?month={{ $prevMonth->month }}&year={{ $prevMonth->year }}&tab=kalender"
                   title="Bulan Sebelumnya"
                   class="p-2 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-text-secondary hover:text-text transition-all">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                    </svg>
                </a>

                <h2 class="text-lg font-bold text-text min-w-[160px]">
                    {{ $currentMonth->translatedFormat('F Y') }}
                </h2>

                <a href="{{ $baseUrl }}?month={{ $nextMonth->month }}&year={{ $nextMonth->year }}&tab=kalender"
                   title="Bulan Berikutnya"
                   class="p-2 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-text-secondary hover:text-text transition-all">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </a>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ $baseUrl }}?month={{ now()->month }}&year={{ now()->year }}&tab=kalender"
                   class="px-3 py-1.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-text-secondary transition-all">
                    Hari Ini
                </a>
                <span class="text-xs text-text-muted hidden md:inline">• Klik tanggal untuk melihat detail</span>
            </div>
        </div>

        {{-- Weekday Header --}}
        <div class="grid grid-cols-7 border-b border-gray-100 bg-gray-50/70 text-center text-xs font-semibold text-text-muted py-2.5">
            <div>Sen</div>
            <div>Sel</div>
            <div>Rab</div>
            <div>Kam</div>
            <div>Jum</div>
            <div>Sab</div>
            <div>Min</div>
        </div>

        {{-- Calendar Grid Days --}}
        <div class="divide-y divide-gray-100">
            @foreach ($calendarWeeks as $week)
                <div class="grid grid-cols-7 divide-x divide-gray-100 min-h-[95px] md:min-h-[110px]">
                    @foreach ($week as $day)
                        @php
                            $isCurrentMonth = $day['isCurrentMonth'];
                            $isToday = $day['isToday'];
                            $isTomorrow = $day['isTomorrow'] ?? false;
                            $crops = $day['crops'];
                            $activities = $day['activities'];
                        @endphp
                        <div class="p-1.5 md:p-2.5 transition-colors flex flex-col justify-between {{ $isCurrentMonth ? 'bg-white hover:bg-gray-50/50' : 'bg-gray-50/30 text-gray-300' }} {{ $isToday ? '!bg-primary-light/15 ring-2 ring-inset ring-primary/30' : ($isTomorrow ? '!bg-emerald-50/30 ring-1 ring-inset ring-emerald-200/60' : '') }}">
                            {{-- Day number header --}}
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-xs font-semibold {{ $isToday ? 'w-6 h-6 rounded-full bg-primary text-white flex items-center justify-center' : ($isTomorrow ? 'w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center' : ($isCurrentMonth ? 'text-text' : 'text-gray-400')) }}">
                                    {{ $day['dayNumber'] }}
                                </span>
                                @if ($isToday)
                                    <span class="text-[9px] font-bold text-primary tracking-wider uppercase hidden md:inline">Hari Ini</span>
                                @elseif ($isTomorrow)
                                    <span class="text-[9px] font-bold text-emerald-700 tracking-wider uppercase hidden md:inline">Besok</span>
                                @endif
                            </div>

                            {{-- Crops and Activities Pills --}}
                            <div class="space-y-1 overflow-hidden">
                                {{-- Activities Due --}}
                                @foreach ($activities as $item)
                                    <div class="px-1.5 py-0.5 rounded text-[10px] font-medium leading-tight truncate flex items-center gap-1 {{ $item['activity']->status === 'Selesai' ? 'bg-gray-100 text-gray-500 line-through' : 'bg-amber-50 text-amber-800 border border-amber-200' }}"
                                         title="{{ $item['activity']->nama_kegiatan }} ({{ $item['crop']->nama_tanaman }})">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $item['activity']->status === 'Selesai' ? 'bg-gray-400' : 'bg-amber-500' }} shrink-0"></span>
                                        <span class="truncate flex-1">{{ $item['activity']->nama_kegiatan }}</span>
                                        @if ($item['activity']->foto_count > 0)
                                            <span class="inline-flex items-center gap-0.5 text-[9px] font-bold text-amber-700 bg-amber-100/90 px-1 py-0.2 rounded shrink-0">
                                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/>
                                                </svg>
                                                {{ $item['activity']->foto_count }}
                                            </span>
                                        @endif
                                    </div>
                                @endforeach

                                {{-- Running Crops & HST / HSS --}}
                                @foreach ($crops as $item)
                                    <div class="px-1.5 py-0.5 rounded text-[10px] font-medium leading-tight truncate bg-emerald-50 text-emerald-800 border border-emerald-100"
                                         title="{{ $item['crop']->nama_tanaman }} — {{ $labelCode }} {{ $item['hst'] }}">
                                        <span class="font-bold">{{ $item['crop']->nama_tanaman }}</span>
                                        <span class="text-emerald-600 font-mono">{{ $labelCode }} {{ $item['hst'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════════════ --}}
{{-- TAB 2: TANAMAN AKTIF (SEDANG DITANAM)                                      --}}
{{-- ══════════════════════════════════════════════════════════════════════════ --}}
<div id="tab-content-aktif" class="tab-pane {{ $currentTab === 'aktif' ? '' : 'hidden' }}">
    @if ($activeCrops->isEmpty())
        <div id="active-crops-empty" class="bg-surface rounded-2xl border border-gray-100 p-12 text-center shadow-sm">
            <div class="w-16 h-16 rounded-2xl bg-primary-light/60 flex items-center justify-center mx-auto mb-4 text-primary">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-text">Belum Ada {{ $isHss ? 'Tanaman Semai' : 'Tanaman' }} Aktif</h3>
            <p class="text-sm text-text-secondary mt-1 max-w-md mx-auto">Tambahkan tanaman {{ $isHss ? 'semai ' : '' }}baru untuk mulai menghitung umur {{ $labelCode }} harian dan menjadwalkan kegiatan perawatan{{ $isHss ? ' persemaian' : '' }}.</p>
            <button type="button"
                    onclick="openModal('modal-tambah-tanaman')"
                    class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-dark transition-all shadow-md shadow-primary/25">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah {{ $isHss ? 'Semai' : 'Tanaman' }} Pertama
            </button>
        </div>
        <div id="active-crops-grid" class="hidden grid grid-cols-1 lg:grid-cols-2 gap-6"></div>
    @else
        <div id="active-crops-grid" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach ($activeCrops as $crop)
                <div id="crop-card-{{ $crop->id }}" class="bg-surface rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow p-6 flex flex-col justify-between">
                    <div>
                        {{-- Card Header --}}
                        <div class="flex items-start justify-between gap-4 pb-4 border-b border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-emerald-50/80 border border-emerald-100/80 text-xl flex items-center justify-center shrink-0 select-none" data-crop-emoji-id="{{ $crop->id }}">
                                    {{ $crop->emoji }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-lg font-bold text-text" data-crop-name-id="{{ $crop->id }}">{{ $crop->nama_tanaman }}</h3>
                                        <span id="crop-varietas-{{ $crop->id }}" class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-gray-100 text-text-secondary {{ $crop->varietas ? '' : 'hidden' }}">
                                            {{ $crop->varietas ?? '' }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-text-secondary mt-1 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                        </svg>
                                        {{ $isHss ? 'Semai' : 'Tanam' }}: <span class="font-medium text-text">{{ \Carbon\Carbon::parse($crop->tanggal_tanam)->translatedFormat('d M Y') }}</span>
                                    </p>
                                </div>
                            </div>

                            {{-- HST / HSS Running Counter Pill --}}
                            <div class="text-right shrink-0">
                                <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span class="text-base font-extrabold font-mono leading-none">{{ $labelCode }} {{ $crop->current_hst }}</span>
                                </div>
                                <p class="text-[10px] text-text-muted mt-1 text-right">Otomatis Ter-update</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        {{-- Buka Menu HST / HSS Tanaman --}}
                        <div class="mt-4 pt-3 border-t border-gray-100">
                            <a href="{{ $crop->is_hss ? '/kalender-hss/tanaman/' . $crop->id : '/kalender-hst/tanaman/' . $crop->id }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold transition-all shadow-xs group">
                                <svg class="w-4 h-4 text-emerald-700 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z"/>
                                </svg>
                                <span>Buka Menu {{ $labelCode }} Tanaman (Log Harian)</span>
                                <svg class="w-3.5 h-3.5 text-emerald-600 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                </svg>
                            </a>
                        </div>

                        @if ($isHss)
                            {{-- Tombol Mulai Tanam (Pindah ke Lahan HST) --}}
                            <div class="mt-2.5">
                                <button type="button"
                                        onclick="openPindahTanamModal({{ $crop->id }}, '{{ addslashes($crop->nama_tanaman) }}', '{{ $crop->tanggal_tanam->toDateString() }}', '{{ addslashes($crop->populasi ?? '') }}')"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs sm:text-sm font-bold active:scale-95 transition-all shadow-sm shadow-primary/25 cursor-pointer">
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                    <span>Mulai Tanam (Pindah ke HST)</span>
                                </button>
                            </div>
                        @endif

                        {{-- Card Footer: Action Buttons --}}
                        <div class="pt-3 mt-3 border-t border-gray-100 space-y-2" id="crop-card-footer-{{ $crop->id }}">
                            @if (!$isHss)
                                <div id="crop-harvest-banner-{{ $crop->id }}" class="{{ $crop->harvest_count > 0 ? '' : 'hidden ' }}flex items-center justify-between text-[11px] font-semibold text-emerald-800 bg-emerald-50/80 border border-emerald-200/80 px-2.5 py-1 rounded-lg">
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18c-2 2-3 5-3 9 0 3.5 1 6.5 3 9m0-18c2 2 3 5 3 9 0 3.5-1 6.5-3 9M6.5 7.5c2 1 4.5 1.5 5.5 1.5m-5.5 5c2 1 4.5 1.5 5.5 1.5m11-6.5c-2 1-4.5 1.5-5.5 1.5m5.5 5c-2 1-4.5 1.5-5.5 1.5"/>
                                        </svg>
                                        <span data-harvest-count-text>Sudah {{ $crop->harvest_count }}x Panen</span>
                                    </span>
                                    <div data-harvest-revenue-box class="text-right">
                                        @if ($crop->total_pendapatan_kotor > 0)
                                            <span class="text-emerald-900 font-bold block">Kotor: {{ $crop->formatted_total_pendapatan_kotor }}</span>
                                            @if ($crop->total_biaya_panen > 0)
                                                <span class="text-[10px] font-bold block {{ $crop->total_pendapatan_bersih >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                                    Bersih: {{ $crop->formatted_total_pendapatan_bersih }}
                                                </span>
                                            @endif
                                        @elseif ($crop->total_panen)
                                            <span class="text-text-muted font-normal">Terakhir: {{ $crop->total_panen }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <div class="flex items-center gap-2">
                                @if (!$isHss)
                                    {{-- Tombol Panen ke-X (Khusus HST) --}}
                                    <button type="button"
                                            id="btn-panen-crop-{{ $crop->id }}"
                                            data-crop-name="{{ $crop->nama_tanaman }}"
                                            data-tanggal-tanam="{{ $crop->tanggal_tanam->toDateString() }}"
                                            onclick="openHarvestModal({{ $crop->id }}, this.dataset.cropName, this.dataset.tanggalTanam, Number(this.dataset.nextHarvest || {{ $crop->next_harvest_number }}))"
                                            data-next-harvest="{{ $crop->next_harvest_number }}"
                                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold active:scale-95 transition-all shadow-xs min-w-0">
                                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span class="truncate" data-panen-btn-label>Panen ke-{{ $crop->next_harvest_number }}</span>
                                    </button>
                                @endif

                                {{-- Tombol Akhiri Tanaman Ini --}}
                                <button type="button"
                                        onclick="openEndCropModal({{ $crop->id }}, '{{ addslashes($crop->nama_tanaman) }}', '{{ $crop->tanggal_tanam->toDateString() }}')"
                                        title="Akhiri {{ $isHss ? 'Semai' : 'Tanaman' }} Ini"
                                        class="{{ $isHss ? 'flex-1' : '' }} inline-flex items-center justify-center gap-1.5 py-2 px-2.5 sm:px-3 rounded-xl border border-gray-200 hover:border-amber-300 bg-white hover:bg-amber-50 text-text-secondary hover:text-amber-800 text-xs font-semibold transition-all shadow-xs shrink-0 cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                                    </svg>
                                    <span>Akhiri {{ $isHss ? 'Semai' : 'Tanaman' }}</span>
                                </button>

                                <div class="flex items-center gap-1 shrink-0">
                                    <button type="button"
                                            id="btn-edit-crop-{{ $crop->id }}"
                                            onclick="openEditCropModal({{ $crop->id }}, '{{ addslashes($crop->nama_tanaman) }}', '{{ addslashes($crop->varietas ?? '') }}', '{{ addslashes($crop->populasi ?? '') }}', '{{ $crop->tanggal_tanam->toDateString() }}', `{{ addslashes($crop->catatan ?? '') }}`, '{{ $crop->tipe ?? ($isHss ? "hss" : "hst") }}', '{{ addslashes($crop->emoji) }}')"
                                            title="Edit data tanaman"
                                            class="p-2 rounded-xl border border-gray-200 text-text-secondary hover:text-text hover:bg-gray-50 transition-all shadow-xs">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                        </svg>
                                    </button>

                                    <form method="POST" action="/kalender-hst/tanaman/{{ $crop->id }}"
                                          data-confirm-delete="{{ $crop->nama_tanaman }}"
                                          data-confirm-title="Hapus Tanaman?">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="redirect_tab" value="aktif">
                                        <button type="submit" title="Hapus tanaman" class="p-2 rounded-xl border border-gray-200 text-text-muted hover:text-red-500 hover:bg-red-50 transition-all shadow-xs">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@if (!$isHss)
{{-- ══════════════════════════════════════════════════════════════════════════ --}}
{{-- TAB 3: RIWAYAT PANEN (DIPISAH PER TANAMAN)                                --}}
{{-- ══════════════════════════════════════════════════════════════════════════ --}}
<div id="tab-content-panen" class="tab-pane {{ $currentTab === 'panen' ? '' : 'hidden' }}">
    

    @if ($cropsWithHarvests->isEmpty())
        <div class="bg-surface rounded-2xl border border-gray-100 p-12 text-center shadow-sm">
            <div class="w-16 h-16 rounded-2xl bg-amber-50 flex items-center justify-center mx-auto mb-4 text-amber-600">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-text">Belum Ada Catatan Panen</h3>
            <p class="text-sm text-text-secondary mt-1 max-w-md mx-auto">Setiap kali Anda menekan tombol "Panen ke-X" dari menu Tanaman Aktif atau Kalender HST, rincian hasil panen akan otomatis dicatat dan dikelompokkan di sini per tanaman.</p>
        </div>
    @else
        <div class="space-y-6">
            @foreach ($cropsWithHarvests as $crop)
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    {{-- Header Tanaman --}}
                    <div class="p-4 sm:p-5 bg-gray-50 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-200/90 text-2xl flex items-center justify-center shrink-0 select-none shadow-xs">
                                {{ $crop->emoji }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="text-base sm:text-lg font-bold text-gray-900">{{ $crop->nama_tanaman }}</h3>
                                    @if ($crop->varietas)
                                        <span class="px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-white border border-gray-200 text-gray-700">
                                            {{ $crop->varietas }}
                                        </span>
                                    @endif
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg text-[11px] font-bold {{ $crop->status === 'Sedang Ditanam' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                        @if ($crop->status === 'Sedang Ditanam')
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            Sedang Ditanam (HST {{ $crop->current_hst }})
                                        @else
                                            Diakhiri (HST {{ $crop->total_hst_panen }})
                                        @endif
                                    </span>
                                </div>
                                <p class="text-xs text-text-muted mt-1">
                                    Tanam: <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($crop->tanggal_tanam)->translatedFormat('d F Y') }}</span>
                                    @if ($crop->populasi) • Populasi: <span class="font-medium text-gray-800">{{ $crop->populasi }}</span> @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0 flex-wrap sm:flex-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-500 text-white text-xs font-bold shadow-xs">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18c-2 2-3 5-3 9 0 3.5 1 6.5 3 9m0-18c2 2 3 5 3 9 0 3.5-1 6.5-3 9M6.5 7.5c2 1 4.5 1.5 5.5 1.5m-5.5 5c2 1 4.5 1.5 5.5 1.5m11-6.5c-2 1-4.5 1.5-5.5 1.5m5.5 5c-2 1-4.5 1.5-5.5 1.5"/>
                                </svg>
                                {{ $crop->harvests->count() }}x Panen
                            </span>
                            @if ($crop->total_pendapatan_kotor > 0)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-extrabold shadow-xs">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Total Kotor: {{ $crop->formatted_total_pendapatan_kotor }}
                                    @if ($crop->total_biaya_panen > 0)
                                        <span class="opacity-90 font-bold text-[11px] bg-emerald-700/80 px-1.5 py-0.5 rounded ml-0.5">
                                            Bersih: {{ $crop->formatted_total_pendapatan_bersih }}
                                        </span>
                                    @endif
                                </span>
                            @endif
                            <a href="/kalender-hst/tanaman/{{ $crop->id }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-text-secondary hover:text-text text-xs font-semibold transition-all shadow-xs"
                               title="Buka Kalender HST Tanaman">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                </svg>
                                <span>Menu HST</span>
                            </a>
                        </div>
                    </div>

                    {{-- Tabel Rincian Panen Per Petikan --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-gray-50/70 border-b border-gray-200/80 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                    <th class="py-3 px-4 w-32">Panen Ke-</th>
                                    <th class="py-3 px-4 w-44">Tanggal Panen</th>
                                    <th class="py-3 px-4 w-28">Umur (HST)</th>
                                    <th class="py-3 px-4 w-36">Total Panen</th>
                                    <th class="py-3 px-4 w-36">Harga Satuan</th>
                                    <th class="py-3 px-4 w-40">Total Harga Kotor</th>
                                    <th class="py-3 px-4 w-44">Biaya (Ongkos, Benih, Obat)</th>
                                    <th class="py-3 px-4 w-36">Pendapatan Bersih</th>
                                    <th class="py-3 px-4">Keterangan / Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($crop->harvests as $hrv)
                                    <tr class="hover:bg-amber-50/20 transition-colors">
                                        <td class="py-3.5 px-4 font-bold text-gray-900 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 border border-amber-300 font-extrabold text-xs">
                                                <svg class="w-3.5 h-3.5 text-amber-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18c-2 2-3 5-3 9 0 3.5 1 6.5 3 9m0-18c2 2 3 5 3 9 0 3.5-1 6.5-3 9M6.5 7.5c2 1 4.5 1.5 5.5 1.5m-5.5 5c2 1 4.5 1.5 5.5 1.5m11-6.5c-2 1-4.5 1.5-5.5 1.5m5.5 5c-2 1-4.5 1.5-5.5 1.5"/>
                                                </svg>
                                                Panen ke-{{ $hrv->panen_ke }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 font-semibold text-gray-800 whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($hrv->tanggal_panen)->locale('id')->isoFormat('dddd, DD MMMM YYYY') }}
                                        </td>
                                        <td class="py-3.5 px-4 font-mono font-bold text-emerald-700 whitespace-nowrap">
                                            {{ $labelCode }} {{ $hrv->hst_saat_panen ?? '-' }}
                                        </td>
                                        <td class="py-3.5 px-4 font-bold text-gray-900 whitespace-nowrap">
                                            {{ $hrv->total_panen ?: '—' }}
                                        </td>
                                        <td class="py-3.5 px-4 font-semibold text-gray-800 whitespace-nowrap">
                                            @if ($hrv->harga_panen)
                                                {{ str_starts_with($hrv->harga_panen, 'Rp') ? $hrv->harga_panen : 'Rp ' . $hrv->harga_panen }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 font-extrabold text-emerald-800 whitespace-nowrap">
                                            {{ $hrv->formatted_harga_kotor }}
                                        </td>
                                        <td class="py-3.5 px-4 text-gray-700 whitespace-nowrap">
                                            @if ($hrv->numeric_total_biaya > 0)
                                                <div class="font-bold text-rose-600">{{ $hrv->formatted_total_biaya }}</div>
                                                <div class="text-[10px] text-gray-500 space-y-0.5 mt-0.5">
                                                    @if ($hrv->numeric_ongkos_panen > 0) <div>Ongkos: {{ $hrv->formatted_ongkos_panen }}</div> @endif
                                                    @if ($hrv->numeric_modal_benih > 0) <div>Benih: {{ $hrv->formatted_modal_benih }}</div> @endif
                                                    @if ($hrv->numeric_biaya_obat > 0) <div>Obat: {{ $hrv->formatted_biaya_obat }}</div> @endif
                                                </div>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @if ($hrv->numeric_pendapatan_bersih != 0 || $hrv->numeric_harga_kotor > 0)
                                                <span class="font-extrabold {{ $hrv->numeric_pendapatan_bersih >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                                    {{ $hrv->formatted_pendapatan_bersih }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-text-secondary italic">
                                            {{ $hrv->catatan ?: '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if ($crop->total_pendapatan_kotor > 0 || $crop->total_biaya_panen > 0)
                                <tfoot class="bg-emerald-50/60 border-t-2 border-emerald-200/80 font-semibold text-xs">
                                    <tr>
                                        <td colspan="5" class="py-3 px-4 text-right text-gray-700 font-bold uppercase tracking-wider text-[11px]">
                                            Total Akumulasi:
                                        </td>
                                        <td class="py-3 px-4 font-black text-emerald-900 text-sm whitespace-nowrap">
                                            {{ $crop->formatted_total_pendapatan_kotor }}
                                        </td>
                                        <td class="py-3 px-4 font-bold text-rose-600 text-xs whitespace-nowrap">
                                            {{ $crop->formatted_total_biaya_panen }}
                                        </td>
                                        <td class="py-3 px-4 font-black text-sm whitespace-nowrap {{ $crop->total_pendapatan_bersih >= 0 ? 'text-emerald-900' : 'text-rose-700' }}">
                                            {{ $crop->formatted_total_pendapatan_bersih }}
                                        </td>
                                        <td class="py-3 px-4 text-text-muted text-[11px]">
                                            Dari {{ $crop->harvests->count() }}x petikan tercatat
                                        </td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endif

{{-- ══════════════════════════════════════════════════════════════════════════ --}}
{{-- TAB 4: RIWAYAT TANAMAN (AKHIRI TANAMAN INI)                                --}}
{{-- ══════════════════════════════════════════════════════════════════════════ --}}
<div id="tab-content-riwayat" class="tab-pane {{ $currentTab === 'riwayat' ? '' : 'hidden' }}">

    @if ($harvestedCrops->isEmpty())
        <div class="bg-surface rounded-2xl border border-gray-100 p-12 text-center shadow-sm">
            <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-4 text-text-muted">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-text">Belum Ada {{ $isHss ? 'Riwayat Semai' : 'Riwayat Tanaman' }}</h3>
            <p class="text-sm text-text-secondary mt-1 max-w-md mx-auto">Tanaman {{ $isHss ? 'semai ' : '' }}aktif yang telah Anda selesaikan melalui tombol "Akhiri {{ $isHss ? 'Semai' : 'Tanaman' }} Ini" akan diarsipkan di sini. Seluruh riwayat {{ $labelCode }} akhir dan kegiatan perawatannya tetap tersimpan aman.</p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach ($harvestedCrops as $crop)
                @php
                    $doneActivities = $crop->activities->where('status', 'Selesai')->count();
                    $totalActivities = $crop->activities->count();
                @endphp
                <div id="harvested-crop-card-{{ $crop->id }}" class="bg-surface rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow p-6 flex flex-col justify-between">
                    <div>
                        {{-- Card Header --}}
                        <div class="flex items-start justify-between gap-4 pb-4 border-b border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gray-100 border border-gray-200 text-xl flex items-center justify-center shrink-0 select-none">
                                    {{ $crop->emoji }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-lg font-bold text-text">{{ $crop->nama_tanaman }}</h3>
                                        @if ($crop->varietas)
                                            <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-gray-100 text-text-secondary">
                                                {{ $crop->varietas }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="mt-2 space-y-1 text-xs text-text-secondary">
                                        <p class="flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                            </svg>
                                            {{ $isHss ? 'Semai' : 'Tanam' }}: <span class="font-medium text-text">{{ \Carbon\Carbon::parse($crop->tanggal_tanam)->translatedFormat('d M Y') }}</span>
                                        </p>
                                        @if ($crop->status === 'Sudah Pindah Tanam')
                                            <p class="flex items-center gap-1.5 text-purple-700">
                                                <svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                                </svg>
                                                Mulai Tanam (Lahan): <span class="font-medium">{{ $crop->tanggal_panen ? \Carbon\Carbon::parse($crop->tanggal_panen)->translatedFormat('d M Y') : '—' }}</span>
                                            </p>
                                        @elseif ($crop->status === 'Diakhiri')
                                            <p class="flex items-center gap-1.5 text-amber-700">
                                                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                                                </svg>
                                                Diakhiri: <span class="font-medium">{{ $crop->tanggal_panen ? \Carbon\Carbon::parse($crop->tanggal_panen)->translatedFormat('d M Y') : '—' }}</span>
                                            </p>
                                        @else
                                            <p class="flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Panen: <span class="font-medium text-emerald-800">{{ $crop->tanggal_panen ? \Carbon\Carbon::parse($crop->tanggal_panen)->translatedFormat('d M Y') : '—' }}</span>
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Final Total HST / HSS Pill --}}
                            <div class="text-right shrink-0">
                                @if ($crop->status === 'Sudah Pindah Tanam')
                                    <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-purple-50 text-purple-800 border border-purple-200">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                        </svg>
                                        <span class="text-base font-extrabold font-mono leading-none">{{ $labelCode }} {{ $crop->total_hst_panen ?? '—' }}</span>
                                    </div>
                                    <p class="text-[10px] text-purple-700 font-semibold mt-1 text-right">Sudah Pindah Tanam</p>
                                @elseif ($crop->status === 'Diakhiri')
                                    <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-amber-50 text-amber-800 border border-amber-200">
                                        <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                                        </svg>
                                        <span class="text-base font-extrabold font-mono leading-none">{{ $labelCode }} {{ $crop->total_hst_panen ?? '—' }}</span>
                                    </div>
                                    <p class="text-[10px] text-amber-700 font-semibold mt-1 text-right">{{ $isHss ? 'Semai Diakhiri' : 'Tanaman Diakhiri' }}</p>
                                @else
                                    <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-blue-50 text-blue-800 border border-blue-200">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                        </svg>
                                        <span class="text-base font-extrabold font-mono leading-none">{{ $labelCode }} {{ $crop->total_hst_panen ?? '—' }}</span>
                                    </div>
                                    <p class="text-[10px] text-text-muted mt-1 text-right">Total Umur {{ $isHss ? 'Semai' : 'Panen' }}</p>
                                @endif
                            </div>
                        </div>

                        @if ($crop->total_panen || $crop->harga_panen)
                            <div class="flex flex-wrap items-center gap-3 my-3 p-2.5 rounded-xl bg-emerald-50/70 border border-emerald-200/80 text-xs">
                                @if ($crop->total_panen)
                                    <div class="flex items-center gap-1.5 font-semibold text-emerald-900">
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0012 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 01-2.031.352 5.988 5.988 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L18.75 4.971zm-16.5.52c.99-.203 1.99-.377 3-.52m0 0l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.989 5.989 0 01-2.031.352 5.989 5.989 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L5.25 4.971z"/>
                                            </svg>
                                            Total Panen:
                                        </span>
                                        <span class="font-bold text-emerald-950">{{ $crop->total_panen }}</span>
                                    </div>
                                @endif
                                @if ($crop->harga_panen)
                                    <div class="flex items-center gap-1.5 font-semibold text-emerald-900">
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.386l3.992-2.348c.827-.486 1.171-1.503.746-2.348l-4.5-8.918A2.25 2.25 0 0013.987 6.75H9.568z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                                            </svg>
                                            Harga Hari Ini:
                                        </span>
                                        <span class="font-bold text-emerald-950">{{ str_starts_with($crop->harga_panen, 'Rp') ? $crop->harga_panen : 'Rp ' . $crop->harga_panen }}</span>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if ($crop->catatan)
                            <p class="text-xs text-text-secondary my-3 bg-gray-50/70 p-2.5 rounded-xl border border-gray-100 italic">
                                "{{ $crop->catatan }}"
                            </p>
                        @endif

                        {{-- Timeline Activities Summary --}}
                        <div class="mt-4">
                            <div class="flex items-center justify-between mb-2.5">
                                <h4 class="text-xs font-semibold text-text-muted uppercase tracking-wider">Riwayat Perawatan ({{ $doneActivities }} / {{ $totalActivities }} Selesai)</h4>
                                <span class="text-[11px] font-medium text-text-muted">Arsip {{ $labelCode }}</span>
                            </div>

                            @if ($crop->activities->isEmpty())
                                <p class="text-xs text-text-muted py-3 text-center bg-gray-50/50 rounded-xl border border-dashed border-gray-200">
                                    Tidak ada kegiatan terjadwal selama masa tanam.
                                </p>
                            @else
                                <div class="space-y-1.5 max-h-40 overflow-y-auto pr-1">
                                    @foreach ($crop->activities as $act)
                                        @php
                                            $isDone = $act->status === 'Selesai';
                                        @endphp
                                        <div class="flex items-center justify-between gap-3 p-2 rounded-xl border text-xs bg-gray-50/60 border-gray-200/80 text-text-muted">
                                            <div class="flex items-center gap-2 min-w-0 flex-1">
                                                <div class="w-4 h-4 rounded-md flex items-center justify-center shrink-0 {{ $isDone ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-500' }}">
                                                    <svg class="w-3 h-3 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                                    </svg>
                                                </div>
                                                <p class="font-medium truncate {{ $isDone ? 'line-through' : '' }}">
                                                    {{ $act->nama_kegiatan }}
                                                </p>
                                            </div>
                                            <span class="px-2 py-0.5 rounded-md font-mono text-[10px] font-semibold bg-gray-100 text-text-secondary shrink-0">
                                                {{ $labelCode }} {{ $act->target_hst }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div>
                        {{-- Buka Menu HST Tanaman (Log Harian Masih Ada) --}}
                        <div class="mt-4 pt-3 border-t border-gray-100">
                            <a href="{{ $crop->is_hss ? '/kalender-hss/tanaman/' . $crop->id : '/kalender-hst/tanaman/' . $crop->id }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all shadow-xs group">
                                <svg class="w-4 h-4 text-emerald-100 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                </svg>
                                <span>Buka Menu {{ $labelCode }} Tanaman (Log Harian)</span>
                                <svg class="w-3.5 h-3.5 text-emerald-200 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                </svg>
                            </a>
                        </div>

                        {{-- Card Footer --}}
                        <div class="flex items-center justify-between gap-3 pt-3 mt-3 border-t border-gray-100">
                            <span class="inline-flex items-center gap-1.5 text-xs text-text-muted">
                                @if ($crop->status === 'Diakhiri')
                                    <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                                    </svg>
                                    <span>Diarsipkan (Tanaman Diakhiri)</span>
                                @else
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Diarsipkan (Selesai Panen)</span>
                                @endif
                            </span>

                            <form method="POST" action="/kalender-hst/tanaman/{{ $crop->id }}"
                                  data-confirm-delete="{{ $crop->nama_tanaman }}"
                                  data-confirm-title="Hapus Riwayat Tanaman?">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="redirect_tab" value="riwayat">
                                <button type="submit" title="Hapus riwayat" class="p-2 rounded-xl border border-gray-200 text-text-muted hover:text-red-500 hover:bg-red-50 transition-all">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($harvestedCrops->hasPages())
            <div class="mt-6 p-4 rounded-2xl bg-surface border border-gray-100 shadow-sm">
                {{ $harvestedCrops->links() }}
            </div>
        @endif
    @endif
</div>

{{-- ══════════════════════════════════════════════════════════════════════════ --}}
{{-- TAB 5: RANGKUMAN PEMAKAIAN OBAT                                           --}}
{{-- ══════════════════════════════════════════════════════════════════════════ --}}
<div id="tab-content-obat" class="tab-pane {{ $currentTab === 'obat' ? '' : 'hidden' }}">
    {{-- Top 4 KPI Metrics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- 1. Total Biaya Obat --}}
        <div class="bg-surface rounded-2xl border border-gray-100 p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-text-muted font-medium">Total Estimasi Biaya</p>
                <p class="text-xl font-black text-emerald-950 mt-1">{{ $overallMedicineSummary['formatted_total_biaya'] }}</p>
                <p class="text-[10px] text-emerald-700 font-medium mt-0.5">Seluruh tanaman aktif & riwayat</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- 2. Total Tangki Semprot --}}
        <div class="bg-surface rounded-2xl border border-gray-100 p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-text-muted font-medium">Tangki Disemprot</p>
                <p class="text-xl font-black text-blue-950 mt-1">{{ $overallMedicineSummary['formatted_total_tank'] }}</p>
                <p class="text-[10px] text-blue-700 font-medium mt-0.5">Akumulasi volume semprot</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-200 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                </svg>
            </div>
        </div>

        {{-- 3. Total Aplikasi Kegiatan --}}
        <div class="bg-surface rounded-2xl border border-gray-100 p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-text-muted font-medium">Aplikasi Perawatan</p>
                <p class="text-xl font-black text-amber-950 mt-1">{{ $overallMedicineSummary['total_aplikasi'] }} Kali</p>
                <p class="text-[10px] text-amber-700 font-medium mt-0.5">Penyemprotan / pemupukan</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- 4. Total Jenis Obat --}}
        <div class="bg-surface rounded-2xl border border-gray-100 p-4 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-text-muted font-medium">Jenis Obat Terpakai</p>
                <p class="text-xl font-black text-purple-950 mt-1">{{ $overallMedicineSummary['total_jenis_obat'] }} Jenis</p>
                <p class="text-[10px] text-purple-700 font-medium mt-0.5">Formulasi terdaftar</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-purple-50 border border-purple-200 text-purple-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="6" width="18" height="15" rx="3"/>
                    <path d="M8 2h8v4H8z"/>
                    <path d="M12 10v7m-3.5-3.5h7"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Daftar Rangkuman Obat Per Tanaman --}}
    @if ($cropsWithMedicines->isEmpty())
        <div class="bg-surface rounded-2xl border border-gray-100 p-12 text-center shadow-sm">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center mb-3">
                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="6" width="18" height="15" rx="3"/>
                    <path d="M8 2h8v4H8z"/>
                    <path d="M12 10v7m-3.5-3.5h7"/>
                </svg>
            </div>
            <h3 class="text-base font-bold text-gray-900">Belum Ada Rangkuman Pemakaian Obat</h3>
            <p class="text-xs text-gray-500 max-w-md mx-auto mt-1 leading-relaxed">
                Ketika Anda mencatat kegiatan perawatan tanaman dengan memilih dosis obat dan tangki semprot, rekapitulasi otomatis akan ditampilkan di sini per tanaman.
            </p>
            <div class="mt-5">
                <button type="button" onclick="switchTab('aktif')" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary text-white text-xs font-semibold hover:bg-primary-dark transition-all shadow-xs">
                    <span>Buka Tanaman Aktif</span>
                </button>
            </div>
        </div>
    @else
        <div class="space-y-6">
            @foreach ($cropsWithMedicines as $cropItem)
                @php
                    $cSum = $overallMedicineSummary['crop_summaries'][$cropItem->id] ?? null;
                @endphp
                @if ($cSum && (!empty($cSum['items']) || ($cSum['total_aplikasi_count'] ?? 0) > 0))
                    <div class="bg-surface rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        {{-- Crop Header Card --}}
                        <div class="p-4 sm:p-5 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-white border border-gray-200/80 shadow-xs flex items-center justify-center text-2xl shrink-0">
                                    {{ $cropItem->emoji }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="text-base font-bold text-gray-900 leading-tight">
                                            {{ $cropItem->nama_tanaman }}
                                        </h3>
                                        @if ($cropItem->varietas)
                                            <span class="text-xs text-gray-500">({{ $cropItem->varietas }})</span>
                                        @endif
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ in_array($cropItem->status, ['Sedang Ditanam', 'Sedang Disemai']) ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                            {{ in_array($cropItem->status, ['Sedang Ditanam', 'Sedang Disemai']) ? 'Aktif (' . $labelCode . ' ' . $cropItem->current_hst . ')' : 'Selesai' }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ $isHss ? 'Semai' : 'Tanam' }}: {{ $cropItem->tanggal_tanam->translatedFormat('d M Y') }} • {{ $cSum['total_aplikasi_count'] }}x aplikasi tercatat
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 self-end sm:self-auto shrink-0 flex-wrap">
                                <div class="text-right">
                                    <span class="text-[10px] text-gray-500 block uppercase font-bold tracking-wider">Subtotal Biaya</span>
                                    <span class="text-sm font-black text-emerald-900 block">{{ $cSum['formatted_total_biaya'] }}</span>
                                    @if (!empty($cSum['formatted_biaya_per_populasi']) && $cSum['formatted_biaya_per_populasi'] !== '—')
                                        <span class="text-[10px] font-bold text-teal-700 block">≈ {{ $cSum['formatted_biaya_per_populasi'] }}</span>
                                    @endif
                                </div>
                                <div class="text-right border-l border-gray-200 pl-3">
                                    <span class="text-[10px] text-gray-500 block uppercase font-bold tracking-wider">Volume Tangki</span>
                                    <span class="text-sm font-black text-blue-900">{{ $cSum['formatted_total_tank'] }}</span>
                                </div>
                                <a href="{{ $cropItem->is_hss ? '/kalender-hss/tanaman/' . $cropItem->id : '/kalender-hst/tanaman/' . $cropItem->id }}?tab=obat"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-gray-200 bg-white hover:bg-emerald-50 hover:text-emerald-800 text-xs font-semibold text-gray-700 transition-all shadow-xs">
                                    <span>Buka Rangkuman Lengkap</span>
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        {{-- Table of Medicines for this Crop --}}
                        @if (!empty($cSum['items']))
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs border-collapse">
                                    <thead>
                                        <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 font-bold uppercase text-[10px] tracking-wider">
                                            <th class="py-2.5 px-4">Nama Obat</th>
                                            <th class="py-2.5 px-4">Kategori</th>
                                            <th class="py-2.5 px-4 text-center">Frekuensi & Tangki</th>
                                            <th class="py-2.5 px-4 text-center">Total Dosis</th>
                                            <th class="py-2.5 px-4 text-right">Total Biaya</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach ($cSum['items'] as $item)
                                            <tr class="hover:bg-gray-50/50 transition-colors">
                                                <td class="py-3 px-4 font-bold text-gray-900 whitespace-nowrap">
                                                    <div class="flex items-center gap-2">
                                                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                                        <span>{{ $item['nama'] }}</span>
                                                    </div>
                                                </td>
                                                <td class="py-3 px-4 text-gray-600 whitespace-nowrap">
                                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-gray-100 text-gray-700">
                                                        {{ $item['jenis'] ?? 'Obat Pertanian' }}
                                                    </span>
                                                </td>
                                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                                    <span class="font-bold text-gray-900">{{ $item['frekuensi'] }}x</span>
                                                    <span class="text-blue-700 font-semibold ml-1 text-[11px]">({{ $item['formatted_total_tank'] }})</span>
                                                </td>
                                                <td class="py-3 px-4 text-center font-mono font-bold text-emerald-800 whitespace-nowrap">
                                                    {{ $item['total_dosis_text'] }}
                                                </td>
                                                <td class="py-3 px-4 text-right font-black text-emerald-950 whitespace-nowrap">
                                                    {{ $item['formatted_total_biaya'] }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="px-4 py-3 text-xs text-gray-600 flex items-center justify-between bg-white">
                                <span>Catatan biaya obat manual ({{ $cSum['total_aplikasi_count'] }}x aplikasi)</span>
                                <span class="font-black text-emerald-900">{{ $cSum['formatted_total_biaya'] }}</span>
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    @endif
</div>

{{-- ══════════════════════════════════════════════════════════════════════════ --}}
{{-- MODALS                                                                    --}}
{{-- ══════════════════════════════════════════════════════════════════════════ --}}

{{-- 1. Modal Tambah Tanaman --}}
<div id="modal-tambah-tanaman"
     onclick="if(event.target === this) closeModal('modal-tambah-tanaman')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-lg w-full shadow-2xl border border-gray-100 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>
        <div class="flex items-center justify-between px-5 sm:px-6 py-3.5 border-b border-gray-100 shrink-0">
            <h3 class="text-base sm:text-lg font-bold text-text">{{ $isHss ? 'Tambah Tanaman Semai Baru' : 'Tambah Tanaman Baru' }}</h3>
            <button type="button" onclick="closeModal('modal-tambah-tanaman')" class="p-1.5 rounded-lg text-text-muted hover:bg-gray-100">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-tambah-tanaman" method="POST" action="/kalender-hst/tanaman" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <input type="hidden" name="tipe" value="{{ $isHss ? 'hss' : 'hst' }}">

            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">
                {{-- Icon / Emoji Tanaman Picker --}}
                <div>
                    <label class="block text-xs font-semibold text-text mb-1.5">Icon / Emoji Tanaman</label>
                    <div class="flex items-center gap-3">
                        <div id="add-crop-emoji-preview" class="w-12 h-12 rounded-2xl bg-emerald-100 border border-emerald-200 text-emerald-800 flex items-center justify-center font-bold text-2xl shadow-inner shrink-0 select-none">
                            🌱
                        </div>
                        <div class="flex-1 min-w-0">
                            <input type="text" id="add-crop-emoji" name="emoji" value="🌱"
                                   oninput="updateEmojiPreview('add-crop-emoji', 'add-crop-emoji-preview')"
                                   placeholder="e.g. 🍅, 🌶️, 🥒, 🌱"
                                   class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                            <p class="text-[11px] text-text-muted mt-1">Pilih dari tombol di bawah atau ketik emoji pilihan Anda.</p>
                        </div>
                    </div>

                    {{-- Quick Emoji Palettes --}}
                    <div class="mt-2.5 flex flex-wrap gap-1.5 p-2 bg-gray-50 rounded-xl border border-gray-200/80 max-h-24 overflow-y-auto">
                        @foreach(['🌱', '🌿', '🌾', '🌽', '🌶️', '🍅', '🥒', '🍆', '🍉', '🍈', '🥕', '🥔', '🧅', '🥬', '🫑', '🥦', '🍓', '🍇', '🥜', '🪴', '🌻', '🫘', '🌴', '☕'] as $emo)
                            <button type="button"
                                    onclick="selectEmojiForInput('{{ $emo }}', 'add-crop-emoji', 'add-crop-emoji-preview')"
                                    class="w-8 h-8 rounded-lg bg-white hover:bg-emerald-100 hover:scale-110 active:scale-95 border border-gray-200 text-lg flex items-center justify-center transition-all cursor-pointer shadow-2xs">
                                {{ $emo }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="crop-nama" class="block text-xs font-semibold text-text mb-1">Nama {{ $isHss ? 'Tanaman / Bibit' : 'Tanaman' }} <span class="text-red-500">*</span></label>
                    <input type="text" id="crop-nama" name="nama_tanaman" required
                           oninput="autoDetectEmoji(this.value, 'add-crop-emoji', 'add-crop-emoji-preview')"
                           placeholder="{{ $isHss ? 'Contoh: Cabai Rawit, Tomat Servo, Terong Ungu' : 'Contoh: Jagung Manis, Padi Ciherang, Cabai Rawit' }}"
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label for="crop-varietas" class="block text-xs font-semibold text-text mb-1">Varietas (Opsional)</label>
                        <input type="text" id="crop-varietas" name="varietas" placeholder="Contoh: Talenta F1, Inpari 32"
                               class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                    </div>
                    <div>
                        <label for="crop-populasi" class="block text-xs font-semibold text-text mb-1">{{ $isHss ? 'Jumlah Semai / Tray' : 'Populasi' }} (Opsional)</label>
                        <input type="text" id="crop-populasi" name="populasi" placeholder="{{ $isHss ? 'Contoh: 5 Tray / 500 Lubang' : 'Contoh: 2.000 Pohon' }}"
                               class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                    </div>
                    <div>
                        <label for="crop-tanggal-tanam" class="block text-xs font-semibold text-text mb-1">{{ $labelTanggal }} <span class="text-red-500">*</span></label>
                        <input type="date" id="crop-tanggal-tanam" name="tanggal_tanam" required value="{{ now()->toDateString() }}"
                               class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button" onclick="closeModal('modal-tambah-tanaman')"
                        class="flex-1 sm:flex-none min-h-[44px] sm:min-h-0 px-4 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-text-secondary hover:bg-gray-100 active:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none min-h-[44px] sm:min-h-0 px-5 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-semibold shadow-sm transition-all active:scale-[0.98]">
                    Simpan {{ $isHss ? 'Tanaman Semai' : 'Tanaman' }}
                </button>
            </div>
        </form>
    </div>
</div>

{{-- 2. Modal Edit Tanaman --}}
<div id="modal-edit-tanaman"
     onclick="if(event.target === this) closeModal('modal-edit-tanaman')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-lg w-full shadow-2xl border border-gray-100 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>
        <div class="flex items-center justify-between px-5 sm:px-6 py-3.5 border-b border-gray-100 shrink-0">
            <h3 class="text-base sm:text-lg font-bold text-text">Edit Data Tanaman</h3>
            <button type="button" onclick="closeModal('modal-edit-tanaman')" class="p-1.5 rounded-lg text-text-muted hover:bg-gray-100">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-edit-tanaman" method="POST" action="" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit-crop-tipe" name="tipe" value="">

            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">
                {{-- Icon / Emoji Tanaman Picker --}}
                <div>
                    <label class="block text-xs font-semibold text-text mb-1.5">Icon / Emoji Tanaman</label>
                    <div class="flex items-center gap-3">
                        <div id="edit-crop-emoji-preview" class="w-12 h-12 rounded-2xl bg-emerald-100 border border-emerald-200 text-emerald-800 flex items-center justify-center font-bold text-2xl shadow-inner shrink-0 select-none">
                            🌱
                        </div>
                        <div class="flex-1 min-w-0">
                            <input type="text" id="edit-crop-emoji" name="emoji"
                                   oninput="updateEmojiPreview('edit-crop-emoji', 'edit-crop-emoji-preview')"
                                   placeholder="e.g. 🍅, 🌶️, 🥒, 🌱"
                                   class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                            <p class="text-[11px] text-text-muted mt-1">Pilih dari tombol di bawah atau ketik emoji pilihan Anda.</p>
                        </div>
                    </div>

                    {{-- Quick Emoji Palettes --}}
                    <div class="mt-2.5 flex flex-wrap gap-1.5 p-2 bg-gray-50 rounded-xl border border-gray-200/80 max-h-24 overflow-y-auto">
                        @foreach(['🌱', '🌿', '🌾', '🌽', '🌶️', '🍅', '🥒', '🍆', '🍉', '🍈', '🥕', '🥔', '🧅', '🥬', '🫑', '🥦', '🍓', '🍇', '🥜', '🪴', '🌻', '🫘', '🌴', '☕'] as $emo)
                            <button type="button"
                                    onclick="selectEmojiForInput('{{ $emo }}', 'edit-crop-emoji', 'edit-crop-emoji-preview')"
                                    class="w-8 h-8 rounded-lg bg-white hover:bg-emerald-100 hover:scale-110 active:scale-95 border border-gray-200 text-lg flex items-center justify-center transition-all cursor-pointer shadow-2xs">
                                {{ $emo }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="edit-crop-nama" class="block text-xs font-semibold text-text mb-1">Nama Tanaman <span class="text-red-500">*</span></label>
                    <input type="text" id="edit-crop-nama" name="nama_tanaman" required
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label for="edit-crop-varietas" class="block text-xs font-semibold text-text mb-1">Varietas (Opsional)</label>
                        <input type="text" id="edit-crop-varietas" name="varietas"
                               class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                    </div>
                    <div>
                        <label for="edit-crop-populasi" class="block text-xs font-semibold text-text mb-1">{{ $isHss ? 'Jumlah Semai / Tray' : 'Populasi' }} (Opsional)</label>
                        <input type="text" id="edit-crop-populasi" name="populasi"
                               class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                    </div>
                    <div>
                        <label for="edit-crop-tanggal-tanam" class="block text-xs font-semibold text-text mb-1">{{ $labelTanggal }} <span class="text-red-500">*</span></label>
                        <input type="date" id="edit-crop-tanggal-tanam" name="tanggal_tanam" required
                               class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button" onclick="closeModal('modal-edit-tanaman')"
                        class="flex-1 sm:flex-none min-h-[44px] sm:min-h-0 px-4 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-text-secondary hover:bg-gray-100 active:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none min-h-[44px] sm:min-h-0 px-5 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-semibold shadow-sm transition-all active:scale-[0.98]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- 3. Modal Tambah Kegiatan HST / HSS --}}
<div id="modal-tambah-kegiatan"
     onclick="if(event.target === this) closeModal('modal-tambah-kegiatan')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-md w-full shadow-2xl border border-gray-100 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>
        <div class="flex items-center justify-between px-5 sm:px-6 py-3.5 border-b border-gray-100 shrink-0">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-text">Tambah Kegiatan Perawatan</h3>
                <p id="modal-activity-crop-title" class="text-xs text-primary font-semibold mt-0.5"></p>
            </div>
            <button type="button" onclick="closeModal('modal-tambah-kegiatan')" class="p-1.5 rounded-lg text-text-muted hover:bg-gray-100">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-tambah-kegiatan" method="POST" action="" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">
                <div>
                    <label for="act-nama" class="block text-xs font-semibold text-text mb-1">Nama Kegiatan <span class="text-red-500">*</span></label>
                    <input type="text" id="act-nama" name="nama_kegiatan" required placeholder="Contoh: Pemupukan Susulan 1, Semprot Fungisida, Penyiangan"
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                </div>

                <div>
                    <label for="act-hst" class="block text-xs font-semibold text-text mb-1">Target {{ $labelCode }} (Hari Keberapa) <span class="text-red-500">*</span></label>
                    <div class="flex items-center gap-2">
                        <input type="number" id="act-hst" name="target_hst" min="0" required placeholder="Contoh: 15"
                               class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm font-mono">
                        <span class="text-xs text-text-muted whitespace-nowrap font-medium">{{ $labelCode }}</span>
                    </div>
                    <p class="text-[11px] text-text-muted mt-1">Tentukan pada umur tanaman ke berapa kegiatan ini harus dilaksanakan.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button" onclick="closeModal('modal-tambah-kegiatan')"
                        class="flex-1 sm:flex-none min-h-[44px] sm:min-h-0 px-4 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-text-secondary hover:bg-gray-100 active:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none min-h-[44px] sm:min-h-0 px-5 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-semibold shadow-sm transition-all active:scale-[0.98]">
                    Jadwalkan Kegiatan
                </button>
            </div>
        </form>
    </div>
</div>

@if (!$isHss)
{{-- 4. Modal Konfirmasi Panen --}}
<div id="modal-panen"
     onclick="if(event.target === this) closeModal('modal-panen')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-lg w-full max-h-[90dvh] sm:max-h-[90vh] flex flex-col shadow-2xl border border-gray-100 animate-slide-up overflow-hidden">
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>
        {{-- Header --}}
        <div class="flex items-center justify-between px-5 sm:px-6 py-3.5 border-b border-gray-100 shrink-0 bg-white">
            <div class="min-w-0">
                <h3 id="modal-panen-heading" class="text-base font-bold text-text truncate">Catat Hasil Panen</h3>
                <p id="modal-panen-crop-title" class="text-xs text-primary font-semibold truncate"></p>
            </div>
            <button type="button" onclick="closeModal('modal-panen')" class="p-1.5 rounded-lg text-text-muted hover:bg-gray-100 shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Form with scrollable body & fixed footer --}}
        <form id="form-panen" method="POST" action="" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <div class="p-4 sm:p-5 overflow-y-auto overscroll-contain space-y-3 flex-1">
                {{-- Tanggal & Total Panen --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label for="panen-tanggal" class="block text-xs font-semibold text-text mb-1">Tanggal Panen <span class="text-red-500">*</span></label>
                        <input type="date" id="panen-tanggal" name="tanggal_panen" required value="{{ now()->toDateString() }}"
                               class="field-input w-full px-3 py-1.5 rounded-xl border border-gray-200 text-sm">
                    </div>
                    <div>
                        <label for="panen-total" class="block text-xs font-semibold text-text mb-1">Total Panen <span class="text-text-muted font-normal">(opsional)</span></label>
                        <input type="text" id="panen-total" name="total_panen" placeholder="Contoh: 100 kg"
                               class="field-input w-full px-3 py-1.5 rounded-xl border border-gray-200 text-sm">
                    </div>
                </div>

                {{-- Harga Satuan & Total Kotor --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label for="panen-harga" class="block text-xs font-semibold text-text mb-1">Harga Satuan <span class="text-text-muted font-normal">(opsional)</span></label>
                        <div class="flex items-center rounded-xl border border-gray-200 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                            <span class="px-2.5 py-1.5 text-xs font-bold text-gray-500 bg-gray-50 border-r border-gray-200 select-none shrink-0">
                                Rp
                            </span>
                            <input type="text"
                                   id="panen-harga"
                                   name="harga_panen"
                                   placeholder="3.000"
                                   inputmode="numeric"
                                   class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-gray-900 font-semibold bg-transparent">
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="panen-total-kotor" class="block text-xs font-semibold text-text truncate">Total Kotor</label>
                            <span class="text-[10px] text-emerald-700 font-medium bg-emerald-50 px-1.5 py-0.2 rounded">Otomatis</span>
                        </div>
                        <div class="flex items-center rounded-xl border border-emerald-300 bg-emerald-50/30 overflow-hidden focus-within:border-emerald-600 focus-within:ring-1 focus-within:ring-emerald-600 transition-all">
                            <span class="px-2.5 py-1.5 text-xs font-bold text-emerald-800 bg-emerald-100/70 border-r border-emerald-200 select-none shrink-0">
                                Rp
                            </span>
                            <input type="text"
                                   id="panen-total-kotor"
                                   name="total_harga_kotor"
                                   placeholder="0"
                                   inputmode="numeric"
                                   class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-emerald-950 font-bold bg-transparent">
                        </div>
                    </div>
                </div>

                {{-- Rincian Biaya & Modal Panen --}}
                <div class="pt-2 border-t border-gray-100 space-y-2.5">
                    <div class="flex items-center gap-1.5 text-xs font-bold text-gray-800">
                        <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Biaya & Modal Panen</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label for="panen-ongkos" class="block text-xs font-semibold text-text mb-1">
                                Ongkos Panen <span class="text-text-muted font-normal">(opsional)</span>
                            </label>
                            <div class="flex items-center rounded-xl border border-gray-200 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                                <span class="px-2.5 py-1.5 text-xs font-bold text-gray-500 bg-gray-50 border-r border-gray-200 select-none shrink-0">
                                    Rp
                                </span>
                                <input type="text"
                                       id="panen-ongkos"
                                       name="ongkos_panen"
                                       placeholder="0"
                                       inputmode="numeric"
                                       class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-gray-900 font-semibold bg-transparent">
                            </div>
                        </div>
                        <div>
                            <label for="panen-modal-benih" class="block text-xs font-semibold text-text mb-1">
                                Modal Benih <span class="text-text-muted font-normal">(opsional)</span>
                            </label>
                            <div class="flex items-center rounded-xl border border-gray-200 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                                <span class="px-2.5 py-1.5 text-xs font-bold text-gray-500 bg-gray-50 border-r border-gray-200 select-none shrink-0">
                                    Rp
                                </span>
                                <input type="text"
                                       id="panen-modal-benih"
                                       name="modal_benih"
                                       placeholder="0"
                                       inputmode="numeric"
                                       class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-gray-900 font-semibold bg-transparent">
                            </div>
                            <p id="panen-benih-hint" class="text-[10px] text-text-muted mt-0.5 truncate">Biaya benih / bibit awal.</p>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="panen-biaya-obat" class="block text-xs font-semibold text-text">
                                Biaya Obat s/d Panen
                            </label>
                            <span id="panen-obat-auto-badge" class="text-[10px] text-emerald-800 font-medium bg-emerald-50 px-1.5 py-0.2 rounded flex items-center gap-1">
                                <svg class="w-2.5 h-2.5 text-emerald-600 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <span>Dari kegiatan</span>
                            </span>
                        </div>
                        <div class="flex items-center rounded-xl border border-gray-200 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                            <span class="px-2.5 py-1.5 text-xs font-bold text-gray-500 bg-gray-50 border-r border-gray-200 select-none shrink-0">
                                Rp
                            </span>
                            <input type="text"
                                   id="panen-biaya-obat"
                                   name="biaya_obat"
                                   placeholder="0"
                                   inputmode="numeric"
                                   class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-gray-900 font-semibold bg-transparent">
                        </div>
                        <div id="panen-obat-status-wrap" class="mt-1 flex items-center justify-between text-[10.5px] text-text-muted">
                            <span id="panen-obat-status-text" class="truncate pr-1">Memuat kalkulasi obat dari kegiatan...</span>
                            <button type="button" id="btn-recalc-biaya-obat" class="text-[10.5px] text-primary font-bold hover:underline cursor-pointer shrink-0">
                                Hitung Ulang
                            </button>
                        </div>
                    </div>

                    {{-- Live Summary Strip (Horizontal 3-column) --}}
                    <div class="p-2 rounded-xl bg-slate-50 border border-slate-200/90 grid grid-cols-3 gap-1 text-center">
                        <div class="min-w-0">
                            <span class="text-[10px] text-gray-500 font-medium block">Total Kotor</span>
                            <span id="summary-panen-kotor" class="text-xs font-bold text-gray-900 truncate block">Rp 0</span>
                        </div>
                        <div class="min-w-0 border-x border-gray-200 px-1">
                            <span class="text-[10px] text-gray-500 font-medium block">Total Biaya</span>
                            <span id="summary-panen-biaya" class="text-xs font-bold text-rose-600 truncate block">Rp 0</span>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] text-gray-500 font-medium block">Est. Bersih</span>
                            <span id="summary-panen-bersih" class="text-xs font-black text-emerald-700 truncate block">Rp 0</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="panen-catatan" class="block text-xs font-semibold text-text mb-1">Catatan Panen <span class="text-text-muted font-normal">(opsional)</span></label>
                    <textarea id="panen-catatan" name="catatan" rows="1" placeholder="Misal: Kualitas buah grade A, dijual langsung ke pedagang..."
                              class="field-input w-full px-3 py-1.5 rounded-xl border border-gray-200 text-xs sm:text-sm resize-none"></textarea>
                </div>
            </div>

            {{-- Sticky Footer --}}
            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button" onclick="closeModal('modal-panen')"
                        class="flex-1 sm:flex-none min-h-[44px] sm:min-h-0 px-4 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-text-secondary hover:bg-gray-100 active:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit" id="modal-panen-submit-btn"
                        class="flex-1 sm:flex-none min-h-[44px] sm:min-h-0 px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition-all active:scale-[0.98]">
                    Simpan Data Panen
                </button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- 5. Modal Akhiri Tanaman Ini --}}
<div id="modal-end-crop"
     onclick="if(event.target === this) closeModal('modal-end-crop')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-md w-full shadow-2xl border border-gray-100 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>
        <div class="flex items-center justify-between px-5 sm:px-6 py-3.5 border-b border-gray-100 shrink-0">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-text">Akhiri Tanaman Ini</h3>
                <p id="modal-end-crop-title" class="text-xs text-amber-700 font-semibold mt-0.5"></p>
            </div>
            <button type="button" onclick="closeModal('modal-end-crop')" class="p-1.5 rounded-lg text-text-muted hover:bg-gray-100">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-end-crop" method="POST" action="" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">
                <div>
                    <label for="end-crop-tanggal" class="block text-xs font-semibold text-text mb-1">Tanggal Diakhiri <span class="text-red-500">*</span></label>
                    <input type="date" id="end-crop-tanggal" name="tanggal_akhir" required value="{{ now()->toDateString() }}"
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                    <p class="text-[11px] text-text-muted mt-1">{{ $labelCode }} akan dikunci pada tanggal ini dan tanaman dipindahkan ke {{ $isHss ? 'Riwayat Semai' : 'Riwayat Tanam' }}.</p>
                </div>

                <div>
                    <label for="end-crop-alasan" class="block text-xs font-semibold text-text mb-1">Alasan Diakhiri <span class="text-text-muted font-normal">(opsional)</span></label>
                    <select id="end-crop-alasan" name="alasan" class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                        <option value="">-- Pilih Alasan (Opsional) --</option>
                        <option value="Gagal Panen (Hama / Penyakit)">Gagal Panen (Hama / Penyakit)</option>
                        <option value="Gagal Panen (Cuaca / Bencana)">Gagal Panen (Cuaca / Bencana)</option>
                        <option value="Dibongkar / Ganti Tanaman">Dibongkar / Ganti Tanaman</option>
                        <option value="Masa Produktif Selesai">Masa Produktif Selesai</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div>
                    <label for="end-crop-catatan" class="block text-xs font-semibold text-text mb-1">Keterangan Tambahan <span class="text-text-muted font-normal">(opsional)</span></label>
                    <textarea id="end-crop-catatan" name="catatan" rows="2" placeholder="Tuliskan catatan kondisi akhir tanaman..."
                              class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm resize-none"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button" onclick="closeModal('modal-end-crop')"
                        class="flex-1 sm:flex-none min-h-[44px] sm:min-h-0 px-4 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-text-secondary hover:bg-gray-100 active:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none min-h-[44px] sm:min-h-0 px-5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold shadow-sm transition-all active:scale-[0.98]">
                    Ya, Akhiri Tanaman
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Mulai Tanam (Pindah ke HST) --}}
<div id="modal-pindah-tanam"
     onclick="if(event.target === this) closeModal('modal-pindah-tanam')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-md w-full shadow-2xl border border-gray-100 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>
        <div class="flex items-center justify-between px-5 sm:px-6 py-3.5 border-b border-gray-100 shrink-0">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-text">Mulai Tanam ke Lahan (HST)</h3>
                <p id="modal-pindah-crop-title" class="text-xs text-primary font-semibold mt-0.5"></p>
            </div>
            <button type="button" onclick="closeModal('modal-pindah-tanam')" class="p-1.5 rounded-lg text-text-muted hover:bg-gray-100 cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-pindah-tanam" method="POST" action="" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">
                <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200 text-xs text-emerald-800 leading-relaxed">
                    Bibit semai ini akan diarsipkan ke <strong>Riwayat Semai</strong> dan secara otomatis dibuatkan tanaman baru di <strong>Kalender HST</strong> mulai dari <strong>0 HST</strong> pada tanggal tanam berikut.
                </div>

                <div>
                    <label for="pindah-tanggal" class="block text-xs font-semibold text-text mb-1">
                        Tanggal Mulai Tanam di Lahan (0 HST) <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="pindah-tanggal" name="tanggal_tanam" required value="{{ now()->toDateString() }}"
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                </div>

                <div>
                    <label for="pindah-populasi" class="block text-xs font-semibold text-text mb-1">
                        Populasi di Lahan <span class="text-text-muted font-normal">(opsional)</span>
                    </label>
                    <input type="text" id="pindah-populasi" name="populasi" placeholder="Contoh: 2.000 Pohon / 1 Ha"
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm">
                </div>

                <div>
                    <label for="pindah-catatan" class="block text-xs font-semibold text-text mb-1">
                        Catatan Pindah Tanam <span class="text-text-muted font-normal">(opsional)</span>
                    </label>
                    <textarea id="pindah-catatan" name="catatan" rows="2" placeholder="Kondisi bibit saat pindah tanam, bedengan lahan, dll..."
                              class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm resize-none"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button" onclick="closeModal('modal-pindah-tanam')"
                        class="flex-1 sm:flex-none min-h-[44px] sm:min-h-0 px-4 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-text-secondary hover:bg-gray-100 active:bg-gray-200 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none min-h-[44px] sm:min-h-0 px-5 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-semibold shadow-sm transition-all inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                    Mulai Tanam Sekarang (0 HST)
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Tab switching
    function switchTab(tabKey) {
        document.querySelectorAll('.tab-pane').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.className = btn.className
                .replace(/bg-white text-primary-dark shadow-sm border border-gray-200/, 'text-text-secondary hover:text-text hover:bg-gray-100/60');
        });

        const targetPane = document.getElementById('tab-content-' + tabKey);
        const targetBtn = document.getElementById('tab-btn-' + tabKey);

        if (targetPane) targetPane.classList.remove('hidden');
        if (targetBtn) {
            targetBtn.className = targetBtn.className
                .replace('text-text-secondary hover:text-text hover:bg-gray-100/60', 'bg-white text-primary-dark shadow-sm border border-gray-200');
        }

        // Update URL query state without full reload
        const url = new URL(window.location);
        url.searchParams.set('tab', tabKey);
        window.history.replaceState({}, '', url);
    }

    // Modal helpers
    function openModal(id) {
        const m = document.getElementById(id);
        if (m) {
            m.classList.remove('hidden');
            m.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            const scrollBody = m.querySelector('.overflow-y-auto');
            if (scrollBody) scrollBody.scrollTop = 0;
        }
    }

    function closeModal(id) {
        const m = document.getElementById(id);
        if (m) {
            m.classList.add('hidden');
            m.classList.remove('flex');
            const openModals = document.querySelectorAll('[id^="modal-"]:not(.hidden)');
            if (openModals.length === 0) {
                document.body.classList.remove('overflow-hidden');
            }
        }
    }

    // Emoji helpers
    function updateEmojiPreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        if (input && preview) {
            preview.innerText = input.value.trim() || '🌱';
        }
    }

    function selectEmojiForInput(emoji, inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        if (input) input.value = emoji;
        if (preview) preview.innerText = emoji;
    }

    const COMMON_EMOJIS = {
        'cabai': '🌶️', 'cabe': '🌶️', 'tomat': '🍅', 'jagung': '🌽', 'timun': '🥒', 'mentimun': '🥒',
        'terong': '🍆', 'semangka': '🍉', 'melon': '🍈', 'padi': '🌾', 'bawang': '🧅', 'kentang': '🥔',
        'wortel': '🥕', 'sawi': '🥬', 'bayam': '🥬', 'kangkung': '🥬', 'kedelai': '🫘', 'kacang': '🥜',
        'stroberi': '🍓', 'kopi': '☕'
    };

    function autoDetectEmoji(text, inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        if (!input || !preview) return;
        const lower = (text || '').toLowerCase();
        for (const [key, val] of Object.entries(COMMON_EMOJIS)) {
            if (lower.includes(key)) {
                input.value = val;
                preview.innerText = val;
                return;
            }
        }
    }

    // Edit Crop Modal
    function openEditCropModal(id, nama, varietas, populasi, tanggalTanam, catatan, tipe, emoji) {
        const form = document.getElementById('form-edit-tanaman');
        form.action = '/kalender-hst/tanaman/' + id;
        document.getElementById('edit-crop-nama').value = nama;
        document.getElementById('edit-crop-varietas').value = varietas || '';
        document.getElementById('edit-crop-populasi').value = populasi || '';
        document.getElementById('edit-crop-tanggal-tanam').value = tanggalTanam;
        const editCat = document.getElementById('edit-crop-catatan');
        if (editCat) editCat.value = catatan || '';
        const tipeInput = document.getElementById('edit-crop-tipe');
        if (tipeInput) tipeInput.value = tipe || '{{ $isHss ? "hss" : "hst" }}';

        const emojiVal = emoji || '🌱';
        const emojiInput = document.getElementById('edit-crop-emoji');
        if (emojiInput) emojiInput.value = emojiVal;
        const previewEl = document.getElementById('edit-crop-emoji-preview');
        if (previewEl) previewEl.innerText = emojiVal;

        openModal('modal-edit-tanaman');
    }

    // Add Activity Modal Photo Management
    let actSelectedFiles = [];

    function handleActPhotoChange(event) {
        const files = Array.from(event.target.files);
        if (actSelectedFiles.length + files.length > 5) {
            const msg = `Maksimal 5 foto per kegiatan. Anda telah memilih ${actSelectedFiles.length} foto.`;
            if (window.AgriSwal) {
                window.AgriSwal.toastError(msg);
            } else if (window.Swal) {
                Swal.fire({ icon: 'warning', title: 'Perhatian', text: msg });
            }
            return;
        }
        for (const f of files) {
            if (actSelectedFiles.length < 5) {
                actSelectedFiles.push(f);
            }
        }
        syncActFileInput();
        renderActPhotoPreviews();
    }

    function removeActPhoto(index) {
        actSelectedFiles.splice(index, 1);
        syncActFileInput();
        renderActPhotoPreviews();
    }

    function syncActFileInput() {
        const dt = new DataTransfer();
        actSelectedFiles.forEach(f => dt.items.add(f));
        const input = document.getElementById('act-foto-kegiatan');
        if (input) input.files = dt.files;
    }

    function renderActPhotoPreviews() {
        const grid = document.getElementById('act-photo-preview-grid');
        const counter = document.getElementById('act-photo-counter');
        if (counter) counter.textContent = `${actSelectedFiles.length}/5 Foto`;
        if (!grid) return;
        grid.innerHTML = '';
        if (actSelectedFiles.length === 0) {
            grid.classList.add('hidden');
            return;
        }
        grid.classList.remove('hidden');
        actSelectedFiles.forEach((file, idx) => {
            const url = URL.createObjectURL(file);
            const item = document.createElement('div');
            item.className = 'relative group aspect-square rounded-xl overflow-hidden border border-gray-200 bg-gray-100 shadow-2xs';
            item.innerHTML = `
                <img src="${url}" class="w-full h-full object-cover">
                <button type="button" onclick="removeActPhoto(${idx})" class="absolute top-1 right-1 w-5 h-5 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center text-xs shadow transition-transform hover:scale-110" title="Batal foto ini">
                    &times;
                </button>
            `;
            grid.appendChild(item);
        });
    }

    function openModalActivity(cropId, cropName) {
        const form = document.getElementById('form-tambah-kegiatan');
        form.action = '{{ $isHss ? '/kalender-hss' : '/kalender-hst' }}/tanaman/' + cropId + '/kegiatan';
        document.getElementById('modal-activity-crop-title').innerText = 'Untuk: ' + cropName;
        document.getElementById('act-nama').value = '';
        document.getElementById('act-hst').value = '';
        const actCat = document.getElementById('act-catatan');
        if (actCat) actCat.value = '';

        // Reset foto
        actSelectedFiles = [];
        syncActFileInput();
        renderActPhotoPreviews();

        openModal('modal-tambah-kegiatan');
    }

    @if (!$isHss)
    let currentHarvestCropId = null;
    let isFetchingObatIndex = false;

    async function fetchBiayaObatIndex(cropId, harvestDate) {
        if (!cropId || isFetchingObatIndex) return;
        const statusText = document.getElementById('panen-obat-status-text');
        const obatInput = document.getElementById('panen-biaya-obat');
        const benihInput = document.getElementById('panen-modal-benih');
        const benihHint = document.getElementById('panen-benih-hint');

        if (statusText) statusText.innerText = 'Menghitung total biaya obat dari kegiatan...';
        isFetchingObatIndex = true;

        try {
            const url = `/kalender-hst/tanaman/${cropId}/biaya-obat?tanggal_panen=${encodeURIComponent(harvestDate || '')}`;
            const res = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await res.json();
            if (data && data.success) {
                if (obatInput) {
                    obatInput.value = data.formatted_biaya_obat || (data.total_biaya_obat ? data.total_biaya_obat.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '0');
                }
                if (statusText) {
                    statusText.innerText = `Otomatis dihitung s/d ${data.label_code || 'HST'} ${data.hst_saat_panen ?? 0} (${data.formatted_biaya_obat || 'Rp 0'}).`;
                }
                if (benihInput && !benihInput.value && data.modal_benih_saran) {
                    benihInput.value = data.modal_benih_saran.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    if (benihHint) benihHint.innerText = 'Diisi otomatis dari modal benih sebelumnya / awal.';
                }
                calcLiveHarvestSummaryIndex();
            } else if (statusText) {
                statusText.innerText = 'Gagal memuat otomatis biaya obat.';
            }
        } catch (err) {
            console.warn('Error fetching biaya obat:', err);
            if (statusText) statusText.innerText = 'Offline/Gagal terhubung, Anda dapat mengisi manual.';
        } finally {
            isFetchingObatIndex = false;
        }
    }

    function calcLiveHarvestSummaryIndex() {
        const kotorEl = document.getElementById('panen-total-kotor');
        const ongkosEl = document.getElementById('panen-ongkos');
        const benihEl = document.getElementById('panen-modal-benih');
        const obatEl = document.getElementById('panen-biaya-obat');

        const parseDigits = (el) => {
            if (!el || !el.value) return 0;
            const digits = el.value.replace(/[^0-9]/g, '');
            return digits ? parseInt(digits, 10) : 0;
        };

        const kotor = parseDigits(kotorEl);
        const ongkos = parseDigits(ongkosEl);
        const benih = parseDigits(benihEl);
        const obat = parseDigits(obatEl);
        const totalBiaya = ongkos + benih + obat;
        const bersih = kotor - totalBiaya;

        const formatRp = (num) => {
            const isNeg = num < 0;
            const absFormatted = Math.abs(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            return (isNeg ? '-Rp ' : 'Rp ') + absFormatted;
        };

        const sumKotor = document.getElementById('summary-panen-kotor');
        const sumBiaya = document.getElementById('summary-panen-biaya');
        const sumBersih = document.getElementById('summary-panen-bersih');

        if (sumKotor) sumKotor.innerText = formatRp(kotor);
        if (sumBiaya) sumBiaya.innerText = formatRp(totalBiaya);
        if (sumBersih) {
            sumBersih.innerText = formatRp(bersih);
            if (bersih < 0) {
                sumBersih.className = 'font-black text-rose-600 text-sm';
            } else if (bersih > 0) {
                sumBersih.className = 'font-black text-emerald-700 text-sm';
            } else {
                sumBersih.className = 'font-black text-gray-800 text-sm';
            }
        }
    }

    // Harvest Modal
    function openHarvestModal(cropId, cropName, tanggalTanam, nextNumber) {
        currentHarvestCropId = cropId;
        const form = document.getElementById('form-panen');
        form.action = '/kalender-hst/tanaman/' + cropId + '/panen';
        const num = nextNumber || 1;
        const titleHeading = document.getElementById('modal-panen-heading');
        if (titleHeading) titleHeading.innerText = 'Catat Panen ke-' + num;
        document.getElementById('modal-panen-crop-title').innerText = 'Tanaman: ' + cropName;
        const tglInput = document.getElementById('panen-tanggal');
        if (tglInput) {
            tglInput.min = tanggalTanam;
            tglInput.value = '{{ now()->toDateString() }}';
        }
        const totalEl = document.getElementById('panen-total');
        if (totalEl) totalEl.value = '';
        const hargaEl = document.getElementById('panen-harga');
        if (hargaEl) hargaEl.value = '';
        const kotorEl = document.getElementById('panen-total-kotor');
        if (kotorEl) kotorEl.value = '';
        const ongkosEl = document.getElementById('panen-ongkos');
        if (ongkosEl) ongkosEl.value = '';
        const benihEl = document.getElementById('panen-modal-benih');
        if (benihEl) benihEl.value = '';
        const obatEl = document.getElementById('panen-biaya-obat');
        if (obatEl) obatEl.value = '';
        document.getElementById('panen-catatan').value = '';
        const submitBtn = document.getElementById('modal-panen-submit-btn');
        if (submitBtn) submitBtn.innerText = 'Simpan Panen ke-' + num;

        openModal('modal-panen');
        calcLiveHarvestSummaryIndex();
        fetchBiayaObatIndex(cropId, tglInput ? tglInput.value : '');
    }
    @endif

    // End Crop Modal
    function openEndCropModal(cropId, cropName, tanggalTanam) {
        const form = document.getElementById('form-end-crop');
        form.action = '/kalender-hst/tanaman/' + cropId + '/akhiri';
        document.getElementById('modal-end-crop-title').innerText = 'Tanaman: ' + cropName;
        document.getElementById('end-crop-tanggal').min = tanggalTanam;
        const alasanEl = document.getElementById('end-crop-alasan');
        if (alasanEl) alasanEl.value = '';
        const catatanEl = document.getElementById('end-crop-catatan');
        if (catatanEl) catatanEl.value = '';
        openModal('modal-end-crop');
    }

    // Pindah Tanam / Mulai Tanam ke HST Modal
    function openPindahTanamModal(cropId, cropName, plantDate, populasi = '') {
        const form = document.getElementById('form-pindah-tanam');
        if (form) form.action = '/kalender-hss/tanaman/' + cropId + '/pindah-tanam';
        const titleEl = document.getElementById('modal-pindah-crop-title');
        if (titleEl) titleEl.innerText = 'Bibit: ' + cropName;
        const tglEl = document.getElementById('pindah-tanggal');
        if (tglEl) {
            tglEl.min = plantDate;
            tglEl.value = '{{ now()->toDateString() }}';
        }
        const popEl = document.getElementById('pindah-populasi');
        if (popEl) popEl.value = populasi || '';
        const catEl = document.getElementById('pindah-catatan');
        if (catEl) catEl.value = '';
        openModal('modal-pindah-tanam');
    }

    // Close modal on Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('[id^="modal-"]').forEach(m => m.classList.add('hidden'));
        }
    });

    function bindPriceAutoDot(inputEl) {
        if (!inputEl) return;
        const formatNumberDot = (val) => {
            if (!val) return '';
            const digits = val.toString().replace(/[^0-9]/g, '');
            if (!digits) return '';
            return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        };

        if (inputEl.value) {
            inputEl.value = formatNumberDot(inputEl.value);
        }

        inputEl.addEventListener('input', () => {
            const cursorPosition = inputEl.selectionStart;
            const prevVal = inputEl.value;
            const digitsBeforeCursor = prevVal.slice(0, cursorPosition).replace(/\D/g, '').length;

            const formatted = formatNumberDot(prevVal);
            inputEl.value = formatted;

            let newCursorPos = 0;
            let digitCount = 0;
            for (let i = 0; i < formatted.length; i++) {
                if (/\d/.test(formatted[i])) digitCount++;
                if (digitCount === digitsBeforeCursor) {
                    newCursorPos = i + 1;
                    break;
                }
            }
            if (digitCount < digitsBeforeCursor) newCursorPos = formatted.length;
            inputEl.setSelectionRange(newCursorPos, newCursorPos);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const totalEl = document.getElementById('panen-total');
        const hargaEl = document.getElementById('panen-harga');
        const kotorEl = document.getElementById('panen-total-kotor');
        const ongkosEl = document.getElementById('panen-ongkos');
        const benihEl = document.getElementById('panen-modal-benih');
        const obatEl = document.getElementById('panen-biaya-obat');
        const tglEl = document.getElementById('panen-tanggal');
        const recalcBtn = document.getElementById('btn-recalc-biaya-obat');

        bindPriceAutoDot(hargaEl);
        bindPriceAutoDot(kotorEl);
        bindPriceAutoDot(ongkosEl);
        bindPriceAutoDot(benihEl);
        bindPriceAutoDot(obatEl);

        const autoCalcGross = () => {
            if (!totalEl || !hargaEl || !kotorEl) return;
            const totalVal = totalEl.value.trim().replace(',', '.');
            const match = totalVal.match(/[0-9]+(?:\.[0-9]+)?/);
            const qty = match ? parseFloat(match[0]) : 0;

            const priceDigits = hargaEl.value.replace(/[^0-9]/g, '');
            const unitPrice = priceDigits ? parseFloat(priceDigits) : 0;

            if (qty > 0 && unitPrice > 0) {
                const gross = Math.round(qty * unitPrice);
                kotorEl.value = gross.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }
            if (typeof calcLiveHarvestSummaryIndex === 'function') {
                calcLiveHarvestSummaryIndex();
            }
        };

        if (totalEl && hargaEl) {
            totalEl.addEventListener('input', autoCalcGross);
            hargaEl.addEventListener('input', autoCalcGross);
        }

        [kotorEl, ongkosEl, benihEl, obatEl].forEach(inp => {
            if (inp) {
                inp.addEventListener('input', () => {
                    if (typeof calcLiveHarvestSummaryIndex === 'function') {
                        calcLiveHarvestSummaryIndex();
                    }
                });
            }
        });

        if (tglEl) {
            tglEl.addEventListener('change', () => {
                if (typeof fetchBiayaObatIndex === 'function' && currentHarvestCropId) {
                    fetchBiayaObatIndex(currentHarvestCropId, tglEl.value);
                }
            });
        }

        if (recalcBtn) {
            recalcBtn.addEventListener('click', () => {
                if (typeof fetchBiayaObatIndex === 'function' && currentHarvestCropId) {
                    const dt = tglEl ? tglEl.value : '';
                    fetchBiayaObatIndex(currentHarvestCropId, dt);
                }
            });
        }

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('open_fonnte') === '1') {
            openFonnteModal();
        }
    });

    // ── Fonnte WhatsApp Functions ──
    function openFonnteModal() {
        openModal('modal-fonnte-settings');
        loadFonnteSettings();
    }

    function loadFonnteSettings() {
        fetch('/pengaturan/fonnte')
            .then(res => res.json())
            .then(data => {
                if (data.success && data.settings) {
                    const tokenInput = document.getElementById('fonnte-token');
                    const phoneInput = document.getElementById('fonnte-target-phone');
                    const enabledInput = document.getElementById('fonnte-enabled');
                    const webhookInput = document.getElementById('fonnte-webhook-url');

                    if (tokenInput) tokenInput.value = data.settings.token || '';
                    if (phoneInput) phoneInput.value = data.settings.target_phone || '';
                    if (enabledInput) enabledInput.checked = !!data.settings.enabled;
                    if (webhookInput && data.settings.webhook_url) webhookInput.value = data.settings.webhook_url;
                }
            })
            .catch(err => {
                console.error('Gagal memuat pengaturan Fonnte:', err);
            });
    }

    function saveFonnteSettings(e) {
        e.preventDefault();
        const token = document.getElementById('fonnte-token')?.value.trim() || '';
        const target_phone = document.getElementById('fonnte-target-phone')?.value.trim() || '';
        const enabled = document.getElementById('fonnte-enabled')?.checked ? 1 : 0;
        const btn = document.getElementById('btn-save-fonnte');

        if (btn) {
            btn.disabled = true;
            btn.innerText = 'Menyimpan...';
        }

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        fetch('/pengaturan/fonnte', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ token, target_phone, enabled })
        })
        .then(res => res.json())
        .then(data => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = `<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Simpan Pengaturan`;
            }
            if (data.success) {
                if (window.AgriSwal) {
                    window.AgriSwal.toastSuccess(data.message || 'Pengaturan berhasil disimpan');
                } else if (window.Swal) {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: data.message });
                }
            } else {
                if (window.AgriSwal) {
                    window.AgriSwal.toastError(data.message || 'Gagal menyimpan pengaturan');
                }
            }
        })
        .catch(err => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = `<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Simpan Pengaturan`;
            }
            if (window.AgriSwal) {
                window.AgriSwal.toastError('Terjadi kesalahan saat menyimpan pengaturan.');
            }
        });
    }

    function copyWebhookUrl() {
        const input = document.getElementById('fonnte-webhook-url');
        if (!input) return;
        input.select();
        navigator.clipboard.writeText(input.value).then(() => {
            if (window.AgriSwal) {
                window.AgriSwal.toastSuccess('Webhook URL berhasil disalin!');
            }
        });
    }

    function testFonnteSend() {
        const phone = document.getElementById('fonnte-target-phone')?.value.trim() || '';
        const btn = document.getElementById('btn-fonnte-test');
        if (btn) {
            btn.disabled = true;
            btn.innerText = 'Mengirim...';
        }

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        fetch('/pengaturan/fonnte/test', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ target_phone: phone })
        })
        .then(res => res.json())
        .then(data => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = `<svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg> Kirim Pesan Tes`;
            }
            if (data.success) {
                if (window.AgriSwal) {
                    window.AgriSwal.toastSuccess(data.message || 'Pesan tes berhasil dikirim!');
                }
            } else {
                if (window.AgriSwal) {
                    window.AgriSwal.toastError(data.message || 'Gagal mengirim pesan tes');
                }
            }
        })
        .catch(() => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = `<svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg> Kirim Pesan Tes`;
            }
            if (window.AgriSwal) {
                window.AgriSwal.toastError('Terjadi kesalahan pada server saat mengirim pesan tes.');
            }
        });
    }

    function triggerFonnteReminder(type) {
        const phone = document.getElementById('fonnte-target-phone')?.value.trim() || '';
        const btnId = type === 'afternoon' ? 'btn-fonnte-afternoon' : 'btn-fonnte-morning';
        const btn = document.getElementById(btnId);
        const origText = btn ? btn.innerHTML : '';
        if (btn) {
            btn.disabled = true;
            btn.innerText = 'Memproses...';
        }

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        fetch('/pengaturan/fonnte/trigger', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ type: type, target_phone: phone })
        })
        .then(res => res.json())
        .then(data => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = origText;
            }
            if (data.success) {
                if (window.AgriSwal) {
                    window.AgriSwal.toastSuccess(data.message || 'Pengingat berhasil dikirim!');
                }
            } else {
                const warnMsg = data.message || 'Pemberitahuan: ' + (data.result?.message || 'Tidak ada kegiatan atau pesan gagal');
                if (window.AgriSwal) {
                    window.AgriSwal.toastInfo(warnMsg);
                }
            }
        })
        .catch(() => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = origText;
            }
            if (window.AgriSwal) {
                window.AgriSwal.toastError('Terjadi kesalahan pada server.');
            }
        });
    }

    // ── AJAX CRUD Tanaman (Zero Full Page Refresh, Inline Errors, Offline/Dexie) ──
    document.addEventListener('DOMContentLoaded', () => {
        const currentPageTipe = '{{ $isHss ? "hss" : "hst" }}';
        const refreshPendingBadge = async () => {
            if (window.updateConnectionBadges) {
                const p = window.getCombinedPendingCount
                    ? await window.getCombinedPendingCount()
                    : (window.AgriOfflineStore ? await window.AgriOfflineStore.getPendingCount() : 0);
                window.updateConnectionBadges(navigator.onLine ? 'online' : 'offline', p);
            }
        };

        const renderDraftCropCard = (crop) => {
            if (!crop || !crop.uuid) return;
            if ((crop.tipe || 'hst') !== currentPageTipe) return;
            const grid = document.getElementById('active-crops-grid');
            const emptyBox = document.getElementById('active-crops-empty');
            if (!grid) return;
            if (emptyBox) emptyBox.classList.add('hidden');
            grid.classList.remove('hidden');

            const existing = document.getElementById(`crop-card-draft-${crop.uuid}`);
            if (existing) existing.remove();

            const card = document.createElement('div');
            card.id = `crop-card-draft-${crop.uuid}`;
            card.className = 'bg-amber-50/70 rounded-2xl border-2 border-dashed border-amber-300 shadow-sm p-6 flex flex-col justify-between';
            const escapeH = (s) => String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            card.innerHTML = `
                <div>
                    <div class="flex items-start justify-between gap-4 pb-4 border-b border-amber-200/80">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 border border-amber-200 text-xl flex items-center justify-center shrink-0 select-none">${escapeH(crop.emoji || '🌱')}</div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="text-lg font-bold text-amber-950">${escapeH(crop.nama_tanaman)}</h3>
                                    ${crop.varietas ? `<span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-amber-100 text-amber-900">${escapeH(crop.varietas)}</span>` : ''}
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wider bg-amber-200 text-amber-900">Draft Offline</span>
                                </div>
                                <p class="text-xs text-amber-800 mt-1">Tanam: <span class="font-medium">${escapeH(crop.tanggal_tanam || '-')}</span>${crop.populasi ? ' • Populasi: ' + escapeH(crop.populasi) : ''}</p>
                            </div>
                        </div>
                        <button type="button" data-delete-draft-uuid="${escapeH(crop.uuid)}" data-delete-draft-name="${escapeH(crop.nama_tanaman)}"
                                class="p-2 rounded-xl border border-amber-300 bg-white/80 text-red-600 hover:bg-red-50 transition-all text-xs font-bold shrink-0"
                                title="Hapus draft offline">
                            Hapus Draft
                        </button>
                    </div>
                </div>
                <p class="mt-4 text-xs text-amber-900 bg-white/60 rounded-xl p-3 border border-amber-200/70">
                    Tersimpan di perangkat. Akan otomatis disinkronkan ke server saat koneksi internet kembali online.
                </p>
            `;
            card.querySelector('[data-delete-draft-uuid]')?.addEventListener('click', () => {
                AgriSwal.confirmDelete('Hapus Draft Tanaman?', crop.nama_tanaman, async () => {
                    await window.AgriSyncManager.remove('crops', crop.uuid);
                    card.remove();
                    AgriSwal.toastSuccess(`Draft "${crop.nama_tanaman}" dihapus.`);
                    await refreshPendingBadge();
                });
            });
            grid.prepend(card);
        };

        // Hydrate pending offline crop mutations on load (non-blocking so submit listeners register immediately)
        const hydrateOfflineCrops = async () => {
            try {
                if (window.agriDb) {
                    const pendingCrops = await window.agriDb.crops.where('sync_status').equals('pending').toArray();
                    pendingCrops.forEach((c) => {
                        if (!c.server_id) {
                            renderDraftCropCard(c);
                        } else if (c.server_id) {
                            const nameEl = document.querySelector(`[data-crop-name-id="${c.server_id}"]`);
                            if (nameEl && c.nama_tanaman) nameEl.textContent = c.nama_tanaman;
                            const emojiEl = document.querySelector(`[data-crop-emoji-id="${c.server_id}"]`);
                            if (emojiEl && c.emoji) emojiEl.textContent = c.emoji;
                        }
                    });
                    const deletedQueues = await window.agriDb.sync_queue.where('table').equals('crops').and(q => q.sync_status === 'pending' && q.action === 'delete').toArray();
                    deletedQueues.forEach((q) => {
                        const sid = q.payload?.server_id || q.payload?.id;
                        if (sid) {
                            const el = document.getElementById(`crop-card-${sid}`);
                            if (el) el.remove();
                        }
                    });
                }
                if (window.AgriOfflineStore) {
                    const tx = await window.AgriOfflineStore.getTransaction(['sync_queue'], 'readonly');
                    const queueItems = await new Promise((resolve) => {
                        const req = tx.objectStore('sync_queue').getAll();
                        req.onsuccess = () => resolve(req.result || []);
                        req.onerror = () => resolve([]);
                    });
                    queueItems.forEach((item) => {
                        if (item.type === 'crop_activity' && ['end_crop', 'pindah_tanam', 'delete_crop'].includes(item.action)) {
                            const targetId = item.data?.id || item.crop_id;
                            if (targetId) {
                                const card = document.getElementById(`crop-card-${targetId}`);
                                if (card) card.remove();
                            }
                        }
                    });
                }
            } catch (err) {
                console.warn('Gagal memuat draft tanaman offline:', err);
            }
        };
        hydrateOfflineCrops();

        const formAddTanaman = document.getElementById('form-tambah-tanaman');
        if (formAddTanaman) {
            formAddTanaman.addEventListener('submit', async (e) => {
                e.preventDefault();
                AgriFormHelper.clearErrors(formAddTanaman);

                const submitBtn = formAddTanaman.querySelector('button[type="submit"]');
                AgriFormHelper.setLoading(submitBtn, true, 'Menyimpan...');

                const fd = new FormData(formAddTanaman);
                const dataObj = {
                    nama_tanaman: (fd.get('nama_tanaman') || '').toString().trim(),
                    varietas: fd.get('varietas') || '',
                    populasi: fd.get('populasi') || '',
                    tanggal_tanam: fd.get('tanggal_tanam') || '',
                    catatan: fd.get('catatan') || '',
                    tipe: fd.get('tipe') || '{{ $isHss ? "hss" : "hst" }}',
                    emoji: fd.get('emoji') || '🌱'
                };

                if (!navigator.onLine) {
                    try {
                        const saved = await AgriSyncManager.save('crops', dataObj, {
                            action: 'create',
                            sync_status: 'pending'
                        });
                        renderDraftCropCard(saved);
                        closeModal('modal-tambah-tanaman');
                        formAddTanaman.reset();
                        AgriSwal.toastSuccess(`Tanaman "${dataObj.nama_tanaman}" disimpan di HP (Mode Offline).`);
                        await refreshPendingBadge();
                    } catch (err) {
                        AgriSwal.toastError('Gagal menyimpan offline: ' + err.message);
                    } finally {
                        AgriFormHelper.setLoading(submitBtn, false);
                    }
                    return;
                }

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const response = await fetch(formAddTanaman.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: fd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(formAddTanaman, result.errors);
                        AgriSwal.toastError('Mohon periksa input yang ditandai merah.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-tambah-tanaman');
                        formAddTanaman.reset();
                        AgriSwal.toastSuccess(result.message || 'Tanaman berhasil ditambahkan!');
                        const crop = result.crop || {};
                        if (crop.id) {
                            await AgriSyncManager.save('crops', crop, { sync_status: 'synced' }).catch(() => {});
                            setTimeout(() => {
                                const targetUrl = (crop.tipe === 'hss' || crop.is_hss) ? `/kalender-hss/tanaman/${crop.id}` : `/kalender-hst/tanaman/${crop.id}`;
                                window.location.href = targetUrl;
                            }, 500);
                        }
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal menyimpan tanaman.');
                    }
                } catch (err) {
                    console.warn('Network error, fallback to offline:', err);
                    const saved = await AgriSyncManager.save('crops', dataObj, { action: 'create', sync_status: 'pending' }).catch(() => null);
                    if (saved) renderDraftCropCard(saved);
                    closeModal('modal-tambah-tanaman');
                    formAddTanaman.reset();
                    AgriSwal.toastInfo(`Koneksi terganggu. Tanaman "${dataObj.nama_tanaman}" disimpan di HP.`);
                    await refreshPendingBadge();
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        const formEditTanaman = document.getElementById('form-edit-tanaman');
        if (formEditTanaman) {
            const saveEditTanamanOffline = async (actionUrl, fd) => {
                const match = actionUrl.match(/\/tanaman\/(\d+)/);
                const cropId = match ? parseInt(match[1], 10) : null;
                if (!cropId) return;
                const payload = {
                    id: cropId,
                    server_id: cropId,
                    uuid: `srv_crop_${cropId}`,
                    nama_tanaman: (fd.get('nama_tanaman') || '').toString().trim(),
                    varietas: fd.get('varietas') || '',
                    populasi: fd.get('populasi') || '',
                    tanggal_tanam: fd.get('tanggal_tanam') || '',
                    catatan: fd.get('catatan') || '',
                    emoji: fd.get('emoji') || '🌱'
                };
                await AgriSyncManager.save('crops', payload, { action: 'update', sync_status: 'pending' });
                const nameEl = document.querySelector(`[data-crop-name-id="${cropId}"]`);
                if (nameEl && payload.nama_tanaman) nameEl.textContent = payload.nama_tanaman;
                const emojiEl = document.querySelector(`[data-crop-emoji-id="${cropId}"]`);
                if (emojiEl && payload.emoji) emojiEl.textContent = payload.emoji;
                closeModal('modal-edit-tanaman');
                AgriSwal.toastSuccess('Perubahan tanaman disimpan di HP (Mode Offline).');
                await refreshPendingBadge();
            };

            formEditTanaman.addEventListener('submit', async (e) => {
                e.preventDefault();
                AgriFormHelper.clearErrors(formEditTanaman);

                const submitBtn = formEditTanaman.querySelector('button[type="submit"]');
                AgriFormHelper.setLoading(submitBtn, true, 'Menyimpan...');

                const fd = new FormData(formEditTanaman);
                const actionUrl = formEditTanaman.getAttribute('action');

                if (!navigator.onLine) {
                    await saveEditTanamanOffline(actionUrl, fd);
                    AgriFormHelper.setLoading(submitBtn, false);
                    return;
                }

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const response = await fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: fd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(formEditTanaman, result.errors);
                        AgriSwal.toastError('Mohon periksa input yang ditandai merah.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-edit-tanaman');
                        AgriSwal.toastSuccess(result.message || 'Data tanaman berhasil diperbarui!');
                        const crop = result.crop || {};
                        if (crop.id) {
                            await AgriSyncManager.save('crops', crop, { sync_status: 'synced' }).catch(() => {});
                            // Update UI elements in page
                            const nameEl = document.querySelector(`[data-crop-name-id="${crop.id}"]`);
                            if (nameEl) nameEl.textContent = crop.nama_tanaman;
                            const varietasEl = document.getElementById(`crop-varietas-${crop.id}`);
                            if (varietasEl) {
                                varietasEl.textContent = crop.varietas || '';
                                if (crop.varietas) varietasEl.classList.remove('hidden');
                                else varietasEl.classList.add('hidden');
                            }
                            const emojiEl = document.querySelector(`[data-crop-emoji-id="${crop.id}"]`);
                            if (emojiEl && crop.emoji) emojiEl.textContent = crop.emoji;
                            const editBtn = document.getElementById(`btn-edit-crop-${crop.id}`);
                            if (editBtn) {
                                const safeName = (crop.nama_tanaman || '').replace(/'/g, "\\'");
                                const safeVar = (crop.varietas || '').replace(/'/g, "\\'");
                                const safePop = (crop.populasi || '').replace(/'/g, "\\'");
                                const safeDate = crop.tanggal_tanam ? String(crop.tanggal_tanam).substring(0, 10) : '';
                                const safeCat = (crop.catatan || '').replace(/`/g, "\\`");
                                const safeType = crop.tipe || 'hst';
                                const safeEmoji = (crop.emoji || '').replace(/'/g, "\\'");
                                editBtn.setAttribute('onclick', `openEditCropModal(${crop.id}, '${safeName}', '${safeVar}', '${safePop}', '${safeDate}', \`${safeCat}\`, '${safeType}', '${safeEmoji}')`);
                            }
                        }
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal memperbarui tanaman.');
                    }
                } catch (err) {
                    console.warn('Network error on edit tanaman, saving offline:', err);
                    await saveEditTanamanOffline(actionUrl, fd);
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        // Form Tambah Kegiatan Modal
        const formTambahKegiatan = document.getElementById('form-tambah-kegiatan');
        if (formTambahKegiatan) {
            const saveTambahKegiatanOffline = async (actionUrl, fd) => {
                const match = actionUrl.match(/\/tanaman\/(\d+)/);
                const cropId = match ? parseInt(match[1], 10) : null;
                if (!cropId || !window.AgriOfflineStore) return;
                await window.AgriOfflineStore.saveCropActivityOffline(cropId, {
                    nama_kegiatan: fd.get('nama_kegiatan') || '',
                    tanggal_kegiatan: fd.get('tanggal_kegiatan') || undefined,
                    target_hst: fd.get('target_hst') ? parseInt(fd.get('target_hst'), 10) : undefined,
                    sasaran: fd.get('sasaran') || null,
                    keterangan: fd.get('keterangan') || null,
                });
                closeModal('modal-tambah-kegiatan');
                formTambahKegiatan.reset();
                AgriSwal.toastSuccess('Kegiatan dijadwalkan di HP (Mode Offline).');
                await refreshPendingBadge();
            };

            formTambahKegiatan.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = formTambahKegiatan.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(formTambahKegiatan);

                const fd = new FormData(formTambahKegiatan);
                const actionUrl = formTambahKegiatan.getAttribute('action');
                if (!actionUrl) {
                    AgriSwal.toastError('Target tanaman tidak ditemukan. Tutup modal lalu buka ulang.');
                    return;
                }

                AgriFormHelper.setLoading(submitBtn, true, 'Menjadwalkan...');

                if (!navigator.onLine) {
                    await saveTambahKegiatanOffline(actionUrl, fd);
                    AgriFormHelper.setLoading(submitBtn, false);
                    return;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                try {
                    const response = await fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: fd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(formTambahKegiatan, result.errors);
                        AgriSwal.toastError('Mohon periksa data kegiatan.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-tambah-kegiatan');
                        formTambahKegiatan.reset();
                        AgriSwal.toastSuccess(result.message || 'Kegiatan berhasil dijadwalkan!');
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal menjadwalkan kegiatan.');
                    }
                } catch (err) {
                    console.warn('Network error on schedule activity, saving offline:', err);
                    await saveTambahKegiatanOffline(actionUrl, fd);
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        @if (!$isHss)
        // Form Panen Modal
        const formPanen = document.getElementById('form-panen');
        if (formPanen) {
            const savePanenOffline = async (actionUrl, fd) => {
                const match = actionUrl.match(/\/tanaman\/(\d+)/);
                const cropId = match ? parseInt(match[1], 10) : null;
                if (!cropId || !window.AgriOfflineStore) return;
                const tx = await window.AgriOfflineStore.getTransaction(['sync_queue'], 'readwrite');
                tx.objectStore('sync_queue').add({
                    type: 'crop_activity',
                    action: 'record_harvest',
                    crop_id: cropId,
                    data: {
                        tanggal_panen: fd.get('tanggal_panen') || new Date().toISOString().slice(0, 10),
                        total_panen: fd.get('total_panen') || null,
                        harga_panen: fd.get('harga_panen') || null,
                        total_harga_kotor: fd.get('total_harga_kotor') || null,
                        ongkos_panen: fd.get('ongkos_panen') || null,
                        modal_benih: fd.get('modal_benih') || null,
                        biaya_obat: fd.get('biaya_obat') || null,
                        catatan: fd.get('catatan') || null,
                    },
                    timestamp: Date.now()
                });
                await new Promise(r => { tx.oncomplete = r; });
                closeModal('modal-panen');
                formPanen.reset();
                AgriSwal.toastSuccess('Data panen disimpan di HP (Mode Offline).');
                await refreshPendingBadge();
            };

            formPanen.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = formPanen.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(formPanen);
                AgriFormHelper.setLoading(submitBtn, true, 'Menyimpan...');

                const fd = new FormData(formPanen);
                const actionUrl = formPanen.getAttribute('action');

                if (!navigator.onLine) {
                    await savePanenOffline(actionUrl, fd);
                    AgriFormHelper.setLoading(submitBtn, false);
                    return;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                try {
                    const response = await fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: fd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(formPanen, result.errors);
                        AgriSwal.toastError('Mohon periksa data panen.');
                    } else if (response.ok && result && result.success !== false) {
                        const crop = result.crop || {};
                        const cid = crop.id || currentHarvestCropId;
                        if (cid) {
                            const panenBtn = document.getElementById(`btn-panen-crop-${cid}`);
                            if (panenBtn && crop.next_harvest_number) {
                                panenBtn.dataset.nextHarvest = String(crop.next_harvest_number);
                                const lbl = panenBtn.querySelector('[data-panen-btn-label]');
                                if (lbl) lbl.textContent = `Panen ke-${crop.next_harvest_number}`;
                            }
                            const banner = document.getElementById(`crop-harvest-banner-${cid}`);
                            if (banner && (crop.harvest_count || 0) > 0) {
                                banner.classList.remove('hidden');
                                const countText = banner.querySelector('[data-harvest-count-text]');
                                if (countText) countText.textContent = `Sudah ${crop.harvest_count}x Panen`;
                                const revBox = banner.querySelector('[data-harvest-revenue-box]');
                                if (revBox) {
                                    const escapeHtml = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                                    if (Number(crop.total_pendapatan_kotor) > 0) {
                                        let html = `<span class="text-emerald-900 font-bold block">Kotor: ${escapeHtml(crop.formatted_total_pendapatan_kotor)}</span>`;
                                        if (Number(crop.total_biaya_panen) > 0) {
                                            const netCls = Number(crop.total_pendapatan_bersih) >= 0 ? 'text-emerald-700' : 'text-rose-600';
                                            html += `<span class="text-[10px] font-bold block ${netCls}">Bersih: ${escapeHtml(crop.formatted_total_pendapatan_bersih)}</span>`;
                                        }
                                        revBox.innerHTML = html;
                                    } else if (crop.total_panen) {
                                        revBox.innerHTML = `<span class="text-text-muted font-normal">Terakhir: ${escapeHtml(crop.total_panen)}</span>`;
                                    }
                                }
                            }
                        }
                        closeModal('modal-panen');
                        formPanen.reset();
                        AgriSwal.toastSuccess(result.message || 'Panen berhasil dicatat!');
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal mencatat panen.');
                    }
                } catch (err) {
                    console.warn('Network error on panen, saving offline:', err);
                    await savePanenOffline(actionUrl, fd);
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }
        @endif

        // Form Akhiri Tanaman Modal
        const formEndCrop = document.getElementById('form-end-crop');
        if (formEndCrop) {
            const saveEndCropOffline = async (actionUrl, fd) => {
                const match = actionUrl.match(/\/tanaman\/(\d+)/);
                const cropId = match ? parseInt(match[1], 10) : null;
                if (!cropId || !window.AgriOfflineStore) return;
                const tx = await window.AgriOfflineStore.getTransaction(['sync_queue'], 'readwrite');
                tx.objectStore('sync_queue').add({
                    type: 'crop_activity',
                    action: 'end_crop',
                    crop_id: cropId,
                    data: {
                        id: cropId,
                        tanggal_akhir: fd.get('tanggal_akhir') || new Date().toISOString().slice(0, 10),
                        alasan: fd.get('alasan') || null,
                        catatan: fd.get('catatan') || null
                    },
                    timestamp: Date.now()
                });
                await new Promise(r => { tx.oncomplete = r; });
                closeModal('modal-end-crop');
                formEndCrop.reset();
                AgriSwal.toastSuccess('Pengakhiran tanaman disimpan di HP (Mode Offline).');
                const card = document.getElementById(`crop-card-${cropId}`);
                if (card) card.remove();
                await refreshPendingBadge();
            };

            formEndCrop.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = formEndCrop.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(formEndCrop);
                AgriFormHelper.setLoading(submitBtn, true, 'Mengakhiri...');

                const fd = new FormData(formEndCrop);
                const actionUrl = formEndCrop.getAttribute('action');

                if (!navigator.onLine) {
                    await saveEndCropOffline(actionUrl, fd);
                    AgriFormHelper.setLoading(submitBtn, false);
                    return;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                try {
                    const response = await fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: fd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(formEndCrop, result.errors);
                        AgriSwal.toastError('Mohon periksa formulir.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-end-crop');
                        formEndCrop.reset();
                        AgriSwal.toastSuccess(result.message || 'Tanaman berhasil diakhiri.');

                        const cropId = actionUrl.split('/')[3] || (result.crop && result.crop.id);
                        if (cropId) {
                            const card = document.getElementById(`crop-card-${cropId}`);
                            if (card) {
                                card.style.transition = 'all 0.3s ease-out';
                                card.style.opacity = '0';
                                card.style.transform = 'scale(0.95)';
                                setTimeout(() => card.remove(), 300);
                            }
                        }
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal mengakhiri tanaman.');
                    }
                } catch (err) {
                    console.warn('Network error on end crop, saving offline:', err);
                    await saveEndCropOffline(actionUrl, fd);
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        // Form Pindah Tanam Modal
        const formPindahTanam = document.getElementById('form-pindah-tanam');
        if (formPindahTanam) {
            const savePindahTanamOffline = async (actionUrl, fd) => {
                const match = actionUrl.match(/\/tanaman\/(\d+)/);
                const cropId = match ? parseInt(match[1], 10) : null;
                if (!cropId || !window.AgriOfflineStore) return;
                const tx = await window.AgriOfflineStore.getTransaction(['sync_queue'], 'readwrite');
                tx.objectStore('sync_queue').add({
                    type: 'crop_activity',
                    action: 'pindah_tanam',
                    crop_id: cropId,
                    data: {
                        id: cropId,
                        tanggal_tanam: fd.get('tanggal_tanam') || new Date().toISOString().slice(0, 10),
                        populasi: fd.get('populasi') || null,
                        catatan: fd.get('catatan') || null
                    },
                    timestamp: Date.now()
                });
                await new Promise(r => { tx.oncomplete = r; });
                closeModal('modal-pindah-tanam');
                formPindahTanam.reset();
                AgriSwal.toastSuccess('Pindah tanam disimpan di HP (Mode Offline).');
                const card = document.getElementById(`crop-card-${cropId}`);
                if (card) card.remove();
                await refreshPendingBadge();
            };

            formPindahTanam.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = formPindahTanam.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(formPindahTanam);
                AgriFormHelper.setLoading(submitBtn, true, 'Memproses...');

                const fd = new FormData(formPindahTanam);
                const actionUrl = formPindahTanam.getAttribute('action');

                if (!navigator.onLine) {
                    await savePindahTanamOffline(actionUrl, fd);
                    AgriFormHelper.setLoading(submitBtn, false);
                    return;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                try {
                    const response = await fetch(actionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: fd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(formPindahTanam, result.errors);
                        AgriSwal.toastError('Mohon periksa data pindah tanam.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-pindah-tanam');
                        formPindahTanam.reset();
                        AgriSwal.toastSuccess(result.message || 'Bibit semai berhasil dipindahkan ke Kalender HST!');

                        const cropId = actionUrl.split('/')[3] || (result.crop && result.crop.id);
                        if (cropId) {
                            const card = document.getElementById(`crop-card-${cropId}`);
                            if (card) {
                                card.style.transition = 'all 0.3s ease-out';
                                card.style.opacity = '0';
                                card.style.transform = 'scale(0.95)';
                                setTimeout(() => card.remove(), 300);
                            }
                        }
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal memproses pindah tanam.');
                    }
                } catch (err) {
                    console.warn('Network error on pindah tanam, saving offline:', err);
                    await savePindahTanamOffline(actionUrl, fd);
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }
    });
</script>
@endpush
