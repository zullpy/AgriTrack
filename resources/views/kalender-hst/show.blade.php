@extends('layouts.app')

@php
    $labelCode = $crop->label_hst_or_hss;
    $labelHari = $crop->label_hari;
    $labelTanggal = $crop->label_tanggal;
    $baseRoute = $crop->is_hss ? '/kalender-hss' : '/kalender-hst';
    $cropRoute = $baseRoute . '/tanaman/' . $crop->id;
    $isActiveCrop = in_array($crop->status, ['Sedang Ditanam', 'Sedang Disemai']);
@endphp

@section('title', 'Menu ' . $labelCode . ' - ' . $crop->nama_tanaman . ' | AgriTrack')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 pb-24 lg:pb-12">

    {{-- ── Breadcrumbs & Action Header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-2 text-xs sm:text-sm text-text-muted">
            <a href="{{ $baseRoute }}?tab={{ !$isActiveCrop ? 'riwayat' : 'aktif' }}"
               class="inline-flex items-center gap-1 text-text-secondary hover:text-primary transition-colors font-medium">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Kembali ke Kalender {{ $labelCode }}
            </a>
            <span class="text-gray-300">/</span>
            <span id="crop-breadcrumb-name" class="text-text font-semibold truncate">{{ $crop->nama_tanaman }}</span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($crop->is_hss && $crop->status === 'Sedang Disemai')
                <button type="button"
                        onclick="openPindahTanamModal()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-primary hover:bg-primary-dark active:scale-95 text-white text-xs font-semibold transition-all shadow-xs cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                    Mulai Tanam (Ke HST)
                </button>
            @endif

            @if ($isActiveCrop)
                @if (!$crop->is_hss)
                    <button type="button"
                            id="crop-header-harvest-btn"
                            onclick="openHarvestModal({{ $crop->id }}, '{{ addslashes($crop->nama_tanaman) }}', '{{ $crop->tanggal_tanam->toDateString() }}', {{ $crop->next_harvest_number }})"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-semibold transition-all shadow-xs">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Panen ke-{{ $crop->next_harvest_number }}</span>
                    </button>
                @endif

                <button type="button"
                        onclick="openEndCropModal({{ $crop->id }}, '{{ addslashes($crop->nama_tanaman) }}', '{{ $crop->tanggal_tanam->toDateString() }}')"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-gray-200 bg-white hover:bg-amber-50 hover:border-amber-300 text-text-secondary hover:text-amber-800 text-xs font-semibold transition-all shadow-xs">
                    <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                    {{ $crop->is_hss ? 'Akhiri Semai' : 'Akhiri Tanaman' }}
                </button>
            @endif


            <!-- <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-gray-200 bg-white text-text-secondary hover:text-text hover:bg-gray-50 text-xs font-medium transition-all shadow-xs print:hidden"
                    title="Cetak Jadwal">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m11.318-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.656"/>
                </svg>
                <span>Cetak</span>
            </button> -->

            <form method="POST"
                  action="{{ $cropRoute }}"
                  data-confirm-delete="{{ $crop->nama_tanaman }}"
                  data-confirm-title="Hapus Tanaman?"
                  class="inline">
                @csrf
                @method('DELETE')
                <input type="hidden" name="redirect_tab" value="{{ in_array($crop->status, ['Sudah Dipanen', 'Diakhiri', 'Sudah Pindah Tanam']) ? 'riwayat' : 'aktif' }}">
                <button type="submit"
                        class="p-2 rounded-xl border border-gray-200 bg-white text-text-muted hover:text-red-500 hover:bg-red-50 transition-all shadow-xs"
                        title="Hapus Tanaman">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    {{-- ── Flash Message ── --}}
    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium shadow-xs">
            <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('warning'))
        <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm font-medium shadow-xs">
            <div class="w-6 h-6 rounded-full bg-amber-100 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <span>{{ session('warning') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-900 text-sm font-medium shadow-xs">
            <div class="w-6 h-6 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    {{-- ── HEADER INFORMASI TANAMAN                                             ── --}}
    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-6">
        <div class="p-4 sm:p-5">
            {{-- Top Row: Identity, Status, and Edit Action --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-50/90 border border-emerald-100/80 text-2xl flex items-center justify-center shadow-xs shrink-0 select-none">
                        <span id="crop-header-emoji" class="leading-none">{{ $crop->emoji }}</span>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h2 id="crop-header-name" class="text-base sm:text-lg font-bold text-gray-900 leading-tight truncate">
                                {{ $crop->nama_tanaman }}
                            </h2>
                            <span id="crop-header-varietas" class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-gray-100 text-gray-700 {{ $crop->varietas ? '' : 'hidden' }}">
                                {{ $crop->varietas ?? '' }}
                            </span>
                        </div>
                        <p class="text-xs text-text-muted mt-0.5">Detail penanaman & log jadwal harian</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-start sm:self-auto shrink-0 flex-wrap">
                    <span id="crop-header-harvest-badges" class="inline-flex items-center gap-2 flex-wrap {{ (!$crop->is_hss && $crop->harvest_count > 0) ? '' : 'hidden' }}">
                        @if (!$crop->is_hss && $crop->harvest_count > 0)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                <svg class="w-3.5 h-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18c-2 2-3 5-3 9 0 3.5 1 6.5 3 9m0-18c2 2 3 5 3 9 0 3.5-1 6.5-3 9M6.5 7.5c2 1 4.5 1.5 5.5 1.5m-5.5 5c2 1 4.5 1.5 5.5 1.5m11-6.5c-2 1-4.5 1.5-5.5 1.5m5.5 5c-2 1-4.5 1.5-5.5 1.5"/>
                                </svg>
                                <span>{{ $crop->harvest_count }}x Panen</span>
                            </span>
                            @if ($crop->total_pendapatan_kotor > 0)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-extrabold bg-emerald-600 text-white shadow-xs">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Total Kotor: {{ $crop->formatted_total_pendapatan_kotor }}</span>
                                    @if ($crop->total_biaya_panen > 0)
                                        <span class="opacity-90 font-bold text-[11px] bg-emerald-700/80 px-1.5 py-0.5 rounded ml-0.5">
                                            Bersih: {{ $crop->formatted_total_pendapatan_bersih }}
                                        </span>
                                    @endif
                                </span>
                            @endif
                        @endif
                    </span>
                    <span id="crop-status-badge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold {{ $isActiveCrop ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($crop->status === 'Diakhiri' ? 'bg-amber-50 text-amber-800 border border-amber-200' : ($crop->status === 'Sudah Pindah Tanam' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-blue-50 text-blue-700 border border-blue-200')) }}">
                        @if ($isActiveCrop)
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            {{ $labelCode }} {{ $currentHst }} • {{ $crop->status }}
                        @elseif ($crop->status === 'Sudah Pindah Tanam')
                            Sudah Pindah Tanam ({{ $labelCode }} {{ $crop->total_hst_panen ?? 0 }})
                        @elseif ($crop->status === 'Diakhiri')
                            Tanaman Diakhiri ({{ $labelCode }} {{ $crop->total_hst_panen ?? 0 }})
                        @else
                            Sudah Dipanen ({{ $labelCode }} {{ $crop->total_hst_panen ?? 0 }})
                        @endif
                    </span>
                    <button type="button"
                            id="crop-btn-edit"
                            onclick="openEditCropModal({{ $crop->id }}, '{{ addslashes($crop->nama_tanaman) }}', '{{ addslashes($crop->varietas ?? '') }}', '{{ addslashes($crop->populasi ?? '') }}', '{{ $crop->tanggal_tanam->toDateString() }}', `{{ addslashes($crop->catatan ?? '') }}`, '{{ addslashes($crop->emoji) }}')"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-text-secondary hover:text-text transition-all shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                        <span>Ubah</span>
                    </button>
                </div>
            </div>

            {{-- Bottom Row: Key Information Cards / Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-3.5">
                <div class="p-3 rounded-xl bg-gray-50/80 border border-gray-100">
                    <span class="text-[11px] font-semibold text-text-muted uppercase tracking-wider block">Benih yang {{ $crop->is_hss ? 'Disemai' : 'Ditanam' }}</span>
                    <span id="crop-info-varietas" class="text-xs sm:text-sm font-bold text-gray-900 mt-0.5 block truncate" title="{{ $crop->varietas ?: ($crop->nama_tanaman ?? '-') }}">
                        {{ $crop->varietas ? $crop->varietas : ($crop->nama_tanaman ?? '-') }}
                    </span>
                </div>

                <div class="p-3 rounded-xl bg-gray-50/80 border border-gray-100">
                    <span class="text-[11px] font-semibold text-text-muted uppercase tracking-wider block">Populasi</span>
                    <span id="crop-info-populasi" class="text-xs sm:text-sm font-bold text-gray-900 mt-0.5 block">
                        {{ $crop->populasi ? $crop->populasi : '-' }}
                    </span>
                </div>

                <div class="p-3 rounded-xl bg-gray-50/80 border border-gray-100">
                    <span class="text-[11px] font-semibold text-text-muted uppercase tracking-wider block">{{ $labelTanggal }}</span>
                    <span id="crop-info-tanggal" class="text-xs sm:text-sm font-bold text-gray-900 mt-0.5 block">
                        {{ \Carbon\Carbon::parse($crop->tanggal_tanam)->locale('id')->isoFormat('dddd') }}, {{ \Carbon\Carbon::parse($crop->tanggal_tanam)->format('d-m-Y') }}
                    </span>
                </div>

                <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/80 flex flex-col justify-between">
                    <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider block">Biaya Obat</span>
                    <div class="flex items-center justify-between gap-1 mt-0.5">
                        <span id="crop-header-biaya-obat" class="text-xs sm:text-sm font-black text-emerald-950 truncate">
                            {{ $medicineSummary['formatted_total_biaya'] }}
                        </span>
                        <button type="button"
                                id="crop-header-jenis-obat-btn"
                                onclick="switchDetailTab('obat')"
                                class="text-[10px] text-emerald-800 bg-emerald-200/60 hover:bg-emerald-200 px-2 py-0.5 rounded-md font-extrabold transition-colors shrink-0 cursor-pointer">
                            {{ $medicineSummary['total_jenis_obat'] }} Obat
                        </button>
                    </div>
                </div>
            </div>

            <div id="crop-info-catatan-box" class="mt-3 p-3 rounded-xl bg-amber-50/60 border border-amber-200/60 text-xs text-amber-900 flex items-start gap-2 {{ $crop->catatan ? '' : 'hidden' }}">
                <span class="font-bold shrink-0">Catatan:</span>
                <span id="crop-info-catatan" class="leading-relaxed">{{ $crop->catatan }}</span>
            </div>
        </div>

        {{-- ── Action Bar ── --}}
        <div class="p-3 sm:p-4 bg-gray-50/90 border-t border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
            <div class="flex items-center justify-between sm:justify-start gap-2 flex-wrap">
                <span class="font-bold text-gray-700 uppercase tracking-wider text-[11px] whitespace-nowrap">Log Kegiatan Per {{ $labelCode }}</span>
                <button type="button"
                        id="actionbar-obat-pill"
                        onclick="switchDetailTab('obat')"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 hover:bg-emerald-200 transition-colors cursor-pointer shrink-0 whitespace-nowrap {{ $medicineSummary['total_aplikasi_count'] > 0 ? '' : 'hidden' }}">
                    <svg class="w-3 h-3 text-emerald-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="6" width="18" height="15" rx="3"/>
                        <path d="M8 2h8v4H8z"/>
                        <path d="M12 10v7m-3.5-3.5h7"/>
                    </svg>
                    <span id="actionbar-obat-pill-text">{{ $medicineSummary['total_jenis_obat'] }} Obat ({{ $medicineSummary['formatted_total_tank'] }})</span>
                </button>
            </div>
            @if ($isActiveCrop)
                <button type="button"
                        onclick="openAddActivityModal({{ $currentHst }})"
                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 sm:py-1.5 rounded-xl sm:rounded-lg bg-primary hover:bg-primary-dark text-white font-semibold transition-all shadow-xs shrink-0 cursor-pointer w-full sm:w-auto text-xs sm:text-sm">
                    <svg class="w-3.5 h-3.5 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span>Catat Kegiatan</span>
                </button>
            @else
                <span class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-100 border border-gray-200 text-text-secondary font-medium text-[11px] w-full sm:w-auto">
                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                    <span>Arsip Log {{ $labelCode }} (Riwayat)</span>
                </span>
            @endif
        </div>
    </div>

    {{-- ── Sub-Tab Navigation Bar (Log Kalender HST vs Rangkuman Obat) ── --}}
    @php
        $detailTab = request('tab', 'kalender');
    @endphp
    <div class="flex items-center gap-2 mb-6 border-b border-gray-200/80 pb-2.5 overflow-x-auto no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
        <button type="button"
                onclick="switchDetailTab('kalender')"
                id="btn-detail-tab-kalender"
                class="detail-tab-button inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all shrink-0 whitespace-nowrap {{ $detailTab === 'kalender' ? 'bg-white text-primary-dark shadow-sm border border-gray-200' : 'text-text-secondary hover:text-text hover:bg-gray-100/60' }}">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
            </svg>
            <span>Log Kalender {{ $labelCode }}</span>
            <span id="tab-kalender-count" class="px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-semibold bg-gray-100 text-gray-700 shrink-0">
                {{ count($tableRows) }} Hari
            </span>
        </button>

        <button type="button"
                onclick="switchDetailTab('obat')"
                id="btn-detail-tab-obat"
                class="detail-tab-button inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all shrink-0 whitespace-nowrap {{ $detailTab === 'obat' ? 'bg-white text-primary-dark shadow-sm border border-gray-200' : 'text-text-secondary hover:text-text hover:bg-gray-100/60' }}">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="6" width="18" height="15" rx="3"/>
                <path d="M8 2h8v4H8z"/>
                <path d="M12 10v7m-3.5-3.5h7"/>
            </svg>
            <span>Rangkuman Obat</span>
            <span id="btn-detail-tab-obat-badge" class="px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-semibold bg-emerald-100 text-emerald-800 shrink-0 {{ $medicineSummary['total_aplikasi_count'] > 0 ? '' : 'hidden' }}">
                <span class="hidden sm:inline">{{ $medicineSummary['total_jenis_obat'] }} Obat • </span>{{ $medicineSummary['formatted_total_biaya'] }}
            </span>
        </button>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    {{-- ── TAB PANE: RANGKUMAN OBAT                                            ── --}}
    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    <div id="detail-pane-obat" class="detail-pane {{ $detailTab === 'obat' ? '' : 'hidden' }}">
        <div id="section-rangkuman-obat" class="bg-white rounded-2xl border border-emerald-100 shadow-sm overflow-hidden mb-6 transition-all scroll-mt-6">
            <div class="p-4 sm:p-5">
                {{-- Top Row: Identity & Action --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3.5 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0 shadow-2xs">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="6" width="18" height="15" rx="3"/>
                                <path d="M8 2h8v4H8z"/>
                                <path d="M12 10v7m-3.5-3.5h7"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-base sm:text-lg font-bold text-gray-900 leading-tight">
                                    Rangkuman Pemakaian Obat
                                </h3>
                                <span id="rangkuman-obat-crop-badge" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    {{ $crop->emoji }} {{ $crop->nama_tanaman }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Akumulasi total dosis, frekuensi aplikasi, tangki semprot, dan estimasi biaya obat untuk tanaman ini.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" 
                                onclick="toggleMedicineSummarySection()" 
                                id="btn-toggle-med-summary"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-gray-200 hover:border-emerald-300 bg-gray-50 hover:bg-emerald-50 text-xs font-semibold text-gray-700 hover:text-emerald-800 transition-all cursor-pointer shadow-2xs">
                            <span id="label-toggle-med-summary">Ciutkan</span>
                            <svg id="icon-toggle-med-summary" class="w-3.5 h-3.5 transform transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/></svg>
                        </button>
                    </div>
                </div>

            <div id="body-rangkuman-obat" class="space-y-4 pt-3.5">
                {{-- 3 Key Summary Metric Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    {{-- 1. Total Biaya Obat --}}
                    <div class="p-3.5 rounded-2xl bg-gradient-to-br from-emerald-50/80 to-emerald-100/40 border border-emerald-200/80 flex items-center justify-between shadow-2xs">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800/90 block">Total Biaya Obat</span>
                            <span class="text-lg sm:text-xl font-black text-emerald-950 mt-0.5 block">
                                {{ $medicineSummary['formatted_total_biaya'] }}
                            </span>
                            @if (!empty($medicineSummary['formatted_biaya_per_populasi']) && $medicineSummary['formatted_biaya_per_populasi'] !== '—')
                                <div class="inline-flex items-center gap-1 text-[11px] font-bold text-teal-800 bg-teal-100/80 px-2 py-0.5 rounded-md border border-teal-200 mt-1" title="Total biaya obat dibagi populasi tanaman">
                                    <span>≈ {{ $medicineSummary['formatted_biaya_per_populasi'] }}</span>
                                    <span class="text-[10px] text-teal-700 font-normal">({{ $crop->formatted_populasi_label }})</span>
                                </div>
                            @else
                                <span class="text-[10px] text-emerald-700 font-medium">Estimasi pengeluaran obat</span>
                            @endif
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- 2. Total Tangki & Aplikasi --}}
                    <div class="p-3.5 rounded-2xl bg-gradient-to-br from-amber-50/80 to-amber-100/40 border border-amber-200/80 flex items-center justify-between shadow-2xs">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-800/90 block">Tangki & Frekuensi</span>
                            <span class="text-lg sm:text-xl font-black text-amber-950 mt-0.5 block">
                                {{ $medicineSummary['formatted_total_tank'] }}
                            </span>
                            <span class="text-[10px] text-amber-700 font-medium">{{ $medicineSummary['total_aplikasi_count'] }}x Penyemprotan / Aplikasi</span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- 3. Jenis Obat Digunakan --}}
                    <div class="p-3.5 rounded-2xl bg-gradient-to-br from-sky-50/80 to-sky-100/40 border border-sky-200/80 flex items-center justify-between shadow-2xs">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-sky-800/90 block">Jenis Obat Terpakai</span>
                            <span class="text-lg sm:text-xl font-black text-sky-950 mt-0.5 block">
                                {{ $medicineSummary['total_jenis_obat'] }} Obat
                            </span>
                            <span class="text-[10px] text-sky-700 font-medium">Obat / bahan yang dicatat</span>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="6" width="18" height="15" rx="3"/>
                                <path d="M8 2h8v4H8z"/>
                                <path d="M12 10v7m-3.5-3.5h7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Table of Medicines Breakdown --}}
                @if (empty($medicineSummary['items']))
                    @if (($medicineSummary['total_biaya'] ?? 0) > 0)
                        <div class="p-5 rounded-2xl border border-emerald-200 bg-emerald-50/40 text-center">
                            <p class="text-xs font-bold text-emerald-950">Total Biaya Obat Manual Tercatat: {{ $medicineSummary['formatted_total_biaya'] }}</p>
                            @if (!empty($medicineSummary['formatted_biaya_per_populasi']) && $medicineSummary['formatted_biaya_per_populasi'] !== '—')
                                <p class="text-[11px] font-semibold text-teal-800 mt-1">
                                    Biaya per Populasi: ≈ {{ $medicineSummary['formatted_biaya_per_populasi'] }} ({{ $crop->formatted_populasi_label }})
                                </p>
                            @endif
                        </div>
                    @else
                        <div class="p-6 rounded-2xl border border-dashed border-gray-200 text-center bg-gray-50/50">
                            <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center mb-2">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12m0 0C12 7.58 8.42 4 4 4c0 4.42 3.58 8 8 8zm0 0c0-4.42 3.58-8 8-8 0 4.42-3.58 8-8 8z"/>
                                </svg>
                            </div>
                            <p class="text-xs font-semibold text-gray-700">Belum ada pemakaian obat yang dicatat untuk {{ $crop->nama_tanaman }}</p>
                            <p class="text-[11px] text-gray-500 mt-0.5">Obat, dosis, dan biaya obat yang Anda masukkan saat mencatat kegiatan perawatan akan otomatis terakumulasi di sini.</p>
                        </div>
                    @endif
                @else
                    <div class="rounded-2xl border border-gray-200 overflow-hidden shadow-2xs">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-gray-50/90 border-b border-gray-200 text-gray-600 font-bold uppercase text-[10px] tracking-wider">
                                        <th class="py-2.5 px-3.5">Nama Obat</th>
                                        <th class="py-2.5 px-3.5">Kategori</th>
                                        <th class="py-2.5 px-3.5 text-center">Frekuensi & Tangki</th>
                                        <th class="py-2.5 px-3.5 text-center">Total Dosis</th>
                                        <th class="py-2.5 px-3.5 text-right">Total Estimasi Biaya</th>
                                        <th class="py-2.5 px-3.5 text-center">Riwayat {{ $labelCode }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($medicineSummary['items'] as $idx => $item)
                                        <tr class="hover:bg-emerald-50/30 transition-colors">
                                            <td class="py-3 px-3.5 font-bold text-gray-900">
                                                <div class="flex items-center gap-2">
                                                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                                    <span>{{ $item['nama'] }}</span>
                                                </div>
                                            </td>
                                            <td class="py-3 px-3.5">
                                                @if ($item['jenis'])
                                                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold {{ str_contains(strtolower($item['jenis']), 'insek') ? 'bg-amber-100 text-amber-800' : (str_contains(strtolower($item['jenis']), 'fungi') ? 'bg-blue-100 text-blue-800' : (str_contains(strtolower($item['jenis']), 'herbi') ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800')) }}">
                                                        {{ $item['jenis'] }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-400 text-[11px]">—</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-3.5 text-center">
                                                <span class="font-bold text-gray-900">{{ $item['frekuensi'] }}x</span>
                                                <span class="text-gray-400 mx-1">•</span>
                                                <span class="text-emerald-700 font-semibold">{{ $item['formatted_total_tank'] }}</span>
                                            </td>
                                            <td class="py-3 px-3.5 text-center font-bold text-gray-900">
                                                <span class="px-2 py-0.5 rounded-lg bg-gray-100 font-mono text-[11px] text-gray-800">{{ $item['total_dosis_text'] }}</span>
                                            </td>
                                            <td class="py-3 px-3.5 text-right font-black text-emerald-800">
                                                <span>{{ $item['formatted_total_biaya'] }}</span>
                                                @if (!empty($item['formatted_biaya_per_populasi']) && $item['formatted_biaya_per_populasi'] !== '—')
                                                    <div class="mt-0.5">
                                                        <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-800 border border-teal-200 whitespace-nowrap" title="Biaya per {{ $crop->populasi_unit_label }}">
                                                            {{ $item['formatted_biaya_per_populasi'] }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="py-3 px-3.5 text-center">
                                                <div class="flex items-center justify-center gap-1 flex-wrap max-w-xs mx-auto">
                                                    @foreach ($item['riwayat'] as $r)
                                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-50 border border-emerald-200 text-emerald-800" 
                                                              title="{{ $r['nama_kegiatan'] }} ({{ $r['tanggal'] ?? $labelCode.' '.$r['hst'] }}): {{ $r['dosis_per_tank_text'] }} ({{ $r['jumlah_tank'] }} Tank = {{ $r['total_dosis_text'] }}, {{ $r['formatted_biaya'] }})">
                                                            {{ $labelCode }} {{ $r['hst'] }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50/80 border-t border-gray-200">
                                    <tr class="text-xs">
                                        <td colspan="2" class="py-2.5 px-3.5 font-bold text-gray-700">
                                            Subtotal
                                        </td>
                                        <td class="py-2.5 px-3.5 text-center text-gray-400 font-normal">
                                            —
                                        </td>
                                        <td class="py-2.5 px-3.5 text-center text-gray-400 font-normal">
                                            —
                                        </td>
                                        <td class="py-2.5 px-3.5 text-right">
                                            <span class="font-bold text-gray-900 text-xs block leading-tight">{{ $medicineSummary['formatted_total_biaya'] }}</span>
                                            @if (!empty($medicineSummary['formatted_biaya_per_populasi']) && $medicineSummary['formatted_biaya_per_populasi'] !== '—')
                                                <div class="mt-0.5">
                                                    <span class="inline-block px-1.5 py-0.2 rounded text-[10px] font-semibold bg-teal-50 text-teal-800 border border-teal-200 whitespace-nowrap" title="Total akumulasi biaya obat dibagi populasi ({{ $crop->formatted_populasi_label }})">
                                                        ≈ {{ $medicineSummary['formatted_biaya_per_populasi'] }}
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="py-2.5 px-3.5 text-center text-gray-400 font-normal">
                                            —
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    {{-- ── TAB PANE: LOG KALENDER HST                                          ── --}}
    {{-- ══════════════════════════════════════════════════════════════════════════ --}}
    <div id="detail-pane-kalender" class="detail-pane {{ $detailTab === 'kalender' ? '' : 'hidden' }}">
        {{-- ── TABEL LOG HST PER TANAMAN ── --}}
        <div id="section-kalender-table" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-0 font-sans text-xs sm:text-sm">
                    {{-- Table Header --}}
                    <thead>
                        <tr class="bg-gray-100 text-gray-900 font-bold uppercase tracking-wider text-center">
                            <th class="py-3 px-2 w-[76px] min-w-[76px] max-w-[76px] border-b-2 border-r border-gray-300 font-extrabold sticky left-0 z-30 bg-gray-100 shadow-[3px_0_6px_-2px_rgba(0,0,0,0.14)]">{{ $labelCode }}</th>
                            <th class="py-3 px-4 w-44 sm:w-56 border-b-2 border-r border-gray-300 font-extrabold text-left bg-gray-100">KALENDER</th>
                            <th class="py-3 px-4 w-40 sm:w-48 border-b-2 border-r border-gray-300 font-extrabold text-left bg-gray-100">KEGIATAN</th>
                            <th class="py-3 px-4 min-w-[220px] max-w-[320px] border-b-2 border-r border-gray-300 font-extrabold text-left bg-gray-100">APLIKASI OBAT</th>
                            <th class="py-3 px-4 w-36 sm:w-44 border-b-2 border-r border-gray-300 font-extrabold text-left bg-gray-100">SASARAN</th>
                            <th class="py-3 px-4 min-w-[180px] max-w-[260px] border-b-2 border-gray-300 font-extrabold text-left bg-gray-100">KETERANGAN</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tableRows as $row)
                            @php
                                $hasAct = $row['activities']->isNotEmpty();
                                $hasPending = $row['activities']->where('status', 'Belum')->isNotEmpty();
                                $isToday = $row['is_today'];
                                $isTomorrow = $row['is_tomorrow'];
                                $isPlantingDay = $row['is_planting_day'];
                            @endphp
                            <tr id="hst-row-{{ $row['hst'] }}"
                                data-hst="{{ $row['hst'] }}"
                                data-has-activity="{{ $hasAct ? '1' : '0' }}"
                                data-is-today="{{ $isToday ? '1' : '0' }}"
                                data-is-tomorrow="{{ $isTomorrow ? '1' : '0' }}"
                                data-has-pending="{{ $hasPending ? '1' : '0' }}"
                                class="hst-table-row transition-colors group">

                                {{-- 1. Kolom HST / HSS (Sticky di Mobile saat Scroll ke Samping, Solid 100% Opaque) --}}
                                <td class="py-3 px-2 text-center align-top font-mono font-bold whitespace-nowrap sticky left-0 z-20 w-[76px] min-w-[76px] max-w-[76px] border-b border-r shadow-[3px_0_6px_-2px_rgba(0,0,0,0.14)] {{ $isToday ? 'bg-[#dcfce7] border-b-[#86efac] border-r-emerald-500 text-emerald-950' : ($isTomorrow ? 'bg-[#fef3c7] border-b-[#fde68a] border-r-amber-400 text-gray-900' : ($isPlantingDay ? 'bg-[#ecfdf5] border-b-[#a7f3d0] border-r-emerald-400 text-gray-900' : 'bg-white group-hover:bg-gray-50 border-b-gray-200 border-r-gray-300 text-gray-900')) }}">
                                    <div class="flex flex-col items-center justify-center">
                                        <span class="text-sm sm:text-base font-black {{ $isToday ? 'text-emerald-900' : 'text-gray-900' }}">
                                            {{ $row['hst'] }}{{ $labelCode }}
                                        </span>
                                        @if ($isToday)
                                            <span class="mt-0.5 px-2 py-0.5 rounded text-[9px] font-black bg-[#16a34a] text-white tracking-wider shadow-xs">
                                                HARI INI
                                            </span>
                                        @elseif ($isTomorrow)
                                            <span class="mt-0.5 px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500 text-white tracking-wider">
                                                BESOK
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- 2. Kolom KALENDER --}}
                                <td class="py-3 px-4 align-top whitespace-nowrap border-b border-r border-gray-300 {{ $isToday ? 'bg-[#dcfce7] border-b-[#86efac] border-r-emerald-300 text-emerald-950 font-bold' : ($isTomorrow ? 'bg-[#fffbeb] border-b-[#fde68a]' : ($isPlantingDay ? 'bg-[#f0fdf4] border-b-[#a7f3d0]' : 'bg-white group-hover:bg-gray-50/50 border-b-gray-200')) }}">
                                <div class="{{ $isToday ? 'font-bold text-emerald-950 text-sm' : 'font-medium text-gray-800' }}">
                                    {{ $row['date']->locale('id')->isoFormat('dddd') }}, {{ $row['date']->format('d-m-Y') }}
                                </div>
                                @if ($isPlantingDay)
                                    <div class="text-[11px] text-emerald-700 font-semibold mt-0.5 inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12m0 0C12 7.58 8.42 4 4 4c0 4.42 3.58 8 8 8zm0 0c0-4.42 3.58-8 8-8 0 4.42-3.58 8-8 8z"/>
                                        </svg>
                                        <span>{{ $crop->is_hss ? 'Hari Pertama Semai' : 'Hari Pertama Tanam' }}</span>
                                    </div>
                                @endif
                                @if (!empty($row['harvests']) && $row['harvests']->isNotEmpty())
                                    <div class="mt-1 space-y-1">
                                        @foreach ($row['harvests'] as $hrv)
                                            <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-100 text-amber-900 border border-amber-300 text-[11px] font-bold">
                                                <svg class="w-3 h-3 text-amber-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18c-2 2-3 5-3 9 0 3.5 1 6.5 3 9m0-18c2 2 3 5 3 9 0 3.5-1 6.5-3 9M6.5 7.5c2 1 4.5 1.5 5.5 1.5m-5.5 5c2 1 4.5 1.5 5.5 1.5m11-6.5c-2 1-4.5 1.5-5.5 1.5m5.5 5c-2 1-4.5 1.5-5.5 1.5"/>
                                                </svg>
                                                <span>Panen ke-{{ $hrv->panen_ke }}</span>
                                                @if ($hrv->total_panen)
                                                    <span class="text-amber-800 font-medium">({{ $hrv->total_panen }})</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>

                            {{-- 3. Kolom KEGIATAN --}}
                            <td class="py-3 px-4 align-top border-b border-r border-gray-300 {{ $isToday ? 'bg-[#dcfce7] border-b-[#86efac] border-r-emerald-300 text-emerald-950' : ($isTomorrow ? 'bg-[#fffbeb] border-b-[#fde68a]' : ($isPlantingDay ? 'bg-[#f0fdf4] border-b-[#a7f3d0]' : 'bg-white group-hover:bg-gray-50/50 border-b-gray-200')) }}">
                                @if ($hasAct)
                                    <div class="space-y-2">
                                        @if ($isPlantingDay)
                                            <div class="text-emerald-800 font-bold flex items-center gap-1.5 pb-1 border-b border-gray-100">
                                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12m0 0C12 7.58 8.42 4 4 4c0 4.42 3.58 8 8 8zm0 0c0-4.42 3.58-8 8-8 0 4.42-3.58 8-8 8z"/>
                                                </svg>
                                                <span>{{ $crop->is_hss ? 'Menyemai Bibit' : 'Menanam Bibit' }}</span>
                                            </div>
                                        @endif
                                        @foreach ($row['activities'] as $act)
                                            @php
                                                $isDone = $act->status === 'Selesai';
                                            @endphp
                                            <div id="activity-item-{{ $act->id }}" class="flex items-start justify-between gap-2 p-1.5 rounded-lg {{ $isToday ? 'bg-white/90 border border-emerald-300 shadow-xs' : ($isDone ? 'bg-gray-100/80 text-text-muted' : 'bg-white border border-gray-200') }}">
                                                <div class="min-w-0 flex-1 flex items-start gap-2">
                                                    {{-- Tombol Toggle Status Selesai / Belum --}}
                                                    <button type="button"
                                                            onclick="toggleActivityStatus({{ $act->id }})"
                                                            title="{{ $isDone ? 'Status: Selesai. Klik untuk batalkan.' : 'Status: Belum. Klik untuk tandai Selesai.' }}"
                                                            class="w-5 h-5 mt-0.5 rounded-md flex items-center justify-center transition-all cursor-pointer shrink-0 {{ $isDone ? 'bg-emerald-600 border-2 border-emerald-600 text-white shadow-2xs hover:bg-emerald-700' : 'border-2 border-gray-300 hover:border-emerald-500 hover:bg-emerald-50 text-transparent hover:text-emerald-600' }}">
                                                        <svg class="w-3.5 h-3.5 {{ $isDone ? 'block' : 'opacity-0 hover:opacity-100' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                                        </svg>
                                                    </button>

                                                    <div class="min-w-0 flex-1">
                                                        <span class="font-semibold text-xs sm:text-sm {{ $isDone ? 'line-through text-gray-400' : 'text-gray-900' }} break-words">
                                                            {{ $act->nama_kegiatan }}
                                                        </span>
                                                    </div>
                                                </div>

                                                {{-- Tombol Edit / Hapus Kegiatan --}}
                                                <div class="flex items-center gap-1 shrink-0 opacity-80 group-hover:opacity-100">
                                                    <button type="button"
                                                            onclick="openEditActivityModal({{ $act->id }}, '{{ addslashes($act->nama_kegiatan) }}', {{ $act->target_hst }}, '{{ $row['date']->toDateString() }}', `{{ addslashes($act->aplikasi_obat ?? '') }}`, `{{ addslashes($act->sasaran ?? '') }}`, `{{ addslashes($act->keterangan ?? $act->catatan ?? '') }}`, {{ json_encode($act->foto_urls) }}, {{ (float) ($act->jumlah_tank ?? 1) }}, {{ (float) ($act->total_biaya_obat ?? 0) }}, '{{ $act->metode_aplikasi ?? 'Semprot' }}', {{ (float) ($act->populasi_target ?? ($crop->numeric_populasi ?? 0)) }}, {{ $act->dosis_per_tanaman !== null ? (float) $act->dosis_per_tanaman : 'null' }}, {{ $act->wadah_kocor !== null ? (int) $act->wadah_kocor : 'null' }}, {{ $act->takaran_tabur ? "'".addslashes($act->takaran_tabur)."'" : 'null' }})"
                                                            title="Edit kegiatan"
                                                            class="p-1 rounded hover:bg-gray-200 text-text-secondary">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                                        </svg>
                                                    </button>
                                                    <form method="POST"
                                                          action="/kalender-hst/kegiatan/{{ $act->id }}"
                                                          data-confirm-delete="{{ $act->nama_kegiatan }}"
                                                          data-confirm-title="Hapus Kegiatan?">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" title="Hapus kegiatan dan file foto fisiknya" class="p-1 rounded hover:bg-red-100 text-red-500">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if ($isActiveCrop)
                                            <button type="button"
                                                    onclick="openAddActivityModal({{ $row['hst'] }}, '{{ $row['date']->toDateString() }}')"
                                                    class="mt-1 text-[11px] font-semibold text-primary hover:underline inline-flex items-center gap-0.5 opacity-80 hover:opacity-100 cursor-pointer">
                                                <span>Catat lagi</span>
                                            </button>
                                        @endif
                                    </div>
                                @elseif ($isPlantingDay)
                                    <div class="space-y-1.5">
                                        <div class="text-emerald-800 font-bold flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12m0 0C12 7.58 8.42 4 4 4c0 4.42 3.58 8 8 8zm0 0c0-4.42 3.58-8 8-8 0 4.42-3.58 8-8 8z"/>
                                            </svg>
                                            <span>{{ $crop->is_hss ? 'Menyemai Bibit' : 'Menanam Bibit' }}</span>
                                        </div>
                                        @if ($isActiveCrop)
                                            <button type="button"
                                                    onclick="openAddActivityModal({{ $row['hst'] }}, '{{ $row['date']->toDateString() }}')"
                                                    class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-md text-emerald-800 bg-emerald-50/70 hover:bg-emerald-100 border border-emerald-200 shadow-2xs transition-colors cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                                <span>Catat</span>
                                            </button>
                                        @endif
                                    </div>
                                @endif

                                @if (!empty($row['harvests']) && $row['harvests']->isNotEmpty())
                                    <div class="space-y-1.5 {{ $hasAct || $isPlantingDay ? 'mt-2 pt-2 border-t border-gray-200' : '' }}">
                                        @foreach ($row['harvests'] as $hrv)
                                            <div class="p-2 rounded-lg bg-amber-50/90 border border-amber-200 text-xs text-amber-950">
                                                <div class="font-bold flex items-center justify-between gap-2 flex-wrap">
                                                    <span class="flex items-center gap-1.5">
                                                        <svg class="w-3.5 h-3.5 text-amber-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18c-2 2-3 5-3 9 0 3.5 1 6.5 3 9m0-18c2 2 3 5 3 9 0 3.5-1 6.5-3 9M6.5 7.5c2 1 4.5 1.5 5.5 1.5m-5.5 5c2 1 4.5 1.5 5.5 1.5m11-6.5c-2 1-4.5 1.5-5.5 1.5m5.5 5c-2 1-4.5 1.5-5.5 1.5"/>
                                                        </svg>
                                                        <span>Panen ke-{{ $hrv->panen_ke }}</span>
                                                        @if ($hrv->total_panen)
                                                             <span class="text-amber-800 font-semibold">: {{ $hrv->total_panen }}</span>
                                                        @endif
                                                    </span>
                                                    <div class="flex items-center gap-1.5 text-[11px]">
                                                        @if ($hrv->numeric_harga_kotor > 0)
                                                            <span class="text-emerald-800 font-extrabold bg-emerald-100/70 px-1.5 py-0.5 rounded border border-emerald-300">
                                                                Kotor: {{ $hrv->formatted_harga_kotor }}
                                                            </span>
                                                        @elseif ($hrv->harga_panen)
                                                            <span class="text-emerald-700 font-semibold">{{ str_starts_with($hrv->harga_panen, 'Rp') ? $hrv->harga_panen : 'Rp ' . $hrv->harga_panen }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                @if ($hrv->numeric_total_biaya > 0 || $hrv->numeric_pendapatan_bersih != 0)
                                                    <div class="mt-1.5 pt-1.5 border-t border-amber-200/60 flex items-center gap-1.5 flex-wrap text-[10px]">
                                                        @if ($hrv->numeric_ongkos_panen > 0)
                                                            <span class="px-1.5 py-0.5 rounded bg-white text-gray-700 border border-gray-200">Ongkos: {{ $hrv->formatted_ongkos_panen }}</span>
                                                        @endif
                                                        @if ($hrv->numeric_modal_benih > 0)
                                                            <span class="px-1.5 py-0.5 rounded bg-white text-gray-700 border border-gray-200">Benih: {{ $hrv->formatted_modal_benih }}</span>
                                                        @endif
                                                        @if ($hrv->numeric_biaya_obat > 0)
                                                            <span class="px-1.5 py-0.5 rounded bg-white text-gray-700 border border-gray-200">Obat: {{ $hrv->formatted_biaya_obat }}</span>
                                                        @endif
                                                        @if ($hrv->numeric_pendapatan_bersih != 0)
                                                            <span class="px-1.5 py-0.5 rounded border {{ $hrv->numeric_pendapatan_bersih >= 0 ? 'bg-emerald-100/80 text-emerald-900 border-emerald-300 font-extrabold' : 'bg-rose-100/80 text-rose-900 border-rose-300 font-extrabold' }}">
                                                                Bersih: {{ $hrv->formatted_pendapatan_bersih }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endif
                                                @if ($hrv->catatan)
                                                    <p class="text-[11px] text-amber-800 mt-0.5 italic">{{ $hrv->catatan }}</p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @if ($isActiveCrop && ! $hasAct && ! $isPlantingDay)
                                    <button type="button"
                                            onclick="openAddActivityModal({{ $row['hst'] }}, '{{ $row['date']->toDateString() }}')"
                                            class="{{ $isToday ? 'inline-flex font-bold text-emerald-800 bg-white px-2.5 py-1 rounded-md border border-emerald-300 shadow-xs' : 'inline-flex items-center gap-1 text-xs font-semibold px-2 py-1 rounded-md text-emerald-800 bg-emerald-50/70 hover:bg-emerald-100 border border-emerald-200 shadow-2xs transition-colors' }} cursor-pointer {{ !empty($row['harvests']) && $row['harvests']->isNotEmpty() ? 'mt-2' : '' }}">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                        <span>Catat</span>
                                    </button>
                                @endif
                            </td>

                            {{-- 4. Kolom APLIKASI OBAT (Berstruktur & Rapi) --}}
                            <td class="py-3 px-4 align-top leading-relaxed border-b border-r border-gray-300 {{ $isToday ? 'bg-[#dcfce7] border-b-[#86efac] border-r-emerald-300 text-emerald-950 font-medium' : ($isTomorrow ? 'bg-[#fffbeb] border-b-[#fde68a] text-gray-800' : ($isPlantingDay ? 'bg-[#f0fdf4] border-b-[#a7f3d0] text-gray-800' : 'bg-white group-hover:bg-gray-50/50 border-b-gray-200 text-gray-800')) }}">
                                @if ($hasAct)
                                    <div class="space-y-2.5">
                                        @foreach ($row['activities'] as $act)
                                            @php
                                                $hasObatOrBiaya = !empty($act->aplikasi_obat) || ($act->total_biaya_obat && $act->total_biaya_obat > 0);
                                            @endphp
                                            <div>
                                                @if ($hasObatOrBiaya)
                                                    @if ($act->aplikasi_obat)
                                                        @php
                                                            $rawObat = $act->aplikasi_obat;
                                                            // Pecah berdasarkan koma jika ada multi-obat
                                                            $obatItems = array_filter(array_map('trim', explode(',', $rawObat)));
                                                        @endphp
                                                        @if (count($obatItems) > 1)
                                                            <div class="space-y-1.5 obat-group-container">
                                                                @foreach ($obatItems as $oIdx => $oItem)
                                                                    @php
                                                                        $itemText = $oItem;
                                                                        $itemPrice = null;
                                                                        if (preg_match('/^(.*?)\s*\((Rp\s*[\d.,]+)\)$/i', $oItem, $mPrice)) {
                                                                            $itemText = trim($mPrice[1]);
                                                                            $itemPrice = trim($mPrice[2]);
                                                                        }
                                                                    @endphp
                                                                    <div class="obat-item-row text-xs leading-snug flex items-start gap-1.5 {{ $oIdx >= 2 ? 'obat-extra-item hidden' : '' }}">
                                                                        <span class="text-emerald-600 font-bold shrink-0 mt-0.5">•</span>
                                                                        <div class="min-w-0 flex flex-wrap items-center gap-1">
                                                                            <span class="obat-item-name font-medium {{ $isToday ? 'text-emerald-950 font-semibold' : 'text-gray-900' }} break-words">{{ $itemText }}</span>
                                                                            @if ($itemPrice)
                                                                                <span class="obat-item-price inline-block px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100/90 text-emerald-800 border border-emerald-300 whitespace-nowrap">{{ $itemPrice }}</span>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                                @if (count($obatItems) > 2)
                                                                    @php
                                                                        $dosisTanamanLabel = '';
                                                                        if ($act->metode_aplikasi === 'Kocor' && $act->dosis_per_tanaman) {
                                                                            $dosisTanamanLabel = (float) $act->dosis_per_tanaman . ' ml/' . $crop->populasi_unit_label;
                                                                        } elseif ($act->metode_aplikasi === 'Tabur' && $act->formatted_tabur) {
                                                                            $dosisTanamanLabel = $act->formatted_tabur;
                                                                        }
                                                                    @endphp
                                                                    <button type="button"
                                                                            onclick="openObatDetailModal(this)"
                                                                            data-activity-title="{{ $act->nama_kegiatan }}"
                                                                            data-hst-label="{{ $row['hst'] }} {{ $labelCode }} • {{ $row['date']->locale('id')->isoFormat('dddd, DD MMM YYYY') }}"
                                                                            data-metode="{{ $act->metode_aplikasi ?? 'Semprot' }}"
                                                                            data-tank="{{ $act->jumlah_tank ? $act->formatted_jumlah_tank : '' }}"
                                                                            data-wadah-kocor="{{ $act->metode_aplikasi === 'Kocor' && $act->formatted_kocor ? $act->formatted_kocor : '' }}"
                                                                            data-dosis-tanaman="{{ $dosisTanamanLabel }}"
                                                                            data-total-biaya="{{ $act->total_biaya_obat ? $act->formatted_total_biaya_obat : '' }}"
                                                                            data-biaya-populasi="{{ $act->formatted_biaya_per_populasi ?? '' }}"
                                                                            class="inline-flex items-center gap-1 mt-1 px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/90 text-[11px] font-bold text-emerald-800 hover:text-emerald-950 transition-colors cursor-pointer shadow-2xs">
                                                                        <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/>
                                                                        </svg>
                                                                        <span>Lihat semua ({{ count($obatItems) }} obat)</span>
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        @else
                                                            @php
                                                                $singleText = $rawObat;
                                                                $singlePrice = null;
                                                                if (preg_match('/^(.*?)\s*\((Rp\s*[\d.,]+)\)$/i', $rawObat, $mPrice)) {
                                                                    $singleText = trim($mPrice[1]);
                                                                    $singlePrice = trim($mPrice[2]);
                                                                }
                                                            @endphp
                                                            <div class="text-xs font-medium leading-relaxed {{ $isToday ? 'text-emerald-950 font-semibold' : 'text-gray-900' }} break-words flex flex-wrap items-center gap-1">
                                                                <span>{{ $singleText }}</span>
                                                                @if ($singlePrice)
                                                                    <span class="inline-block px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100/90 text-emerald-800 border border-emerald-300 whitespace-nowrap">{{ $singlePrice }}</span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    @endif

                                                    @if ($act->metode_aplikasi === 'Kocor' || $act->metode_aplikasi === 'Tabur' || ($act->jumlah_tank && (float) $act->jumlah_tank !== 1.0) || ($act->aplikasi_obat && $act->jumlah_tank) || $act->total_biaya_obat)
                                                        <div class="flex items-center gap-1.5 flex-wrap {{ $act->aplikasi_obat ? 'mt-1.5 pt-1 border-t border-emerald-100/60' : '' }}">
                                                            @if ($act->metode_aplikasi === 'Kocor')
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200" title="Metode Kocor">
                                                                    <span>🪣 Kocor @if ($act->formatted_kocor) • {{ $act->formatted_kocor }} @elseif ($act->dosis_per_tanaman) ({{ (float) $act->dosis_per_tanaman }} ml/{{ $crop->populasi_unit_label }}) @endif</span>
                                                                </span>
                                                            @elseif ($act->metode_aplikasi === 'Tabur')
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-orange-50 text-orange-800 border border-orange-200" title="Metode Tabur">
                                                                    <span>🌾 Tabur @if ($act->formatted_tabur) • {{ $act->formatted_tabur }} @endif</span>
                                                                </span>
                                                            @elseif ($act->jumlah_tank)
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-200" title="Jumlah tank semprot">
                                                                    <svg class="w-3 h-3 text-blue-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                                                    </svg>
                                                                    <span>{{ $act->formatted_jumlah_tank }}</span>
                                                                </span>
                                                            @endif
                                                            @if ($act->total_biaya_obat)
                                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100/90 text-emerald-900 border border-emerald-300" title="Total biaya obat kegiatan ini">
                                                                    <svg class="w-3 h-3 text-emerald-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                                    </svg>
                                                                    <span>Total: {{ $act->formatted_total_biaya_obat }}</span>
                                                                </span>
                                                                @if ($act->formatted_biaya_per_populasi)
                                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-800 border border-teal-200" title="Biaya per {{ $crop->populasi_unit_label }}: {{ $act->formatted_total_biaya_obat }} ÷ {{ $crop->formatted_populasi_label }}">
                                                                        <span>{{ $act->formatted_biaya_per_populasi }}</span>
                                                                    </span>
                                                                @endif
                                                            @endif
                                                        </div>
                                                    @endif
                                                @else
                                                    <span class="{{ $isToday ? 'text-emerald-500' : 'text-gray-300' }}">-</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    @if ($isActiveCrop)
                                        <button type="button"
                                                onclick="openAddActivityModal({{ $row['hst'] }}, '{{ $row['date']->toDateString() }}')"
                                                class="text-xs text-emerald-700 hover:text-emerald-900 font-semibold hover:underline inline-flex items-center gap-1 cursor-pointer"
                                                title="Catat aplikasi obat pada {{ $labelCode }} ini">
                                            <span>+ Tambah Obat</span>
                                        </button>
                                    @else
                                        <span class="{{ $isToday ? 'text-emerald-500' : 'text-gray-300' }}">-</span>
                                    @endif
                                @endif
                            </td>

                            {{-- 5. Kolom SASARAN --}}
                            <td class="py-3 px-4 align-top border-b border-r border-gray-300 {{ $isToday ? 'bg-[#dcfce7] border-b-[#86efac] border-r-emerald-300 text-emerald-950' : ($isTomorrow ? 'bg-[#fffbeb] border-b-[#fde68a] text-gray-800' : ($isPlantingDay ? 'bg-[#f0fdf4] border-b-[#a7f3d0] text-gray-800' : 'bg-white group-hover:bg-gray-50/50 border-b-gray-200 text-gray-800')) }}">
                                @if ($hasAct)
                                    <div class="space-y-2">
                                        @foreach ($row['activities'] as $act)
                                            <div>
                                                @if ($act->sasaran)
                                                    <span class="inline-block px-2 py-0.5 rounded {{ $isToday ? 'bg-white/90 text-emerald-900 font-semibold border border-emerald-300' : 'bg-gray-100 text-gray-800 text-xs font-medium' }} break-words max-w-[200px]">
                                                        {{ $act->sasaran }}
                                                    </span>
                                                @else
                                                    <span class="{{ $isToday ? 'text-emerald-500' : 'text-gray-300' }}">-</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="{{ $isToday ? 'text-emerald-500' : 'text-gray-300' }}">-</span>
                                @endif
                            </td>

                            {{-- 6. Kolom KETERANGAN (Expandable jika Panjang) --}}
                            <td class="py-3 px-4 align-top border-b border-gray-300 {{ $isToday ? 'bg-[#dcfce7] border-b-[#86efac] text-emerald-950 font-medium' : ($isTomorrow ? 'bg-[#fffbeb] border-b-[#fde68a] text-gray-800' : ($isPlantingDay ? 'bg-[#f0fdf4] border-b-[#a7f3d0] text-gray-800' : 'bg-white group-hover:bg-gray-50/50 border-b-gray-200 text-gray-800')) }}">
                                @if ($isPlantingDay)
                                    <div class="font-bold text-emerald-800 flex items-center gap-1.5">
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-100 border border-emerald-300 text-emerald-900">
                                            {{ $crop->is_hss ? 'Hari Semai' : 'Hari Menanam' }}
                                        </span>
                                    </div>
                                    @if ($crop->catatan)
                                        <p class="text-xs text-text-muted mt-1 italic break-words">{{ $crop->catatan }}</p>
                                    @endif
                                @elseif ($hasAct)
                                    <div class="space-y-2">
                                        @foreach ($row['activities'] as $act)
                                            @php
                                                $ket = $act->keterangan ?? $act->catatan;
                                            @endphp
                                            @if ($ket)
                                                <div class="text-xs leading-relaxed {{ $isToday ? 'text-emerald-950 font-medium' : 'text-gray-700' }}">
                                                    <div class="{{ strlen($ket) > 80 ? 'line-clamp-2' : '' }} break-words transition-all">
                                                        {{ $ket }}
                                                    </div>
                                                    @if (strlen($ket) > 80)
                                                        <button type="button"
                                                                onclick="toggleLineClamp(this)"
                                                                class="text-[10px] text-emerald-700 hover:text-emerald-900 font-bold underline mt-0.5 block cursor-pointer">
                                                            Selengkapnya...
                                                        </button>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="{{ $isToday ? 'text-emerald-500' : 'text-gray-300' }}">-</span>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <span class="{{ $isToday ? 'text-emerald-500' : 'text-gray-300' }}">-</span>
                                @endif
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- ── Footer Bar / Load More {{ $labelCode }} ── --}}
        <div class="p-4 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="text-text-muted">
                @if ($isActiveCrop && $maxRowHst > $currentHst + 1)
                    Menampilkan baris {{ $labelCode }} 0 sampai {{ $labelCode }} {{ $maxRowHst }} <span class="text-gray-400 font-normal">(Hari ini: {{ $labelCode }} {{ $currentHst }}, Besok: {{ $labelCode }} {{ $currentHst + 1 }})</span>.
                @elseif ($isActiveCrop)
                    Menampilkan baris {{ $labelCode }} 0 sampai besok ({{ $labelCode }} {{ $maxRowHst }}).
                @else
                    Menampilkan baris {{ $labelCode }} 0 sampai selesai ({{ $labelCode }} {{ $maxRowHst }}).
                @endif
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                @if ($isActiveCrop)
                    @if ($maxRowHst > $currentHst + 1)
                        <a href="{{ $cropRoute }}?limit_hst=reset"
                           class="px-3.5 py-1.5 rounded-lg border border-amber-300 bg-amber-50 hover:bg-amber-100 font-semibold text-amber-800 transition-colors shadow-xs"
                           title="Kembalikan batas tampilan kalender ke besok ({{ $labelCode }} {{ $currentHst + 1 }})">
                            ↺ Reset ke Besok ({{ $labelCode }} {{ $currentHst + 1 }})
                        </a>
                    @endif
                    <a href="{{ $cropRoute }}?limit_hst={{ $maxRowHst + 15 }}#hst-row-{{ $maxRowHst }}"
                       class="px-3.5 py-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 font-semibold text-gray-800 transition-colors shadow-xs">
                        + Tambah 15 Baris {{ $labelCode }}
                    </a>
                    <a href="{{ $cropRoute }}?limit_hst=120#hst-row-{{ $maxRowHst }}"
                       class="px-3.5 py-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 font-semibold text-gray-800 transition-colors shadow-xs">
                        Tampilkan 120 {{ $labelCode }} (1 Musim Penuh)
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: TAMBAH KEGIATAN (KEGIATAN, OBAT, SASARAN, KETERANGAN) --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-add-activity"
     onclick="if(event.target === this) closeModal('modal-add-activity')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-xl w-full shadow-2xl border border-gray-200 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-clip animate-slide-up">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        {{-- Header Modal (Fixed / Diam tidak ikut ter-scroll) --}}
        <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 bg-white shrink-0">
            <div>
                <h3 class="text-base font-bold text-gray-900">Catat Log Kegiatan Perawatan</h3>
                <p class="text-xs text-text-muted mt-0.5">Komoditas: {{ $crop->nama_tanaman }} ({{ $crop->varietas ?? 'Tanpa Varietas' }})</p>
            </div>
            <button type="button" onclick="closeModal('modal-add-activity')" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer" title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Form & Scrollable Body --}}
        <form id="form-add-activity" method="POST" action="{{ $cropRoute }}/kegiatan" enctype="multipart/form-data" class="flex-1 flex flex-col min-h-0">
            @csrf
            <input type="hidden" name="redirect_to" value="show">

            {{-- Area Scrollable Konten Form --}}
            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">

            {{-- Synchronized HST and Date --}}
            <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="add-target-hst" class="block text-xs font-semibold text-emerald-950 mb-1">
                            Target {{ $labelCode }} ({{ $labelHari }})
                        </label>
                        <div class="relative flex items-center">
                            <input type="number"
                                   id="add-target-hst"
                                   name="target_hst"
                                   min="0"
                                   value="{{ $currentHst }}"
                                   oninput="syncFromHst('add')"
                                   class="field-input w-full px-3 py-2 rounded-xl border border-emerald-300 text-sm font-mono font-bold text-emerald-950 bg-white focus:border-primary">
                            <span class="absolute right-3 text-xs font-mono font-semibold text-emerald-700">{{ $labelCode }}</span>
                        </div>
                    </div>

                    <div>
                        <label for="add-tanggal-kegiatan" class="block text-xs font-semibold text-emerald-950 mb-1">
                            Tanggal Kalender
                        </label>
                        <input type="date"
                               id="add-tanggal-kegiatan"
                               name="tanggal_kegiatan"
                               value="{{ now()->toDateString() }}"
                               oninput="syncFromDate('add')"
                               class="field-input w-full px-3 py-2 rounded-xl border border-emerald-300 text-sm bg-white focus:border-primary">
                    </div>
                </div>
                <p class="text-[11px] text-emerald-800">
                    {{ $labelCode }} 0 = {{ $labelTanggal }} ({{ $crop->tanggal_tanam->format('d-m-Y') }}). Mengubah tanggal atau {{ $labelCode }} akan sinkron otomatis.
                </p>
            </div>

            {{-- Nama Kegiatan --}}
            <div>
                <label for="add-nama-kegiatan" class="block text-xs font-semibold text-gray-900 mb-1">
                    Nama Kegiatan <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="text"
                           id="add-nama-kegiatan"
                           name="nama_kegiatan"
                           placeholder="Contoh: Nyemprot, Pemupukan Susulan, Kocor, Penyiangan"
                           required
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                </div>
            </div>

            {{-- Aplikasi Obat & Dosis (Manual) --}}
            <div class="rounded-2xl border border-emerald-200/90 bg-emerald-50/40 p-3 sm:p-4 space-y-3" id="add-obat-section">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <div>
                            <label class="block text-xs font-bold text-emerald-950 uppercase tracking-wider">
                                Aplikasi Obat & Dosis
                            </label>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="addObatRow('add')"
                                id="add-btn-add-mix"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-2xs transition-all cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            <span>Tambah Obat</span>
                        </button>
                    </div>
                </div>

                {{-- Pilihan 3 Metode Aplikasi Sebelum Dosis Obat: Semprot, Kocor, Tabur --}}
                <div class="p-2.5 rounded-xl bg-white border border-emerald-200/90 shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-800 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                            </svg>
                            <span>Metode Aplikasi</span>
                        </span>
                        <span id="add-metode-badge" class="text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full">Semprot</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-1">
                        <label class="relative block cursor-pointer">
                            <input type="radio" name="metode_aplikasi" value="Semprot" checked onchange="setMetodeAplikasi('add', 'Semprot')" class="sr-only peer">
                            <div class="py-2 px-2 text-center rounded-xl border border-gray-200 bg-gray-50/70 peer-checked:bg-emerald-600 peer-checked:border-emerald-600 peer-checked:text-white font-bold text-xs text-gray-700 transition-all shadow-2xs flex flex-col sm:flex-row items-center justify-center gap-1">
                                <span>🌧️</span>
                                <span>Semprot</span>
                            </div>
                        </label>
                        <label class="relative block cursor-pointer">
                            <input type="radio" name="metode_aplikasi" value="Kocor" onchange="setMetodeAplikasi('add', 'Kocor')" class="sr-only peer">
                            <div class="py-2 px-2 text-center rounded-xl border border-gray-200 bg-gray-50/70 peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-xs text-gray-700 transition-all shadow-2xs flex flex-col sm:flex-row items-center justify-center gap-1">
                                <span>🪣</span>
                                <span>Kocor</span>
                            </div>
                        </label>
                        <label class="relative block cursor-pointer">
                            <input type="radio" name="metode_aplikasi" value="Tabur" onchange="setMetodeAplikasi('add', 'Tabur')" class="sr-only peer">
                            <div class="py-2 px-2 text-center rounded-xl border border-gray-200 bg-gray-50/70 peer-checked:bg-orange-600 peer-checked:border-orange-600 peer-checked:text-white font-bold text-xs text-gray-700 transition-all shadow-2xs flex flex-col sm:flex-row items-center justify-center gap-1">
                                <span>🌾</span>
                                <span>Tabur</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Interactive Rows Container --}}
                <div id="add-obat-rows-container" class="space-y-2.5"></div>

                {{-- Kontrol Multiplier: Jumlah Tank (Semprot) vs Wadah/Populasi (Kocor / Tabur) --}}
                <div class="rounded-xl border border-emerald-200 bg-white p-3 space-y-2.5 shadow-2xs">
                    {{-- 1. Blok Kontrol Tank (Semprot) --}}
                    <div id="add-tank-control-wrapper" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <div class="space-y-0.5 min-w-0">
                            <label for="add-jumlah-tank" class="text-xs font-bold text-gray-900 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                                <span>Jumlah Tank Semprot</span>
                            </label>
                            <p id="add-tank-hint-text" class="text-[11px] text-gray-500">
                                Pilih 1 Tank atau 1/2 Tank, atau sesuaikan jumlah tangki (±16L).
                            </p>
                        </div>
                        <div class="shrink-0 flex flex-wrap items-center gap-2">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button"
                                        id="add-tank-preset-1"
                                        onclick="setTank('add', 1)"
                                        class="px-2.5 py-1.5 rounded-xl text-xs font-bold border transition-all cursor-pointer shadow-2xs bg-emerald-600 text-white border-emerald-600">
                                    1 Tank
                                </button>
                                <button type="button"
                                        id="add-tank-preset-half"
                                        onclick="setTank('add', 0.5)"
                                        class="px-2.5 py-1.5 rounded-xl text-xs font-bold border transition-all cursor-pointer shadow-2xs bg-gray-50 text-gray-700 border-gray-300 hover:bg-emerald-50">
                                    1/2 Tank
                                </button>
                            </div>
                            <div class="inline-flex items-center rounded-xl border border-gray-300 bg-gray-50 p-0.5 shadow-2xs">
                                <button type="button"
                                        onclick="stepTank('add', -1)"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg bg-white hover:bg-gray-200 text-gray-700 font-bold border border-gray-200 text-sm cursor-pointer transition-colors shadow-2xs"
                                        title="Kurangi 1 tank">
                                    −
                                </button>
                                <input type="number"
                                       id="add-jumlah-tank"
                                       name="jumlah_tank"
                                       value="1"
                                       min="0.1"
                                       step="any"
                                       class="w-12 text-center font-black text-sm text-gray-900 bg-transparent border-0 focus:ring-0 focus:outline-none p-0"
                                       oninput="updateObatSummary('add')">
                                <span class="text-xs font-bold text-gray-500 pr-1.5">Tank</span>
                                <button type="button"
                                        onclick="stepTank('add', 1)"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg bg-white hover:bg-gray-200 text-gray-700 font-bold border border-gray-200 text-sm cursor-pointer transition-colors shadow-2xs"
                                        title="Tambah 1 tank">
                                    +
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Blok Wadah Kocor & Populasi (Kocor & Tabur) --}}
                    <div id="add-populasi-control-wrapper" class="hidden flex flex-col gap-2.5 p-3 rounded-xl bg-amber-50/90 border border-amber-200 shadow-2xs">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="space-y-0.5 min-w-0">
                                <label for="add-kocor-jumlah-wadah" id="add-dosis-per-tanaman-label" class="text-xs font-bold text-amber-950 flex items-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                    </svg>
                                    <span id="add-dosis-per-tanaman-title">Wadah &amp; Jumlah Larutan Kocor</span>
                                </label>
                                <p id="add-populasi-hint-text" class="text-[11px] text-amber-800">
                                    Pilih kapasitas wadah kocor dan jumlah wadah untuk populasi ({{ $crop->numeric_populasi }} {{ $crop->populasi_unit_label }}).
                                </p>
                            </div>
                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-amber-300 bg-white shadow-2xs font-bold text-xs text-amber-950 shrink-0 self-start sm:self-auto" title="Populasi tanaman otomatis dari data komoditas">
                                <span class="text-[10px] text-gray-500 font-medium">Populasi:</span>
                                <span class="font-extrabold text-amber-950">{{ $crop->populasi ?: ($crop->numeric_populasi . ' ' . $crop->populasi_unit_label) }}</span>
                            </div>
                        </div>

                        {{-- Input Tersembunyi: Otomatis Mengambil Populasi Tanaman --}}
                        <input type="hidden"
                               id="add-populasi-target"
                               name="populasi_target"
                               value="{{ (float) ($crop->numeric_populasi ?: 1) }}">

                        {{-- Pilihan Wadah & Jumlah Wadah (Khusus Metode Kocor) --}}
                        <div id="add-kocor-wadah-controls" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pt-1 border-t border-amber-200/70">
                            <div class="grid grid-cols-3 gap-1.5 flex-1">
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="wadah_kocor" value="150" checked onchange="updateObatSummary('add')" class="sr-only peer">
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        150L <span class="font-normal opacity-90">(Besar)</span>
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="wadah_kocor" value="60" onchange="updateObatSummary('add')" class="sr-only peer">
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        60L <span class="font-normal opacity-90">(Sedang)</span>
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="wadah_kocor" value="15" onchange="updateObatSummary('add')" class="sr-only peer">
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        15L <span class="font-normal opacity-90">(Galon)</span>
                                    </div>
                                </label>
                            </div>
                            <div class="shrink-0 flex items-center justify-between sm:justify-end gap-2">
                                <span class="text-[11px] font-bold text-amber-900">Jumlah:</span>
                                <div class="inline-flex items-center rounded-xl border border-amber-300 bg-white p-0.5 shadow-2xs">
                                    <button type="button"
                                            onclick="stepKocorWadah('add', -1)"
                                            class="w-7 h-7 flex items-center justify-center rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-900 font-bold border border-amber-200 text-sm cursor-pointer transition-colors"
                                            title="Kurangi jumlah wadah">
                                        −
                                    </button>
                                    <input type="number"
                                           id="add-kocor-jumlah-wadah"
                                           name="jumlah_tank"
                                           value="1"
                                           min="0.5"
                                           step="any"
                                           disabled
                                           class="w-11 text-center font-black text-sm text-gray-900 bg-transparent border-0 focus:ring-0 focus:outline-none p-0"
                                           oninput="updateObatSummary('add')">
                                    <span class="text-[11px] font-bold text-amber-900 pr-1.5">Wadah</span>
                                    <button type="button"
                                            onclick="stepKocorWadah('add', 1)"
                                            class="w-7 h-7 flex items-center justify-center rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-900 font-bold border border-amber-200 text-sm cursor-pointer transition-colors"
                                            title="Tambah jumlah wadah">
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Pilihan Takaran Air per Tanaman (Khusus Metode Kocor) --}}
                        <div id="add-kocor-dosis-per-tanaman-controls" class="pt-1.5 border-t border-amber-200/70 space-y-1.5">
                            <span class="block text-[11px] font-bold text-amber-900">Takaran Kocor per {{ ucfirst($crop->populasi_unit_label) }}</span>
                            <div class="grid grid-cols-3 gap-1.5">
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="dosis_per_tanaman" value="100" onchange="updateObatSummary('add')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        100 ml
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="dosis_per_tanaman" value="150" onchange="updateObatSummary('add')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        150 ml
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="dosis_per_tanaman" value="200" checked onchange="updateObatSummary('add')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        200 ml
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Pilihan Takaran Sendok per Tanaman (Khusus Metode Tabur) --}}
                        <div id="add-tabur-takaran-controls" class="hidden pt-1.5 border-t border-amber-200/70 space-y-1.5">
                            <span class="block text-[11px] font-bold text-amber-900">Takaran Tabur per {{ ucfirst($crop->populasi_unit_label) }}</span>
                            <div class="grid grid-cols-2 gap-1.5">
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="takaran_tabur" value="1_sdm_rata" checked onchange="updateObatSummary('add')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-orange-600 peer-checked:border-orange-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        1 sdm <span class="font-normal opacity-90">(Rata)</span>
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="takaran_tabur" value="1_sdm_munjung" onchange="updateObatSummary('add')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-orange-600 peer-checked:border-orange-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        1 sdm <span class="font-normal opacity-90">(Munjung)</span>
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="takaran_tabur" value="1_sdt_rata" onchange="updateObatSummary('add')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-orange-600 peer-checked:border-orange-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        1 sdt <span class="font-normal opacity-90">(Rata)</span>
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="takaran_tabur" value="1_sdt_munjung" onchange="updateObatSummary('add')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-orange-600 peer-checked:border-orange-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        1 sdt <span class="font-normal opacity-90">(Munjung)</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div id="add-dosis-air-kocor-wrapper" class="hidden">
                            <span id="add-dosis-per-tanaman-unit" class="hidden">ml / {{ $crop->populasi_unit_label }}</span>
                        </div>
                    </div>

                    {{-- Total Biaya Obat (Input Manual) & Biaya per Populasi --}}
                    <div id="add-obat-total-bar" class="p-3 sm:p-3.5 rounded-xl bg-gradient-to-br from-emerald-50/90 to-teal-50/90 border border-emerald-200/90 shadow-2xs space-y-2.5 text-xs">
                        <div class="flex items-center justify-between pb-1.5 border-b border-emerald-200/70">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-950">Biaya Obat & Pembagian Populasi</span>
                            <div class="flex items-center gap-1.5">
                                <span id="add-obat-tank-display" class="text-[10px] font-semibold text-emerald-800">1 Tank</span>
                                <span id="add-obat-count-badge" class="text-[10px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full font-bold">0 Item</span>
                            </div>
                        </div>

                        <div>
                            <label for="add-total-biaya-obat-display" class="block text-[11px] font-bold text-emerald-950 mb-1">
                                Total Biaya Obat <span class="text-gray-500 font-normal">(opsional)</span>
                            </label>
                            <div class="flex items-center rounded-xl border border-emerald-300 bg-white overflow-hidden focus-within:border-emerald-600 focus-within:ring-1 focus-within:ring-emerald-500 transition-all">
                                <span class="px-3 py-2 text-xs font-bold text-emerald-800 bg-emerald-50 border-r border-emerald-200 select-none shrink-0">
                                    Rp
                                </span>
                                <input type="text"
                                       id="add-total-biaya-obat-display"
                                       inputmode="numeric"
                                       placeholder="0"
                                       oninput="handleManualBiayaInput('add', this)"
                                       class="w-full px-3 py-2 text-sm font-black text-emerald-950 bg-transparent border-0 focus:outline-none focus:ring-0">
                            </div>
                            <p class="text-[10px] text-gray-500 mt-1">
                                Isi total biaya obat untuk kegiatan ini agar otomatis dibagi ke populasi tanaman dan masuk laporan panen.
                            </p>
                        </div>

                        {{-- Biaya per Batang / Populasi --}}
                        <div id="add-obat-populasi-wrapper" class="pt-2 border-t border-emerald-200/80 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-[11px] font-bold text-teal-900 block">Biaya per Populasi</span>
                                <span class="text-[10px] text-teal-700 block truncate">
                                    @if ($crop->numeric_populasi > 0)
                                        Dibagi {{ $crop->formatted_populasi_label }}
                                    @else
                                        Populasi tanaman belum diatur
                                    @endif
                                </span>
                            </div>
                            <div class="text-right shrink-0 whitespace-nowrap">
                                <span id="add-obat-per-populasi-display" class="font-black text-teal-900 text-sm sm:text-base whitespace-nowrap block leading-tight">Rp 0 / {{ $crop->populasi_unit_label }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Input tersembunyi untuk menyimpan rincian aplikasi_obat dan total_biaya_obat saat submit --}}
                <input type="hidden" id="add-aplikasi-obat" name="aplikasi_obat" value="">
                <input type="hidden" id="add-total-biaya-obat" name="total_biaya_obat" value="">
            </div>

            {{-- Sasaran --}}
            <div>
                <label for="add-sasaran" class="block text-xs font-semibold text-gray-900 mb-1">
                    Sasaran (Hama / Penyakit / Tujuan)
                </label>
                <input type="text"
                       id="add-sasaran"
                       name="sasaran"
                       placeholder="Contoh: Ulat Grayak, Patek / Antraknosa, Pencegahan Jamur"
                       class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
            </div>

            {{-- Keterangan --}}
            <div>
                <label for="add-keterangan" class="block text-xs font-semibold text-gray-900 mb-1">
                    Keterangan (Opsional)
                </label>
                <textarea id="add-keterangan"
                          name="keterangan"
                          rows="2"
                          placeholder="Catatan teknis, takaran air, kondisi tanaman, dsb."
                          class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary"></textarea>
            </div>

            {{-- Status: Tandai Langsung Selesai --}}
            <div class="p-3 rounded-xl border border-emerald-200 bg-emerald-50/60 flex items-center justify-between gap-3">
                <label for="add-status-selesai" class="flex items-center gap-2.5 cursor-pointer text-xs font-bold text-emerald-950 select-none">
                    <input type="hidden" name="status" value="Belum">
                    <input type="checkbox"
                           id="add-status-selesai"
                           name="status"
                           value="Selesai"
                           checked
                           class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-gray-300">
                    <span>Tandai Langsung Selesai</span>
                </label>
                <span class="text-[10px] text-emerald-700 font-medium text-right">Catat sebagai kegiatan selesai</span>
            </div>

            </div>

            {{-- Footer Modal (Fixed / Pinned di bawah) --}}
            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-add-activity')"
                        class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-gray-200 text-text-secondary hover:bg-gray-100 text-xs font-semibold transition-colors cursor-pointer flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-xs hover:shadow-sm transition-all cursor-pointer flex items-center justify-center gap-1.5">
                    Simpan Kegiatan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: EDIT KEGIATAN                                         --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-edit-activity"
     onclick="if(event.target === this) closeModal('modal-edit-activity')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-xl w-full shadow-2xl border border-gray-200 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-clip animate-slide-up">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        {{-- Header Modal (Fixed / Diam tidak ikut ter-scroll) --}}
        <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 bg-white shrink-0">
            <div>
                <h3 class="text-base font-bold text-gray-900">Edit Kegiatan Perawatan</h3>
                <p class="text-xs text-text-muted mt-0.5">Perbarui jadwal atau rincian aplikasi obat</p>
            </div>
            <button type="button" onclick="closeModal('modal-edit-activity')" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer" title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Form & Scrollable Body --}}
        <form id="form-edit-activity" method="POST" action="" enctype="multipart/form-data" class="flex-1 flex flex-col min-h-0">
            @csrf
            @method('PUT')

            {{-- Area Scrollable Konten Form --}}
            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">

            {{-- Synchronized HST and Date --}}
            <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-target-hst" class="block text-xs font-semibold text-emerald-950 mb-1">
                            Target {{ $labelCode }}
                        </label>
                        <div class="relative flex items-center">
                            <input type="number"
                                   id="edit-target-hst"
                                   name="target_hst"
                                   min="0"
                                   required
                                   oninput="syncFromHst('edit')"
                                   class="field-input w-full px-3 py-2 rounded-xl border border-emerald-300 text-sm font-mono font-bold text-emerald-950 bg-white focus:border-primary">
                            <span class="absolute right-3 text-xs font-mono font-semibold text-emerald-700">{{ $labelCode }}</span>
                        </div>
                    </div>

                    <div>
                        <label for="edit-tanggal-kegiatan" class="block text-xs font-semibold text-emerald-950 mb-1">
                            Tanggal Kalender
                        </label>
                        <input type="date"
                               id="edit-tanggal-kegiatan"
                               oninput="syncFromDate('edit')"
                               class="field-input w-full px-3 py-2 rounded-xl border border-emerald-300 text-sm bg-white focus:border-primary">
                    </div>
                </div>
            </div>

            <div>
                <label for="edit-nama-kegiatan" class="block text-xs font-semibold text-gray-900 mb-1">
                    Nama Kegiatan <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="edit-nama-kegiatan"
                       name="nama_kegiatan"
                       required
                       class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
            </div>

            {{-- Aplikasi Obat & Dosis (Edit Mode) --}}
            <div class="rounded-2xl border border-emerald-200/90 bg-emerald-50/40 p-3 sm:p-4 space-y-3" id="edit-obat-section">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <div>
                            <label class="block text-xs font-bold text-emerald-950 uppercase tracking-wider">
                                Aplikasi Obat & Dosis
                            </label>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="addObatRow('edit')"
                                id="edit-btn-add-mix"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-2xs transition-all cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            <span>Tambah Obat</span>
                        </button>
                    </div>
                </div>

                {{-- Pilihan 3 Metode Aplikasi Sebelum Dosis Obat: Semprot, Kocor, Tabur --}}
                <div class="p-2.5 rounded-xl bg-white border border-emerald-200/90 shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-800 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                            </svg>
                            <span>Metode Aplikasi</span>
                        </span>
                        <span id="edit-metode-badge" class="text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full">Semprot</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-1">
                        <label class="relative block cursor-pointer">
                            <input type="radio" name="metode_aplikasi" value="Semprot" checked onchange="setMetodeAplikasi('edit', 'Semprot')" class="sr-only peer">
                            <div class="py-2 px-2 text-center rounded-xl border border-gray-200 bg-gray-50/70 peer-checked:bg-emerald-600 peer-checked:border-emerald-600 peer-checked:text-white font-bold text-xs text-gray-700 transition-all shadow-2xs flex flex-col sm:flex-row items-center justify-center gap-1">
                                <span>🌧️</span>
                                <span>Semprot</span>
                            </div>
                        </label>
                        <label class="relative block cursor-pointer">
                            <input type="radio" name="metode_aplikasi" value="Kocor" onchange="setMetodeAplikasi('edit', 'Kocor')" class="sr-only peer">
                            <div class="py-2 px-2 text-center rounded-xl border border-gray-200 bg-gray-50/70 peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-xs text-gray-700 transition-all shadow-2xs flex flex-col sm:flex-row items-center justify-center gap-1">
                                <span>🪣</span>
                                <span>Kocor</span>
                            </div>
                        </label>
                        <label class="relative block cursor-pointer">
                            <input type="radio" name="metode_aplikasi" value="Tabur" onchange="setMetodeAplikasi('edit', 'Tabur')" class="sr-only peer">
                            <div class="py-2 px-2 text-center rounded-xl border border-gray-200 bg-gray-50/70 peer-checked:bg-orange-600 peer-checked:border-orange-600 peer-checked:text-white font-bold text-xs text-gray-700 transition-all shadow-2xs flex flex-col sm:flex-row items-center justify-center gap-1">
                                <span>🌾</span>
                                <span>Tabur</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Interactive Rows Container --}}
                <div id="edit-obat-rows-container" class="space-y-2.5"></div>

                {{-- Kontrol Multiplier: Jumlah Tank (Semprot) vs Populasi Target (Kocor / Tabur) --}}
                <div class="rounded-xl border border-emerald-200 bg-white p-3 space-y-2.5 shadow-2xs">
                    {{-- 1. Blok Kontrol Tank (Semprot) --}}
                    <div id="edit-tank-control-wrapper" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <div class="space-y-0.5 min-w-0">
                            <label for="edit-jumlah-tank" class="text-xs font-bold text-gray-900 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                                <span>Jumlah Tank Semprot</span>
                            </label>
                            <p id="edit-tank-hint-text" class="text-[11px] text-gray-500">
                                Pilih 1 Tank atau 1/2 Tank, atau sesuaikan jumlah tangki (±16L).
                            </p>
                        </div>
                        <div class="shrink-0 flex flex-wrap items-center gap-2">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button"
                                        id="edit-tank-preset-1"
                                        onclick="setTank('edit', 1)"
                                        class="px-2.5 py-1.5 rounded-xl text-xs font-bold border transition-all cursor-pointer shadow-2xs bg-emerald-600 text-white border-emerald-600">
                                    1 Tank
                                </button>
                                <button type="button"
                                        id="edit-tank-preset-half"
                                        onclick="setTank('edit', 0.5)"
                                        class="px-2.5 py-1.5 rounded-xl text-xs font-bold border transition-all cursor-pointer shadow-2xs bg-gray-50 text-gray-700 border-gray-300 hover:bg-emerald-50">
                                    1/2 Tank
                                </button>
                            </div>
                            <div class="inline-flex items-center rounded-xl border border-gray-300 bg-gray-50 p-0.5 shadow-2xs">
                                <button type="button"
                                        onclick="stepTank('edit', -1)"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg bg-white hover:bg-gray-200 text-gray-700 font-bold border border-gray-200 text-sm cursor-pointer transition-colors shadow-2xs"
                                        title="Kurangi 1 tank">
                                    −
                                </button>
                                <input type="number"
                                       id="edit-jumlah-tank"
                                       name="jumlah_tank"
                                       value="1"
                                       min="0.1"
                                       step="any"
                                       class="w-12 text-center font-black text-sm text-gray-900 bg-transparent border-0 focus:ring-0 focus:outline-none p-0"
                                       oninput="updateObatSummary('edit')">
                                <span class="text-xs font-bold text-gray-500 pr-1.5">Tank</span>
                                <button type="button"
                                        onclick="stepTank('edit', 1)"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg bg-white hover:bg-gray-200 text-gray-700 font-bold border border-gray-200 text-sm cursor-pointer transition-colors shadow-2xs"
                                        title="Tambah 1 tank">
                                    +
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Blok Wadah Kocor & Populasi (Kocor & Tabur) --}}
                    <div id="edit-populasi-control-wrapper" class="hidden flex flex-col gap-2.5 p-3 rounded-xl bg-amber-50/90 border border-amber-200 shadow-2xs">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="space-y-0.5 min-w-0">
                                <label for="edit-kocor-jumlah-wadah" id="edit-dosis-per-tanaman-label" class="text-xs font-bold text-amber-950 flex items-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                    </svg>
                                    <span id="edit-dosis-per-tanaman-title">Wadah &amp; Jumlah Larutan Kocor</span>
                                </label>
                                <p id="edit-populasi-hint-text" class="text-[11px] text-amber-800">
                                    Pilih kapasitas wadah kocor dan jumlah wadah untuk populasi ({{ $crop->numeric_populasi }} {{ $crop->populasi_unit_label }}).
                                </p>
                            </div>
                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-amber-300 bg-white shadow-2xs font-bold text-xs text-amber-950 shrink-0 self-start sm:self-auto" title="Populasi tanaman otomatis dari data komoditas">
                                <span class="text-[10px] text-gray-500 font-medium">Populasi:</span>
                                <span class="font-extrabold text-amber-950">{{ $crop->populasi ?: ($crop->numeric_populasi . ' ' . $crop->populasi_unit_label) }}</span>
                            </div>
                        </div>

                        {{-- Input Tersembunyi: Otomatis Mengambil Populasi Tanaman --}}
                        <input type="hidden"
                               id="edit-populasi-target"
                               name="populasi_target"
                               value="{{ (float) ($crop->numeric_populasi ?: 1) }}">

                        {{-- Pilihan Wadah & Jumlah Wadah (Khusus Metode Kocor) --}}
                        <div id="edit-kocor-wadah-controls" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pt-1 border-t border-amber-200/70">
                            <div class="grid grid-cols-3 gap-1.5 flex-1">
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="wadah_kocor" value="150" checked onchange="updateObatSummary('edit')" class="sr-only peer">
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        150L <span class="font-normal opacity-90">(Besar)</span>
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="wadah_kocor" value="60" onchange="updateObatSummary('edit')" class="sr-only peer">
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        60L <span class="font-normal opacity-90">(Sedang)</span>
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="wadah_kocor" value="15" onchange="updateObatSummary('edit')" class="sr-only peer">
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        15L <span class="font-normal opacity-90">(Galon)</span>
                                    </div>
                                </label>
                            </div>
                            <div class="shrink-0 flex items-center justify-between sm:justify-end gap-2">
                                <span class="text-[11px] font-bold text-amber-900">Jumlah:</span>
                                <div class="inline-flex items-center rounded-xl border border-amber-300 bg-white p-0.5 shadow-2xs">
                                    <button type="button"
                                            onclick="stepKocorWadah('edit', -1)"
                                            class="w-7 h-7 flex items-center justify-center rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-900 font-bold border border-amber-200 text-sm cursor-pointer transition-colors"
                                            title="Kurangi jumlah wadah">
                                        −
                                    </button>
                                    <input type="number"
                                           id="edit-kocor-jumlah-wadah"
                                           name="jumlah_tank"
                                           value="1"
                                           min="0.5"
                                           step="any"
                                           disabled
                                           class="w-11 text-center font-black text-sm text-gray-900 bg-transparent border-0 focus:ring-0 focus:outline-none p-0"
                                           oninput="updateObatSummary('edit')">
                                    <span class="text-[11px] font-bold text-amber-900 pr-1.5">Wadah</span>
                                    <button type="button"
                                            onclick="stepKocorWadah('edit', 1)"
                                            class="w-7 h-7 flex items-center justify-center rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-900 font-bold border border-amber-200 text-sm cursor-pointer transition-colors"
                                            title="Tambah jumlah wadah">
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Pilihan Takaran Air per Tanaman (Khusus Metode Kocor) --}}
                        <div id="edit-kocor-dosis-per-tanaman-controls" class="pt-1.5 border-t border-amber-200/70 space-y-1.5">
                            <span class="block text-[11px] font-bold text-amber-900">Takaran Kocor per {{ ucfirst($crop->populasi_unit_label) }}</span>
                            <div class="grid grid-cols-3 gap-1.5">
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="dosis_per_tanaman" value="100" onchange="updateObatSummary('edit')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        100 ml
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="dosis_per_tanaman" value="150" onchange="updateObatSummary('edit')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        150 ml
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="dosis_per_tanaman" value="200" checked onchange="updateObatSummary('edit')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-amber-600 peer-checked:border-amber-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        200 ml
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Pilihan Takaran Sendok per Tanaman (Khusus Metode Tabur) --}}
                        <div id="edit-tabur-takaran-controls" class="hidden pt-1.5 border-t border-amber-200/70 space-y-1.5">
                            <span class="block text-[11px] font-bold text-amber-900">Takaran Tabur per {{ ucfirst($crop->populasi_unit_label) }}</span>
                            <div class="grid grid-cols-2 gap-1.5">
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="takaran_tabur" value="1_sdm_rata" checked onchange="updateObatSummary('edit')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-orange-600 peer-checked:border-orange-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        1 sdm <span class="font-normal opacity-90">(Rata)</span>
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="takaran_tabur" value="1_sdm_munjung" onchange="updateObatSummary('edit')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-orange-600 peer-checked:border-orange-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        1 sdm <span class="font-normal opacity-90">(Munjung)</span>
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="takaran_tabur" value="1_sdt_rata" onchange="updateObatSummary('edit')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-orange-600 peer-checked:border-orange-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        1 sdt <span class="font-normal opacity-90">(Rata)</span>
                                    </div>
                                </label>
                                <label class="relative block cursor-pointer">
                                    <input type="radio" name="takaran_tabur" value="1_sdt_munjung" onchange="updateObatSummary('edit')" class="sr-only peer" disabled>
                                    <div class="py-1.5 px-2 text-center rounded-xl border border-amber-300 bg-white peer-checked:bg-orange-600 peer-checked:border-orange-600 peer-checked:text-white font-bold text-[11px] text-amber-950 transition-all shadow-2xs">
                                        1 sdt <span class="font-normal opacity-90">(Munjung)</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div id="edit-dosis-air-kocor-wrapper" class="hidden">
                            <span id="edit-dosis-per-tanaman-unit" class="hidden">ml / {{ $crop->populasi_unit_label }}</span>
                        </div>
                    </div>

                    {{-- Total Biaya Obat (Input Manual) & Biaya per Populasi --}}
                    <div id="edit-obat-total-bar" class="p-3 sm:p-3.5 rounded-xl bg-gradient-to-br from-emerald-50/90 to-teal-50/90 border border-emerald-200/90 shadow-2xs space-y-2.5 text-xs">
                        <div class="flex items-center justify-between pb-1.5 border-b border-emerald-200/70">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-950">Biaya Obat & Pembagian Populasi</span>
                            <div class="flex items-center gap-1.5">
                                <span id="edit-obat-tank-display" class="text-[10px] font-semibold text-emerald-800">1 Tank</span>
                                <span id="edit-obat-count-badge" class="text-[10px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full font-bold">0 Item</span>
                            </div>
                        </div>

                        <div>
                            <label for="edit-total-biaya-obat-display" class="block text-[11px] font-bold text-emerald-950 mb-1">
                                Total Biaya Obat <span class="text-gray-500 font-normal">(opsional)</span>
                            </label>
                            <div class="flex items-center rounded-xl border border-emerald-300 bg-white overflow-hidden focus-within:border-emerald-600 focus-within:ring-1 focus-within:ring-emerald-500 transition-all">
                                <span class="px-3 py-2 text-xs font-bold text-emerald-800 bg-emerald-50 border-r border-emerald-200 select-none shrink-0">
                                    Rp
                                </span>
                                <input type="text"
                                       id="edit-total-biaya-obat-display"
                                       inputmode="numeric"
                                       placeholder="0"
                                       oninput="handleManualBiayaInput('edit', this)"
                                       class="w-full px-3 py-2 text-sm font-black text-emerald-950 bg-transparent border-0 focus:outline-none focus:ring-0">
                            </div>
                            <p class="text-[10px] text-gray-500 mt-1">
                                Isi total biaya obat untuk kegiatan ini agar otomatis dibagi ke populasi tanaman dan masuk laporan panen.
                            </p>
                        </div>

                        {{-- Biaya per Batang / Populasi --}}
                        <div id="edit-obat-populasi-wrapper" class="pt-2 border-t border-emerald-200/80 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-[11px] font-bold text-teal-900 block">Biaya per Populasi</span>
                                <span class="text-[10px] text-teal-700 block truncate">
                                    @if ($crop->numeric_populasi > 0)
                                        Dibagi {{ $crop->formatted_populasi_label }}
                                    @else
                                        Populasi tanaman belum diatur
                                    @endif
                                </span>
                            </div>
                            <div class="text-right shrink-0 whitespace-nowrap">
                                <span id="edit-obat-per-populasi-display" class="font-black text-teal-900 text-sm sm:text-base whitespace-nowrap block leading-tight">Rp 0 / {{ $crop->populasi_unit_label }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Input tersembunyi untuk menyimpan rincian aplikasi_obat dan total_biaya_obat saat submit --}}
                <input type="hidden" id="edit-aplikasi-obat" name="aplikasi_obat" value="">
                <input type="hidden" id="edit-total-biaya-obat" name="total_biaya_obat" value="">
            </div>

            <div>
                <label for="edit-sasaran" class="block text-xs font-semibold text-gray-900 mb-1">
                    Sasaran (Hama / Penyakit / Tujuan)
                </label>
                <input type="text"
                       id="edit-sasaran"
                       name="sasaran"
                       class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
            </div>

            <div>
                <label for="edit-keterangan" class="block text-xs font-semibold text-gray-900 mb-1">
                    Keterangan (Catatan)
                </label>
                <textarea id="edit-keterangan"
                          name="keterangan"
                          rows="2"
                          class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary"></textarea>
            </div>

            </div>

            {{-- Footer Modal (Fixed / Pinned di bawah) --}}
            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-edit-activity')"
                        class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-gray-200 text-text-secondary hover:bg-gray-100 text-xs font-semibold transition-colors cursor-pointer flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-xs hover:shadow-sm transition-all cursor-pointer flex items-center justify-center gap-1.5">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: LIGHTBOX PRATINJAU FOTO RESOLUSI PENUH                 --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-image-lightbox"
     onclick="if(event.target === this) closeImageLightbox()"
     class="fixed inset-0 z-[99995] hidden items-center justify-center p-2 sm:p-4 bg-slate-950/85 backdrop-blur-md select-none transition-all">
    <div class="relative max-w-4xl w-full flex flex-col items-center">
        <!-- Header Lightbox: Judul, Counter, Tombol Buka/Tutup -->
        <div class="w-full flex items-center justify-between text-white pb-2.5 px-2">
            <div>
                <h4 id="lightbox-title" class="text-sm sm:text-base font-bold text-white drop-shadow"></h4>
                <p id="lightbox-counter" class="text-xs text-gray-300 font-mono"></p>
            </div>
            <div class="flex items-center gap-2">
                <a id="lightbox-download-link"
                   href="#"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-colors text-xs flex items-center gap-1.5"
                   title="Buka Foto Asli Resolusi Penuh">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span class="hidden sm:inline">Buka Asli</span>
                </a>
                <button type="button"
                        id="lightbox-btn-delete"
                        onclick="deleteCurrentLightboxPhoto()"
                        class="px-2.5 py-2 rounded-xl bg-red-600/85 hover:bg-red-600 active:scale-95 text-white transition-all text-xs font-semibold flex items-center gap-1.5 shadow-sm"
                        title="Hapus foto ini (file fisik di Cloudinary/server langsung dihapus permanen)">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                    </svg>
                    <span>Hapus Foto</span>
                </button>
                <button type="button"
                        onclick="closeImageLightbox()"
                        class="p-2 rounded-xl bg-white/10 hover:bg-white/25 text-white transition-colors"
                        title="Tutup (Esc)">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Wadah Gambar Utama dengan Navigasi Sebelumnya / Berikutnya -->
        <div class="relative w-full flex items-center justify-center max-h-[78vh] overflow-hidden rounded-2xl bg-black/40">
            <button type="button"
                    id="lightbox-btn-prev"
                    onclick="prevLightboxImage()"
                    class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 p-2.5 rounded-full bg-black/60 hover:bg-black/90 text-white transition-all z-10 hidden shadow-lg focus:outline-none">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <img id="lightbox-img"
                 src=""
                 alt="Dokumentasi HST"
                 class="max-h-[78vh] w-auto max-w-full object-contain rounded-xl shadow-2xl transition-all duration-200">

            <button type="button"
                    id="lightbox-btn-next"
                    onclick="nextLightboxImage()"
                    class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 p-2.5 rounded-full bg-black/60 hover:bg-black/90 text-white transition-all z-10 hidden shadow-lg focus:outline-none">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: RINCIAN APLIKASI OBAT                                   --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-obat-detail"
     onclick="if(event.target === this) closeModal('modal-obat-detail')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-lg w-full shadow-2xl border border-gray-200 max-h-[90dvh] sm:max-h-[85vh] flex flex-col overflow-hidden animate-slide-up">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        {{-- Header Modal --}}
        <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3.5 border-b border-gray-100 bg-white shrink-0">
            <div class="min-w-0">
                <h3 id="obat-detail-title" class="text-base font-bold text-gray-900 truncate">Rincian Aplikasi Obat</h3>
                <p id="obat-detail-subtitle" class="text-xs text-text-muted mt-0.5 truncate"></p>
            </div>
            <button type="button"
                    onclick="closeModal('modal-obat-detail')"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer shrink-0"
                    title="Tutup (Esc)">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Body Scrollable --}}
        <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-3.5">
            <div id="obat-detail-meta" class="hidden flex-wrap items-center gap-1.5 pb-3 border-b border-gray-100"></div>

            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Daftar Obat / Bahan</span>
                <span id="obat-detail-count-badge" class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800"></span>
            </div>

            <div id="obat-detail-list" class="space-y-2"></div>
        </div>

        {{-- Footer --}}
        <div class="flex items-center justify-end px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
            <button type="button"
                    onclick="closeModal('modal-obat-detail')"
                    class="w-full sm:w-auto px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: EDIT DATA TANAMAN (TERMASUK POPULASI & VARIETAS)      --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-edit-crop"
     onclick="if(event.target === this) closeModal('modal-edit-crop')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-lg w-full shadow-2xl border border-gray-100 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 shrink-0 bg-white">
            <div>
                <h3 class="text-base font-bold text-gray-900">Edit Profil {{ $crop->is_hss ? 'Tanaman Semai' : 'Tanaman' }}</h3>
                <p class="text-xs text-text-muted mt-0.5">Perbarui icon, benih, populasi, dan {{ strtolower($labelTanggal) }}</p>
            </div>
            <button type="button" onclick="closeModal('modal-edit-crop')" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer" title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="form-edit-crop" method="POST" action="{{ $cropRoute }}" class="flex-1 flex flex-col min-h-0 overflow-hidden">
            @csrf
            @method('PUT')
            <input type="hidden" name="tipe" value="{{ $crop->tipe ?? 'hst' }}">

            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">
                {{-- Icon / Emoji Tanaman Picker --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-900 mb-1.5">Icon / Emoji Tanaman</label>
                    <div class="flex items-center gap-3">
                        <div id="edit-crop-emoji-preview" class="w-12 h-12 rounded-2xl bg-emerald-100 border border-emerald-200 text-emerald-800 flex items-center justify-center font-bold text-2xl shadow-inner shrink-0 select-none">
                            {{ $crop->emoji }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <input type="text" id="edit-crop-emoji" name="emoji" value="{{ $crop->emoji }}"
                                   oninput="updateEmojiPreview('edit-crop-emoji', 'edit-crop-emoji-preview')"
                                   placeholder="e.g. 🍅, 🌶️, 🥒, 🌱"
                                   class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                            <p class="text-[11px] text-text-muted mt-1">Pilih dari tombol di bawah atau ketik emoji pilihan Anda.</p>
                        </div>
                    </div>

                    {{-- Quick Emoji Palettes --}}
                    <div class="mt-2.5 flex flex-wrap gap-1.5 p-2 bg-gray-50 rounded-xl border border-gray-200 max-h-24 overflow-y-auto">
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
                    <label for="edit-crop-nama" class="block text-xs font-semibold text-gray-900 mb-1">
                        Nama Tanaman / Komoditas <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="edit-crop-nama"
                           name="nama_tanaman"
                           value="{{ $crop->nama_tanaman }}"
                           required
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-crop-varietas" class="block text-xs font-semibold text-gray-900 mb-1">
                            Benih yang {{ $crop->is_hss ? 'Disemai' : 'Ditanam' }} / Varietas
                        </label>
                        <input type="text"
                               id="edit-crop-varietas"
                               name="varietas"
                               value="{{ $crop->varietas }}"
                               placeholder="Contoh: Talenta F1, Ori 212"
                               class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                    </div>

                    <div>
                        <label for="edit-crop-populasi" class="block text-xs font-semibold text-gray-900 mb-1">
                            Populasi
                        </label>
                        <input type="text"
                               id="edit-crop-populasi"
                               name="populasi"
                               value="{{ $crop->populasi }}"
                               placeholder="Contoh: 2.000 Pohon / 1 Ha"
                               class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                    </div>
                </div>

                <div>
                    <label for="edit-crop-tanggal" class="block text-xs font-semibold text-gray-900 mb-1">
                        {{ $labelTanggal }} (0 {{ $labelCode }}) <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                           id="edit-crop-tanggal"
                           name="tanggal_tanam"
                           value="{{ $crop->tanggal_tanam->toDateString() }}"
                           required
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                </div>

                <div>
                    <label for="edit-crop-catatan" class="block text-xs font-semibold text-gray-900 mb-1">
                        Catatan Tambahan (Opsional)
                    </label>
                    <textarea id="edit-crop-catatan"
                              name="catatan"
                              rows="2"
                              class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">{{ $crop->catatan }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-edit-crop')"
                        class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-gray-200 text-text-secondary hover:bg-gray-100 text-xs font-semibold transition-colors cursor-pointer flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-xs hover:shadow-sm transition-all cursor-pointer flex items-center justify-center gap-1.5">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@if (!$crop->is_hss)
{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: TANDAI SUDAH DIPANEN                                  --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-harvest"
     onclick="if(event.target === this) closeModal('modal-harvest')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-lg w-full max-h-[90dvh] sm:max-h-[90vh] flex flex-col shadow-2xl animate-slide-up border border-gray-100 overflow-hidden">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        {{-- Header --}}
        <div class="flex items-center justify-between px-4 sm:px-5 py-3 sm:py-3.5 border-b border-gray-100 shrink-0 bg-white">
            <div class="min-w-0">
                <h3 id="harvest-modal-heading" class="text-base font-bold text-gray-900 truncate">Catat Panen ke-{{ $crop->next_harvest_number }}</h3>
                <p class="text-xs text-text-muted mt-0.5 truncate">{{ $crop->nama_tanaman }}</p>
            </div>
            <button type="button" onclick="closeModal('modal-harvest')" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 shrink-0 transition-colors cursor-pointer" title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Form with scrollable body & fixed footer --}}
        <form id="form-harvest" method="POST" action="{{ $cropRoute }}/panen" class="flex flex-col flex-1 min-h-0 overflow-hidden">
            @csrf
            <div class="p-4 sm:p-5 overflow-y-auto overscroll-contain space-y-3 flex-1">
                {{-- Tanggal & Total Panen --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label for="harvest-date" class="block text-xs font-semibold text-gray-900 mb-1">
                            Tanggal Panen <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               id="harvest-date"
                               name="tanggal_panen"
                               value="{{ now()->toDateString() }}"
                               required
                               class="field-input w-full px-3 py-1.5 rounded-xl border border-gray-300 text-sm focus:border-primary">
                    </div>
                    <div>
                        <label for="harvest-total" class="block text-xs font-semibold text-gray-900 mb-1">
                            Total Panen <span class="text-text-muted font-normal">(opsional)</span>
                        </label>
                        <input type="text"
                               id="harvest-total"
                               name="total_panen"
                               placeholder="Contoh: 100 kg"
                               class="field-input w-full px-3 py-1.5 rounded-xl border border-gray-300 text-sm focus:border-primary">
                    </div>
                </div>

                {{-- Harga Satuan & Total Kotor --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label for="harvest-price" class="block text-xs font-semibold text-gray-900 mb-1">
                            Harga Satuan <span class="text-text-muted font-normal">(opsional)</span>
                        </label>
                        <div class="flex items-center rounded-xl border border-gray-300 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                            <span class="px-2.5 py-1.5 text-xs font-bold text-gray-500 bg-gray-50 border-r border-gray-200 select-none shrink-0">
                                Rp
                            </span>
                            <input type="text"
                                   id="harvest-price"
                                   name="harga_panen"
                                   placeholder="3.000"
                                   inputmode="numeric"
                                   class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-gray-900 font-semibold bg-transparent">
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="harvest-total-kotor" class="block text-xs font-semibold text-gray-900 truncate">
                                Total Kotor
                            </label>
                            <span class="text-[10px] text-emerald-700 font-medium bg-emerald-50 px-1.5 py-0.2 rounded">Otomatis</span>
                        </div>
                        <div class="flex items-center rounded-xl border border-emerald-300 bg-emerald-50/30 overflow-hidden focus-within:border-emerald-600 focus-within:ring-1 focus-within:ring-emerald-600 transition-all">
                            <span class="px-2.5 py-1.5 text-xs font-bold text-emerald-800 bg-emerald-100/70 border-r border-emerald-200 select-none shrink-0">
                                Rp
                            </span>
                            <input type="text"
                                   id="harvest-total-kotor"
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
                            <label for="harvest-ongkos" class="block text-xs font-semibold text-gray-900 mb-1">
                                Ongkos Panen <span class="text-text-muted font-normal">(opsional)</span>
                            </label>
                            <div class="flex items-center rounded-xl border border-gray-300 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                                <span class="px-2.5 py-1.5 text-xs font-bold text-gray-500 bg-gray-50 border-r border-gray-200 select-none shrink-0">
                                    Rp
                                </span>
                                <input type="text"
                                       id="harvest-ongkos"
                                       name="ongkos_panen"
                                       placeholder="0"
                                       inputmode="numeric"
                                       class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-gray-900 font-semibold bg-transparent">
                            </div>
                        </div>
                        <div>
                            <label for="harvest-modal-benih" class="block text-xs font-semibold text-gray-900 mb-1">
                                Modal Benih <span class="text-text-muted font-normal">(opsional)</span>
                            </label>
                            <div class="flex items-center rounded-xl border border-gray-300 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                                <span class="px-2.5 py-1.5 text-xs font-bold text-gray-500 bg-gray-50 border-r border-gray-200 select-none shrink-0">
                                    Rp
                                </span>
                                <input type="text"
                                       id="harvest-modal-benih"
                                       name="modal_benih"
                                       placeholder="0"
                                       inputmode="numeric"
                                       class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-gray-900 font-semibold bg-transparent">
                            </div>
                            <p id="harvest-benih-hint" class="text-[10px] text-text-muted mt-0.5 truncate">Biaya benih / bibit awal.</p>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="harvest-biaya-obat" class="block text-xs font-semibold text-gray-900">
                                Biaya Obat s/d Panen
                            </label>
                            <span id="harvest-obat-auto-badge" class="text-[10px] text-emerald-800 font-medium bg-emerald-50 px-1.5 py-0.2 rounded flex items-center gap-1">
                                <svg class="w-2.5 h-2.5 text-emerald-600 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <span>Dari kegiatan</span>
                            </span>
                        </div>
                        <div class="flex items-center rounded-xl border border-gray-300 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                            <span class="px-2.5 py-1.5 text-xs font-bold text-gray-500 bg-gray-50 border-r border-gray-200 select-none shrink-0">
                                Rp
                            </span>
                            <input type="text"
                                   id="harvest-biaya-obat"
                                   name="biaya_obat"
                                   placeholder="0"
                                   inputmode="numeric"
                                   class="w-full px-2.5 py-1.5 text-sm border-0 focus:outline-none focus:ring-0 text-gray-900 font-semibold bg-transparent">
                        </div>
                        <div id="harvest-obat-status-wrap" class="mt-1 flex items-center justify-between text-[10.5px] text-text-muted">
                            <span id="harvest-obat-status-text" class="truncate pr-1">Memuat kalkulasi obat dari kegiatan...</span>
                            <button type="button" id="btn-recalc-biaya-obat-detail" class="text-[10.5px] text-primary font-bold hover:underline cursor-pointer shrink-0">
                                Hitung Ulang
                            </button>
                        </div>
                    </div>

                    {{-- Live Summary Strip (Horizontal 3-column) --}}
                    <div class="p-2 rounded-xl bg-slate-50 border border-slate-200/90 grid grid-cols-3 gap-1 text-center">
                        <div class="min-w-0">
                            <span class="text-[10px] text-gray-500 font-medium block">Total Kotor</span>
                            <span id="summary-harvest-kotor" class="text-xs font-bold text-gray-900 truncate block">Rp 0</span>
                        </div>
                        <div class="min-w-0 border-x border-gray-200 px-1">
                            <span class="text-[10px] text-gray-500 font-medium block">Total Biaya</span>
                            <span id="summary-harvest-biaya" class="text-xs font-bold text-rose-600 truncate block">Rp 0</span>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] text-gray-500 font-medium block">Est. Bersih</span>
                            <span id="summary-harvest-bersih" class="text-xs font-black text-emerald-700 truncate block">Rp 0</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="harvest-notes" class="block text-xs font-semibold text-gray-900 mb-1">
                        Catatan Panen <span class="text-text-muted font-normal">(opsional)</span>
                    </label>
                    <textarea id="harvest-notes"
                              name="catatan"
                              rows="1"
                              placeholder="Misal: Kualitas buah grade A, dijual langsung ke pedagang..."
                              class="field-input w-full px-3 py-1.5 rounded-xl border border-gray-300 text-xs sm:text-sm focus:border-primary resize-none"></textarea>
                </div>
            </div>

            {{-- Sticky Footer --}}
            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-5 py-3 border-t border-gray-100 shrink-0 bg-gray-50/95 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-harvest')"
                        class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-gray-200 text-text-secondary hover:bg-white text-xs font-semibold transition-all cursor-pointer flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        id="harvest-modal-submit-btn"
                        class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition-all cursor-pointer flex items-center justify-center">
                    Simpan Panen ke-{{ $crop->next_harvest_number }}
                </button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: AKHIRI TANAMAN INI                                      --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-end-crop"
     onclick="if(event.target === this) closeModal('modal-end-crop')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-md w-full shadow-2xl border border-gray-100 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 shrink-0 bg-white">
            <div>
                <h3 class="text-base font-bold text-gray-900">{{ $crop->is_hss ? 'Akhiri Semai Ini' : 'Akhiri Tanaman Ini' }}</h3>
                <p class="text-xs text-amber-700 font-semibold mt-0.5">{{ $crop->nama_tanaman }}</p>
            </div>
            <button type="button" onclick="closeModal('modal-end-crop')" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer" title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="form-end-crop" method="POST" action="{{ $cropRoute }}/akhiri" class="flex-1 flex flex-col min-h-0 overflow-hidden">
            @csrf
            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">
                <div>
                    <label for="end-date" class="block text-xs font-semibold text-gray-900 mb-1">
                        Tanggal Diakhiri <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                           id="end-date"
                           name="tanggal_akhir"
                           value="{{ now()->toDateString() }}"
                           required
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                    <p class="text-[11px] text-text-muted mt-1">
                        {{ $labelCode }} akan dikunci pada tanggal ini dan tanaman dipindahkan ke {{ $crop->is_hss ? 'Riwayat Semai' : 'Riwayat Tanam' }}.
                    </p>
                </div>

                <div>
                    <label for="end-reason" class="block text-xs font-semibold text-gray-900 mb-1">
                        Alasan Diakhiri <span class="text-text-muted font-normal">(opsional)</span>
                    </label>
                    <select id="end-reason" name="alasan" class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                        <option value="">-- Pilih Alasan (Opsional) --</option>
                        <option value="Gagal Panen (Hama / Penyakit)">Gagal Panen (Hama / Penyakit)</option>
                        <option value="Gagal Panen (Cuaca / Bencana)">Gagal Panen (Cuaca / Bencana)</option>
                        <option value="Dibongkar / Ganti Tanaman">Dibongkar / Ganti Tanaman</option>
                        <option value="Masa Produktif Selesai">Masa Produktif Selesai</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div>
                    <label for="end-notes" class="block text-xs font-semibold text-gray-900 mb-1">
                        Keterangan Tambahan <span class="text-text-muted font-normal">(opsional)</span>
                    </label>
                    <textarea id="end-notes"
                              name="catatan"
                              rows="2"
                              placeholder="Tuliskan catatan kondisi akhir tanaman..."
                              class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary resize-none"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-end-crop')"
                        class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-gray-200 text-text-secondary hover:bg-gray-100 text-xs font-semibold transition-colors cursor-pointer flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-xs hover:shadow-sm transition-all cursor-pointer flex items-center justify-center">
                    Ya, {{ $crop->is_hss ? 'Akhiri Semai' : 'Akhiri Tanaman' }}
                </button>
            </div>
        </form>
    </div>
</div>

@if ($crop->is_hss && $crop->status === 'Sedang Disemai')
{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL: PINDAH TANAM KE LAHAN (HST)                           --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-pindah-tanam"
     onclick="if(event.target === this) closeModal('modal-pindah-tanam')"
     class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-lg w-full shadow-2xl border border-gray-100 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up">
        {{-- Drag Pill for Mobile --}}
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>

        <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 shrink-0 bg-white">
            <div>
                <h3 class="text-base font-bold text-gray-900">Pindah Tanam ke Lahan (HST)</h3>
                <p class="text-xs text-text-muted mt-0.5">Bibit semai siap dipindahkan ke tahap Kalender HST</p>
            </div>
            <button type="button" onclick="closeModal('modal-pindah-tanam')" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer" title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="form-pindah-tanam" method="POST" action="/kalender-hss/tanaman/{{ $crop->id }}/pindah-tanam" class="flex-1 flex flex-col min-h-0 overflow-hidden">
            @csrf
            <div class="flex-1 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 space-y-4">
                <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200 text-xs text-emerald-800">
                    Bibit semai <strong>{{ $crop->nama_tanaman }}</strong> akan ditandai <em>Sudah Pindah Tanam</em> pada Kalender HSS, dan otomatis dibuatkan data tanaman baru di <strong>Kalender HST</strong> mulai dari tanggal tanam yang dipilih di bawah.
                </div>

                <div>
                    <label for="pindah-tanggal" class="block text-xs font-semibold text-gray-900 mb-1">
                        Tanggal Pindah Tanam ke Lahan (0 HST) <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                           id="pindah-tanggal"
                           name="tanggal_tanam"
                           value="{{ now()->toDateString() }}"
                           required
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                </div>

                <div>
                    <label for="pindah-populasi" class="block text-xs font-semibold text-gray-900 mb-1">
                        Populasi di Lahan <span class="text-text-muted font-normal">(opsional)</span>
                    </label>
                    <input type="text"
                           id="pindah-populasi"
                           name="populasi"
                           value="{{ $crop->populasi }}"
                           placeholder="Contoh: 2.000 Pohon / 1 Ha"
                           class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary">
                </div>

                <div>
                    <label for="pindah-catatan" class="block text-xs font-semibold text-gray-900 mb-1">
                        Catatan Pindah Tanam <span class="text-text-muted font-normal">(opsional)</span>
                    </label>
                    <textarea id="pindah-catatan"
                              name="catatan"
                              rows="2"
                              placeholder="Kondisi bibit saat pindah tanam, bedengan, dll..."
                              class="field-input w-full px-3.5 py-2 rounded-xl border border-gray-300 text-sm focus:border-primary resize-none"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50/95 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-pindah-tanam')"
                        class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-gray-200 text-text-secondary hover:bg-gray-100 text-xs font-semibold transition-colors cursor-pointer flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-xs hover:shadow-sm transition-all cursor-pointer flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                    Mulai Tanam Sekarang (0 HST)
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@php
    $initialActivitiesJson = $crop->activities->map(function ($act) use ($crop) {
        return $act->setRelation('crop', $crop)->makeHidden('crop')->append([
            'foto_urls',
            'formatted_total_biaya_obat',
            'formatted_jumlah_tank',
            'formatted_kocor',
            'formatted_tabur',
            'formatted_biaya_per_populasi',
        ]);
    })->values();

    $initialHarvestsJson = $crop->harvests->map(function ($h) {
        return $h->append([
            'numeric_harga_kotor',
            'formatted_harga_kotor',
            'numeric_ongkos_panen',
            'formatted_ongkos_panen',
            'numeric_modal_benih',
            'formatted_modal_benih',
            'numeric_biaya_obat',
            'formatted_biaya_obat',
            'numeric_total_biaya',
            'numeric_pendapatan_bersih',
            'formatted_pendapatan_bersih',
        ]);
    })->values();
@endphp

<script>
    const CROP_ID = {{ $crop->id }};
    const CROP_IS_HSS = {{ $crop->is_hss ? 'true' : 'false' }};
    const CROP_IS_ACTIVE = {{ $isActiveCrop ? 'true' : 'false' }};
    const LABEL_CODE = '{{ $labelCode }}';
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    let PLANT_DATE_STRING = '{{ $crop->tanggal_tanam->toDateString() }}';
    let PLANT_DATE = new Date(PLANT_DATE_STRING + 'T00:00:00');
    let CROP_NUMERIC_POPULASI = {{ (float) ($crop->numeric_populasi ?? 0) }};
    let CROP_POPULASI_UNIT = '{{ addslashes($crop->populasi_unit_label ?? "tanaman") }}';
    let CROP_POPULASI_RAW = '{{ addslashes($crop->populasi ?? "") }}';
    let CROP_POPULASI_LABEL = @json($crop->formatted_populasi_label ?? '');
    let CROP_NAMA = @json($crop->nama_tanaman);
    let CROP_EMOJI = @json($crop->emoji);
    let CROP_VARIETAS = @json($crop->varietas ?? '');
    let CROP_CATATAN = @json($crop->catatan ?? '');
    const CROP_ACTIVITIES = @json($initialActivitiesJson);
    const CROP_HARVESTS = @json($initialHarvestsJson);

    function openPindahTanamModal() {
        openModal('modal-pindah-tanam');
    }

    function formatRupiahPerPopulasi(amount, unit = 'tanaman') {
        if (isNaN(amount) || amount <= 0) return `Rp 0 / ${unit}`;
        let formattedVal;
        if (Math.abs(amount - Math.round(amount)) < 0.001) {
            formattedVal = Math.round(amount).toLocaleString('id-ID');
        } else if (amount >= 100) {
            formattedVal = amount.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
        } else {
            formattedVal = amount.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
        return `Rp ${formattedVal} / ${unit}`;
    }

    function formatDateToString(d) {
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function openModal(id) {
        const m = document.getElementById(id);
        if (m) {
            m.classList.remove('hidden');
            m.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            const scrollBody = m.querySelector('.overflow-y-auto');
            if (scrollBody) {
                scrollBody.scrollTop = 0;
            }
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

    // Dual Sync: HST <-> Date (HST 0 = Tanggal Tanam)
    function syncFromHst(prefix) {
        const hstInput = document.getElementById(`${prefix}-target-hst`);
        const dateInput = document.getElementById(`${prefix}-tanggal-kegiatan`);
        if (!hstInput || !dateInput) return;

        const hstVal = parseInt(hstInput.value, 10);
        if (isNaN(hstVal) || hstVal < 0) return;

        const targetDate = new Date(PLANT_DATE.getTime());
        targetDate.setDate(targetDate.getDate() + hstVal);
        dateInput.value = formatDateToString(targetDate);
    }

    function syncFromDate(prefix) {
        const hstInput = document.getElementById(`${prefix}-target-hst`);
        const dateInput = document.getElementById(`${prefix}-tanggal-kegiatan`);
        if (!hstInput || !dateInput || !dateInput.value) return;

        const pickedDate = new Date(dateInput.value + 'T00:00:00');
        const diffTime = pickedDate.getTime() - PLANT_DATE.getTime();
        const diffDays = Math.max(0, Math.round(diffTime / (1000 * 60 * 60 * 24)));
        hstInput.value = diffDays;
    }

    function setQuickKegiatan(prefix, nama) {
        const input = document.getElementById(`${prefix}-nama-kegiatan`);
        if (input) input.value = nama;
    }

    const OTHER_ACTIVE_CROPS = @json($otherActiveCrops ?? []);
    let isAddActivityConfirmed = false;

    const MANUAL_OBAT_UNITS = [
        'sendok', 'ml', 'liter', 'gram', 'kg', 'sachet', 'bungkus', 'sdm', 'pcs', 'buah', 'karung', 'meter', 'unit'
    ];

    function normalizeManualUnit(rawUnit) {
        const trimmed = (rawUnit || '').trim();
        if (!trimmed) return 'sendok';
        const u = trimmed.toLowerCase();
        const map = {
            'g': 'gram',
            'gr': 'gram',
            'l': 'liter',
            'lt': 'liter',
            'ltr': 'liter',
            'pak': 'pack',
            'm': 'meter',
            'bks': 'bungkus',
        };
        if (map[u]) return map[u];
        if (MANUAL_OBAT_UNITS.includes(u)) return u;
        return trimmed;
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function addObatRow(prefix, initialName = '', initialDose = '', initialUnit = 'sendok', initialSendokGram = '') {
        const container = document.getElementById(`${prefix}-obat-rows-container`);
        if (!container) return;

        const currentMetode = getMetodeAplikasi(prefix);
        const activeUnit = normalizeManualUnit(initialUnit || 'sendok');
        const isCustomUnit = Boolean(activeUnit && !MANUAL_OBAT_UNITS.includes(activeUnit));
        const isSendokUnit = (!isCustomUnit && activeUnit === 'sendok');
        const activeLabel = currentMetode === 'Semprot'
            ? 'Dosis Obat (per Tank)'
            : (currentMetode === 'Kocor' ? 'Dosis Obat (Campuran Kocor)' : 'Total Dosis Obat (Tabur)');
        const activePlaceholder = activeUnit === 'sendok' ? 'Misal: 2' : (activeUnit === 'ml' ? 'Misal: 50' : (activeUnit === 'gram' ? 'Misal: 25' : 'Misal: 1'));

        const unitOptionsHtml = MANUAL_OBAT_UNITS
            .map(u => `<option value="${escapeHtml(u)}" ${!isCustomUnit && u === activeUnit ? 'selected' : ''}>${escapeHtml(u === 'sendok' ? 'sendok (takaran)' : u)}</option>`)
            .join('') + `<option value="__custom__">+ Ketik satuan sendiri...</option>`;

        const row = document.createElement('div');
        row.className = 'obat-row bg-white rounded-xl p-3 border border-emerald-100 shadow-2xs space-y-2 transition-all';

        row.innerHTML = `
            <div class="flex items-start justify-between gap-2">
                <div class="flex-1 min-w-0">
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                        Nama Obat / Bahan
                    </label>
                    <div class="relative flex items-center">
                        <input type="text"
                               class="obat-name-input field-input w-full rounded-xl border border-gray-300 text-xs font-bold text-gray-900 bg-white placeholder:text-gray-400 focus:border-primary focus:ring-1 focus:ring-emerald-500"
                               style="padding-left: 0.875rem !important; padding-right: 2.25rem !important; padding-top: 0.6rem; padding-bottom: 0.6rem;"
                               placeholder="Ketik nama obat (misal: Decis, Dithane, NPK...)"
                               value="${escapeHtml(initialName)}"
                               autocomplete="off">
                        <button type="button"
                                class="btn-clear-obat absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 p-1 rounded-full hover:bg-gray-100 cursor-pointer z-10 ${initialName ? '' : 'hidden'}"
                                title="Hapus nama obat">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <button type="button"
                        onclick="removeObatRow(this, '${prefix}')"
                        class="btn-remove-obat-row p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-colors cursor-pointer shrink-0"
                        style="margin-top: 1.15rem;"
                        title="Hapus baris obat">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-end pt-1.5 border-t border-gray-100">
                <div>
                    <label class="dosis-label-title block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                        ${escapeHtml(activeLabel)}
                    </label>
                    <input type="number"
                           step="any"
                           min="0"
                           value="${escapeHtml(initialDose)}"
                           placeholder="${escapeHtml(activePlaceholder)}"
                           class="dosis-input field-input w-full rounded-xl border border-gray-300 text-xs font-bold text-gray-900 focus:border-primary"
                           style="padding-left: 0.875rem !important; padding-right: 0.875rem !important; padding-top: 0.6rem; padding-bottom: 0.6rem;">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                        Satuan
                    </label>
                    <select class="obat-unit-select field-input w-full rounded-xl border border-gray-300 text-xs font-bold text-gray-900 bg-white focus:border-primary ${isCustomUnit ? 'hidden' : ''}"
                            style="padding-left: 0.75rem !important; padding-right: 2rem !important; padding-top: 0.6rem; padding-bottom: 0.6rem;">
                        ${unitOptionsHtml}
                    </select>
                    <div class="obat-unit-custom-wrap relative flex items-center ${isCustomUnit ? '' : 'hidden'}">
                        <input type="text"
                               class="obat-unit-custom field-input w-full rounded-xl border border-emerald-400 text-xs font-bold text-gray-900 bg-white placeholder:text-gray-400 focus:border-primary focus:ring-1 focus:ring-emerald-500"
                               style="padding-left: 0.75rem !important; padding-right: 2.25rem !important; padding-top: 0.6rem; padding-bottom: 0.6rem;"
                               placeholder="Ketik satuan (cc, tutup, tetes...)"
                               value="${isCustomUnit ? escapeHtml(activeUnit) : ''}"
                               autocomplete="off">
                        <button type="button"
                                class="btn-cancel-custom-unit absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 p-1 rounded-full hover:bg-gray-100 cursor-pointer z-10"
                                title="Kembali ke daftar satuan">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="sendok-equiv-wrap ${isSendokUnit ? '' : 'hidden'} mt-1 pt-2.5 border-t border-dashed border-emerald-200/90">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2.5 rounded-xl bg-emerald-50/70 border border-emerald-200/90 p-2.5">
                    <div class="flex-1 min-w-0">
                        <label class="block text-[10px] font-bold text-emerald-900 uppercase tracking-wider mb-1">
                            Takaran Setara (1 Sendok)
                        </label>
                        <div class="flex items-center rounded-xl border border-emerald-300 bg-white overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-emerald-500 transition-all">
                            <span class="px-3 py-2 text-[11px] font-bold text-emerald-800 bg-emerald-50/90 border-r border-emerald-200 shrink-0 select-none">
                                1 sendok =
                            </span>
                            <input type="number"
                                   step="any"
                                   min="0"
                                   value="${escapeHtml(initialSendokGram)}"
                                   placeholder="Misal: 15"
                                   class="sendok-gram-input w-full px-3 py-2 text-xs font-extrabold text-gray-900 bg-transparent border-0 focus:ring-0 focus:outline-none">
                            <span class="px-3 py-2 text-[11px] font-bold text-emerald-800 bg-emerald-50/90 border-l border-emerald-200 shrink-0 select-none">
                                gr
                            </span>
                        </div>
                    </div>
                    <div class="sendok-total-gram-hint shrink-0 empty:hidden px-2.5 py-1.5 rounded-lg bg-white border border-emerald-200 text-[11px] font-extrabold text-emerald-800 shadow-2xs self-start sm:self-end"></div>
                </div>
            </div>
        `;

        container.appendChild(row);

        const nameInput = row.querySelector('.obat-name-input');
        const clearBtn = row.querySelector('.btn-clear-obat');
        const doseInput = row.querySelector('.dosis-input');
        const unitSelect = row.querySelector('.obat-unit-select');
        const customWrap = row.querySelector('.obat-unit-custom-wrap');
        const customInput = row.querySelector('.obat-unit-custom');
        const cancelCustomBtn = row.querySelector('.btn-cancel-custom-unit');
        const sendokEquivWrap = row.querySelector('.sendok-equiv-wrap');
        const sendokGramInput = row.querySelector('.sendok-gram-input');

        const toggleSendokWrap = () => {
            if (!sendokEquivWrap) return;
            const show = !unitSelect.classList.contains('hidden') && unitSelect.value === 'sendok';
            sendokEquivWrap.classList.toggle('hidden', !show);
        };

        nameInput.addEventListener('input', () => {
            clearBtn.classList.toggle('hidden', !nameInput.value.trim());
            updateObatSummary(prefix);
        });

        clearBtn.addEventListener('click', () => {
            nameInput.value = '';
            clearBtn.classList.add('hidden');
            updateObatSummary(prefix);
            nameInput.focus();
        });

        doseInput.addEventListener('input', () => {
            updateObatSummary(prefix);
        });

        if (sendokGramInput) {
            sendokGramInput.addEventListener('input', () => {
                updateObatSummary(prefix);
            });
        }

        unitSelect.addEventListener('change', () => {
            if (unitSelect.value === '__custom__') {
                unitSelect.classList.add('hidden');
                customWrap.classList.remove('hidden');
                doseInput.placeholder = 'Misal: 1';
                toggleSendokWrap();
                updateObatSummary(prefix);
                customInput.focus();
                return;
            }
            const u = unitSelect.value || 'sendok';
            doseInput.placeholder = u === 'sendok' ? 'Misal: 2' : (u === 'ml' ? 'Misal: 50' : (u === 'gram' ? 'Misal: 25' : 'Misal: 1'));
            toggleSendokWrap();
            updateObatSummary(prefix);
        });

        customInput.addEventListener('input', () => {
            updateObatSummary(prefix);
        });

        cancelCustomBtn.addEventListener('click', () => {
            customWrap.classList.add('hidden');
            unitSelect.classList.remove('hidden');
            unitSelect.value = 'sendok';
            customInput.value = '';
            doseInput.placeholder = 'Misal: 2';
            toggleSendokWrap();
            updateObatSummary(prefix);
            unitSelect.focus();
        });

        updateObatSummary(prefix);
    }

    function getMetodeAplikasi(prefix) {
        const modal = document.getElementById(`modal-${prefix}-activity`);
        if (!modal) return 'Semprot';
        const checked = modal.querySelector('input[name="metode_aplikasi"]:checked');
        return checked ? checked.value : 'Semprot';
    }

    function getWadahKocor(prefix) {
        const modal = document.getElementById(`modal-${prefix}-activity`);
        if (!modal) return 150;
        const checked = modal.querySelector('input[name="wadah_kocor"]:checked');
        return checked ? parseInt(checked.value, 10) : 150;
    }

    function getDosisPerTanaman(prefix) {
        const modal = document.getElementById(`modal-${prefix}-activity`);
        if (!modal) return 200;
        const checked = modal.querySelector('input[name="dosis_per_tanaman"]:checked');
        return checked ? parseFloat(checked.value) : 200;
    }

    function getTakaranTabur(prefix) {
        const modal = document.getElementById(`modal-${prefix}-activity`);
        if (!modal) return '1_sdm_rata';
        const checked = modal.querySelector('input[name="takaran_tabur"]:checked');
        return checked ? checked.value : '1_sdm_rata';
    }

    function getTakaranTaburLabel(val) {
        switch (val) {
            case '1_sdm_rata': return '1 sdm rata';
            case '1_sdm_munjung': return '1 sdm munjung';
            case '1_sdt_rata': return '1 sdt rata';
            case '1_sdt_munjung': return '1 sdt munjung';
            default: return val ? String(val) : '';
        }
    }

    function getWadahKocorLabel(val) {
        const num = parseInt(val, 10);
        if (num === 150) return '150L (Besar)';
        if (num === 60) return '60L (Sedang)';
        if (num === 15) return '15L (Galon)';
        return num ? `${num}L` : '';
    }

    function formatTankCountLabel(val) {
        const num = parseFloat(val);
        if (isNaN(num) || num <= 0) return '1 Tank';
        if (Math.abs(num - 0.5) < 0.001) return '1/2 Tank';
        const rounded = Math.round(num * 100) / 100;
        return `${String(rounded).replace('.', ',')} Tank`;
    }

    function syncTankPresetButtons(prefix) {
        const input = document.getElementById(`${prefix}-jumlah-tank`);
        const btn1 = document.getElementById(`${prefix}-tank-preset-1`);
        const btnHalf = document.getElementById(`${prefix}-tank-preset-half`);
        if (!input || !btn1 || !btnHalf) return;

        const val = parseFloat(input.value);
        const isOne = !isNaN(val) && Math.abs(val - 1) < 0.001;
        const isHalf = !isNaN(val) && Math.abs(val - 0.5) < 0.001;

        const activeCls = 'px-2.5 py-1.5 rounded-xl text-xs font-bold border transition-all cursor-pointer shadow-2xs bg-emerald-600 text-white border-emerald-600';
        const idleCls = 'px-2.5 py-1.5 rounded-xl text-xs font-bold border transition-all cursor-pointer shadow-2xs bg-gray-50 text-gray-700 border-gray-300 hover:bg-emerald-50';

        btn1.className = isOne ? activeCls : idleCls;
        btnHalf.className = isHalf ? activeCls : idleCls;
    }

    function setMetodeAplikasi(prefix, newMetode = 'Semprot') {
        const modal = document.getElementById(`modal-${prefix}-activity`);
        if (!modal) return;

        const radios = modal.querySelectorAll('input[name="metode_aplikasi"]');
        radios.forEach(r => {
            r.checked = (r.value === newMetode);
        });

        const badge = document.getElementById(`${prefix}-metode-badge`);
        if (badge) {
            badge.textContent = newMetode;
            if (newMetode === 'Kocor') {
                badge.className = 'text-[10px] font-bold text-amber-800 bg-amber-100 px-2 py-0.5 rounded-full';
            } else if (newMetode === 'Tabur') {
                badge.className = 'text-[10px] font-bold text-orange-800 bg-orange-100 px-2 py-0.5 rounded-full';
            } else {
                badge.className = 'text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full';
            }
        }

        const isPerPlant = (newMetode === 'Kocor' || newMetode === 'Tabur');
        const tankWrapper = document.getElementById(`${prefix}-tank-control-wrapper`);
        const popWrapper = document.getElementById(`${prefix}-populasi-control-wrapper`);
        const kocorControls = document.getElementById(`${prefix}-kocor-wadah-controls`);
        const kocorDosisControls = document.getElementById(`${prefix}-kocor-dosis-per-tanaman-controls`);
        const taburControls = document.getElementById(`${prefix}-tabur-takaran-controls`);
        const semprotTankInput = document.getElementById(`${prefix}-jumlah-tank`);
        const kocorWadahInput = document.getElementById(`${prefix}-kocor-jumlah-wadah`);
        const wadahRadios = modal.querySelectorAll('input[name="wadah_kocor"]');
        const dosisTanamanRadios = modal.querySelectorAll('input[name="dosis_per_tanaman"]');
        const takaranTaburRadios = modal.querySelectorAll('input[name="takaran_tabur"]');

        if (tankWrapper) {
            tankWrapper.classList.toggle('hidden', isPerPlant);
        }
        if (popWrapper) {
            popWrapper.classList.toggle('hidden', !isPerPlant);
        }
        if (kocorControls) {
            kocorControls.classList.toggle('hidden', newMetode !== 'Kocor');
        }
        if (kocorDosisControls) {
            kocorDosisControls.classList.toggle('hidden', newMetode !== 'Kocor');
        }
        if (taburControls) {
            taburControls.classList.toggle('hidden', newMetode !== 'Tabur');
        }
        if (semprotTankInput) {
            semprotTankInput.disabled = (newMetode !== 'Semprot');
        }
        if (kocorWadahInput) {
            kocorWadahInput.disabled = (newMetode !== 'Kocor');
        }
        wadahRadios.forEach(r => {
            r.disabled = (newMetode !== 'Kocor');
        });
        dosisTanamanRadios.forEach(r => {
            r.disabled = (newMetode !== 'Kocor');
        });
        takaranTaburRadios.forEach(r => {
            r.disabled = (newMetode !== 'Tabur');
        });

        const titleEl = document.getElementById(`${prefix}-dosis-per-tanaman-title`);
        const hintEl = document.getElementById(`${prefix}-populasi-hint-text`);

        if (newMetode === 'Tabur') {
            if (titleEl) titleEl.textContent = `Takaran Tabur per Tanaman`;
            if (hintEl) hintEl.textContent = `Pilih takaran tabur per tanaman (1 sdm / 1 sdt rata atau munjung) dan total takaran obat untuk seluruh populasi (${CROP_NUMERIC_POPULASI} ${CROP_POPULASI_UNIT}).`;
        } else if (newMetode === 'Kocor') {
            if (titleEl) titleEl.textContent = `Wadah & Dosis Kocor per Tanaman`;
            if (hintEl) hintEl.textContent = `Pilih kapasitas wadah kocor, jumlah wadah, dan dosis larutan per tanaman untuk populasi (${CROP_NUMERIC_POPULASI} ${CROP_POPULASI_UNIT}).`;
        }

        const container = document.getElementById(`${prefix}-obat-rows-container`);
        if (container) {
            container.querySelectorAll('.obat-row').forEach(row => {
                const doseLabel = row.querySelector('.dosis-label-title');
                if (doseLabel) {
                    doseLabel.textContent = newMetode === 'Semprot'
                        ? 'Dosis Obat (per Tank)'
                        : (newMetode === 'Kocor' ? 'Dosis Obat (Campuran Kocor)' : 'Total Dosis Obat (Tabur)');
                }
            });
        }

        updateObatSummary(prefix);
    }

    function stepTank(prefix, step) {
        const input = document.getElementById(`${prefix}-jumlah-tank`);
        if (!input) return;
        let val = parseFloat(input.value) || 1;
        val = Math.max(0.5, Math.round((val + step) * 10) / 10);
        input.value = val;
        updateObatSummary(prefix);
    }

    function setTank(prefix, val) {
        const input = document.getElementById(`${prefix}-jumlah-tank`);
        if (!input) return;
        input.value = val;
        updateObatSummary(prefix);
    }

    function stepKocorWadah(prefix, step) {
        const input = document.getElementById(`${prefix}-kocor-jumlah-wadah`);
        if (!input) return;
        let val = parseFloat(input.value) || 1;
        val = Math.max(1, Math.round((val + step) * 10) / 10);
        input.value = val;
        updateObatSummary(prefix);
    }

    function removeObatRow(btn, prefix) {
        const row = btn.closest('.obat-row');
        if (row) {
            row.remove();
            updateObatSummary(prefix);
        }
    }

    function parseManualBiayaDigits(rawValue) {
        const digits = String(rawValue || '').replace(/[^0-9]/g, '');
        return digits ? parseInt(digits, 10) : 0;
    }

    function handleManualBiayaInput(prefix, inputEl) {
        const amount = parseManualBiayaDigits(inputEl.value);
        inputEl.value = amount > 0 ? amount.toLocaleString('id-ID') : '';
        updateObatSummary(prefix);
    }

    function updateObatSummary(prefix) {
        const container = document.getElementById(`${prefix}-obat-rows-container`);
        const tankDisplay = document.getElementById(`${prefix}-obat-tank-display`);
        const countBadge = document.getElementById(`${prefix}-obat-count-badge`);
        const hiddenAplikasiObat = document.getElementById(`${prefix}-aplikasi-obat`);
        const hiddenTotalBiaya = document.getElementById(`${prefix}-total-biaya-obat`);
        const manualBiayaInput = document.getElementById(`${prefix}-total-biaya-obat-display`);
        const tankInput = document.getElementById(`${prefix}-jumlah-tank`);
        const popInput = document.getElementById(`${prefix}-populasi-target`);

        if (!container) return;

        const metode = getMetodeAplikasi(prefix);
        const isKocor = (metode === 'Kocor');
        const isTabur = (metode === 'Tabur');

        let jumlahTank = parseFloat(tankInput?.value || '1');
        if (isNaN(jumlahTank) || jumlahTank <= 0) {
            jumlahTank = 1;
        }

        let populasiTarget = parseFloat(popInput?.value || '0');
        if (isNaN(populasiTarget) || populasiTarget < 0) {
            populasiTarget = CROP_NUMERIC_POPULASI > 0 ? CROP_NUMERIC_POPULASI : 0;
        }

        const rows = container.querySelectorAll('.obat-row');
        let obatCount = 0;
        const summaryItems = [];

        rows.forEach(r => {
            const nameInput = r.querySelector('.obat-name-input');
            const unitSelect = r.querySelector('.obat-unit-select');
            const customWrap = r.querySelector('.obat-unit-custom-wrap');
            const customInput = r.querySelector('.obat-unit-custom');
            const doseInput = r.querySelector('.dosis-input');
            const sendokGramInput = r.querySelector('.sendok-gram-input');
            const sendokHint = r.querySelector('.sendok-total-gram-hint');

            const isCustomActive = customWrap && !customWrap.classList.contains('hidden');
            const rawUnit = isCustomActive
                ? (customInput?.value || '')
                : (unitSelect?.value === '__custom__' ? '' : (unitSelect?.value || 'sendok'));
            const unit = rawUnit.replace(/,/g, ' ').trim();
            const isSendokUnit = !isCustomActive && unit === 'sendok';
            const dose = parseFloat(doseInput?.value || '0');
            const sendokGram = parseFloat(sendokGramInput?.value || '0');

            if (sendokHint) {
                if (isSendokUnit && dose > 0 && sendokGram > 0) {
                    const totalGram = Math.round(dose * sendokGram * 100) / 100;
                    const doseLabel = Math.round(dose * 100) / 100;
                    sendokHint.textContent = `Total: ${String(doseLabel).replace('.', ',')} sendok = ${String(totalGram).replace('.', ',')} gr`;
                } else {
                    sendokHint.textContent = '';
                }
            }

            const medName = (nameInput?.value || '').trim();
            if (medName) {
                obatCount++;
                if (dose > 0) {
                    let doseStr = unit ? `${medName}: ${dose} ${unit}` : `${medName}: ${dose}`;
                    if (isSendokUnit && sendokGram > 0) {
                        const gramRounded = Math.round(sendokGram * 100) / 100;
                        doseStr += ` (1 sendok = ${gramRounded} gr)`;
                    }
                    summaryItems.push(doseStr);
                } else {
                    summaryItems.push(`${medName}`);
                }
            }
        });

        syncTankPresetButtons(prefix);

        const kocorWadahInput = document.getElementById(`${prefix}-kocor-jumlah-wadah`);
        let jumlahWadah = parseFloat(kocorWadahInput?.value || '1');
        if (isNaN(jumlahWadah) || jumlahWadah <= 0) {
            jumlahWadah = 1;
        }
        const fmtWadah = Math.abs(jumlahWadah - 0.5) < 0.001
            ? '1/2'
            : (Math.round(jumlahWadah * 100) / 100).toString().replace('.', ',');

        if (tankDisplay) {
            if (isKocor) {
                const wadahVal = getWadahKocor(prefix);
                const wadahLabel = getWadahKocorLabel(wadahVal);
                const dosisMl = getDosisPerTanaman(prefix);
                tankDisplay.textContent = `${fmtWadah}× ${wadahLabel} • ${dosisMl} ml/${CROP_POPULASI_UNIT}`;
            } else if (isTabur) {
                const taburLabel = getTakaranTaburLabel(getTakaranTabur(prefix));
                tankDisplay.textContent = `${taburLabel}/${CROP_POPULASI_UNIT}`;
            } else {
                tankDisplay.textContent = formatTankCountLabel(jumlahTank);
            }
        }

        if (countBadge) {
            countBadge.textContent = obatCount > 0 ? `${obatCount} Obat` : '0 Item';
        }

        const totalBiayaManual = parseManualBiayaDigits(manualBiayaInput?.value || '');

        if (hiddenTotalBiaya) {
            hiddenTotalBiaya.value = totalBiayaManual > 0 ? String(totalBiayaManual) : '';
        }

        // Hitung biaya per populasi: Total Biaya Obat ÷ Populasi
        const perPopDisplay = document.getElementById(`${prefix}-obat-per-populasi-display`);
        if (perPopDisplay) {
            if (CROP_NUMERIC_POPULASI > 0) {
                const perPopVal = totalBiayaManual > 0 ? (totalBiayaManual / CROP_NUMERIC_POPULASI) : 0;
                perPopDisplay.textContent = formatRupiahPerPopulasi(perPopVal, CROP_POPULASI_UNIT);
            } else {
                perPopDisplay.textContent = '—';
            }
        }

        if (hiddenAplikasiObat) {
            hiddenAplikasiObat.value = summaryItems.join(', ');
        }
    }

    function parseObatItems(rawText) {
        if (!rawText || !rawText.trim()) return [];
        const parts = rawText.split(',').map(s => s.trim()).filter(Boolean);
        const parsed = [];

        parts.forEach(part => {
            // Bersihkan format biaya (Rp ...) jika ada dari data lama
            let cleanPart = part.replace(/\(Rp\s*[\d.,]+\)/i, '').trim();

            // Ekstrak setara gram per sendok jika ada, misal: (1 sendok = 15 gr)
            let gramPerSendok = '';
            const sendokMatch = cleanPart.match(/\(\s*1\s*sendok\s*=\s*(\d+(?:[.,]\d+)?)\s*gr(?:am)?\s*\)/i);
            if (sendokMatch) {
                gramPerSendok = sendokMatch[1].replace(',', '.');
                cleanPart = cleanPart.replace(sendokMatch[0], '').trim();
            }

            // Bersihkan suffix per tanaman jika ada
            cleanPart = cleanPart.replace(/\/\s*(?:tanaman|pohon|polybag|polibag|bedeng|titik)\b/i, '').trim();

            let foundDose = '';
            let foundUnit = 'sendok';
            let customName = cleanPart;

            if (cleanPart.includes(':')) {
                const colonIdx = cleanPart.indexOf(':');
                customName = cleanPart.slice(0, colonIdx).trim();
                const dosePart = cleanPart.slice(colonIdx + 1).trim();
                const doseMatch = dosePart.match(/^(\d+(?:[.,]\d+)?)\s*(.*)$/);
                if (doseMatch) {
                    foundDose = doseMatch[1].replace(',', '.');
                    if (doseMatch[2]) {
                        foundUnit = normalizeManualUnit(doseMatch[2]);
                    }
                }
            } else {
                const doseMatch = cleanPart.match(/(\d+(?:[.,]\d+)?)\s*(mg|miligram|gram|gr|g|ml|liter|ltr|lt|l|kg|sachet|bungkus|bks|sendok|sdm|sdt|pcs|buah|lembar|rol|roll|gulung|karung|unit|pack|pak|meter|m|biji|ikat|batang|sak|tali|kresek)?/i);
                if (doseMatch) {
                    foundDose = doseMatch[1].replace(',', '.');
                    if (doseMatch[2]) {
                        foundUnit = normalizeManualUnit(doseMatch[2]);
                    }
                    customName = cleanPart.substring(0, doseMatch.index).trim();
                }
            }

            parsed.push({
                medName: customName || cleanPart,
                dose: foundDose,
                unit: foundUnit,
                gramPerSendok: gramPerSendok
            });
        });

        return parsed;
    }

    function initObatBuilder(prefix, existingText = '', initialTank = 1, initialMetode = 'Semprot', initialPopulasi = null, initialDosisPerTanaman = null, initialTotalBiaya = 0, initialWadahKocor = null, initialTakaranTabur = null) {
        const container = document.getElementById(`${prefix}-obat-rows-container`);
        const hiddenAplikasiObat = document.getElementById(`${prefix}-aplikasi-obat`);
        const hiddenTotalBiaya = document.getElementById(`${prefix}-total-biaya-obat`);
        const manualBiayaInput = document.getElementById(`${prefix}-total-biaya-obat-display`);
        const tankInput = document.getElementById(`${prefix}-jumlah-tank`);
        const kocorWadahInput = document.getElementById(`${prefix}-kocor-jumlah-wadah`);
        const popInput = document.getElementById(`${prefix}-populasi-target`);
        const modal = document.getElementById(`modal-${prefix}-activity`);

        if (tankInput) tankInput.value = initialTank || 1;
        if (kocorWadahInput) kocorWadahInput.value = initialTank || 1;
        if (modal) {
            const targetWadah = String(initialWadahKocor || 150);
            modal.querySelectorAll('input[name="wadah_kocor"]').forEach(r => {
                r.checked = (r.value === targetWadah);
            });

            const parsedDosis = initialDosisPerTanaman !== null && initialDosisPerTanaman !== undefined && initialDosisPerTanaman !== ''
                ? Math.round(parseFloat(initialDosisPerTanaman))
                : 200;
            const targetDosis = ['100', '150', '200'].includes(String(parsedDosis)) ? String(parsedDosis) : '200';
            modal.querySelectorAll('input[name="dosis_per_tanaman"]').forEach(r => {
                r.checked = (r.value === targetDosis);
            });

            const allowedTabur = ['1_sdm_rata', '1_sdm_munjung', '1_sdt_rata', '1_sdt_munjung'];
            const targetTabur = allowedTabur.includes(initialTakaranTabur) ? initialTakaranTabur : '1_sdm_rata';
            modal.querySelectorAll('input[name="takaran_tabur"]').forEach(r => {
                r.checked = (r.value === targetTabur);
            });
        }
        if (popInput) popInput.value = (initialPopulasi && initialPopulasi > 0) ? initialPopulasi : (CROP_NUMERIC_POPULASI > 0 ? CROP_NUMERIC_POPULASI : '');

        const biayaVal = Math.round(parseFloat(initialTotalBiaya || '0') || 0);
        if (manualBiayaInput) {
            manualBiayaInput.value = biayaVal > 0 ? biayaVal.toLocaleString('id-ID') : '';
        }
        if (hiddenTotalBiaya) {
            hiddenTotalBiaya.value = biayaVal > 0 ? String(biayaVal) : '';
        }

        setMetodeAplikasi(prefix, initialMetode || 'Semprot');

        if (!container || !hiddenAplikasiObat) return;

        container.innerHTML = '';
        hiddenAplikasiObat.value = existingText || '';

        if (existingText && existingText.trim()) {
            const parsed = parseObatItems(existingText);
            if (parsed.length > 0) {
                parsed.forEach(item => {
                    addObatRow(prefix, item.medName, item.dose, item.unit, item.gramPerSendok || '');
                });
            } else {
                addObatRow(prefix, existingText.trim(), '', 'sendok', '');
            }
        } else {
            addObatRow(prefix, '', '', 'sendok', '');
        }

        updateObatSummary(prefix);
    }

    // ── Manajemen Upload Foto Tambah Kegiatan ──
    let addSelectedFiles = [];

    function handleAddPhotoChange(event) {
        const files = Array.from(event.target.files);
        if (addSelectedFiles.length + files.length > 5) {
            const msg = `Maksimal 5 foto per kegiatan. Anda telah memilih ${addSelectedFiles.length} foto.`;
            if (window.AgriSwal) {
                window.AgriSwal.toastError(msg);
            } else if (window.Swal) {
                Swal.fire({ icon: 'warning', title: 'Perhatian', text: msg });
            }
            return;
        }
        for (const f of files) {
            if (addSelectedFiles.length < 5) {
                addSelectedFiles.push(f);
            }
        }
        syncAddFileInput();
        renderAddPhotoPreviews();
    }

    function removeAddPhoto(index) {
        addSelectedFiles.splice(index, 1);
        syncAddFileInput();
        renderAddPhotoPreviews();
    }

    function syncAddFileInput() {
        const dt = new DataTransfer();
        addSelectedFiles.forEach(f => dt.items.add(f));
        const input = document.getElementById('add-foto-kegiatan');
        if (input) input.files = dt.files;
    }

    function renderAddPhotoPreviews() {
        const grid = document.getElementById('add-photo-preview-grid');
        const counter = document.getElementById('add-photo-counter');
        if (counter) counter.textContent = `${addSelectedFiles.length}/5 Foto`;
        if (!grid) return;
        grid.innerHTML = '';
        if (addSelectedFiles.length === 0) {
            grid.classList.add('hidden');
            return;
        }
        grid.classList.remove('hidden');
        addSelectedFiles.forEach((file, idx) => {
            const url = URL.createObjectURL(file);
            const item = document.createElement('div');
            item.className = 'relative group aspect-square rounded-xl overflow-hidden border border-gray-200 bg-gray-100 shadow-2xs';
            item.innerHTML = `
                <img src="${url}" class="w-full h-full object-cover">
                <button type="button" onclick="removeAddPhoto(${idx})" class="absolute top-1 right-1 w-5 h-5 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center text-xs shadow transition-transform hover:scale-110" title="Batal foto ini">
                    &times;
                </button>
            `;
            grid.appendChild(item);
        });
    }

    function openAddActivityModal(targetHst = null, targetDate = null) {
        const hstInput = document.getElementById('add-target-hst');
        const dateInput = document.getElementById('add-tanggal-kegiatan');
        const namaInput = document.getElementById('add-nama-kegiatan');
        const sasaranInput = document.getElementById('add-sasaran');
        const ketInput = document.getElementById('add-keterangan');
        const tankInput = document.getElementById('add-jumlah-tank');

        isAddActivityConfirmed = false;
        const addForm = document.getElementById('form-add-activity');
        if (addForm) {
            addForm.querySelectorAll('input[name="other_crop_ids[]"], input[name="apply_mode"]').forEach(el => el.remove());
        }

        if (namaInput) namaInput.value = '';
        if (sasaranInput) sasaranInput.value = '';
        if (ketInput) ketInput.value = '';
        if (tankInput) tankInput.value = '1';
        const popInput = document.getElementById('add-populasi-target');
        const defaultPopulasi = CROP_NUMERIC_POPULASI > 0 ? CROP_NUMERIC_POPULASI : '';
        if (popInput) popInput.value = defaultPopulasi;

        initObatBuilder('add', '', 1, 'Semprot', defaultPopulasi, 200, 0, 150, '1_sdm_rata');

        const statusCb = document.getElementById('add-status-selesai');
        if (statusCb) statusCb.checked = true;

        // Reset foto
        addSelectedFiles = [];
        syncAddFileInput();
        renderAddPhotoPreviews();

        if (targetHst !== null) {
            hstInput.value = targetHst;
            syncFromHst('add');
        } else if (targetDate) {
            dateInput.value = targetDate;
            syncFromDate('add');
        } else {
            hstInput.value = '{{ $currentHst }}';
            syncFromHst('add');
        }

        openModal('modal-add-activity');
    }

    // ── Toggle Status Kegiatan Selesai / Belum ──
    async function toggleActivityStatus(activityId) {
        const row = document.getElementById(`activity-item-${activityId}`);
        const toggleBtn = row ? row.querySelector('button[onclick*="toggleActivityStatus"]') : null;

        if (toggleBtn) {
            toggleBtn.disabled = true;
            toggleBtn.style.opacity = '0.5';
        }

        const applyToggleUI = (isDone) => {
            if (toggleBtn) {
                const svgEl = toggleBtn.querySelector('svg');
                if (isDone) {
                    toggleBtn.className = 'w-5 h-5 mt-0.5 rounded-md flex items-center justify-center transition-all cursor-pointer shrink-0 bg-emerald-600 border-2 border-emerald-600 text-white shadow-2xs hover:bg-emerald-700';
                    if (svgEl) svgEl.className.baseVal = 'w-3.5 h-3.5 block';
                } else {
                    toggleBtn.className = 'w-5 h-5 mt-0.5 rounded-md flex items-center justify-center transition-all cursor-pointer shrink-0 border-2 border-gray-300 hover:border-emerald-500 hover:bg-emerald-50 text-transparent hover:text-emerald-600';
                    if (svgEl) svgEl.className.baseVal = 'w-3.5 h-3.5 opacity-0 hover:opacity-100';
                }
                toggleBtn.title = isDone
                    ? 'Status: Selesai. Klik untuk batalkan.'
                    : 'Status: Belum. Klik untuk tandai Selesai.';
            }

            if (row) {
                const nameSpan = row.querySelector('.min-w-0.flex-1 span');
                if (nameSpan) {
                    if (isDone) {
                        nameSpan.classList.add('line-through', 'text-gray-400');
                        nameSpan.classList.remove('text-gray-900');
                    } else {
                        nameSpan.classList.remove('line-through', 'text-gray-400');
                        nameSpan.classList.add('text-gray-900');
                    }
                }
            }

            const actItem = CROP_ACTIVITIES.find(a => Number(a.id) === Number(activityId));
            if (actItem) {
                actItem.status = isDone ? 'Selesai' : 'Belum';
                const tr = document.getElementById('hst-row-' + actItem.target_hst);
                if (tr) {
                    const hasPending = CROP_ACTIVITIES.some(a => Number(a.target_hst) === Number(actItem.target_hst) && a.status !== 'Selesai');
                    tr.dataset.hasPending = hasPending ? '1' : '0';
                }
            }
        };

        const currentlyDone = toggleBtn ? toggleBtn.className.includes('bg-emerald-600') : false;
        const offlineNextStatus = currentlyDone ? 'Belum' : 'Selesai';

        if (!navigator.onLine && window.AgriOfflineStore) {
            await window.AgriOfflineStore.toggleCropActivityOffline({{ $crop->id }}, activityId, offlineNextStatus);
            applyToggleUI(offlineNextStatus === 'Selesai');
            if (window.AgriSwal) AgriSwal.toastSuccess(offlineNextStatus === 'Selesai' ? 'Kegiatan ditandai selesai (Offline).' : 'Status dikembalikan (Offline).');
            if (window.getCombinedPendingCount && window.updateConnectionBadges) {
                window.updateConnectionBadges('offline', await window.getCombinedPendingCount());
            }
            if (toggleBtn) { toggleBtn.disabled = false; toggleBtn.style.opacity = ''; }
            return;
        }

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                || '{{ csrf_token() }}';

            const res = await fetch(`/kalender-hst/kegiatan/${activityId}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const data = await res.json();
            if (data.success) {
                const isDone = data.status === 'Selesai';
                applyToggleUI(isDone);

                if (window.AgriSwal) {
                    AgriSwal.toastSuccess(data.message || (isDone ? 'Kegiatan selesai!' : 'Status dikembalikan.'));
                }
            } else {
                if (window.AgriSwal) {
                    AgriSwal.toastError(data.message || 'Gagal mengubah status kegiatan.');
                }
            }
        } catch (err) {
            console.warn('Error toggling activity status, saving offline:', err);
            if (window.AgriOfflineStore) {
                await window.AgriOfflineStore.toggleCropActivityOffline({{ $crop->id }}, activityId, offlineNextStatus);
                applyToggleUI(offlineNextStatus === 'Selesai');
                if (window.AgriSwal) AgriSwal.toastInfo(offlineNextStatus === 'Selesai' ? 'Kegiatan ditandai selesai (Offline).' : 'Status dikembalikan (Offline).');
                if (window.getCombinedPendingCount && window.updateConnectionBadges) {
                    window.updateConnectionBadges('offline', await window.getCombinedPendingCount());
                }
            } else if (window.AgriSwal) {
                AgriSwal.toastError('Gagal mengubah status. Periksa koneksi Anda.');
            }
        } finally {
            if (toggleBtn) {
                toggleBtn.disabled = false;
                toggleBtn.style.opacity = '';
            }
        }
    }

    // ── Manajemen Foto Modal Edit Kegiatan ──
    let currentEditActivityId = null;
    let editExistingPhotos = [];
    let editNewFiles = [];

    function openEditActivityModal(id, nama, targetHst, targetDate, obat, sasaran, ket, existingPhotos = [], jumlahTank = 1, totalBiaya = 0, metodeAplikasi = 'Semprot', populasiTarget = null, dosisPerTanaman = null, wadahKocor = null, takaranTabur = null) {
        currentEditActivityId = id;
        editExistingPhotos = Array.isArray(existingPhotos) ? [...existingPhotos] : [];
        editNewFiles = [];

        const form = document.getElementById('form-edit-activity');
        form.action = `/kalender-hst/kegiatan/${id}`;

        document.getElementById('edit-nama-kegiatan').value = nama;
        document.getElementById('edit-target-hst').value = targetHst;
        document.getElementById('edit-tanggal-kegiatan').value = targetDate;
        document.getElementById('edit-sasaran').value = sasaran || '';
        document.getElementById('edit-keterangan').value = ket || '';

        const tankInput = document.getElementById('edit-jumlah-tank');
        if (tankInput) tankInput.value = jumlahTank || 1;

        const popInput = document.getElementById('edit-populasi-target');
        const resolvedPop = (populasiTarget && populasiTarget > 0) ? populasiTarget : (CROP_NUMERIC_POPULASI > 0 ? CROP_NUMERIC_POPULASI : '');
        if (popInput) popInput.value = resolvedPop;

        initObatBuilder('edit', obat || '', jumlahTank || 1, metodeAplikasi || 'Semprot', resolvedPop, dosisPerTanaman, totalBiaya || 0, wadahKocor || 150, takaranTabur || '1_sdm_rata');

        const deletedContainer = document.getElementById('edit-deleted-photos-container');
        if (deletedContainer) deletedContainer.innerHTML = '';

        const fileInput = document.getElementById('edit-foto-kegiatan');
        if (fileInput) fileInput.value = '';

        renderEditPhotosState();
        openModal('modal-edit-activity');
    }

    function renderEditPhotosState() {
        const existingSection = document.getElementById('edit-existing-photos-section');
        const existingGrid = document.getElementById('edit-existing-photos-grid');
        const quotaBadge = document.getElementById('edit-photo-quota-badge');
        const uploadBox = document.getElementById('edit-upload-box');
        const uploadText = document.getElementById('edit-upload-label-text');

        const totalCurrent = editExistingPhotos.length + editNewFiles.length;
        if (quotaBadge) {
            quotaBadge.textContent = `${totalCurrent}/5 Foto`;
        }

        if (uploadText) {
            const remaining = 5 - totalCurrent;
            uploadText.textContent = remaining > 0 ? `+ Tambah Foto Baru (Sisa: ${remaining})` : 'Kuota foto penuh (Maks. 5)';
        }

        if (uploadBox) {
            if (editExistingPhotos.length + editNewFiles.length >= 5) {
                uploadBox.classList.add('opacity-50', 'pointer-events-none');
            } else {
                uploadBox.classList.remove('opacity-50', 'pointer-events-none');
            }
        }

        // Render foto yang sudah ada
        if (existingGrid && existingSection) {
            existingGrid.innerHTML = '';
            if (editExistingPhotos.length > 0) {
                existingSection.classList.remove('hidden');
                editExistingPhotos.forEach((photoUrl, idx) => {
                    const item = document.createElement('div');
                    item.className = 'relative group aspect-square rounded-xl overflow-hidden border border-gray-200 bg-gray-100 shadow-2xs';
                    item.innerHTML = `
                        <img src="${photoUrl}" class="w-full h-full object-cover">
                        <button type="button"
                                onclick="handleDeleteExistingPhoto('${encodeURIComponent(photoUrl)}', ${idx})"
                                class="absolute top-1 right-1 w-6 h-6 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center text-xs shadow-md transition-all hover:scale-110"
                                title="Hapus foto fisik ini secara permanen">
                            <svg class="w-3.5 h-3.5 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    `;
                    existingGrid.appendChild(item);
                });
            } else {
                existingSection.classList.add('hidden');
            }
        }

        renderEditNewPhotoPreviews();
    }

    function handleEditPhotoChange(event) {
        const files = Array.from(event.target.files);
        const totalAllowed = 5 - editExistingPhotos.length;
        if (editNewFiles.length + files.length > totalAllowed) {
            const msg = `Maksimal 5 foto per kegiatan. Sisa slot yang dapat ditambahkan: ${totalAllowed - editNewFiles.length} foto.`;
            if (window.AgriSwal) {
                window.AgriSwal.toastError(msg);
            } else if (window.Swal) {
                Swal.fire({ icon: 'warning', title: 'Perhatian', text: msg });
            }
            return;
        }
        for (const f of files) {
            if (editExistingPhotos.length + editNewFiles.length < 5) {
                editNewFiles.push(f);
            }
        }
        syncEditFileInput();
        renderEditPhotosState();
    }

    function removeEditNewPhoto(index) {
        editNewFiles.splice(index, 1);
        syncEditFileInput();
        renderEditPhotosState();
    }

    function syncEditFileInput() {
        const dt = new DataTransfer();
        editNewFiles.forEach(f => dt.items.add(f));
        const input = document.getElementById('edit-foto-kegiatan');
        if (input) input.files = dt.files;
    }

    function renderEditNewPhotoPreviews() {
        const grid = document.getElementById('edit-new-photo-preview-grid');
        if (!grid) return;
        grid.innerHTML = '';
        if (editNewFiles.length === 0) {
            grid.classList.add('hidden');
            return;
        }
        grid.classList.remove('hidden');
        editNewFiles.forEach((file, idx) => {
            const url = URL.createObjectURL(file);
            const item = document.createElement('div');
            item.className = 'relative group aspect-square rounded-xl overflow-hidden border border-emerald-300 bg-gray-100 shadow-2xs';
            item.innerHTML = `
                <img src="${url}" class="w-full h-full object-cover">
                <button type="button" onclick="removeEditNewPhoto(${idx})" class="absolute top-1 right-1 w-5 h-5 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center text-xs shadow transition-transform hover:scale-110" title="Batal tambah foto">
                    &times;
                </button>
            `;
            grid.appendChild(item);
        });
    }

    async function handleDeleteExistingPhoto(encodedUrl, index) {
        const photoUrl = decodeURIComponent(encodedUrl);

        const executeDelete = async () => {
            try {
                const isLocalDraft = window.AgriOfflineStore && window.AgriOfflineStore._isLocalOfflineId(currentEditActivityId, 'offline_');
                if ((!navigator.onLine || isLocalDraft) && window.AgriOfflineStore && currentEditActivityId) {
                    await window.AgriOfflineStore.deleteCropActivityPhotoOffline({{ $crop->id }}, currentEditActivityId, photoUrl);
                    editExistingPhotos.splice(index, 1);
                    if (isLocalDraft && OFFLINE_DRAFT_REGISTRY.has(currentEditActivityId)) {
                        const prevDraft = OFFLINE_DRAFT_REGISTRY.get(currentEditActivityId);
                        prevDraft.photos_base64 = [...editExistingPhotos];
                        renderDraftActivityInRow(prevDraft);
                    }
                    renderEditPhotosState();
                    if (window.AgriSwal && typeof window.AgriSwal.toastSuccess === 'function') {
                        window.AgriSwal.toastSuccess(isLocalDraft ? 'Foto draft dihapus.' : 'Foto dihapus offline. Akan disinkronkan saat online.');
                    }
                    if (window.getCombinedPendingCount && window.updateConnectionBadges) {
                        window.updateConnectionBadges(navigator.onLine ? 'online' : 'offline', await window.getCombinedPendingCount());
                    }
                    return;
                }
                const csrfToken = document.querySelector('input[name="_token"]')?.value;
                const res = await fetch(`/kalender-hst/kegiatan/${currentEditActivityId}/foto`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ target: photoUrl })
                });
                const data = await res.json();
                if (data.success) {
                    editExistingPhotos.splice(index, 1);
                    const actItem = CROP_ACTIVITIES.find(a => Number(a.id) === Number(currentEditActivityId));
                    if (actItem) {
                        actItem.foto_urls = Array.isArray(data.foto_urls) ? data.foto_urls : [...editExistingPhotos];
                        renderHstRowCells(actItem.target_hst);
                    }
                    renderEditPhotosState();
                    if (window.AgriSwal && typeof window.AgriSwal.toastSuccess === 'function') {
                        window.AgriSwal.toastSuccess('Foto berhasil dihapus.');
                    }
                } else {
                    if (window.AgriSwal) {
                        window.AgriSwal.toastError(data.message || 'Gagal menghapus file foto fisik.');
                    } else if (window.Swal) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Menghapus',
                            text: data.message || 'Gagal menghapus file foto fisik.',
                            customClass: { popup: 'agri-swal-popup' },
                            buttonsStyling: false,
                            confirmButtonText: 'Tutup'
                        });
                    }
                }
            } catch (e) {
                // Fallback: tandai di hidden input untuk dihapus saat form disubmit
                const deletedContainer = document.getElementById('edit-deleted-photos-container');
                if (deletedContainer) {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'deleted_photos[]';
                    hidden.value = photoUrl;
                    deletedContainer.appendChild(hidden);
                }
                editExistingPhotos.splice(index, 1);
                renderEditPhotosState();
            }
        };

        if (window.AgriSwal && typeof window.AgriSwal.confirmDelete === 'function') {
            window.AgriSwal.confirmDelete('Hapus Foto Dokumentasi?', 'Foto ini', executeDelete);
        } else {
            executeDelete();
        }
    }

    // ── Fungsi Lightbox Viewer ──
    let currentLightboxImages = [];
    let currentLightboxIndex = 0;
    let currentLightboxActivityId = null;
    let hasPhotosChangedInLightbox = false;

    function openImageLightbox(urls, initialIndex = 0, title = 'Dokumentasi Kegiatan', activityId = null) {
        if (!urls || urls.length === 0) return;
        currentLightboxImages = Array.isArray(urls) ? [...urls] : [urls];
        currentLightboxIndex = initialIndex;
        currentLightboxActivityId = activityId;
        hasPhotosChangedInLightbox = false;

        const modal = document.getElementById('modal-image-lightbox');
        const titleEl = document.getElementById('lightbox-title');
        const delBtn = document.getElementById('lightbox-btn-delete');
        if (titleEl) titleEl.textContent = title;
        if (delBtn) {
            delBtn.style.display = activityId ? 'inline-flex' : 'none';
        }

        updateLightboxView();
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        document.addEventListener('keydown', handleLightboxKeydown);
    }

    function closeImageLightbox() {
        const modal = document.getElementById('modal-image-lightbox');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        document.removeEventListener('keydown', handleLightboxKeydown);
    }

    function updateLightboxView() {
        const imgEl = document.getElementById('lightbox-img');
        const counterEl = document.getElementById('lightbox-counter');
        const downloadLink = document.getElementById('lightbox-download-link');
        const prevBtn = document.getElementById('lightbox-btn-prev');
        const nextBtn = document.getElementById('lightbox-btn-next');

        const currentItem = currentLightboxImages[currentLightboxIndex];
        const currentUrl = (typeof currentItem === 'object' && currentItem !== null) ? currentItem.url : currentItem;
        const currentTitle = (typeof currentItem === 'object' && currentItem !== null && currentItem.name) ? currentItem.name : null;

        if (typeof currentItem === 'object' && currentItem !== null && currentItem.activityId) {
            currentLightboxActivityId = currentItem.activityId;
        }

        if (currentTitle) {
            const titleEl = document.getElementById('lightbox-title');
            if (titleEl) titleEl.textContent = currentTitle;
        }

        if (imgEl) imgEl.src = currentUrl;
        if (downloadLink) downloadLink.href = currentUrl;
        if (counterEl) {
            counterEl.textContent = `Foto ${currentLightboxIndex + 1} dari ${currentLightboxImages.length}`;
        }

        if (prevBtn) {
            if (currentLightboxImages.length > 1) {
                prevBtn.classList.remove('hidden');
            } else {
                prevBtn.classList.add('hidden');
            }
        }
        if (nextBtn) {
            if (currentLightboxImages.length > 1) {
                nextBtn.classList.remove('hidden');
            } else {
                nextBtn.classList.add('hidden');
            }
        }
    }

    function prevLightboxImage() {
        if (currentLightboxImages.length <= 1) return;
        currentLightboxIndex = (currentLightboxIndex - 1 + currentLightboxImages.length) % currentLightboxImages.length;
        updateLightboxView();
    }

    function nextLightboxImage() {
        if (currentLightboxImages.length <= 1) return;
        currentLightboxIndex = (currentLightboxIndex + 1) % currentLightboxImages.length;
        updateLightboxView();
    }

    async function deleteCurrentLightboxPhoto() {
        if (!currentLightboxActivityId || currentLightboxImages.length === 0) return;
        const currentItem = currentLightboxImages[currentLightboxIndex];
        const currentUrl = (typeof currentItem === 'object' && currentItem !== null) ? currentItem.url : currentItem;

        const executeDelete = async () => {
            const deleteBtn = document.getElementById('lightbox-btn-delete');
            const originalHtml = deleteBtn ? deleteBtn.innerHTML : '';
            if (deleteBtn) {
                deleteBtn.disabled = true;
                deleteBtn.innerHTML = `
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Menghapus...</span>
                `;
            }

            try {
                if (!navigator.onLine && window.AgriOfflineStore && currentLightboxActivityId) {
                    await window.AgriOfflineStore.deleteCropActivityPhotoOffline({{ $crop->id }}, currentLightboxActivityId, currentUrl);
                    if (window.AgriSwal && typeof window.AgriSwal.toastSuccess === 'function') {
                        window.AgriSwal.toastSuccess('Foto dihapus offline. Akan disinkronkan saat online.');
                    }
                    hasPhotosChangedInLightbox = true;
                    currentLightboxImages.splice(currentLightboxIndex, 1);
                    if (currentLightboxImages.length > 0) {
                        if (currentLightboxIndex >= currentLightboxImages.length) {
                            currentLightboxIndex = currentLightboxImages.length - 1;
                        }
                        updateLightboxView();
                        if (deleteBtn) { deleteBtn.disabled = false; deleteBtn.innerHTML = originalHtml; }
                    } else {
                        closeImageLightbox();
                    }
                    if (window.getCombinedPendingCount && window.updateConnectionBadges) {
                        window.updateConnectionBadges('offline', await window.getCombinedPendingCount());
                    }
                    return;
                }
                const csrfToken = document.querySelector('input[name="_token"]')?.value;
                const res = await fetch(`/kalender-hst/kegiatan/${currentLightboxActivityId}/foto`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ target: currentUrl })
                });

                const data = await res.json();
                if (data.success) {
                    if (window.AgriSwal && typeof window.AgriSwal.toastSuccess === 'function') {
                        window.AgriSwal.toastSuccess('Foto berhasil dihapus.');
                    }
                    hasPhotosChangedInLightbox = true;

                    const actItem = CROP_ACTIVITIES.find(a => Number(a.id) === Number(currentLightboxActivityId));
                    if (actItem) {
                        actItem.foto_urls = Array.isArray(data.foto_urls)
                            ? data.foto_urls
                            : (actItem.foto_urls || []).filter(u => u !== currentUrl);
                        renderHstRowCells(actItem.target_hst);
                    }

                    // Hapus foto yang dihapus dari array preview lightbox
                    currentLightboxImages.splice(currentLightboxIndex, 1);

                    // Jika masih ada foto tersisa (awalnya lebih dari 1 foto): tetap di preview
                    if (currentLightboxImages.length > 0) {
                        if (currentLightboxIndex >= currentLightboxImages.length) {
                            currentLightboxIndex = currentLightboxImages.length - 1;
                        }
                        updateLightboxView();

                        if (deleteBtn) {
                            deleteBtn.disabled = false;
                            deleteBtn.innerHTML = originalHtml;
                        }
                    } else {
                        // Jika foto habis (tadi hanya 1 foto lalu dihapus): kembali ke tabel
                        closeImageLightbox();
                    }
                } else {
                    if (window.AgriSwal) {
                        window.AgriSwal.toastError(data.message || 'Gagal menghapus file foto fisik.');
                    } else if (window.Swal) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Menghapus',
                            text: data.message || 'Gagal menghapus file foto fisik.',
                            customClass: { popup: 'agri-swal-popup' },
                            buttonsStyling: false,
                            confirmButtonText: 'Tutup'
                        });
                    }
                    if (deleteBtn) {
                        deleteBtn.disabled = false;
                        deleteBtn.innerHTML = originalHtml;
                    }
                }
            } catch (e) {
                if (window.AgriSwal) {
                    window.AgriSwal.toastError('Terjadi kesalahan koneksi saat menghapus file foto.');
                } else if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan',
                        text: 'Terjadi kesalahan koneksi saat menghapus file foto.',
                        customClass: { popup: 'agri-swal-popup' },
                        buttonsStyling: false,
                        confirmButtonText: 'Tutup'
                    });
                }
                if (deleteBtn) {
                    deleteBtn.disabled = false;
                    deleteBtn.innerHTML = originalHtml;
                }
            }
        };

        if (window.AgriSwal && typeof window.AgriSwal.confirmDelete === 'function') {
            window.AgriSwal.confirmDelete('Hapus Foto Dokumentasi?', 'Foto ini', executeDelete);
        } else {
            executeDelete();
        }
    }

    function handleLightboxKeydown(e) {
        if (e.key === 'Escape') closeImageLightbox();
        if (e.key === 'ArrowLeft') prevLightboxImage();
        if (e.key === 'ArrowRight') nextLightboxImage();
    }

    @if (!$crop->is_hss)
    let isFetchingObatShow = false;

    async function fetchBiayaObatShow(cropId, harvestDate) {
        if (!cropId || isFetchingObatShow) return;
        const statusText = document.getElementById('harvest-obat-status-text');
        const obatInput = document.getElementById('harvest-biaya-obat');
        const benihInput = document.getElementById('harvest-modal-benih');
        const benihHint = document.getElementById('harvest-benih-hint');

        if (statusText) statusText.innerText = 'Menghitung total biaya obat dari kegiatan...';
        isFetchingObatShow = true;

        try {
            const url = `{{ $cropRoute }}/biaya-obat?tanggal_panen=${encodeURIComponent(harvestDate || '')}`;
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
                calcLiveHarvestSummaryShow();
            } else if (statusText) {
                statusText.innerText = 'Gagal memuat otomatis biaya obat.';
            }
        } catch (err) {
            console.warn('Error fetching biaya obat:', err);
            if (statusText) statusText.innerText = 'Offline/Gagal terhubung, Anda dapat mengisi manual.';
        } finally {
            isFetchingObatShow = false;
        }
    }

    function calcLiveHarvestSummaryShow() {
        const kotorEl = document.getElementById('harvest-total-kotor');
        const ongkosEl = document.getElementById('harvest-ongkos');
        const benihEl = document.getElementById('harvest-modal-benih');
        const obatEl = document.getElementById('harvest-biaya-obat');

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

        const sumKotor = document.getElementById('summary-harvest-kotor');
        const sumBiaya = document.getElementById('summary-harvest-biaya');
        const sumBersih = document.getElementById('summary-harvest-bersih');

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

    function openHarvestModal(cropId, cropName, plantDate, nextNumber) {
        const heading = document.getElementById('harvest-modal-heading');
        if (heading && nextNumber) {
            heading.textContent = `Catat Panen ke-${nextNumber}`;
        }
        const submitBtn = document.getElementById('harvest-modal-submit-btn');
        if (submitBtn && nextNumber) {
            submitBtn.textContent = `Simpan Panen ke-${nextNumber}`;
        }
        const totalInput = document.getElementById('harvest-total');
        if (totalInput) totalInput.value = '';
        const priceInput = document.getElementById('harvest-price');
        if (priceInput) priceInput.value = '';
        const kotorInput = document.getElementById('harvest-total-kotor');
        if (kotorInput) kotorInput.value = '';
        const ongkosInput = document.getElementById('harvest-ongkos');
        if (ongkosInput) ongkosInput.value = '';
        const benihInput = document.getElementById('harvest-modal-benih');
        if (benihInput) benihInput.value = '';
        const obatInput = document.getElementById('harvest-biaya-obat');
        if (obatInput) obatInput.value = '';
        const notesInput = document.getElementById('harvest-notes');
        if (notesInput) notesInput.value = '';

        const dateInput = document.getElementById('harvest-date');
        const initialDate = dateInput ? dateInput.value : '{{ now()->toDateString() }}';

        openModal('modal-harvest');
        calcLiveHarvestSummaryShow();
        fetchBiayaObatShow(cropId || {{ $crop->id }}, initialDate);
    }
    @endif

    function openEndCropModal(cropId, cropName, plantDate) {
        const reasonInput = document.getElementById('end-reason');
        if (reasonInput) reasonInput.value = '';
        const notesInput = document.getElementById('end-notes');
        if (notesInput) notesInput.value = '';
        openModal('modal-end-crop');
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

    function openEditCropModal(cropId, nama, varietas, populasi, tanggalTanam, catatan, emoji) {
        document.getElementById('edit-crop-nama').value = nama;
        document.getElementById('edit-crop-varietas').value = varietas || '';
        document.getElementById('edit-crop-populasi').value = populasi || '';
        document.getElementById('edit-crop-tanggal').value = tanggalTanam;
        document.getElementById('edit-crop-catatan').value = catatan || '';

        const emojiVal = emoji || '🌱';
        const emojiInput = document.getElementById('edit-crop-emoji');
        if (emojiInput) emojiInput.value = emojiVal;
        const previewEl = document.getElementById('edit-crop-emoji-preview');
        if (previewEl) previewEl.innerText = emojiVal;

        openModal('modal-edit-crop');
    }

    // Filter Table Rows
    function filterTable(type) {
        document.querySelectorAll('.filter-chip').forEach(btn => {
            btn.classList.remove('bg-gray-900', 'text-white');
            btn.classList.add('text-text-secondary');
        });

        const activeBtn = document.getElementById(`filter-btn-${type}`);
        if (activeBtn) {
            activeBtn.classList.remove('text-text-secondary');
            activeBtn.classList.add('bg-gray-900', 'text-white');
        }

        const rows = document.querySelectorAll('.hst-table-row');
        rows.forEach(row => {
            if (type === 'all') {
                row.classList.remove('hidden');
            } else if (type === 'today') {
                if (row.dataset.isToday === '1') {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            } else if (type === 'tomorrow') {
                if (row.dataset.isTomorrow === '1') {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            } else if (type === 'has-activity') {
                if (row.dataset.hasActivity === '1') {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            } else if (type === 'pending') {
                if (row.dataset.hasPending === '1') {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            }
        });
    }

    // Jump to HST
    function jumpToHst() {
        const input = document.getElementById('jump-hst');
        if (!input || input.value === '') return;

        const hstVal = parseInt(input.value, 10);
        const targetRow = document.getElementById(`hst-row-${hstVal}`);
        if (targetRow) {
            filterTable('all');
            targetRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
            targetRow.classList.add('bg-amber-100/80', 'ring-2', 'ring-amber-400');
            setTimeout(() => {
                targetRow.classList.remove('bg-amber-100/80', 'ring-2', 'ring-amber-400');
            }, 2500);
        } else {
            const message = `Baris ${LABEL_CODE} ${hstVal} belum masuk dalam rentang tampilan (saat ini sampai ${LABEL_CODE} {{ $maxRowHst }}). Muat tabel sampai ${LABEL_CODE} ${hstVal + 5}?`;
            if (window.AgriSwal) {
                AgriSwal.confirm(`Muat ${LABEL_CODE} ${hstVal + 5}?`, message, 'Muat Tabel', 'Batal').then((confirmed) => {
                    if (confirmed) {
                        window.location.href = `{{ $cropRoute }}?limit_hst=${hstVal + 5}#hst-row-${hstVal}`;
                    }
                });
            }
        }
    }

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
        const totalInput = document.getElementById('harvest-total');
        const priceInput = document.getElementById('harvest-price');
        const kotorInput = document.getElementById('harvest-total-kotor');
        const ongkosInput = document.getElementById('harvest-ongkos');
        const benihInput = document.getElementById('harvest-modal-benih');
        const obatInput = document.getElementById('harvest-biaya-obat');
        const dateInput = document.getElementById('harvest-date');
        const recalcBtn = document.getElementById('btn-recalc-biaya-obat-detail');

        bindPriceAutoDot(priceInput);
        bindPriceAutoDot(kotorInput);
        bindPriceAutoDot(ongkosInput);
        bindPriceAutoDot(benihInput);
        bindPriceAutoDot(obatInput);

        const autoCalcGross = () => {
            if (!totalInput || !priceInput || !kotorInput) return;
            const totalVal = totalInput.value.trim().replace(',', '.');
            const match = totalVal.match(/[0-9]+(?:\.[0-9]+)?/);
            const qty = match ? parseFloat(match[0]) : 0;

            const priceDigits = priceInput.value.replace(/[^0-9]/g, '');
            const unitPrice = priceDigits ? parseFloat(priceDigits) : 0;

            if (qty > 0 && unitPrice > 0) {
                const gross = Math.round(qty * unitPrice);
                kotorInput.value = gross.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }
            if (typeof calcLiveHarvestSummaryShow === 'function') {
                calcLiveHarvestSummaryShow();
            }
        };

        if (totalInput && priceInput) {
            totalInput.addEventListener('input', autoCalcGross);
            priceInput.addEventListener('input', autoCalcGross);
        }

        [kotorInput, ongkosInput, benihInput, obatInput].forEach(inp => {
            if (inp) {
                inp.addEventListener('input', () => {
                    if (typeof calcLiveHarvestSummaryShow === 'function') {
                        calcLiveHarvestSummaryShow();
                    }
                });
            }
        });

        if (dateInput) {
            dateInput.addEventListener('change', () => {
                if (typeof fetchBiayaObatShow === 'function') {
                    fetchBiayaObatShow({{ $crop->id }}, dateInput.value);
                }
            });
        }

        if (recalcBtn) {
            recalcBtn.addEventListener('click', () => {
                if (typeof fetchBiayaObatShow === 'function') {
                    const dt = dateInput ? dateInput.value : '';
                    fetchBiayaObatShow({{ $crop->id }}, dt);
                }
            });
        }

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('tab') === 'obat') {
            switchDetailTab('obat');
        }
    });

    // Sub-Tab detail switching (Log Kalender HST vs Rangkuman Obat)
    function switchDetailTab(tabKey) {
        const paneKalender = document.getElementById('detail-pane-kalender');
        const paneObat = document.getElementById('detail-pane-obat');
        const btnKalender = document.getElementById('btn-detail-tab-kalender');
        const btnObat = document.getElementById('btn-detail-tab-obat');

        if (tabKey === 'obat') {
            if (paneKalender) paneKalender.classList.add('hidden');
            if (paneObat) paneObat.classList.remove('hidden');
            if (btnKalender) {
                btnKalender.className = btnKalender.className
                    .replace(/bg-white text-primary-dark shadow-sm border border-gray-200/, 'text-text-secondary hover:text-text hover:bg-gray-100/60');
            }
            if (btnObat) {
                btnObat.className = btnObat.className
                    .replace('text-text-secondary hover:text-text hover:bg-gray-100/60', 'bg-white text-primary-dark shadow-sm border border-gray-200');
            }
        } else {
            if (paneObat) paneObat.classList.add('hidden');
            if (paneKalender) paneKalender.classList.remove('hidden');
            if (btnObat) {
                btnObat.className = btnObat.className
                    .replace(/bg-white text-primary-dark shadow-sm border border-gray-200/, 'text-text-secondary hover:text-text hover:bg-gray-100/60');
            }
            if (btnKalender) {
                btnKalender.className = btnKalender.className
                    .replace('text-text-secondary hover:text-text hover:bg-gray-100/60', 'bg-white text-primary-dark shadow-sm border border-gray-200');
            }
        }

        const url = new URL(window.location);
        url.searchParams.set('tab', tabKey);
        window.history.replaceState({}, '', url);
    }

    // Toggle collapse/expand section rangkuman obat
    function toggleMedicineSummarySection() {
        const body = document.getElementById('body-rangkuman-obat');
        const label = document.getElementById('label-toggle-med-summary');
        const icon = document.getElementById('icon-toggle-med-summary');
        if (!body) return;
        const isHidden = body.classList.toggle('hidden');
        if (label) label.textContent = isHidden ? 'Buka' : 'Ciutkan';
        if (icon) icon.style.transform = isHidden ? 'rotate(180deg)' : '';
    }

    // Buka modal rincian lengkap aplikasi obat (mendukung jumlah item tak terbatas)
    function openObatDetailModal(btn) {
        const container = btn.closest('.obat-group-container');
        if (!container) return;

        const titleEl = document.getElementById('obat-detail-title');
        const subtitleEl = document.getElementById('obat-detail-subtitle');
        const metaEl = document.getElementById('obat-detail-meta');
        const countBadgeEl = document.getElementById('obat-detail-count-badge');
        const listEl = document.getElementById('obat-detail-list');

        const activityTitle = btn.getAttribute('data-activity-title') || 'Rincian Aplikasi Obat';
        const hstLabel = btn.getAttribute('data-hst-label') || '';
        const metode = btn.getAttribute('data-metode') || '';
        const tank = btn.getAttribute('data-tank') || '';
        const wadahKocor = btn.getAttribute('data-wadah-kocor') || '';
        const dosisTanaman = btn.getAttribute('data-dosis-tanaman') || '';
        const totalBiaya = btn.getAttribute('data-total-biaya') || '';
        const biayaPopulasi = btn.getAttribute('data-biaya-populasi') || '';

        if (titleEl) titleEl.textContent = activityTitle;
        if (subtitleEl) subtitleEl.textContent = hstLabel;

        // Bangun badge metadata (metode, tank/dosis, biaya)
        if (metaEl) {
            const chips = [];
            if (metode === 'Kocor') {
                const kocorExtra = wadahKocor ? ` • ${escapeHtml(wadahKocor)}` : (dosisTanaman ? ` (${escapeHtml(dosisTanaman)})` : '');
                chips.push(`<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">🪣 Kocor${kocorExtra}</span>`);
            } else if (metode === 'Tabur') {
                chips.push(`<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-orange-50 text-orange-800 border border-orange-200">🌾 Tabur${dosisTanaman ? ` (${escapeHtml(dosisTanaman)})` : ''}</span>`);
            } else if (tank) {
                chips.push(`<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-blue-800 border border-blue-200">🌧️ Semprot • ${escapeHtml(tank)}</span>`);
            }
            if (totalBiaya) {
                chips.push(`<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-100/90 text-emerald-900 border border-emerald-300">Total: ${escapeHtml(totalBiaya)}</span>`);
            }
            if (biayaPopulasi && biayaPopulasi !== '—') {
                chips.push(`<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-teal-50 text-teal-800 border border-teal-200">${escapeHtml(biayaPopulasi)}</span>`);
            }

            if (chips.length > 0) {
                metaEl.innerHTML = chips.join('');
                metaEl.classList.remove('hidden');
                metaEl.classList.add('flex');
            } else {
                metaEl.innerHTML = '';
                metaEl.classList.add('hidden');
                metaEl.classList.remove('flex');
            }
        }

        const itemRows = Array.from(container.querySelectorAll('.obat-item-row'));
        if (countBadgeEl) {
            countBadgeEl.textContent = `${itemRows.length} Obat`;
        }

        if (listEl) {
            listEl.innerHTML = itemRows.map((rowEl, idx) => {
                const rawName = (rowEl.querySelector('.obat-item-name')?.textContent || '').trim();
                const rawPrice = (rowEl.querySelector('.obat-item-price')?.textContent || '').trim();

                let obatName = rawName;
                let obatDose = '';
                const colonIdx = rawName.indexOf(':');
                if (colonIdx > 0) {
                    obatName = rawName.slice(0, colonIdx).trim();
                    obatDose = rawName.slice(colonIdx + 1).trim();
                }

                return `
                    <div class="flex items-start justify-between gap-3 p-3 rounded-xl bg-gray-50/90 border border-gray-200/80">
                        <div class="flex items-start gap-2.5 min-w-0 flex-1">
                            <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">
                                ${idx + 1}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs sm:text-sm font-bold text-gray-900 break-words leading-snug">${escapeHtml(obatName)}</div>
                                ${rawPrice ? `<span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">${escapeHtml(rawPrice)}</span>` : ''}
                            </div>
                        </div>
                        ${obatDose ? `<span class="px-2.5 py-1 rounded-lg bg-white border border-emerald-200 text-xs font-bold text-emerald-900 whitespace-nowrap shrink-0 shadow-2xs">${escapeHtml(obatDose)}</span>` : ''}
                    </div>
                `;
            }).join('');
        }

        openModal('modal-obat-detail');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const obatModal = document.getElementById('modal-obat-detail');
            if (obatModal && !obatModal.classList.contains('hidden')) {
                closeModal('modal-obat-detail');
            }
        }
    });

    // Toggle line-clamp for long descriptions in table
    function toggleLineClamp(btn) {
        const textEl = btn.previousElementSibling;
        if (!textEl) return;
        if (textEl.classList.contains('line-clamp-2')) {
            textEl.classList.remove('line-clamp-2');
            btn.textContent = 'Sembunyikan';
        } else {
            textEl.classList.add('line-clamp-2');
            btn.textContent = 'Selengkapnya...';
        }
    }

    // ── Dukungan Offline Kalender HST (IndexedDB & Drafts) ──
    async function fileToBase64(file) {
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onload = (e) => resolve(e.target.result);
            reader.onerror = () => resolve(null);
            reader.readAsDataURL(file);
        });
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatHstDateParts(hstVal) {
        const base = new Date(PLANT_DATE_STRING + 'T00:00:00');
        base.setDate(base.getDate() + (parseInt(hstVal, 10) || 0));
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const monthsShort = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const dayName = days[base.getDay()] || '';
        const dd = String(base.getDate()).padStart(2, '0');
        const mm = String(base.getMonth() + 1).padStart(2, '0');
        const mShort = monthsShort[base.getMonth()] || '';
        const yyyy = base.getFullYear();
        return {
            iso: `${yyyy}-${mm}-${dd}`,
            label: `${dayName}, ${dd}-${mm}-${yyyy}`,
            shortLabel: `${dayName}, ${dd} ${mShort} ${yyyy}`
        };
    }

    function updateTableRowCountBadge() {
        const badge = document.getElementById('tab-kalender-count');
        if (badge) {
            badge.textContent = `${document.querySelectorAll('tr.hst-table-row').length} Hari`;
        }
    }

    function ensureHstRow(hstVal) {
        const targetHst = parseInt(hstVal, 10) || 0;
        let row = document.getElementById('hst-row-' + targetHst);
        if (row) return row;

        const firstRow = document.querySelector('tr.hst-table-row');
        const tbody = firstRow ? firstRow.parentElement : document.querySelector('table tbody');
        if (!tbody) return null;

        const dateParts = formatHstDateParts(targetHst);
        row = document.createElement('tr');
        row.id = 'hst-row-' + targetHst;
        row.dataset.hst = String(targetHst);
        row.dataset.hasActivity = '0';
        row.dataset.isToday = '0';
        row.dataset.isTomorrow = '0';
        row.dataset.hasPending = '0';
        row.className = 'hst-table-row transition-colors group';
        row.innerHTML = `
            <td class="py-3 px-2 text-center align-top font-mono font-bold whitespace-nowrap sticky left-0 z-20 w-[76px] min-w-[76px] max-w-[76px] border-b border-r shadow-[3px_0_6px_-2px_rgba(0,0,0,0.14)] bg-white group-hover:bg-gray-50 border-b-gray-200 border-r-gray-300 text-gray-900">
                <div class="flex flex-col items-center justify-center">
                    <span class="text-sm sm:text-base font-black text-gray-900">${targetHst}${LABEL_CODE}</span>
                </div>
            </td>
            <td class="py-3 px-4 align-top whitespace-nowrap border-b border-r border-gray-300 bg-white group-hover:bg-gray-50/50 border-b-gray-200">
                <div class="font-medium text-gray-800">${escapeHtml(dateParts.label)}</div>
            </td>
            <td class="py-3 px-4 align-top border-b border-r border-gray-300 bg-white group-hover:bg-gray-50/50 border-b-gray-200"></td>
            <td class="py-3 px-4 align-top border-b border-r border-gray-300 bg-white group-hover:bg-gray-50/50 border-b-gray-200 text-gray-800"></td>
            <td class="py-3 px-4 align-top border-b border-r border-gray-300 bg-white group-hover:bg-gray-50/50 border-b-gray-200 text-gray-800"></td>
            <td class="py-3 px-4 align-top border-b border-gray-300 bg-white group-hover:bg-gray-50/50 border-b-gray-200 text-gray-800"></td>
        `;

        const existingRows = Array.from(tbody.querySelectorAll('tr.hst-table-row'));
        const nextRow = existingRows.find(r => parseInt(r.dataset.hst || '0', 10) > targetHst);
        if (nextRow) {
            tbody.insertBefore(row, nextRow);
        } else {
            tbody.appendChild(row);
        }
        updateTableRowCountBadge();
        return row;
    }

    function openEditActivityById(activityId) {
        const act = CROP_ACTIVITIES.find(a => Number(a.id) === Number(activityId));
        if (!act) return;
        const dateParts = formatHstDateParts(act.target_hst);
        openEditActivityModal(
            act.id,
            act.nama_kegiatan || '',
            act.target_hst ?? 0,
            dateParts.iso,
            act.aplikasi_obat || '',
            act.sasaran || '',
            act.keterangan || act.catatan || '',
            Array.isArray(act.foto_urls) ? act.foto_urls : [],
            act.jumlah_tank !== null && act.jumlah_tank !== undefined ? Number(act.jumlah_tank) : 1,
            act.total_biaya_obat !== null && act.total_biaya_obat !== undefined ? Number(act.total_biaya_obat) : 0,
            act.metode_aplikasi || 'Semprot',
            act.populasi_target !== null && act.populasi_target !== undefined ? Number(act.populasi_target) : (CROP_NUMERIC_POPULASI || 0),
            act.dosis_per_tanaman !== null && act.dosis_per_tanaman !== undefined ? Number(act.dosis_per_tanaman) : null,
            act.wadah_kocor !== null && act.wadah_kocor !== undefined ? Number(act.wadah_kocor) : null,
            act.takaran_tabur || null
        );
    }

    function formatActRp(val) {
        const n = Number(val || 0);
        return n > 0 ? `Rp ${Math.round(n).toLocaleString('id-ID')}` : '';
    }

    function formatActTank(act) {
        if (act.formatted_jumlah_tank) return act.formatted_jumlah_tank;
        const v = Number(act.jumlah_tank || 0);
        if (v <= 0) return '';
        return Math.abs(v - 0.5) < 0.001 ? '1/2 Tank' : `${Number.isInteger(v) ? v : v} Tank`;
    }

    function splitObatNamePrice(rawItem) {
        const m = String(rawItem).match(/^(.*?)\s*\((Rp\s*[\d.,]+)\)$/i);
        if (m) {
            return { text: m[1].trim(), price: m[2].trim() };
        }
        return { text: String(rawItem).trim(), price: null };
    }

    function renderHstRowCells(hstVal) {
        const targetHst = parseInt(hstVal, 10) || 0;
        const row = ensureHstRow(targetHst);
        if (!row) return;

        const isToday = row.dataset.isToday === '1';
        const isTomorrow = row.dataset.isTomorrow === '1';
        const isPlantingDay = (targetHst === 0);
        const dateParts = formatHstDateParts(targetHst);

        const rowActivities = CROP_ACTIVITIES
            .filter(a => Number(a.target_hst) === targetHst)
            .sort((a, b) => Number(a.id) - Number(b.id));
        const rowHarvests = CROP_HARVESTS
            .filter(h => Number(h.hst_saat_panen) === targetHst)
            .sort((a, b) => Number(a.panen_ke) - Number(b.panen_ke));

        const hasAct = rowActivities.length > 0;
        const hasPending = rowActivities.some(a => a.status !== 'Selesai');
        row.dataset.hasActivity = hasAct ? '1' : '0';
        row.dataset.hasPending = hasPending ? '1' : '0';

        // 1. Kolom KALENDER
        const colCal = row.children[1];
        if (colCal) {
            let calHtml = `<div class="${isToday ? 'font-bold text-emerald-950 text-sm' : 'font-medium text-gray-800'}">${escapeHtml(dateParts.label)}</div>`;
            if (isPlantingDay) {
                calHtml += `
                    <div class="text-[11px] text-emerald-700 font-semibold mt-0.5 inline-flex items-center gap-1">
                        <svg class="w-3 h-3 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12m0 0C12 7.58 8.42 4 4 4c0 4.42 3.58 8 8 8zm0 0c0-4.42 3.58-8 8-8 0 4.42-3.58 8-8 8z"/>
                        </svg>
                        <span>${CROP_IS_HSS ? 'Hari Pertama Semai' : 'Hari Pertama Tanam'}</span>
                    </div>
                `;
            }
            @if (!$crop->is_hss)
            if (rowHarvests.length > 0) {
                calHtml += `<div class="mt-1 space-y-1">`;
                rowHarvests.forEach(hrv => {
                    calHtml += `
                        <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-100 text-amber-900 border border-amber-300 text-[11px] font-bold">
                            <svg class="w-3 h-3 text-amber-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18c-2 2-3 5-3 9 0 3.5 1 6.5 3 9m0-18c2 2 3 5 3 9 0 3.5-1 6.5-3 9M6.5 7.5c2 1 4.5 1.5 5.5 1.5m-5.5 5c2 1 4.5 1.5 5.5 1.5m11-6.5c-2 1-4.5 1.5-5.5 1.5m5.5 5c-2 1-4.5 1.5-5.5 1.5"/>
                            </svg>
                            <span>Panen ke-${Number(hrv.panen_ke)}</span>
                            ${hrv.total_panen ? `<span class="text-amber-800 font-medium">(${escapeHtml(hrv.total_panen)})</span>` : ''}
                        </div>
                    `;
                });
                calHtml += `</div>`;
            }
            @endif
            colCal.innerHTML = calHtml;
        }

        // 2. Kolom KEGIATAN
        const colKegiatan = row.children[2];
        if (colKegiatan) {
            let kegHtml = '';
            const plantingBlock = `
                <div class="text-emerald-800 font-bold flex items-center gap-1.5 ${hasAct ? 'pb-1 border-b border-gray-100' : ''}">
                    <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12m0 0C12 7.58 8.42 4 4 4c0 4.42 3.58 8 8 8zm0 0c0-4.42 3.58-8 8-8 0 4.42-3.58 8-8 8z"/>
                    </svg>
                    <span>${CROP_IS_HSS ? 'Menyemai Bibit' : 'Menanam Bibit'}</span>
                </div>
            `;

            if (hasAct) {
                kegHtml += `<div class="space-y-2">`;
                if (isPlantingDay) kegHtml += plantingBlock;
                rowActivities.forEach(act => {
                    const isDone = act.status === 'Selesai';
                    kegHtml += `
                        <div id="activity-item-${act.id}" class="flex items-start justify-between gap-2 p-1.5 rounded-lg ${isToday ? 'bg-white/90 border border-emerald-300 shadow-xs' : (isDone ? 'bg-gray-100/80 text-text-muted' : 'bg-white border border-gray-200')}">
                            <div class="min-w-0 flex-1 flex items-start gap-2">
                                <button type="button"
                                        onclick="toggleActivityStatus(${act.id})"
                                        title="${isDone ? 'Status: Selesai. Klik untuk batalkan.' : 'Status: Belum. Klik untuk tandai Selesai.'}"
                                        class="w-5 h-5 mt-0.5 rounded-md flex items-center justify-center transition-all cursor-pointer shrink-0 ${isDone ? 'bg-emerald-600 border-2 border-emerald-600 text-white shadow-2xs hover:bg-emerald-700' : 'border-2 border-gray-300 hover:border-emerald-500 hover:bg-emerald-50 text-transparent hover:text-emerald-600'}">
                                    <svg class="w-3.5 h-3.5 ${isDone ? 'block' : 'opacity-0 hover:opacity-100'}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                    </svg>
                                </button>
                                <div class="min-w-0 flex-1">
                                    <span class="font-semibold text-xs sm:text-sm ${isDone ? 'line-through text-gray-400' : 'text-gray-900'} break-words">${escapeHtml(act.nama_kegiatan)}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1 shrink-0 opacity-80 group-hover:opacity-100">
                                <button type="button"
                                        onclick="openEditActivityById(${act.id})"
                                        title="Edit kegiatan"
                                        class="p-1 rounded hover:bg-gray-200 text-text-secondary">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                    </svg>
                                </button>
                                <form method="POST"
                                      action="/kalender-hst/kegiatan/${act.id}"
                                      data-confirm-delete="${escapeHtml(act.nama_kegiatan)}"
                                      data-confirm-title="Hapus Kegiatan?">
                                    <input type="hidden" name="_token" value="${escapeHtml(CSRF_TOKEN)}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" title="Hapus kegiatan dan file foto fisiknya" class="p-1 rounded hover:bg-red-100 text-red-500">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    `;
                });
                if (CROP_IS_ACTIVE) {
                    kegHtml += `
                        <button type="button"
                                onclick="openAddActivityModal(${targetHst}, '${dateParts.iso}')"
                                class="mt-1 text-[11px] font-semibold text-primary hover:underline inline-flex items-center gap-0.5 opacity-80 hover:opacity-100 cursor-pointer">
                            <span>Catat lagi</span>
                        </button>
                    `;
                }
                kegHtml += `</div>`;
            } else if (isPlantingDay) {
                kegHtml += `<div class="space-y-1.5">${plantingBlock}`;
                if (CROP_IS_ACTIVE) {
                    kegHtml += `
                        <button type="button"
                                onclick="openAddActivityModal(${targetHst}, '${dateParts.iso}')"
                                class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-md text-emerald-800 bg-emerald-50/70 hover:bg-emerald-100 border border-emerald-200 shadow-2xs transition-colors cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            <span>Catat</span>
                        </button>
                    `;
                }
                kegHtml += `</div>`;
            }

            @if (!$crop->is_hss)
            if (rowHarvests.length > 0) {
                kegHtml += `<div class="space-y-1.5 ${hasAct || isPlantingDay ? 'mt-2 pt-2 border-t border-gray-200' : ''}">`;
                rowHarvests.forEach(hrv => {
                    const numKotor = Number(hrv.numeric_harga_kotor || 0);
                    const numTotalBiaya = Number(hrv.numeric_total_biaya || 0);
                    const numBersih = Number(hrv.numeric_pendapatan_bersih || 0);
                    const hargaPanenLabel = hrv.harga_panen ? (String(hrv.harga_panen).startsWith('Rp') ? hrv.harga_panen : `Rp ${hrv.harga_panen}`) : '';
                    kegHtml += `
                        <div class="p-2 rounded-lg bg-amber-50/90 border border-amber-200 text-xs text-amber-950">
                            <div class="font-bold flex items-center justify-between gap-2 flex-wrap">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-amber-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18c-2 2-3 5-3 9 0 3.5 1 6.5 3 9m0-18c2 2 3 5 3 9 0 3.5-1 6.5-3 9M6.5 7.5c2 1 4.5 1.5 5.5 1.5m-5.5 5c2 1 4.5 1.5 5.5 1.5m11-6.5c-2 1-4.5 1.5-5.5 1.5m5.5 5c-2 1-4.5 1.5-5.5 1.5"/>
                                    </svg>
                                    <span>Panen ke-${Number(hrv.panen_ke)}</span>
                                    ${hrv.total_panen ? `<span class="text-amber-800 font-semibold">: ${escapeHtml(hrv.total_panen)}</span>` : ''}
                                </span>
                                <div class="flex items-center gap-1.5 text-[11px]">
                                    ${numKotor > 0
                                        ? `<span class="text-emerald-800 font-extrabold bg-emerald-100/70 px-1.5 py-0.5 rounded border border-emerald-300">Kotor: ${escapeHtml(hrv.formatted_harga_kotor || formatActRp(numKotor))}</span>`
                                        : (hargaPanenLabel ? `<span class="text-emerald-700 font-semibold">${escapeHtml(hargaPanenLabel)}</span>` : '')}
                                </div>
                            </div>
                            ${(numTotalBiaya > 0 || numBersih !== 0) ? `
                                <div class="mt-1.5 pt-1.5 border-t border-amber-200/60 flex items-center gap-1.5 flex-wrap text-[10px]">
                                    ${Number(hrv.numeric_ongkos_panen || 0) > 0 ? `<span class="px-1.5 py-0.5 rounded bg-white text-gray-700 border border-gray-200">Ongkos: ${escapeHtml(hrv.formatted_ongkos_panen)}</span>` : ''}
                                    ${Number(hrv.numeric_modal_benih || 0) > 0 ? `<span class="px-1.5 py-0.5 rounded bg-white text-gray-700 border border-gray-200">Benih: ${escapeHtml(hrv.formatted_modal_benih)}</span>` : ''}
                                    ${Number(hrv.numeric_biaya_obat || 0) > 0 ? `<span class="px-1.5 py-0.5 rounded bg-white text-gray-700 border border-gray-200">Obat: ${escapeHtml(hrv.formatted_biaya_obat)}</span>` : ''}
                                    ${numBersih !== 0 ? `<span class="px-1.5 py-0.5 rounded border ${numBersih >= 0 ? 'bg-emerald-100/80 text-emerald-900 border-emerald-300 font-extrabold' : 'bg-rose-100/80 text-rose-900 border-rose-300 font-extrabold'}">Bersih: ${escapeHtml(hrv.formatted_pendapatan_bersih)}</span>` : ''}
                                </div>
                            ` : ''}
                            ${hrv.catatan ? `<p class="text-[11px] text-amber-800 mt-0.5 italic">${escapeHtml(hrv.catatan)}</p>` : ''}
                        </div>
                    `;
                });
                kegHtml += `</div>`;
            }
            @endif

            if (CROP_IS_ACTIVE && !hasAct && !isPlantingDay) {
                kegHtml += `
                    <button type="button"
                            onclick="openAddActivityModal(${targetHst}, '${dateParts.iso}')"
                            class="${isToday ? 'inline-flex font-bold text-emerald-800 bg-white px-2.5 py-1 rounded-md border border-emerald-300 shadow-xs' : 'inline-flex items-center gap-1 text-xs font-semibold px-2 py-1 rounded-md text-emerald-800 bg-emerald-50/70 hover:bg-emerald-100 border border-emerald-200 shadow-2xs transition-colors'} cursor-pointer ${rowHarvests.length > 0 ? 'mt-2' : ''}">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        <span>Catat</span>
                    </button>
                `;
            }
            colKegiatan.innerHTML = kegHtml;
        }

        // 3. Kolom APLIKASI OBAT
        const colObat = row.children[3];
        if (colObat) {
            if (hasAct) {
                let obatHtml = `<div class="space-y-2.5">`;
                rowActivities.forEach(act => {
                    const totalBiayaNum = Number(act.total_biaya_obat || 0);
                    const hasObatOrBiaya = Boolean(act.aplikasi_obat) || totalBiayaNum > 0;
                    const metode = act.metode_aplikasi || 'Semprot';
                    const formattedBiaya = act.formatted_total_biaya_obat || formatActRp(totalBiayaNum);
                    const formattedTank = formatActTank(act);
                    const formattedKocor = act.formatted_kocor || '';
                    const formattedTabur = act.formatted_tabur || '';
                    const formattedPerPop = act.formatted_biaya_per_populasi || (totalBiayaNum > 0 && CROP_NUMERIC_POPULASI > 0 ? formatRupiahPerPopulasi(totalBiayaNum / CROP_NUMERIC_POPULASI, CROP_POPULASI_UNIT) : '');

                    obatHtml += `<div>`;
                    if (hasObatOrBiaya) {
                        if (act.aplikasi_obat) {
                            const obatItems = String(act.aplikasi_obat).split(',').map(s => s.trim()).filter(Boolean);
                            if (obatItems.length > 1) {
                                obatHtml += `<div class="space-y-1.5 obat-group-container">`;
                                obatItems.forEach((oItem, oIdx) => {
                                    const parsed = splitObatNamePrice(oItem);
                                    obatHtml += `
                                        <div class="obat-item-row text-xs leading-snug flex items-start gap-1.5 ${oIdx >= 2 ? 'obat-extra-item hidden' : ''}">
                                            <span class="text-emerald-600 font-bold shrink-0 mt-0.5">•</span>
                                            <div class="min-w-0 flex flex-wrap items-center gap-1">
                                                <span class="obat-item-name font-medium ${isToday ? 'text-emerald-950 font-semibold' : 'text-gray-900'} break-words">${escapeHtml(parsed.text)}</span>
                                                ${parsed.price ? `<span class="obat-item-price inline-block px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100/90 text-emerald-800 border border-emerald-300 whitespace-nowrap">${escapeHtml(parsed.price)}</span>` : ''}
                                            </div>
                                        </div>
                                    `;
                                });
                                if (obatItems.length > 2) {
                                    let dosisTanamanLabel = '';
                                    if (metode === 'Kocor' && act.dosis_per_tanaman) {
                                        dosisTanamanLabel = `${Number(act.dosis_per_tanaman)} ml/${CROP_POPULASI_UNIT}`;
                                    } else if (metode === 'Tabur' && formattedTabur) {
                                        dosisTanamanLabel = formattedTabur;
                                    }
                                    obatHtml += `
                                        <button type="button"
                                                onclick="openObatDetailModal(this)"
                                                data-activity-title="${escapeHtml(act.nama_kegiatan)}"
                                                data-hst-label="${targetHst} ${LABEL_CODE} • ${escapeHtml(dateParts.shortLabel)}"
                                                data-metode="${escapeHtml(metode)}"
                                                data-tank="${escapeHtml(formattedTank)}"
                                                data-wadah-kocor="${escapeHtml(metode === 'Kocor' ? formattedKocor : '')}"
                                                data-dosis-tanaman="${escapeHtml(dosisTanamanLabel)}"
                                                data-total-biaya="${escapeHtml(formattedBiaya)}"
                                                data-biaya-populasi="${escapeHtml(formattedPerPop)}"
                                                class="inline-flex items-center gap-1 mt-1 px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/90 text-[11px] font-bold text-emerald-800 hover:text-emerald-950 transition-colors cursor-pointer shadow-2xs">
                                            <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/>
                                            </svg>
                                            <span>Lihat semua (${obatItems.length} obat)</span>
                                        </button>
                                    `;
                                }
                                obatHtml += `</div>`;
                            } else {
                                const parsed = splitObatNamePrice(obatItems[0] || act.aplikasi_obat);
                                obatHtml += `
                                    <div class="text-xs font-medium leading-relaxed ${isToday ? 'text-emerald-950 font-semibold' : 'text-gray-900'} break-words flex flex-wrap items-center gap-1">
                                        <span>${escapeHtml(parsed.text)}</span>
                                        ${parsed.price ? `<span class="inline-block px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100/90 text-emerald-800 border border-emerald-300 whitespace-nowrap">${escapeHtml(parsed.price)}</span>` : ''}
                                    </div>
                                `;
                            }
                        }

                        const showMetaRow = metode === 'Kocor' || metode === 'Tabur' || (act.jumlah_tank && Number(act.jumlah_tank) !== 1) || (act.aplikasi_obat && act.jumlah_tank) || totalBiayaNum > 0;
                        if (showMetaRow) {
                            obatHtml += `<div class="flex items-center gap-1.5 flex-wrap ${act.aplikasi_obat ? 'mt-1.5 pt-1 border-t border-emerald-100/60' : ''}">`;
                            if (metode === 'Kocor') {
                                const kocorDetail = formattedKocor ? ` • ${formattedKocor}` : (act.dosis_per_tanaman ? ` (${Number(act.dosis_per_tanaman)} ml/${CROP_POPULASI_UNIT})` : '');
                                obatHtml += `<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200" title="Metode Kocor"><span>🪣 Kocor${escapeHtml(kocorDetail)}</span></span>`;
                            } else if (metode === 'Tabur') {
                                const taburDetail = formattedTabur ? ` • ${formattedTabur}` : '';
                                obatHtml += `<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-orange-50 text-orange-800 border border-orange-200" title="Metode Tabur"><span>🌾 Tabur${escapeHtml(taburDetail)}</span></span>`;
                            } else if (act.jumlah_tank) {
                                obatHtml += `
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-200" title="Jumlah tank semprot">
                                        <svg class="w-3 h-3 text-blue-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                        </svg>
                                        <span>${escapeHtml(formattedTank)}</span>
                                    </span>
                                `;
                            }
                            if (totalBiayaNum > 0) {
                                obatHtml += `
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100/90 text-emerald-900 border border-emerald-300" title="Total biaya obat kegiatan ini">
                                        <svg class="w-3 h-3 text-emerald-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>Total: ${escapeHtml(formattedBiaya)}</span>
                                    </span>
                                `;
                                if (formattedPerPop) {
                                    obatHtml += `
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-800 border border-teal-200">
                                            <span>${escapeHtml(formattedPerPop)}</span>
                                        </span>
                                    `;
                                }
                            }
                            obatHtml += `</div>`;
                        }
                    } else {
                        obatHtml += `<span class="${isToday ? 'text-emerald-500' : 'text-gray-300'}">-</span>`;
                    }
                    obatHtml += `</div>`;
                });
                obatHtml += `</div>`;
                colObat.innerHTML = obatHtml;
            } else if (CROP_IS_ACTIVE) {
                colObat.innerHTML = `
                    <button type="button"
                            onclick="openAddActivityModal(${targetHst}, '${dateParts.iso}')"
                            class="text-xs text-emerald-700 hover:text-emerald-900 font-semibold hover:underline inline-flex items-center gap-1 cursor-pointer"
                            title="Catat aplikasi obat pada ${LABEL_CODE} ini">
                        <span>+ Tambah Obat</span>
                    </button>
                `;
            } else {
                colObat.innerHTML = `<span class="${isToday ? 'text-emerald-500' : 'text-gray-300'}">-</span>`;
            }
        }

        // 4. Kolom SASARAN
        const colSasaran = row.children[4];
        if (colSasaran) {
            if (hasAct) {
                let sasHtml = `<div class="space-y-2">`;
                rowActivities.forEach(act => {
                    sasHtml += `<div>`;
                    if (act.sasaran) {
                        sasHtml += `<span class="inline-block px-2 py-0.5 rounded ${isToday ? 'bg-white/90 text-emerald-900 font-semibold border border-emerald-300' : 'bg-gray-100 text-gray-800 text-xs font-medium'} break-words max-w-[200px]">${escapeHtml(act.sasaran)}</span>`;
                    } else {
                        sasHtml += `<span class="${isToday ? 'text-emerald-500' : 'text-gray-300'}">-</span>`;
                    }
                    sasHtml += `</div>`;
                });
                sasHtml += `</div>`;
                colSasaran.innerHTML = sasHtml;
            } else {
                colSasaran.innerHTML = `<span class="${isToday ? 'text-emerald-500' : 'text-gray-300'}">-</span>`;
            }
        }

        // 5. Kolom KETERANGAN
        const colKet = row.children[5];
        if (colKet) {
            if (isPlantingDay) {
                colKet.innerHTML = `
                    <div class="font-bold text-emerald-800 flex items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded-md bg-emerald-100 border border-emerald-300 text-emerald-900">${CROP_IS_HSS ? 'Hari Semai' : 'Hari Menanam'}</span>
                    </div>
                    ${CROP_CATATAN ? `<p class="text-xs text-text-muted mt-1 italic break-words">${escapeHtml(CROP_CATATAN)}</p>` : ''}
                `;
            } else if (hasAct) {
                let ketHtml = `<div class="space-y-2">`;
                rowActivities.forEach(act => {
                    const ket = act.keterangan || act.catatan || '';
                    if (ket) {
                        ketHtml += `
                            <div class="text-xs leading-relaxed ${isToday ? 'text-emerald-950 font-medium' : 'text-gray-700'}">
                                <div class="${ket.length > 80 ? 'line-clamp-2' : ''} break-words transition-all">${escapeHtml(ket)}</div>
                                ${ket.length > 80 ? `<button type="button" onclick="toggleLineClamp(this)" class="text-[10px] text-emerald-700 hover:text-emerald-900 font-bold underline mt-0.5 block cursor-pointer">Selengkapnya...</button>` : ''}
                            </div>
                        `;
                    } else {
                        ketHtml += `<span class="${isToday ? 'text-emerald-500' : 'text-gray-300'}">-</span>`;
                    }
                });
                ketHtml += `</div>`;
                colKet.innerHTML = ketHtml;
            } else {
                colKet.innerHTML = `<span class="${isToday ? 'text-emerald-500' : 'text-gray-300'}">-</span>`;
            }
        }

        // Re-apply offline drafts for this HST so pending drafts stay visible
        OFFLINE_DRAFT_REGISTRY.forEach(draft => {
            if (Number(draft.target_hst) === targetHst && !draft._deleted && !draft._edited && !draft._toggled && !draft._deletedPhoto) {
                renderDraftActivityInRow(draft);
            }
        });
    }

    function upsertActivityInState(act) {
        if (!act || !act.id) return;
        const idx = CROP_ACTIVITIES.findIndex(a => Number(a.id) === Number(act.id));
        const oldHst = idx >= 0 ? Number(CROP_ACTIVITIES[idx].target_hst) : null;
        if (idx >= 0) {
            CROP_ACTIVITIES[idx] = { ...CROP_ACTIVITIES[idx], ...act };
        } else {
            CROP_ACTIVITIES.push(act);
        }
        const newHst = Number(act.target_hst);
        if (oldHst !== null && oldHst !== newHst) {
            renderHstRowCells(oldHst);
        }
        renderHstRowCells(newHst);
    }

    function removeActivityFromState(activityId) {
        const idx = CROP_ACTIVITIES.findIndex(a => Number(a.id) === Number(activityId));
        if (idx < 0) return false;
        const oldHst = Number(CROP_ACTIVITIES[idx].target_hst);
        CROP_ACTIVITIES.splice(idx, 1);
        renderHstRowCells(oldHst);
        return true;
    }

    function renderMedicineSummary(summary) {
        if (!summary) return;

        const headerBiayaEl = document.getElementById('crop-header-biaya-obat');
        if (headerBiayaEl) headerBiayaEl.textContent = summary.formatted_total_biaya || 'Rp 0';

        const headerJenisBtn = document.getElementById('crop-header-jenis-obat-btn');
        if (headerJenisBtn) headerJenisBtn.textContent = `${summary.total_jenis_obat || 0} Obat`;

        const pillBtn = document.getElementById('actionbar-obat-pill');
        const pillText = document.getElementById('actionbar-obat-pill-text');
        if (pillBtn) {
            pillBtn.classList.toggle('hidden', !(summary.total_aplikasi_count > 0));
        }
        if (pillText) {
            pillText.textContent = `${summary.total_jenis_obat || 0} Obat (${summary.formatted_total_tank || '0 Tank'})`;
        }

        const tabBadge = document.getElementById('btn-detail-tab-obat-badge');
        if (tabBadge) {
            tabBadge.classList.toggle('hidden', !(summary.total_aplikasi_count > 0));
            tabBadge.innerHTML = `<span class="hidden sm:inline">${Number(summary.total_jenis_obat || 0)} Obat • </span>${escapeHtml(summary.formatted_total_biaya || 'Rp 0')}`;
        }

        const bodyEl = document.getElementById('body-rangkuman-obat');
        if (!bodyEl) return;

        const perPopSummary = (summary.formatted_biaya_per_populasi && summary.formatted_biaya_per_populasi !== '—')
            ? `<div class="inline-flex items-center gap-1 text-[11px] font-bold text-teal-800 bg-teal-100/80 px-2 py-0.5 rounded-md border border-teal-200 mt-1" title="Total biaya obat dibagi populasi tanaman"><span>≈ ${escapeHtml(summary.formatted_biaya_per_populasi)}</span><span class="text-[10px] text-teal-700 font-normal">(${escapeHtml(CROP_POPULASI_LABEL)})</span></div>`
            : `<span class="text-[10px] text-emerald-700 font-medium">Estimasi pengeluaran obat</span>`;

        const items = Array.isArray(summary.items) ? summary.items : [];
        let breakdownHtml = '';

        if (items.length === 0) {
            if (Number(summary.total_biaya || 0) > 0) {
                breakdownHtml = `
                    <div class="p-5 rounded-2xl border border-emerald-200 bg-emerald-50/40 text-center">
                        <p class="text-xs font-bold text-emerald-950">Total Biaya Obat Manual Tercatat: ${escapeHtml(summary.formatted_total_biaya || 'Rp 0')}</p>
                        ${(summary.formatted_biaya_per_populasi && summary.formatted_biaya_per_populasi !== '—')
                            ? `<p class="text-[11px] font-semibold text-teal-800 mt-1">Biaya per Populasi: ≈ ${escapeHtml(summary.formatted_biaya_per_populasi)} (${escapeHtml(CROP_POPULASI_LABEL)})</p>`
                            : ''}
                    </div>
                `;
            } else {
                breakdownHtml = `
                    <div class="p-6 rounded-2xl border border-dashed border-gray-200 text-center bg-gray-50/50">
                        <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center mb-2">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12m0 0C12 7.58 8.42 4 4 4c0 4.42 3.58 8 8 8zm0 0c0-4.42 3.58-8 8-8 0 4.42-3.58 8-8 8z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-700">Belum ada pemakaian obat yang dicatat untuk ${escapeHtml(CROP_NAMA)}</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">Obat, dosis, dan biaya obat yang Anda masukkan saat mencatat kegiatan perawatan akan otomatis terakumulasi di sini.</p>
                    </div>
                `;
            }
        } else {
            const rowsHtml = items.map(item => {
                const jLow = String(item.jenis || '').toLowerCase();
                const jClass = jLow.includes('insek')
                    ? 'bg-amber-100 text-amber-800'
                    : (jLow.includes('fungi') ? 'bg-blue-100 text-blue-800' : (jLow.includes('herbi') ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800'));
                const riwayatBadges = (item.riwayat || []).map(r => `
                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-50 border border-emerald-200 text-emerald-800"
                          title="${escapeHtml(r.nama_kegiatan)} (${escapeHtml(r.tanggal || `${LABEL_CODE} ${r.hst}`)}): ${escapeHtml(r.dosis_per_tank_text || '')} (${r.jumlah_tank} Tank = ${escapeHtml(r.total_dosis_text || '')}, ${escapeHtml(r.formatted_biaya || '')})">
                        ${LABEL_CODE} ${Number(r.hst)}
                    </span>
                `).join('');

                return `
                    <tr class="hover:bg-emerald-50/30 transition-colors">
                        <td class="py-3 px-3.5 font-bold text-gray-900">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                <span>${escapeHtml(item.nama)}</span>
                            </div>
                        </td>
                        <td class="py-3 px-3.5">
                            ${item.jenis ? `<span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold ${jClass}">${escapeHtml(item.jenis)}</span>` : '<span class="text-gray-400 text-[11px]">—</span>'}
                        </td>
                        <td class="py-3 px-3.5 text-center">
                            <span class="font-bold text-gray-900">${Number(item.frekuensi || 0)}x</span>
                            <span class="text-gray-400 mx-1">•</span>
                            <span class="text-emerald-700 font-semibold">${escapeHtml(item.formatted_total_tank || '')}</span>
                        </td>
                        <td class="py-3 px-3.5 text-center font-bold text-gray-900">
                            <span class="px-2 py-0.5 rounded-lg bg-gray-100 font-mono text-[11px] text-gray-800">${escapeHtml(item.total_dosis_text || '—')}</span>
                        </td>
                        <td class="py-3 px-3.5 text-right font-black text-emerald-800">
                            <span>${escapeHtml(item.formatted_total_biaya || '—')}</span>
                            ${(item.formatted_biaya_per_populasi && item.formatted_biaya_per_populasi !== '—')
                                ? `<div class="mt-0.5"><span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-800 border border-teal-200 whitespace-nowrap">${escapeHtml(item.formatted_biaya_per_populasi)}</span></div>`
                                : ''}
                        </td>
                        <td class="py-3 px-3.5 text-center">
                            <div class="flex items-center justify-center gap-1 flex-wrap max-w-xs mx-auto">${riwayatBadges}</div>
                        </td>
                    </tr>
                `;
            }).join('');

            breakdownHtml = `
                <div class="rounded-2xl border border-gray-200 overflow-hidden shadow-2xs">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-gray-50/90 border-b border-gray-200 text-gray-600 font-bold uppercase text-[10px] tracking-wider">
                                    <th class="py-2.5 px-3.5">Nama Obat</th>
                                    <th class="py-2.5 px-3.5">Kategori</th>
                                    <th class="py-2.5 px-3.5 text-center">Frekuensi & Tangki</th>
                                    <th class="py-2.5 px-3.5 text-center">Total Dosis</th>
                                    <th class="py-2.5 px-3.5 text-right">Total Estimasi Biaya</th>
                                    <th class="py-2.5 px-3.5 text-center">Riwayat ${LABEL_CODE}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">${rowsHtml}</tbody>
                            <tfoot class="bg-gray-50/80 border-t border-gray-200">
                                <tr class="text-xs">
                                    <td colspan="2" class="py-2.5 px-3.5 font-bold text-gray-700">Subtotal</td>
                                    <td class="py-2.5 px-3.5 text-center text-gray-400 font-normal">—</td>
                                    <td class="py-2.5 px-3.5 text-center text-gray-400 font-normal">—</td>
                                    <td class="py-2.5 px-3.5 text-right">
                                        <span class="font-bold text-gray-900 text-xs block leading-tight">${escapeHtml(summary.formatted_total_biaya || 'Rp 0')}</span>
                                        ${(summary.formatted_biaya_per_populasi && summary.formatted_biaya_per_populasi !== '—')
                                            ? `<div class="mt-0.5"><span class="inline-block px-1.5 py-0.2 rounded text-[10px] font-semibold bg-teal-50 text-teal-800 border border-teal-200 whitespace-nowrap">≈ ${escapeHtml(summary.formatted_biaya_per_populasi)}</span></div>`
                                            : ''}
                                    </td>
                                    <td class="py-2.5 px-3.5 text-center text-gray-400 font-normal">—</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            `;
        }

        bodyEl.innerHTML = `
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="p-3.5 rounded-2xl bg-gradient-to-br from-emerald-50/80 to-emerald-100/40 border border-emerald-200/80 flex items-center justify-between shadow-2xs">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800/90 block">Total Biaya Obat</span>
                        <span class="text-lg sm:text-xl font-black text-emerald-950 mt-0.5 block">${escapeHtml(summary.formatted_total_biaya || 'Rp 0')}</span>
                        ${perPopSummary}
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="p-3.5 rounded-2xl bg-gradient-to-br from-amber-50/80 to-amber-100/40 border border-amber-200/80 flex items-center justify-between shadow-2xs">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-amber-800/90 block">Tangki & Frekuensi</span>
                        <span class="text-lg sm:text-xl font-black text-amber-950 mt-0.5 block">${escapeHtml(summary.formatted_total_tank || '0 Tank')}</span>
                        <span class="text-[10px] text-amber-700 font-medium">${Number(summary.total_aplikasi_count || 0)}x Penyemprotan / Aplikasi</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                        </svg>
                    </div>
                </div>
                <div class="p-3.5 rounded-2xl bg-gradient-to-br from-sky-50/80 to-sky-100/40 border border-sky-200/80 flex items-center justify-between shadow-2xs">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-sky-800/90 block">Jenis Obat Terpakai</span>
                        <span class="text-lg sm:text-xl font-black text-sky-950 mt-0.5 block">${Number(summary.total_jenis_obat || 0)} Obat</span>
                        <span class="text-[10px] text-sky-700 font-medium">Obat / bahan yang dicatat</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="6" width="18" height="15" rx="3"/>
                            <path d="M8 2h8v4H8z"/>
                            <path d="M12 10v7m-3.5-3.5h7"/>
                        </svg>
                    </div>
                </div>
            </div>
            ${breakdownHtml}
        `;
    }

    function renderHeaderHarvestBadges() {
        @if (!$crop->is_hss)
        const nextNum = CROP_HARVESTS.length + 1;
        const harvestBtn = document.getElementById('crop-header-harvest-btn');
        if (harvestBtn) {
            const labelSpan = harvestBtn.querySelector('span');
            if (labelSpan) labelSpan.textContent = `Panen ke-${nextNum}`;
            harvestBtn.setAttribute('onclick', `openHarvestModal(${CROP_ID}, ${JSON.stringify(CROP_NAMA)}, ${JSON.stringify(PLANT_DATE_STRING)}, ${nextNum})`);
        }
        @endif

        const badgesWrap = document.getElementById('crop-header-harvest-badges');
        if (!badgesWrap || CROP_IS_HSS) return;

        if (CROP_HARVESTS.length === 0) {
            badgesWrap.classList.add('hidden');
            badgesWrap.innerHTML = '';
            return;
        }

        const totalKotor = CROP_HARVESTS.reduce((s, h) => s + Number(h.numeric_harga_kotor || 0), 0);
        const totalBiaya = CROP_HARVESTS.reduce((s, h) => s + Number(h.numeric_total_biaya || 0), 0);
        const totalBersih = totalKotor - totalBiaya;
        const fmtBersih = totalBersih < 0
            ? `-Rp ${Math.round(Math.abs(totalBersih)).toLocaleString('id-ID')}`
            : `Rp ${Math.round(totalBersih).toLocaleString('id-ID')}`;

        badgesWrap.classList.remove('hidden');
        badgesWrap.innerHTML = `
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                <svg class="w-3.5 h-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18c-2 2-3 5-3 9 0 3.5 1 6.5 3 9m0-18c2 2 3 5 3 9 0 3.5-1 6.5-3 9M6.5 7.5c2 1 4.5 1.5 5.5 1.5m-5.5 5c2 1 4.5 1.5 5.5 1.5m11-6.5c-2 1-4.5 1.5-5.5 1.5m5.5 5c-2 1-4.5 1.5-5.5 1.5"/>
                </svg>
                <span>${CROP_HARVESTS.length}x Panen</span>
            </span>
            ${totalKotor > 0 ? `
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-extrabold bg-emerald-600 text-white shadow-xs">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Total Kotor: Rp ${Math.round(totalKotor).toLocaleString('id-ID')}</span>
                    ${totalBiaya > 0 ? `<span class="opacity-90 font-bold text-[11px] bg-emerald-700/80 px-1.5 py-0.5 rounded ml-0.5">Bersih: ${escapeHtml(fmtBersih)}</span>` : ''}
                </span>
            ` : ''}
        `;
    }

    function applyCropInfoToUI(cropData) {
        if (!cropData) return;
        const oldPlantDate = PLANT_DATE_STRING;

        if (cropData.nama_tanaman) CROP_NAMA = cropData.nama_tanaman;
        if (cropData.emoji) CROP_EMOJI = cropData.emoji;
        if (cropData.varietas !== undefined) CROP_VARIETAS = cropData.varietas || '';
        if (cropData.populasi !== undefined) CROP_POPULASI_RAW = cropData.populasi || '';
        if (cropData.catatan !== undefined) CROP_CATATAN = cropData.catatan || '';
        if (cropData.tanggal_tanam) {
            PLANT_DATE_STRING = String(cropData.tanggal_tanam).slice(0, 10);
            PLANT_DATE = new Date(PLANT_DATE_STRING + 'T00:00:00');
        }
        if (cropData.numeric_populasi !== undefined) {
            CROP_NUMERIC_POPULASI = Number(cropData.numeric_populasi || 0);
        } else if (CROP_POPULASI_RAW) {
            const m = String(CROP_POPULASI_RAW).replace(/[.,]/g, '').match(/\d+/);
            if (m) CROP_NUMERIC_POPULASI = parseFloat(m[0]) || 0;
        }
        if (cropData.populasi_unit_label) {
            CROP_POPULASI_UNIT = cropData.populasi_unit_label;
        }

        const breadcrumbEl = document.getElementById('crop-breadcrumb-name');
        if (breadcrumbEl) breadcrumbEl.textContent = CROP_NAMA;

        const emojiEl = document.getElementById('crop-header-emoji');
        if (emojiEl) emojiEl.textContent = CROP_EMOJI;

        const nameEl = document.getElementById('crop-header-name');
        if (nameEl) nameEl.textContent = CROP_NAMA;

        const varBadge = document.getElementById('crop-header-varietas');
        if (varBadge) {
            varBadge.textContent = CROP_VARIETAS;
            varBadge.classList.toggle('hidden', !CROP_VARIETAS);
        }

        const infoVar = document.getElementById('crop-info-varietas');
        if (infoVar) {
            const vText = CROP_VARIETAS || CROP_NAMA || '-';
            infoVar.textContent = vText;
            infoVar.title = vText;
        }

        const infoPop = document.getElementById('crop-info-populasi');
        if (infoPop) infoPop.textContent = CROP_POPULASI_RAW || '-';

        const infoTgl = document.getElementById('crop-info-tanggal');
        if (infoTgl) infoTgl.textContent = formatHstDateParts(0).label;

        const catBox = document.getElementById('crop-info-catatan-box');
        const catEl = document.getElementById('crop-info-catatan');
        if (catEl) catEl.textContent = CROP_CATATAN;
        if (catBox) catBox.classList.toggle('hidden', !CROP_CATATAN);

        const obatCropBadge = document.getElementById('rangkuman-obat-crop-badge');
        if (obatCropBadge) obatCropBadge.textContent = `${CROP_EMOJI} ${CROP_NAMA}`;

        const editBtn = document.getElementById('crop-btn-edit');
        if (editBtn) {
            editBtn.setAttribute('onclick', `openEditCropModal(${CROP_ID}, ${JSON.stringify(CROP_NAMA)}, ${JSON.stringify(CROP_VARIETAS)}, ${JSON.stringify(CROP_POPULASI_RAW)}, ${JSON.stringify(PLANT_DATE_STRING)}, ${JSON.stringify(CROP_CATATAN)}, ${JSON.stringify(CROP_EMOJI)})`);
        }

        const harvestBtn = document.getElementById('crop-header-harvest-btn');
        if (harvestBtn) {
            harvestBtn.setAttribute('onclick', `openHarvestModal(${CROP_ID}, ${JSON.stringify(CROP_NAMA)}, ${JSON.stringify(PLANT_DATE_STRING)}, ${CROP_HARVESTS.length + 1})`);
        }

        document.title = `Menu ${LABEL_CODE} - ${CROP_NAMA} | AgriTrack`;

        if (oldPlantDate !== PLANT_DATE_STRING) {
            document.querySelectorAll('tr.hst-table-row').forEach(tr => {
                const h = parseInt(tr.dataset.hst || '0', 10);
                renderHstRowCells(h);
            });
        } else {
            renderHstRowCells(0);
        }
    }

    document.addEventListener('agri:item-deleted', (e) => {
        const detail = e.detail || {};
        if (!detail.actionPath || !detail.actionPath.includes('/kegiatan/')) return;
        const targetId = Number(detail.targetId);
        if (!targetId) return;

        if (removeActivityFromState(targetId)) {
            e.preventDefault();
        }
        if (detail.result && detail.result.medicine_summary) {
            renderMedicineSummary(detail.result.medicine_summary);
        }
    });

    const OFFLINE_DRAFT_REGISTRY = new Map();

    function renderDraftActivityInRow(act) {
        if (!act || act._deleted || act._edited || act._toggled || act._deletedPhoto) return;
        const row = ensureHstRow(act.target_hst);
        if (!row) return;

        OFFLINE_DRAFT_REGISTRY.set(act.client_id, act);

        // Cegah render ganda jika sudah ada
        const prevCard = document.getElementById('draft-act-' + act.client_id);
        if (prevCard) {
            ['draft-act-', 'draft-obat-', 'draft-sasaran-', 'draft-ket-', 'draft-foto-'].forEach(prefix => {
                const el = document.getElementById(prefix + act.client_id);
                if (el) el.remove();
            });
        }

        // Kolom 3: KEGIATAN (termasuk foto draft agar tidak hilang di tabel 6-kolom)
        const colKegiatan = row.children[2];
        if (colKegiatan) {
            const isSynced = act.sync_status === 'synced';
            const isDone = act.status === 'Selesai';
            const draftCard = document.createElement('div');
            draftCard.id = 'draft-act-' + act.client_id;
            draftCard.className = isSynced
                ? 'mt-2 p-2 rounded-xl bg-emerald-50/90 border border-emerald-200 text-emerald-950 shadow-2xs'
                : 'mt-2 p-2 rounded-xl bg-amber-50/90 border border-amber-300 text-amber-950 shadow-2xs';
            draftCard.innerHTML = `
                <div class="flex items-center justify-between gap-1 mb-1">
                    ${isSynced
                        ? `<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Tersimpan</span>`
                        : `<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-200 text-amber-900 border border-amber-300">
                                <svg class="w-3 h-3 text-amber-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                                Draft Offline
                           </span>
                           <div class="flex items-center gap-1">
                               <button type="button"
                                       onclick="editOfflineActivityDraft('${act.client_id}')"
                                       class="text-amber-800 hover:text-emerald-700 p-0.5 text-xs font-bold leading-none cursor-pointer"
                                       title="Edit Draft Offline">
                                   <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                               </button>
                               <button type="button"
                                       onclick="deleteOfflineActivityDraft('${act.client_id}', '${escapeHtml(act.nama_kegiatan)}')"
                                       class="text-amber-700 hover:text-red-600 p-0.5 text-xs font-bold leading-none cursor-pointer"
                                       title="Hapus Draft Offline">
                                   <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                               </button>
                           </div>`
                    }
                </div>
                <div class="font-bold text-xs sm:text-sm ${isDone ? 'line-through text-gray-500' : 'text-gray-900'} break-words">${escapeHtml(act.nama_kegiatan)}</div>
            `;
            if (act.photos_base64 && act.photos_base64.length > 0) {
                const fotoBtn = document.createElement('button');
                fotoBtn.type = 'button';
                fotoBtn.id = 'draft-foto-' + act.client_id;
                fotoBtn.className = 'mt-1.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-100 hover:bg-amber-200 border border-amber-300 text-amber-900 text-[11px] font-bold transition-all cursor-pointer';
                fotoBtn.innerHTML = `<span>📷 Foto Draft (${act.photos_base64.length})</span>`;
                const lightboxItems = act.photos_base64.map(b => ({
                    url: b,
                    name: act.nama_kegiatan + ' (Draft Offline - ' + LABEL_CODE + ' ' + act.target_hst + ')'
                }));
                fotoBtn.onclick = () => openImageLightbox(lightboxItems, 0, act.nama_kegiatan + ' (Draft Offline)');
                draftCard.appendChild(fotoBtn);
            }
            colKegiatan.appendChild(draftCard);
        }

        // Kolom 4: APLIKASI OBAT
        if (act.aplikasi_obat || (act.total_biaya_obat && act.total_biaya_obat > 0)) {
            const colObat = row.children[3];
            if (colObat) {
                const draftObat = document.createElement('div');
                draftObat.id = 'draft-obat-' + act.client_id;
                draftObat.className = 'mt-2 p-1.5 rounded-lg bg-amber-50 border border-amber-200 text-xs font-mono text-amber-900';
                const metodeStr = act.metode_aplikasi || 'Semprot';
                const tankLabelStr = act.jumlah_tank ? formatTankCountLabel(act.jumlah_tank) : '';
                const wadahKocorBase = (metodeStr === 'Kocor' && act.wadah_kocor)
                    ? `${Math.abs((parseFloat(act.jumlah_tank) || 1) - 0.5) < 0.001 ? '1/2' : (Math.round((parseFloat(act.jumlah_tank) || 1) * 100) / 100)}× ${getWadahKocorLabel(act.wadah_kocor)}`
                    : '';
                const kocorDosisExtra = (metodeStr === 'Kocor' && act.dosis_per_tanaman)
                    ? `${act.dosis_per_tanaman} ml/${CROP_POPULASI_UNIT}`
                    : '';
                const wadahKocorStr = [wadahKocorBase, kocorDosisExtra].filter(Boolean).join(' • ');
                const taburLabelStr = (metodeStr === 'Tabur' && act.takaran_tabur)
                    ? `${getTakaranTaburLabel(act.takaran_tabur)}/${CROP_POPULASI_UNIT}`
                    : ((metodeStr === 'Tabur' && act.dosis_per_tanaman) ? `${act.dosis_per_tanaman} g/${CROP_POPULASI_UNIT}` : '');

                let extraBadges = '';
                if (metodeStr === 'Kocor' || metodeStr === 'Tabur' || act.jumlah_tank || act.total_biaya_obat) {
                    extraBadges = '<div class="mt-1 flex items-center gap-1 flex-wrap">';
                    if (metodeStr === 'Kocor') {
                        extraBadges += `<span class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-200">🪣 Kocor${wadahKocorStr ? ` • ${escapeHtml(wadahKocorStr)}` : ''}</span>`;
                    } else if (metodeStr === 'Tabur') {
                        extraBadges += `<span class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[10px] font-bold bg-orange-100 text-orange-900 border border-orange-200">🌾 Tabur${taburLabelStr ? ` • ${escapeHtml(taburLabelStr)}` : ''}</span>`;
                    } else if (act.jumlah_tank) {
                        extraBadges += `<span class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[10px] font-bold bg-blue-100 text-blue-900 border border-blue-200"><svg class="w-2.5 h-2.5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>${escapeHtml(tankLabelStr)}</span>`;
                    }
                    if (act.total_biaya_obat) {
                        extraBadges += `<span class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-200"><svg class="w-2.5 h-2.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Rp ${Number(act.total_biaya_obat).toLocaleString('id-ID')}</span>`;
                        if (CROP_NUMERIC_POPULASI > 0) {
                            const perPop = Number(act.total_biaya_obat) / CROP_NUMERIC_POPULASI;
                            extraBadges += `<span class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[10px] font-bold bg-teal-50 text-teal-800 border border-teal-200">${escapeHtml(formatRupiahPerPopulasi(perPop, CROP_POPULASI_UNIT))}</span>`;
                        }
                    }
                    extraBadges += '</div>';
                }
                const totalBiayaStr = act.total_biaya_obat ? `Rp ${Number(act.total_biaya_obat).toLocaleString('id-ID')}` : '';
                const perPopStr = (act.total_biaya_obat && CROP_NUMERIC_POPULASI > 0)
                    ? formatRupiahPerPopulasi(Number(act.total_biaya_obat) / CROP_NUMERIC_POPULASI, CROP_POPULASI_UNIT)
                    : '';
                const hstLabelStr = `${act.target_hst} ${LABEL_CODE}`;
                const dosisTanamanStr = (metodeStr === 'Kocor' && act.dosis_per_tanaman)
                    ? `${act.dosis_per_tanaman} ml/${CROP_POPULASI_UNIT}`
                    : taburLabelStr;

                let obatContentHtml = '<span class="italic text-amber-700">Biaya obat manual</span>';
                if (act.aplikasi_obat) {
                    const obatItems = String(act.aplikasi_obat).split(',').map(s => s.trim()).filter(Boolean);
                    if (obatItems.length > 1) {
                        const rowsHtml = obatItems.map((oItem, oIdx) => `
                            <div class="obat-item-row text-xs leading-snug flex items-start gap-1.5 ${oIdx >= 2 ? 'hidden' : ''}">
                                <span class="text-emerald-600 font-bold shrink-0 mt-0.5">•</span>
                                <span class="obat-item-name font-medium text-gray-900 break-words">${escapeHtml(oItem)}</span>
                            </div>
                        `).join('');
                        const lihatSemuaBtn = obatItems.length > 2 ? `
                            <button type="button"
                                    onclick="openObatDetailModal(this)"
                                    data-activity-title="${escapeHtml(act.nama_kegiatan)}"
                                    data-hst-label="${escapeHtml(hstLabelStr)}"
                                    data-metode="${escapeHtml(metodeStr)}"
                                    data-tank="${escapeHtml(tankLabelStr)}"
                                    data-wadah-kocor="${escapeHtml(wadahKocorStr)}"
                                    data-dosis-tanaman="${escapeHtml(dosisTanamanStr)}"
                                    data-total-biaya="${escapeHtml(totalBiayaStr)}"
                                    data-biaya-populasi="${escapeHtml(perPopStr)}"
                                    class="inline-flex items-center gap-1 mt-1 px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/90 text-[11px] font-bold text-emerald-800 hover:text-emerald-950 transition-colors cursor-pointer shadow-2xs">
                                <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/>
                                </svg>
                                <span>Lihat semua (${obatItems.length} obat)</span>
                            </button>
                        ` : '';
                        obatContentHtml = `<div class="space-y-1.5 obat-group-container mt-0.5">${rowsHtml}${lihatSemuaBtn}</div>`;
                    } else {
                        obatContentHtml = escapeHtml(act.aplikasi_obat);
                    }
                }
                draftObat.innerHTML = `<span class="font-bold text-[10px] uppercase text-amber-800 flex items-center gap-1"><svg class="w-2.5 h-2.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>${act.sync_status === 'synced' ? 'Obat:' : 'Draft Obat:'}</span>${obatContentHtml}${extraBadges}`;
                colObat.appendChild(draftObat);
            }
        }

        // Kolom 5: SASARAN
        if (act.sasaran) {
            const colSasaran = row.children[4];
            if (colSasaran) {
                const draftSasaran = document.createElement('div');
                draftSasaran.id = 'draft-sasaran-' + act.client_id;
                draftSasaran.className = 'mt-2 text-xs font-medium text-amber-900';
                draftSasaran.innerHTML = `<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-amber-100 text-amber-900 border border-amber-200 text-[11px]"><svg class="w-2.5 h-2.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>${escapeHtml(act.sasaran)}</span>`;
                colSasaran.appendChild(draftSasaran);
            }
        }

        // Kolom 6: KETERANGAN
        if (act.keterangan) {
            const colKet = row.children[5];
            if (colKet) {
                const draftKet = document.createElement('div');
                draftKet.id = 'draft-ket-' + act.client_id;
                draftKet.className = 'mt-2 text-xs text-amber-900 italic bg-amber-50/70 p-1.5 rounded-lg border border-amber-200';
                draftKet.innerHTML = escapeHtml(act.keterangan);
                colKet.appendChild(draftKet);
            }
        }
    }

    window.editOfflineActivityDraft = function(clientId) {
        const act = OFFLINE_DRAFT_REGISTRY.get(clientId);
        if (!act) return;
        const dateParts = formatHstDateParts(act.target_hst);
        openEditActivityModal(
            clientId,
            act.nama_kegiatan || '',
            act.target_hst ?? 0,
            act.tanggal_kegiatan || dateParts.iso,
            act.aplikasi_obat || '',
            act.sasaran || '',
            act.keterangan || '',
            act.photos_base64 || [],
            act.jumlah_tank || 1,
            act.total_biaya_obat || 0,
            act.metode_aplikasi || 'Semprot',
            act.populasi_target || null,
            act.dosis_per_tanaman || null,
            act.wadah_kocor || null,
            act.takaran_tabur || null
        );
    };

    window.deleteOfflineActivityDraft = function(clientId, name) {
        if (window.AgriSwal) {
            AgriSwal.confirmDelete('Hapus Draft Offline?', name, async () => {
                await window.AgriOfflineStore.deleteCropActivityOffline(null, clientId);
                OFFLINE_DRAFT_REGISTRY.delete(clientId);
                ['draft-act-', 'draft-obat-', 'draft-sasaran-', 'draft-ket-', 'draft-foto-'].forEach(prefix => {
                    const el = document.getElementById(prefix + clientId);
                    if (el) el.remove();
                });
                AgriSwal.toastSuccess(`Draft "${name}" dihapus.`);
                const p = window.getCombinedPendingCount
                    ? await window.getCombinedPendingCount()
                    : await window.AgriOfflineStore.getPendingCount();
                if (window.updateConnectionBadges) window.updateConnectionBadges('offline', p);
            });
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        // Render draft offline activities & apply offline mutations for this crop (non-blocking)
        const hydrateOfflineCropActivities = async () => {
            if (!window.AgriOfflineStore) return;
            try {
                const drafts = await window.AgriOfflineStore.getOfflineCropActivities({{ $crop->id }});
                const deletedIds = new Set(drafts.filter(d => d._deleted && d.id).map(d => String(d.id)));
                deletedIds.forEach((delId) => {
                    removeActivityFromState(delId);
                });

                drafts.filter(d => d._edited && d.id && !deletedIds.has(String(d.id))).forEach((ed) => {
                    const existing = CROP_ACTIVITIES.find(a => Number(a.id) === Number(ed.id));
                    if (existing) {
                        upsertActivityInState({ ...existing, ...ed, id: existing.id });
                    }
                });

                drafts.filter(d => d._toggled && d.id && !deletedIds.has(String(d.id))).forEach((tg) => {
                    const existing = CROP_ACTIVITIES.find(a => Number(a.id) === Number(tg.id));
                    if (existing) {
                        upsertActivityInState({ ...existing, status: tg.status });
                    }
                });

                drafts.forEach(act => renderDraftActivityInRow(act));
            } catch (err) {
                console.warn('Gagal memuat draft offline:', err);
            }
        };
        hydrateOfflineCropActivities();

        // Intercept form tambah kegiatan: SweetAlert konfirmasi tanaman & offline handling
        const addForm = document.getElementById('form-add-activity');
        if (addForm) {
            const executeAddActivitySubmit = async () => {
                isAddActivityConfirmed = false;

                const submitBtn = addForm.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(addForm);
                AgriFormHelper.setLoading(submitBtn, true, 'Menyimpan...');

                const fd = new FormData(addForm);

                const saveAddActivityOffline = async (toastMsg, isFallback = false) => {
                    const photosBase64 = [];
                    if (addSelectedFiles && addSelectedFiles.length > 0) {
                        for (const file of addSelectedFiles) {
                            const b64 = await fileToBase64(file);
                            if (b64) photosBase64.push(b64);
                        }
                    }

                    const hstVal = parseInt(fd.get('target_hst') || '{{ $currentHst }}', 10);
                    const metode = fd.get('metode_aplikasi') || 'Semprot';
                    const rawTank = fd.get('jumlah_tank') ? parseFloat(fd.get('jumlah_tank')) : 1.0;
                    const baseTank = (!isNaN(rawTank) && rawTank > 0) ? rawTank : 1.0;
                    const rawBiaya = fd.get('total_biaya_obat') ? parseFloat(fd.get('total_biaya_obat')) : null;
                    const applyMode = fd.get('apply_mode') === 'split' ? 'split' : 'each';
                    const uniqueOtherIds = [...new Set(
                        Array.from(fd.getAll('other_crop_ids[]'))
                            .map(id => parseInt(id, 10))
                            .filter(id => !isNaN(id) && id !== {{ $crop->id }})
                    )];
                    const totalTargets = 1 + uniqueOtherIds.length;
                    const isSplit = (applyMode === 'split' && totalTargets > 1);
                    const usesTank = (metode === 'Semprot' || metode === 'Kocor');

                    const finalTank = usesTank
                        ? (isSplit ? Math.max(0.01, Math.round((baseTank / totalTargets) * 100) / 100) : baseTank)
                        : 1.0;

                    let primaryBiaya = rawBiaya;
                    let otherBiaya = rawBiaya;
                    if (isSplit && rawBiaya !== null && rawBiaya > 0) {
                        if (Number.isInteger(rawBiaya)) {
                            otherBiaya = Math.floor(rawBiaya / totalTargets);
                            const rem = rawBiaya - (otherBiaya * totalTargets);
                            primaryBiaya = otherBiaya + rem;
                        } else {
                            otherBiaya = Math.round((rawBiaya / totalTargets) * 100) / 100;
                            primaryBiaya = Math.round((rawBiaya - (otherBiaya * uniqueOtherIds.length)) * 100) / 100;
                        }
                    }

                    const baseData = {
                        nama_kegiatan: fd.get('nama_kegiatan') || '',
                        target_hst: hstVal,
                        tanggal_kegiatan: fd.get('tanggal_kegiatan') || '',
                        aplikasi_obat: fd.get('aplikasi_obat') || null,
                        metode_aplikasi: metode,
                        wadah_kocor: fd.get('wadah_kocor') ? parseInt(fd.get('wadah_kocor'), 10) : null,
                        takaran_tabur: fd.get('takaran_tabur') || null,
                        populasi_target: fd.get('populasi_target') ? parseFloat(fd.get('populasi_target')) : null,
                        dosis_per_tanaman: fd.get('dosis_per_tanaman') ? parseFloat(fd.get('dosis_per_tanaman')) : null,
                        jumlah_tank: finalTank,
                        total_biaya_obat: primaryBiaya,
                        sasaran: fd.get('sasaran') || null,
                        keterangan: fd.get('keterangan') || null,
                        photos_base64: photosBase64
                    };

                    const record = await window.AgriOfflineStore.addCropActivityOffline({{ $crop->id }}, baseData);
                    renderDraftActivityInRow(record);

                    if (uniqueOtherIds.length > 0) {
                        const tglStr = fd.get('tanggal_kegiatan');
                        const activityDate = tglStr
                            ? new Date(tglStr + 'T00:00:00')
                            : new Date(PLANT_DATE.getTime() + hstVal * 86400000);

                        for (const otherId of uniqueOtherIds) {
                            const otherCrop = (OTHER_ACTIVE_CROPS || []).find(c => Number(c.id) === otherId);
                            let otherHst = hstVal;
                            if (otherCrop && otherCrop.tanggal_tanam) {
                                const otherPlantDate = new Date(String(otherCrop.tanggal_tanam).slice(0, 10) + 'T00:00:00');
                                otherHst = Math.max(0, Math.round((activityDate.getTime() - otherPlantDate.getTime()) / 86400000));
                            }
                            const otherPopulasi = (otherCrop && Number(otherCrop.numeric_populasi) > 0)
                                ? Number(otherCrop.numeric_populasi)
                                : baseData.populasi_target;

                            await window.AgriOfflineStore.addCropActivityOffline(otherId, {
                                ...baseData,
                                target_hst: otherHst,
                                populasi_target: otherPopulasi,
                                total_biaya_obat: otherBiaya
                            });
                        }
                    }

                    addSelectedFiles = [];
                    syncAddFileInput();
                    renderAddPhotoPreviews();
                    addForm.reset();
                    addForm.querySelectorAll('input[name="other_crop_ids[]"], input[name="apply_mode"]').forEach(el => el.remove());
                    closeModal('modal-add-activity');

                    if (isFallback) {
                        AgriSwal.toastInfo(toastMsg);
                    } else {
                        AgriSwal.toastSuccess(toastMsg);
                    }
                    const pendingCount = window.getCombinedPendingCount
                        ? await window.getCombinedPendingCount()
                        : await window.AgriOfflineStore.getPendingCount();
                    if (window.updateConnectionBadges) window.updateConnectionBadges('offline', pendingCount);
                };

                if (!navigator.onLine) {
                    try {
                        await saveAddActivityOffline('Kegiatan berhasil disimpan di HP (Mode Offline). Akan otomatis diunggah saat online.', false);
                    } catch (err) {
                        console.error('Offline save error:', err);
                        AgriSwal.toastError('Gagal menyimpan draft offline: ' + err.message);
                    } finally {
                        AgriFormHelper.setLoading(submitBtn, false);
                    }
                    return;
                }

                // Online AJAX submit
                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                    const actionUrl = addForm.getAttribute('action') || '{{ $cropRoute }}/kegiatan';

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
                        AgriFormHelper.showErrors(addForm, result.errors);
                        AgriSwal.toastError('Mohon periksa input yang ditandai merah.');
                    } else if (response.ok && result && result.success !== false) {
                        const act = result.activity || {};
                        if (act.id) {
                            upsertActivityInState(act);
                        }
                        if (result.medicine_summary) {
                            renderMedicineSummary(result.medicine_summary);
                        }

                        addSelectedFiles = [];
                        syncAddFileInput();
                        renderAddPhotoPreviews();
                        addForm.reset();
                        addForm.querySelectorAll('input[name="other_crop_ids[]"], input[name="apply_mode"]').forEach(el => el.remove());
                        closeModal('modal-add-activity');

                        AgriSwal.toastSuccess(result.message || 'Kegiatan berhasil disimpan!');
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal menyimpan kegiatan.');
                    }
                } catch (err) {
                    console.warn('Network error, fallback to offline:', err);
                    try {
                        await saveAddActivityOffline('Koneksi terganggu. Kegiatan disimpan di perangkat.', true);
                    } catch (offlineErr) {
                        AgriSwal.toastError('Gagal menyimpan: ' + offlineErr.message);
                    }
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            };

            addForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                try {
                    updateObatSummary('add');
                } catch (summaryErr) {
                    console.warn('updateObatSummary(add) error:', summaryErr);
                }

                // 1. Tahap Konfirmasi Pilihan Tanaman (Sebelum Simpan, hanya jika ada tanaman aktif lain)
                if (!isAddActivityConfirmed && OTHER_ACTIVE_CROPS && OTHER_ACTIVE_CROPS.length > 0) {
                    if (!addForm.checkValidity()) {
                        addForm.reportValidity();
                        return;
                    }

                    const namaKegiatan = document.getElementById('add-nama-kegiatan')?.value || 'Kegiatan';
                    const activeMetode = getMetodeAplikasi('add');
                    const rawTankVal = parseFloat(
                        (activeMetode === 'Kocor'
                            ? document.getElementById('add-kocor-jumlah-wadah')?.value
                            : document.getElementById('add-jumlah-tank')?.value) || '1'
                    );
                    const baseTankVal = (!isNaN(rawTankVal) && rawTankVal > 0) ? rawTankVal : 1;
                    const baseBiayaVal = parseFloat(document.getElementById('add-total-biaya-obat')?.value || '0') || 0;

                    // Susun tampilan pilihan tanaman dengan SweetAlert
                    let cropsListHtml = `
                        <div class="mt-0.5 text-left">
                            <p class="agri-swal-subtitle text-xs text-gray-600 leading-relaxed mb-2.5 text-center sm:text-left">
                                Apakah kegiatan <strong class="text-gray-900 font-semibold">"${escapeHtml(namaKegiatan)}"</strong> ini juga ingin dicatat untuk tanaman aktif lainnya?
                            </p>

                            <!-- Tanaman Saat Ini (Terkunci) -->
                            <div class="flex items-center justify-between p-2 sm:p-2.5 rounded-xl bg-emerald-50/80 border border-emerald-200/80 mb-2.5">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="text-lg sm:text-xl leading-none shrink-0">{{ $crop->emoji }}</span>
                                    <div class="min-w-0 truncate">
                                        <div class="text-xs font-bold text-emerald-950 truncate">{{ $crop->nama_tanaman }}</div>
                                        <div class="text-[10px] text-emerald-700 font-medium">{{ $crop->varietas ? $crop->varietas . ' • ' : '' }}{{ $labelCode }} {{ $currentHst }}</div>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 bg-emerald-200/70 px-2 py-0.5 rounded-md shrink-0 ml-2">
                                    Tanaman Ini
                                </span>
                            </div>

                            <!-- Opsi Tanaman Lainnya -->
                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                                    Pilih Tanaman Tambahan:
                                </label>
                                <div class="space-y-1.5 max-h-36 sm:max-h-40 overflow-y-auto pr-1">
                    `;

                    OTHER_ACTIVE_CROPS.forEach(c => {
                        cropsListHtml += `
                            <label class="flex items-center justify-between p-2.5 rounded-xl border border-gray-200 hover:border-emerald-300 hover:bg-emerald-50/40 has-[:checked]:border-emerald-400 has-[:checked]:bg-emerald-50/50 cursor-pointer transition-all group select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <input type="checkbox"
                                           class="swal-crop-checkbox w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-gray-300 cursor-pointer accent-emerald-600"
                                           value="${c.id}"
                                           id="swal-crop-${c.id}">
                                    <div class="min-w-0 truncate">
                                        <div class="text-xs font-bold text-gray-900 group-hover:text-emerald-950 truncate">${c.emoji || '🌱'} ${escapeHtml(c.nama_tanaman)}</div>
                                        <div class="text-[10px] text-gray-500 font-medium">${c.varietas ? escapeHtml(c.varietas) + ' • ' : ''}${LABEL_CODE} ${c.current_hst}</div>
                                    </div>
                                </div>
                                <span class="text-[10px] text-gray-400 font-medium group-hover:text-emerald-700 shrink-0 ml-2">Terapkan</span>
                            </label>
                        `;
                    });

                    cropsListHtml += `
                                </div>
                            </div>

                            <!-- Cara Pembagian Tangki & Biaya -->
                            <div class="mt-3 pt-2.5 border-t border-gray-200">
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                                    Cara Pembagian Tangki &amp; Biaya:
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                                    <label class="flex items-start gap-2 p-2 rounded-xl border border-gray-200 hover:border-emerald-300 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50/60 cursor-pointer transition-all select-none">
                                        <input type="radio" name="swal-apply-mode" value="each" checked class="mt-0.5 text-emerald-600 focus:ring-emerald-500 accent-emerald-600 cursor-pointer">
                                        <div class="min-w-0">
                                            <div class="text-xs font-bold text-gray-900">Masing-Masing Penuh</div>
                                            <div class="text-[10px] text-gray-500 leading-snug">Tiap tanaman dapat ${activeMetode === 'Tabur' ? 'biaya' : 'tangki & biaya'} utuh</div>
                                        </div>
                                    </label>
                                    <label class="flex items-start gap-2 p-2 rounded-xl border border-gray-200 hover:border-emerald-300 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50/60 cursor-pointer transition-all select-none">
                                        <input type="radio" name="swal-apply-mode" value="split" class="mt-0.5 text-emerald-600 focus:ring-emerald-500 accent-emerald-600 cursor-pointer">
                                        <div class="min-w-0">
                                            <div class="text-xs font-bold text-gray-900">Bagi Rata (1 Larutan)</div>
                                            <div class="text-[10px] text-gray-500 leading-snug">${activeMetode === 'Tabur' ? 'Biaya' : 'Tangki & biaya'} dibagi rata</div>
                                        </div>
                                    </label>
                                </div>
                                <div id="swal-split-preview" class="mt-2 px-2.5 py-1.5 rounded-lg bg-gray-50 border border-gray-200 text-[11px] font-medium text-gray-600">
                                    Pilih tanaman tambahan di atas jika ingin menerapkan ke tanaman lain.
                                </div>
                            </div>
                        </div>
                    `;

                    if (window.Swal) {
                        const updateSwalSplitPreview = () => {
                            const previewEl = document.getElementById('swal-split-preview');
                            if (!previewEl) return;
                            const checkedCount = document.querySelectorAll('.swal-crop-checkbox:checked').length;
                            const mode = document.querySelector('input[name="swal-apply-mode"]:checked')?.value || 'each';
                            if (checkedCount === 0) {
                                previewEl.className = 'mt-2 px-2.5 py-1.5 rounded-lg bg-gray-50 border border-gray-200 text-[11px] font-medium text-gray-600';
                                previewEl.textContent = 'Pilih tanaman tambahan di atas jika ingin menerapkan ke tanaman lain.';
                                return;
                            }
                            const totalTargets = 1 + checkedCount;
                            const unitTankWord = activeMetode === 'Kocor' ? 'Wadah' : 'Tank';
                            const fmtTank = (v) => {
                                if (Math.abs(v - 0.5) < 0.001) return `1/2 ${unitTankWord}`;
                                const r = Math.round(v * 100) / 100;
                                return `${String(r).replace('.', ',')} ${unitTankWord}`;
                            };
                            if (mode === 'split') {
                                const perTank = Math.max(0.01, Math.round((baseTankVal / totalTargets) * 100) / 100);
                                const perBiaya = baseBiayaVal > 0 ? Math.floor(baseBiayaVal / totalTargets) : 0;
                                const parts = [];
                                if (activeMetode !== 'Tabur') parts.push(fmtTank(perTank));
                                if (perBiaya > 0) parts.push(`Rp ${perBiaya.toLocaleString('id-ID')}`);
                                previewEl.className = 'mt-2 px-2.5 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200 text-[11px] font-semibold text-emerald-900';
                                previewEl.textContent = `Dibagi rata ke ${totalTargets} tanaman: masing-masing ${parts.length ? parts.join(' • ') : 'sesuai form'}.`;
                            } else {
                                const parts = [];
                                if (activeMetode !== 'Tabur') parts.push(fmtTank(baseTankVal));
                                if (baseBiayaVal > 0) parts.push(`Rp ${Math.round(baseBiayaVal).toLocaleString('id-ID')}`);
                                previewEl.className = 'mt-2 px-2.5 py-1.5 rounded-lg bg-blue-50 border border-blue-200 text-[11px] font-semibold text-blue-900';
                                previewEl.textContent = `Masing-masing dari ${totalTargets} tanaman mendapat penuh${parts.length ? ': ' + parts.join(' • ') : ''}.`;
                            }
                        };

                        Swal.fire({
                            title: 'Terapkan Kegiatan Ini?',
                            html: cropsListHtml,
                            icon: 'question',
                            iconColor: '#059669',
                            showCancelButton: true,
                            showDenyButton: true,
                            confirmButtonText: 'Terapkan ke Pilihan',
                            denyButtonText: 'Hanya Ini',
                            cancelButtonText: 'Batal',
                            reverseButtons: true,
                            focusConfirm: false,
                            buttonsStyling: false,
                            customClass: {
                                popup: 'agri-swal-popup agri-swal-popup-wide',
                                title: 'agri-swal-title',
                                htmlContainer: 'agri-swal-html',
                                actions: 'agri-swal-actions',
                                confirmButton: 'agri-swal-btn-primary',
                                denyButton: 'agri-swal-btn-secondary',
                                cancelButton: 'agri-swal-btn-cancel',
                                icon: 'agri-swal-icon-question'
                            },
                            didOpen: () => {
                                document.querySelectorAll('.swal-crop-checkbox, input[name="swal-apply-mode"]').forEach(el => {
                                    el.addEventListener('change', updateSwalSplitPreview);
                                });
                                updateSwalSplitPreview();
                            }
                        }).then(async (result) => {
                            if (result.isConfirmed) {
                                // Terapkan ke pilihan: kumpulkan ID tanaman lain yang dicentang + mode pembagian
                                const checkedBoxes = document.querySelectorAll('.swal-crop-checkbox:checked');
                                const selectedIds = Array.from(checkedBoxes).map(cb => cb.value);
                                const selectedMode = document.querySelector('input[name="swal-apply-mode"]:checked')?.value || 'each';

                                addForm.querySelectorAll('input[name="other_crop_ids[]"], input[name="apply_mode"]').forEach(el => el.remove());
                                selectedIds.forEach(id => {
                                    const inp = document.createElement('input');
                                    inp.type = 'hidden';
                                    inp.name = 'other_crop_ids[]';
                                    inp.value = id;
                                    addForm.appendChild(inp);
                                });
                                const modeInp = document.createElement('input');
                                modeInp.type = 'hidden';
                                modeInp.name = 'apply_mode';
                                modeInp.value = selectedMode;
                                addForm.appendChild(modeInp);

                                await executeAddActivitySubmit();
                            } else if (result.isDenied) {
                                // Hanya Ini: simpan hanya untuk tanaman saat ini
                                addForm.querySelectorAll('input[name="other_crop_ids[]"], input[name="apply_mode"]').forEach(el => el.remove());
                                await executeAddActivitySubmit();
                            }
                        });
                    } else {
                        await executeAddActivitySubmit();
                    }

                    return;
                }

                await executeAddActivitySubmit();
            });
        }

        // Intercept form edit kegiatan: AJAX submit & offline fallback
        const editForm = document.getElementById('form-edit-activity');
        if (editForm) {
            const saveActivityEditOffline = async (editFd) => {
                const photosBase64 = [];
                if (typeof editNewFiles !== 'undefined' && editNewFiles.length > 0) {
                    for (const file of editNewFiles) {
                        const b64 = await fileToBase64(file);
                        if (b64) photosBase64.push(b64);
                    }
                }
                const payload = {
                    nama_kegiatan: editFd.get('nama_kegiatan') || '',
                    target_hst: parseInt(editFd.get('target_hst') || '{{ $currentHst }}', 10),
                    tanggal_kegiatan: editFd.get('tanggal_kegiatan') || '',
                    aplikasi_obat: editFd.get('aplikasi_obat') || null,
                    metode_aplikasi: editFd.get('metode_aplikasi') || 'Semprot',
                    wadah_kocor: editFd.get('wadah_kocor') ? parseInt(editFd.get('wadah_kocor'), 10) : null,
                    takaran_tabur: editFd.get('takaran_tabur') || null,
                    populasi_target: editFd.get('populasi_target') ? parseFloat(editFd.get('populasi_target')) : null,
                    dosis_per_tanaman: editFd.get('dosis_per_tanaman') ? parseFloat(editFd.get('dosis_per_tanaman')) : null,
                    jumlah_tank: editFd.get('jumlah_tank') ? parseFloat(editFd.get('jumlah_tank')) : 1.0,
                    total_biaya_obat: editFd.get('total_biaya_obat') ? parseFloat(editFd.get('total_biaya_obat')) : null,
                    sasaran: editFd.get('sasaran') || null,
                    keterangan: editFd.get('keterangan') || null,
                };
                if (photosBase64.length > 0) payload.photos_base64 = photosBase64;

                await window.AgriOfflineStore.updateCropActivityOffline({{ $crop->id }}, currentEditActivityId, payload);

                if (window.AgriOfflineStore._isLocalOfflineId(currentEditActivityId, 'offline_')) {
                    const prevDraft = OFFLINE_DRAFT_REGISTRY.get(currentEditActivityId) || { client_id: currentEditActivityId, crop_id: {{ $crop->id }} };
                    const oldHst = Number(prevDraft.target_hst);
                    const merged = {
                        ...prevDraft,
                        ...payload,
                        photos_base64: [...(prevDraft.photos_base64 || []), ...photosBase64]
                    };
                    OFFLINE_DRAFT_REGISTRY.set(currentEditActivityId, merged);
                    if (!isNaN(oldHst) && oldHst !== Number(merged.target_hst)) {
                        ['draft-act-', 'draft-obat-', 'draft-sasaran-', 'draft-ket-', 'draft-foto-'].forEach(prefix => {
                            const el = document.getElementById(prefix + currentEditActivityId);
                            if (el) el.remove();
                        });
                    }
                    renderDraftActivityInRow(merged);
                } else {
                    const existing = CROP_ACTIVITIES.find(a => Number(a.id) === Number(currentEditActivityId));
                    if (existing) {
                        upsertActivityInState({
                            ...existing,
                            ...payload,
                            id: existing.id,
                            formatted_total_biaya_obat: null,
                            formatted_jumlah_tank: null,
                            formatted_kocor: null,
                            formatted_tabur: null,
                            formatted_biaya_per_populasi: null,
                            foto_urls: [...editExistingPhotos]
                        });
                    }
                }

                editNewFiles = [];
                closeModal('modal-edit-activity');
                AgriSwal.toastSuccess('Perubahan kegiatan disimpan di perangkat (Mode Offline).');
                const p = window.getCombinedPendingCount ? await window.getCombinedPendingCount() : await window.AgriOfflineStore.getPendingCount();
                if (window.updateConnectionBadges) window.updateConnectionBadges('offline', p);
            };

            editForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                try {
                    updateObatSummary('edit');
                } catch (summaryErr) {
                    console.warn('updateObatSummary(edit) error:', summaryErr);
                }

                const editSubmitBtn = editForm.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(editForm);
                AgriFormHelper.setLoading(editSubmitBtn, true, 'Menyimpan...');

                const editFd = new FormData(editForm);
                const isLocalDraft = window.AgriOfflineStore && window.AgriOfflineStore._isLocalOfflineId(currentEditActivityId, 'offline_');

                if ((!navigator.onLine || isLocalDraft) && window.AgriOfflineStore) {
                    try {
                        await saveActivityEditOffline(editFd);
                    } catch (err) {
                        AgriSwal.toastError('Gagal menyimpan perubahan offline: ' + err.message);
                    } finally {
                        AgriFormHelper.setLoading(editSubmitBtn, false);
                    }
                    return;
                }

                const editActionUrl = editForm.getAttribute('action') || (currentEditActivityId ? `/kalender-hst/kegiatan/${currentEditActivityId}` : '');
                if (!editActionUrl) {
                    AgriFormHelper.setLoading(editSubmitBtn, false);
                    AgriSwal.toastError('Target kegiatan tidak ditemukan.');
                    return;
                }
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                try {
                    const response = await fetch(editActionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: editFd
                    });

                    const result = await response.json().catch(() => null);

                    if (response.status === 422 && result && result.errors) {
                        AgriFormHelper.showErrors(editForm, result.errors);
                        AgriSwal.toastError('Mohon periksa input yang ditandai merah.');
                    } else if (response.ok && result && result.success !== false) {
                        const act = result.activity || {};
                        if (act.id) {
                            upsertActivityInState(act);
                        }
                        if (result.medicine_summary) {
                            renderMedicineSummary(result.medicine_summary);
                        }

                        closeModal('modal-edit-activity');
                        AgriSwal.toastSuccess(result.message || 'Kegiatan berhasil diperbarui!');
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal memperbarui kegiatan.');
                    }
                } catch (err) {
                    console.warn('Network error on edit activity, saving offline:', err);
                    if (window.AgriOfflineStore) {
                        await saveActivityEditOffline(editFd);
                    } else {
                        AgriSwal.toastError('Gagal memperbarui. Periksa koneksi Anda.');
                    }
                } finally {
                    AgriFormHelper.setLoading(editSubmitBtn, false);
                }
            });
        }

        // Intercept form catat panen (online AJAX & offline queue)
        const harvestForm = document.getElementById('form-harvest');
        if (harvestForm) {
            harvestForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = harvestForm.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(harvestForm);
                AgriFormHelper.setLoading(submitBtn, true, 'Menyimpan...');

                if (!navigator.onLine) {
                    try {
                        const fd = new FormData(harvestForm);
                        const totalGrossDigits = (fd.get('total_harga_kotor') || fd.get('total_harga') || '').toString().replace(/[^0-9]/g, '');
                        const data = {
                            tanggal_panen: fd.get('tanggal_panen') || '',
                            total_panen: fd.get('total_panen') || null,
                            harga_panen: fd.get('harga_panen') || null,
                            total_harga_kotor: totalGrossDigits ? parseInt(totalGrossDigits, 10) : null,
                            total_harga: totalGrossDigits ? parseInt(totalGrossDigits, 10) : null,
                            ongkos_panen: fd.get('ongkos_panen') || null,
                            modal_benih: fd.get('modal_benih') || null,
                            biaya_obat: fd.get('biaya_obat') || null,
                            catatan: fd.get('catatan') || null
                        };

                        const tx = await window.AgriOfflineStore.getTransaction(['sync_queue'], 'readwrite');
                        tx.objectStore('sync_queue').add({
                            type: 'crop_activity',
                            action: 'record_harvest',
                            crop_id: {{ $crop->id }},
                            data: data,
                            timestamp: Date.now()
                        });
                        await new Promise(r => { tx.oncomplete = r; });

                        closeModal('modal-harvest');
                        harvestForm.reset();

                        AgriSwal.toastSuccess('Catatan panen disimpan di HP (Mode Offline). Akan otomatis diunggah saat online.');
                        const pendingCount = await window.AgriOfflineStore.getPendingCount();
                        if (window.updateConnectionBadges) window.updateConnectionBadges('offline', pendingCount);
                    } catch (err) {
                        console.error('Harvest offline error:', err);
                        AgriSwal.toastError('Gagal menyimpan panen offline: ' + err.message);
                    } finally {
                        AgriFormHelper.setLoading(submitBtn, false);
                    }
                    return;
                }

                // Online AJAX submit
                try {
                    const fd = new FormData(harvestForm);
                    const actionUrl = harvestForm.getAttribute('action');
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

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
                        AgriFormHelper.showErrors(harvestForm, result.errors);
                        AgriSwal.toastError('Mohon periksa data panen.');
                    } else if (response.ok && result && result.success !== false) {
                        if (result.harvest && result.harvest.id) {
                            CROP_HARVESTS.push(result.harvest);
                            renderHeaderHarvestBadges();
                            renderHstRowCells(result.harvest.hst_saat_panen);
                        }
                        if (result.crop) {
                            applyCropInfoToUI(result.crop);
                        }
                        closeModal('modal-harvest');
                        harvestForm.reset();
                        AgriSwal.toastSuccess(result.message || 'Panen berhasil dicatat!');
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal mencatat panen.');
                    }
                } catch (err) {
                    console.warn('Network error on harvest:', err);
                    AgriSwal.toastError('Gagal mencatat panen. Periksa koneksi Anda.');
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        // Intercept form edit tanaman pada halaman detail
        const formEditCrop = document.getElementById('form-edit-crop');
        if (formEditCrop) {
            const saveEditCropOffline = async (fd) => {
                const payload = {
                    id: {{ $crop->id }},
                    server_id: {{ $crop->id }},
                    uuid: 'srv_crop_{{ $crop->id }}',
                    nama_tanaman: fd.get('nama_tanaman') || '{{ addslashes($crop->nama_tanaman) }}',
                    varietas: fd.get('varietas') || null,
                    emoji: fd.get('emoji') || null,
                    populasi: fd.get('populasi') || null,
                    tanggal_tanam: fd.get('tanggal_tanam') || '{{ $crop->tanggal_tanam->toDateString() }}',
                    catatan: fd.get('catatan') || null,
                };
                if (window.AgriSyncManager) {
                    await window.AgriSyncManager.save('crops', payload, { action: 'update' });
                }
                closeModal('modal-edit-crop');
                AgriSwal.toastSuccess('Perubahan tanaman disimpan di perangkat (Mode Offline).');
                applyCropInfoToUI(payload);
            };

            formEditCrop.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = formEditCrop.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(formEditCrop);
                AgriFormHelper.setLoading(submitBtn, true, 'Menyimpan...');

                const fd = new FormData(formEditCrop);
                if (!navigator.onLine) {
                    await saveEditCropOffline(fd);
                    AgriFormHelper.setLoading(submitBtn, false);
                    return;
                }

                const actionUrl = formEditCrop.getAttribute('action');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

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
                        AgriFormHelper.showErrors(formEditCrop, result.errors);
                        AgriSwal.toastError('Mohon periksa data tanaman.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-edit-crop');
                        AgriSwal.toastSuccess(result.message || 'Data tanaman berhasil diperbarui!');
                        if (result.crop) {
                            applyCropInfoToUI(result.crop);
                        }
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal memperbarui tanaman.');
                    }
                } catch (err) {
                    console.warn('Network error on edit crop, saving offline:', err);
                    await saveEditCropOffline(fd);
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        // Intercept form akhiri tanaman pada halaman detail
        const formEndCrop = document.getElementById('form-end-crop');
        if (formEndCrop) {
            const saveEndCropOffline = async (fd) => {
                const tx = await window.AgriOfflineStore.getTransaction(['sync_queue'], 'readwrite');
                tx.objectStore('sync_queue').add({
                    type: 'crop_activity',
                    action: 'end_crop',
                    crop_id: {{ $crop->id }},
                    data: {
                        id: {{ $crop->id }},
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
                const statusBadge = document.querySelector('.bg-emerald-100.text-emerald-800');
                if (statusBadge) {
                    statusBadge.className = 'px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700';
                    statusBadge.textContent = 'Diakhiri (Offline)';
                }
                const p = window.getCombinedPendingCount ? await window.getCombinedPendingCount() : await window.AgriOfflineStore.getPendingCount();
                if (window.updateConnectionBadges) window.updateConnectionBadges('offline', p);
            };

            formEndCrop.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = formEndCrop.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(formEndCrop);
                AgriFormHelper.setLoading(submitBtn, true, 'Mengakhiri...');

                const fd = new FormData(formEndCrop);
                if (!navigator.onLine && window.AgriOfflineStore) {
                    await saveEndCropOffline(fd);
                    AgriFormHelper.setLoading(submitBtn, false);
                    return;
                }

                const actionUrl = formEndCrop.getAttribute('action');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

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
                        AgriSwal.toastError('Mohon periksa tanggal akhir.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-end-crop');
                        formEndCrop.reset();
                        AgriSwal.toastSuccess(result.message || 'Tanaman berhasil diakhiri.');
                        const statusBadge = document.querySelector('.bg-emerald-100.text-emerald-800');
                        if (statusBadge) {
                            statusBadge.className = 'px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700';
                            statusBadge.textContent = 'Diakhiri';
                        }
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal mengakhiri tanaman.');
                    }
                } catch (err) {
                    console.warn('Network error on end crop, saving offline:', err);
                    if (window.AgriOfflineStore) await saveEndCropOffline(fd);
                    else AgriSwal.toastError('Gagal mengakhiri tanaman. Periksa koneksi Anda.');
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        // Intercept form pindah tanam pada halaman detail
        const formPindahTanam = document.getElementById('form-pindah-tanam');
        if (formPindahTanam) {
            const savePindahTanamOffline = async (fd) => {
                const tx = await window.AgriOfflineStore.getTransaction(['sync_queue'], 'readwrite');
                tx.objectStore('sync_queue').add({
                    type: 'crop_activity',
                    action: 'pindah_tanam',
                    crop_id: {{ $crop->id }},
                    data: {
                        id: {{ $crop->id }},
                        tanggal_tanam: fd.get('tanggal_tanam') || new Date().toISOString().slice(0, 10),
                        populasi: fd.get('populasi') || null,
                        catatan: fd.get('catatan') || null
                    },
                    timestamp: Date.now()
                });
                await new Promise(r => { tx.oncomplete = r; });
                closeModal('modal-pindah-tanam');
                formPindahTanam.reset();
                AgriSwal.toastSuccess('Pindah tanam disimpan di HP (Mode Offline). Akan dipindahkan ke HST saat online.');
                const statusBadge = document.querySelector('.bg-emerald-100.text-emerald-800');
                if (statusBadge) {
                    statusBadge.className = 'px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800';
                    statusBadge.textContent = 'Pindah Tanam (Offline)';
                }
                const p = window.getCombinedPendingCount ? await window.getCombinedPendingCount() : await window.AgriOfflineStore.getPendingCount();
                if (window.updateConnectionBadges) window.updateConnectionBadges('offline', p);
            };

            formPindahTanam.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = formPindahTanam.querySelector('button[type="submit"]');
                AgriFormHelper.clearErrors(formPindahTanam);
                AgriFormHelper.setLoading(submitBtn, true, 'Memproses...');

                const fd = new FormData(formPindahTanam);
                if (!navigator.onLine && window.AgriOfflineStore) {
                    await savePindahTanamOffline(fd);
                    AgriFormHelper.setLoading(submitBtn, false);
                    return;
                }

                const actionUrl = formPindahTanam.getAttribute('action');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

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
                        const statusBadge = document.querySelector('.bg-emerald-100.text-emerald-800');
                        if (statusBadge) {
                            statusBadge.className = 'px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800';
                            statusBadge.textContent = 'Sudah Pindah Tanam';
                        }
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal memproses pindah tanam.');
                    }
                } catch (err) {
                    console.warn('Network error on pindah tanam, saving offline:', err);
                    if (window.AgriOfflineStore) await savePindahTanamOffline(fd);
                    else AgriSwal.toastError('Gagal memproses pindah tanam. Periksa koneksi Anda.');
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        // Pre-cache otomatis foto Cloudinary tanaman ini di latar belakang saat masih online
        @php
            $existingPhotoUrls = [];
            foreach ($tableRows as $r) {
                if ($r['activities']->isNotEmpty()) {
                    foreach ($r['activities'] as $a) {
                        if (!empty($a->foto_urls)) {
                            foreach ($a->foto_urls as $u) {
                                $existingPhotoUrls[] = $u;
                            }
                        }
                    }
                }
            }
        @endphp
        if (navigator.onLine && 'caches' in window) {
            const serverPhotos = @json($existingPhotoUrls);
            if (Array.isArray(serverPhotos) && serverPhotos.length > 0) {
                serverPhotos.forEach(url => {
                    const preloadImg = new Image();
                    preloadImg.src = url;
                });
            }
        }
    });
</script>
@endsection
