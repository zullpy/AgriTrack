@extends('layouts.app')

@section('title', 'Informasi Penting Pertanian')

@section('content')
<div class="w-full max-w-full min-w-0 overflow-x-hidden space-y-6">

    {{-- ── Header Section ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-gray-200">
        <div>
            <nav class="flex items-center gap-2 text-xs text-gray-500 mb-1">
                <a href="/dashboard" class="hover:text-emerald-700 transition-colors font-medium">Dashboard</a>
                <span>/</span>
                <span class="text-emerald-700 font-semibold">Informasi Penting Pertanian</span>
            </nav>
            <div class="flex items-center gap-2.5 flex-wrap">
                <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900 tracking-tight">Informasi Penting Pertanian</h1>
                <span id="notes-counter" class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                    {{ count($notes) }} Catatan Tersimpan
                </span>
            </div>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Kumpulan instruksi kehati-hatian, waktu semprot, sanitasi alat, dan catatan teknis lapangan yang fleksibel dikelola.</p>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-center shrink-0">
            <button type="button"
                    onclick="openAddNoteModal()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs sm:text-sm font-bold shadow-xs hover:shadow-md transition-all cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Catatan</span>
            </button>
        </div>
    </div>

    {{-- ── Filter / Search Bar ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="relative w-full sm:w-80">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
            </svg>
            <input type="text"
                   id="search-notes-input"
                   oninput="filterNotesList(this.value)"
                   placeholder="Cari judul atau isi catatan..."
                   class="w-full pl-9 pr-8 py-2 rounded-xl border border-gray-200 text-xs text-gray-900 placeholder:text-gray-400 bg-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all shadow-2xs">
            <button type="button"
                    id="btn-clear-search"
                    onclick="clearSearchNotes()"
                    class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 p-0.5 rounded-full hover:bg-gray-100">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="text-xs text-gray-500 font-medium">
            Menampilkan <span id="visible-notes-count" class="font-bold text-gray-900">{{ count($notes) }}</span> catatan
        </div>
    </div>

    {{-- ── Daftar Catatan (Grid Card) ── --}}
    <div id="notes-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
        @forelse($notes as $note)
            <div class="note-card bg-surface rounded-2xl border border-gray-200 p-5 shadow-xs hover:border-emerald-300 hover:shadow-md transition-all flex flex-col justify-between group"
                 id="note-card-{{ $note->id }}"
                 data-title="{{ strtolower($note->judul) }}"
                 data-content="{{ strtolower($note->catatan) }}">
                
                <div>
                    {{-- Card Header: Icon, Judul, Action Buttons --}}
                    <div class="flex items-start justify-between gap-3 pb-3 border-b border-gray-100">
                        <div class="flex items-start gap-3 min-w-0">
                            <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200 mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-sm sm:text-base font-bold text-gray-900 group-hover:text-emerald-900 transition-colors leading-snug">
                                    {{ $note->judul }}
                                </h3>
                                <span class="text-[10px] text-gray-400 mt-0.5 block">
                                    {{ $note->updated_at ? $note->updated_at->diffForHumans() : $note->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>

                        {{-- Action Buttons (Edit & Delete) --}}
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button"
                                    onclick="openEditNoteModal({{ json_encode($note) }})"
                                    title="Edit Catatan"
                                    class="p-1.5 rounded-lg border border-gray-200 text-gray-600 hover:text-emerald-700 hover:bg-emerald-50 transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                </svg>
                            </button>

                            <button type="button"
                                    onclick="confirmDeleteNote({{ $note->id }}, '{{ addslashes($note->judul) }}')"
                                    title="Hapus Catatan"
                                    class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Isi Catatan --}}
                    <div class="text-xs sm:text-sm text-gray-700 mt-3.5 leading-relaxed whitespace-pre-line">
                        {!! nl2br(e($note->catatan)) !!}
                    </div>
                </div>

                {{-- Card Footer --}}
                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-[11px] text-gray-400">
                    <span class="flex items-center gap-1 text-emerald-700 font-medium">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>SOP Terverifikasi</span>
                    </span>
                    <span>Tersimpan di Sistem</span>
                </div>
            </div>
        @empty
            <div id="empty-notes-placeholder" class="col-span-full py-12 text-center bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.53-4h7.5m-7.5-4h3.75m-6.75-6.75H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-gray-900">Belum Ada Informasi Penting</h3>
                <p class="text-xs text-gray-500 mt-1 max-w-sm mx-auto">Tambahkan instruksi teknis, aturan semprot, atau panduan khusus untuk membantu budidaya tanaman Anda.</p>
                <button type="button"
                        onclick="openAddNoteModal()"
                        class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all shadow-xs cursor-pointer">
                    + Buat Catatan Pertama
                </button>
            </div>
        @endforelse

        {{-- Pesan Hasil Pencarian Tidak Ditemukan --}}
        <div id="no-search-results" class="hidden col-span-full py-10 text-center bg-gray-50 rounded-2xl border border-gray-200">
            <p class="text-sm font-semibold text-gray-700">Tidak ada catatan yang sesuai dengan kata kunci.</p>
            <button type="button" onclick="clearSearchNotes()" class="mt-2 text-xs font-bold text-emerald-600 hover:underline">
                Reset Pencarian
            </button>
        </div>
    </div>

</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL 1: TAMBAH INFORMASI PENTING                            --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-add-note" class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-lg w-full shadow-2xl border border-gray-200 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up sm:animate-scale-up">
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>
        {{-- Header Modal (Fixed / Diam tidak ikut ter-scroll) --}}
        <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-gray-100 bg-white shrink-0">
            <div>
                <h3 class="text-base font-bold text-gray-900">Tambah Informasi Penting</h3>
                <p class="text-xs text-gray-500 mt-0.5">Simpan panduan, aturan semprot, atau anjuran budidaya</p>
            </div>
            <button type="button"
                    onclick="closeModal('modal-add-note')"
                    class="p-2 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer min-h-[44px] min-w-[44px] flex items-center justify-center"
                    title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Form & Body --}}
        <form id="form-add-note" action="{{ route('steps.catatan.store') }}" method="POST" class="flex-1 flex flex-col min-h-0">
            @csrf

            <div class="flex-1 overflow-y-auto px-5 sm:px-6 py-4 space-y-4">
                {{-- Judul Catatan --}}
                <div>
                    <label for="add-note-judul" class="block text-xs font-bold text-gray-800 mb-1.5">
                        Judul Catatan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="add-note-judul"
                           name="judul"
                           required
                           placeholder="Contoh: Waktu Terbaik Aplikasi Fungisida Kontak"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm text-gray-900 bg-white placeholder:text-gray-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 shadow-2xs">
                </div>

                {{-- Isi Catatan --}}
                <div>
                    <label for="add-note-catatan" class="block text-xs font-bold text-gray-800 mb-1.5">
                        Isi Catatan / Panduan Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="add-note-catatan"
                              name="catatan"
                              rows="6"
                              required
                              placeholder="Tuliskan catatan teknis, dosis kehati-hatian, petunjuk cuaca, atau SOP terkait..."
                              class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm text-gray-900 bg-white placeholder:text-gray-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 shadow-2xs leading-relaxed"></textarea>
                </div>
            </div>

            {{-- Footer Modal (Fixed / Pinned) --}}
            <div class="flex items-center justify-end gap-2.5 px-5 sm:px-6 py-3.5 border-t border-gray-100 bg-gray-50/90 shrink-0 pb-[max(0.875rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-add-note')"
                        class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-100 text-xs font-semibold transition-colors cursor-pointer min-h-[44px] flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs hover:shadow-md transition-all cursor-pointer min-h-[44px] flex items-center justify-center">
                    Simpan Catatan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- MODAL 2: EDIT INFORMASI PENTING                              --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div id="modal-edit-note" class="fixed inset-0 z-[99995] hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-t-[28px] sm:rounded-2xl max-w-lg w-full shadow-2xl border border-gray-200 max-h-[90dvh] sm:max-h-[90vh] flex flex-col overflow-hidden animate-slide-up sm:animate-scale-up">
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>
        {{-- Header Modal (Fixed / Diam tidak ikut ter-scroll) --}}
        <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-gray-100 bg-white shrink-0">
            <div>
                <h3 class="text-base font-bold text-gray-900">Edit Informasi Penting</h3>
                <p class="text-xs text-gray-500 mt-0.5">Perbarui informasi atau instruksi budidaya</p>
            </div>
            <button type="button"
                    onclick="closeModal('modal-edit-note')"
                    class="p-2 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer min-h-[44px] min-w-[44px] flex items-center justify-center"
                    title="Tutup">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Form & Body --}}
        <form id="form-edit-note" action="" method="POST" class="flex-1 flex flex-col min-h-0">
            @csrf
            @method('PUT')

            <div class="flex-1 overflow-y-auto px-5 sm:px-6 py-4 space-y-4 overscroll-contain">
                {{-- Judul Catatan --}}
                <div>
                    <label for="edit-note-judul" class="block text-xs font-bold text-gray-800 mb-1.5">
                        Judul Catatan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="edit-note-judul"
                           name="judul"
                           required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm text-gray-900 bg-white placeholder:text-gray-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 shadow-2xs">
                </div>

                {{-- Isi Catatan --}}
                <div>
                    <label for="edit-note-catatan" class="block text-xs font-bold text-gray-800 mb-1.5">
                        Isi Catatan / Panduan Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="edit-note-catatan"
                              name="catatan"
                              rows="6"
                              required
                              class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm text-gray-900 bg-white placeholder:text-gray-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 shadow-2xs leading-relaxed"></textarea>
                </div>
            </div>

            {{-- Footer Modal (Fixed / Pinned) --}}
            <div class="flex items-center justify-end gap-2.5 px-5 sm:px-6 py-3.5 border-t border-gray-100 bg-gray-50/90 shrink-0 pb-[max(0.875rem,env(safe-area-inset-bottom))]">
                <button type="button"
                        onclick="closeModal('modal-edit-note')"
                        class="flex-1 sm:flex-none px-4 py-2.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-100 text-xs font-semibold transition-colors cursor-pointer min-h-[44px] flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs hover:shadow-md transition-all cursor-pointer min-h-[44px] flex items-center justify-center">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── Hidden Form for Delete ── --}}
<form id="form-delete-note" action="" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
    window._catatanNotesMap = {};
    @foreach($notes as $n)
        window._catatanNotesMap[String({{ $n->id }})] = @json($n);
    @endforeach
    window._currentEditNote = null;

    function isLocalDraftNoteId(id) {
        return id !== null && id !== undefined && !/^\d+$/.test(String(id));
    }

    function refreshNotesCountersAndPlaceholder() {
        const totalCards = document.querySelectorAll('.note-card').length;
        const counter = document.getElementById('visible-notes-count');
        if (counter) counter.textContent = totalCards;
        const notesCounter = document.getElementById('notes-counter');
        if (notesCounter) notesCounter.textContent = totalCards + ' Catatan Tersimpan';

        const grid = document.getElementById('notes-grid');
        if (grid && totalCards === 0 && !document.getElementById('empty-notes-placeholder')) {
            const placeholder = document.createElement('div');
            placeholder.id = 'empty-notes-placeholder';
            placeholder.className = 'col-span-full py-12 text-center bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200';
            placeholder.innerHTML = `
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.53-4h7.5m-7.5-4h3.75m-6.75-6.75H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-gray-900">Belum Ada Informasi Penting</h3>
                <p class="text-xs text-gray-500 mt-1 max-w-sm mx-auto">Tambahkan instruksi teknis, aturan semprot, atau panduan khusus untuk membantu budidaya tanaman Anda.</p>
                <button type="button"
                        onclick="openAddNoteModal()"
                        class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all shadow-xs cursor-pointer">
                    + Buat Catatan Pertama
                </button>
            `;
            grid.prepend(placeholder);
        }
    }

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
            document.body.classList.remove('overflow-hidden');
        }
    }

    function openAddNoteModal() {
        const form = document.querySelector('#modal-add-note form');
        if (form) form.reset();
        openModal('modal-add-note');
        setTimeout(() => {
            document.getElementById('add-note-judul')?.focus();
        }, 100);
    }

    function openEditNoteModal(note) {
        if (!note) return;
        window._currentEditNote = note;
        const form = document.getElementById('form-edit-note');
        if (!form) return;

        form.action = `/steps/catatan/${note.server_id || note.id}`;
        document.getElementById('edit-note-judul').value = note.judul || '';
        document.getElementById('edit-note-catatan').value = note.catatan || '';

        openModal('modal-edit-note');
        setTimeout(() => {
            document.getElementById('edit-note-judul')?.focus();
        }, 100);
    }

    async function deleteNoteOffline(id) {
        const sidStr = String(id);
        const isLocal = isLocalDraftNoteId(sidStr);
        if (window.AgriSyncManager) {
            if (isLocal) {
                await window.AgriSyncManager.remove('step_notes', sidStr, null);
            } else {
                const serverId = Number(sidStr);
                await window.AgriSyncManager.remove('step_notes', 'srv_note_' + serverId, serverId);
            }
        }
        delete window._catatanNotesMap[sidStr];
        const card = document.getElementById('note-card-' + sidStr);
        if (card) {
            card.style.transform = 'scale(0.95)';
            card.style.opacity = '0';
            setTimeout(() => {
                card.remove();
                refreshNotesCountersAndPlaceholder();
            }, 300);
        }
    }

    function confirmDeleteNote(id, title) {
        const form = document.getElementById('form-delete-note');
        if (!form) return;

        form.action = `/steps/catatan/${id}`;

        const handleDeleteConfirmed = async () => {
            const card = document.getElementById('note-card-' + id);
            if (card) {
                card.style.transition = 'all 0.3s ease';
                card.style.opacity = '0.4';
                card.style.pointerEvents = 'none';
            }

            if (!navigator.onLine || isLocalDraftNoteId(id)) {
                try {
                    await deleteNoteOffline(id);
                    if (window.AgriSwal) AgriSwal.toastInfo('Catatan dihapus di perangkat (Mode Offline).');
                } catch (e) {
                    console.error(e);
                    if (card) {
                        card.style.opacity = '1';
                        card.style.pointerEvents = 'auto';
                    }
                    if (window.AgriSwal) AgriSwal.toastError('Gagal menghapus catatan offline.');
                }
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const fd = new FormData();
                fd.append('_token', csrfToken);
                fd.append('_method', 'DELETE');

                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-HTTP-Method-Override': 'DELETE'
                    },
                    body: fd
                });

                const result = await response.json().catch(() => null);

                if (response.ok && result && result.success !== false) {
                    delete window._catatanNotesMap[String(id)];
                    if (card) {
                        card.style.transform = 'scale(0.95)';
                        card.style.opacity = '0';
                        setTimeout(() => {
                            card.remove();
                            refreshNotesCountersAndPlaceholder();
                        }, 300);
                    }
                    if (window.AgriSwal) {
                        AgriSwal.toastSuccess(result.message || 'Catatan berhasil dihapus.');
                    }
                } else {
                    if (card) {
                        card.style.opacity = '1';
                        card.style.pointerEvents = 'auto';
                    }
                    if (window.AgriSwal) {
                        AgriSwal.toastError(result?.message || 'Gagal menghapus catatan.');
                    }
                }
            } catch (err) {
                console.warn('Network error during delete note, fallback to offline:', err);
                await deleteNoteOffline(id);
                if (window.AgriSwal) {
                    AgriSwal.toastInfo('Koneksi terputus. Catatan dihapus offline.');
                }
            }
        };

        if (window.AgriSwal && typeof window.AgriSwal.confirmDelete === 'function') {
            window.AgriSwal.confirmDelete(
                'Hapus Catatan Ini?',
                title,
                handleDeleteConfirmed
            );
            return;
        }

        handleDeleteConfirmed();
    }

    function createNoteCardElement(note) {
        const safeJudul = escapeHtml(note.judul);
        const safeCatatan = escapeHtml(note.catatan).replace(/\n/g, '<br>');
        const noteJson = JSON.stringify(note).replace(/"/g, '&quot;');
        const safeJudulJs = escapeHtml(note.judul || '').replace(/'/g, "\\'");
        const safeIdAttr = escapeHtml(String(note.id)).replace(/'/g, "\\'");
        const pendingBadge = note.sync_status === 'pending'
            ? `<span class="offline-note-badge inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 ml-1.5">Offline (Belum Sinkron)</span>`
            : '';

        const div = document.createElement('div');
        div.className = 'note-card bg-surface rounded-2xl border border-gray-200 p-5 shadow-xs hover:border-emerald-300 hover:shadow-md transition-all flex flex-col justify-between group';
        div.id = `note-card-${note.id}`;
        div.setAttribute('data-title', (note.judul || '').toLowerCase());
        div.setAttribute('data-content', (note.catatan || '').toLowerCase());

        div.innerHTML = `
            <div>
                <div class="flex items-start justify-between gap-3 pb-3 border-b border-gray-100">
                    <div class="flex items-start gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200 mt-0.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <h3 class="note-title text-sm sm:text-base font-bold text-gray-900 group-hover:text-emerald-900 transition-colors leading-snug">
                                ${safeJudul}${pendingBadge}
                            </h3>
                            <span class="text-[10px] text-gray-400 mt-0.5 block">
                                ${note.sync_status === 'pending' ? 'Tersimpan Offline' : 'Baru saja'}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 shrink-0">
                        <button type="button"
                                onclick="openEditNoteModal(${noteJson})"
                                title="Edit Catatan"
                                class="btn-edit-note p-1.5 rounded-lg border border-gray-200 text-gray-600 hover:text-emerald-700 hover:bg-emerald-50 transition-colors cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                            </svg>
                        </button>

                        <button type="button"
                                onclick="confirmDeleteNote('${safeIdAttr}', '${safeJudulJs}')"
                                title="Hapus Catatan"
                                class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="note-body text-xs sm:text-sm text-gray-700 mt-3.5 leading-relaxed whitespace-pre-line">
                    ${safeCatatan}
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-[11px] text-gray-400">
                <span class="flex items-center gap-1 text-emerald-700 font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>${note.sync_status === 'pending' ? 'Menunggu Sinkron' : 'SOP Terverifikasi'}</span>
                </span>
                <span>${note.sync_status === 'pending' ? 'Disimpan Lokal' : 'Tersimpan di Sistem'}</span>
            </div>
        `;
        return div;
    }

    function updateNoteCardElement(note) {
        window._catatanNotesMap[String(note.id)] = note;
        const card = document.getElementById(`note-card-${note.id}`);
        if (!card) return;
        card.setAttribute('data-title', (note.judul || '').toLowerCase());
        card.setAttribute('data-content', (note.catatan || '').toLowerCase());

        const titleEl = card.querySelector('.note-title') || card.querySelector('h3');
        if (titleEl) {
            const badgeHtml = note.sync_status === 'pending'
                ? ` <span class="offline-note-badge inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 ml-1.5">Offline (Belum Sinkron)</span>`
                : '';
            titleEl.innerHTML = escapeHtml(note.judul) + badgeHtml;
        }

        const bodyEl = card.querySelector('.note-body') || card.querySelector('.whitespace-pre-line');
        if (bodyEl) bodyEl.innerHTML = escapeHtml(note.catatan).replace(/\n/g, '<br>');

        const editBtn = card.querySelector('.btn-edit-note') || card.querySelector('button[title="Edit Catatan"]');
        if (editBtn) {
            editBtn.setAttribute('onclick', `openEditNoteModal(${JSON.stringify(note).replace(/"/g, '&quot;')})`);
        }
    }

    async function saveAddNoteOffline(formAddNote) {
        const fd = new FormData(formAddNote);
        const judul = String(fd.get('judul') || '').trim();
        const catatan = String(fd.get('catatan') || '').trim();
        const saved = await window.AgriSyncManager.save('step_notes', { judul, catatan }, {
            action: 'create',
            sync_status: 'pending'
        });
        const cardNote = { ...saved, id: saved.uuid, _is_local_draft: true };
        window._catatanNotesMap[String(cardNote.id)] = cardNote;

        const placeholder = document.getElementById('empty-notes-placeholder');
        if (placeholder) placeholder.remove();

        const grid = document.getElementById('notes-grid');
        if (grid) {
            grid.prepend(createNoteCardElement(cardNote));
        }
        refreshNotesCountersAndPlaceholder();
        closeModal('modal-add-note');
        formAddNote.reset();
    }

    async function saveEditNoteOffline(formEditNote) {
        const target = window._currentEditNote || {};
        const sidStr = String(target.id || '');
        const isLocal = isLocalDraftNoteId(sidStr);
        const fd = new FormData(formEditNote);
        const judul = String(fd.get('judul') || '').trim();
        const catatan = String(fd.get('catatan') || '').trim();

        if (isLocal) {
            const existing = await window.agriDb.step_notes.get(sidStr);
            const saved = await window.AgriSyncManager.save('step_notes', {
                ...(existing || target),
                uuid: sidStr,
                judul,
                catatan
            }, { action: 'update', sync_status: 'pending' });
            updateNoteCardElement({ ...saved, id: sidStr, _is_local_draft: true });
        } else {
            const serverId = Number(target.server_id || target.id);
            const saved = await window.AgriSyncManager.save('step_notes', {
                id: serverId,
                server_id: serverId,
                uuid: 'srv_note_' + serverId,
                judul,
                catatan
            }, { action: 'update', sync_status: 'pending' });
            updateNoteCardElement({ ...saved, id: serverId, server_id: serverId });
        }
        closeModal('modal-edit-note');
    }

    async function hydrateOfflineNotes() {
        if (!window.agriDb) return;
        try {
            const pendingQueue = await window.agriDb.sync_queue
                .where('table').equals('step_notes')
                .and((q) => q.sync_status === 'pending')
                .toArray();

            for (const q of pendingQueue) {
                if (q.action === 'delete' || q.action === 'delete_note') {
                    const targetId = q.server_id || q.payload?.id || q.uuid;
                    const card = document.getElementById('note-card-' + targetId);
                    if (card) card.remove();
                    delete window._catatanNotesMap[String(targetId)];
                }
            }

            const pendingNotes = await window.agriDb.step_notes
                .where('sync_status').equals('pending')
                .toArray();

            const grid = document.getElementById('notes-grid');
            for (const rec of pendingNotes) {
                if (rec.server_id) {
                    updateNoteCardElement({ ...rec, id: rec.server_id, server_id: rec.server_id });
                } else if (grid) {
                    const placeholder = document.getElementById('empty-notes-placeholder');
                    if (placeholder) placeholder.remove();
                    const draftNote = { ...rec, id: rec.uuid, _is_local_draft: true };
                    window._catatanNotesMap[String(draftNote.id)] = draftNote;
                    if (!document.getElementById(`note-card-${draftNote.id}`)) {
                        grid.prepend(createNoteCardElement(draftNote));
                    }
                }
            }
            refreshNotesCountersAndPlaceholder();
        } catch (e) {
            console.warn('Hydrate offline notes failed:', e);
        }
    }

    // ── AJAX Form Submission (Zero Full Page Refresh, Inline Errors) ──
    document.addEventListener('DOMContentLoaded', () => {
        hydrateOfflineNotes();

        const formAddNote = document.getElementById('form-add-note');
        if (formAddNote) {
            formAddNote.addEventListener('submit', async (e) => {
                e.preventDefault();
                AgriFormHelper.clearErrors(formAddNote);

                const submitBtn = formAddNote.querySelector('button[type="submit"]');
                AgriFormHelper.setLoading(submitBtn, true, 'Menyimpan...');

                if (!navigator.onLine) {
                    try {
                        await saveAddNoteOffline(formAddNote);
                        if (window.AgriSwal) AgriSwal.toastInfo('Catatan disimpan di perangkat (Mode Offline).');
                    } catch (err) {
                        console.error(err);
                        if (window.AgriSwal) AgriSwal.toastError('Gagal menyimpan catatan offline.');
                    } finally {
                        AgriFormHelper.setLoading(submitBtn, false);
                    }
                    return;
                }

                const fd = new FormData(formAddNote);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                try {
                    const response = await fetch(formAddNote.action, {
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
                        AgriFormHelper.showErrors(formAddNote, result.errors);
                        AgriSwal.toastError('Mohon periksa input yang ditandai merah.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-add-note');
                        formAddNote.reset();

                        if (result.note) {
                            window._catatanNotesMap[String(result.note.id)] = result.note;
                            const placeholder = document.getElementById('empty-notes-placeholder');
                            if (placeholder) placeholder.remove();

                            const grid = document.getElementById('notes-grid');
                            if (grid) {
                                const newCard = createNoteCardElement(result.note);
                                grid.prepend(newCard);
                            }
                            refreshNotesCountersAndPlaceholder();
                        }

                        AgriSwal.toastSuccess(result.message || 'Catatan berhasil ditambahkan!');
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal menyimpan catatan.');
                    }
                } catch (err) {
                    console.warn('Network error on add note, fallback to offline:', err);
                    try {
                        await saveAddNoteOffline(formAddNote);
                        if (window.AgriSwal) AgriSwal.toastInfo('Koneksi terputus. Catatan disimpan offline.');
                    } catch (offlineErr) {
                        AgriSwal.toastError('Gagal menyimpan. Periksa koneksi Anda.');
                    }
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }

        const formEditNote = document.getElementById('form-edit-note');
        if (formEditNote) {
            formEditNote.addEventListener('submit', async (e) => {
                e.preventDefault();
                AgriFormHelper.clearErrors(formEditNote);

                const submitBtn = formEditNote.querySelector('button[type="submit"]');
                AgriFormHelper.setLoading(submitBtn, true, 'Menyimpan...');

                const target = window._currentEditNote;
                const isLocalTarget = target && isLocalDraftNoteId(target.id);

                if (!navigator.onLine || isLocalTarget) {
                    try {
                        await saveEditNoteOffline(formEditNote);
                        if (window.AgriSwal) AgriSwal.toastInfo('Perubahan disimpan di perangkat (Mode Offline).');
                    } catch (err) {
                        console.error(err);
                        if (window.AgriSwal) AgriSwal.toastError('Gagal memperbarui catatan offline.');
                    } finally {
                        AgriFormHelper.setLoading(submitBtn, false);
                    }
                    return;
                }

                const fd = new FormData(formEditNote);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                try {
                    const response = await fetch(formEditNote.action, {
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
                        AgriFormHelper.showErrors(formEditNote, result.errors);
                        AgriSwal.toastError('Mohon periksa input yang ditandai merah.');
                    } else if (response.ok && result && result.success !== false) {
                        closeModal('modal-edit-note');

                        if (result.note) {
                            updateNoteCardElement(result.note);
                        }

                        AgriSwal.toastSuccess(result.message || 'Catatan berhasil diperbarui!');
                    } else {
                        AgriSwal.toastError(result?.message || 'Gagal memperbarui catatan.');
                    }
                } catch (err) {
                    console.warn('Network error on edit note, fallback to offline:', err);
                    try {
                        await saveEditNoteOffline(formEditNote);
                        if (window.AgriSwal) AgriSwal.toastInfo('Koneksi terputus. Perubahan disimpan offline.');
                    } catch (offlineErr) {
                        AgriSwal.toastError('Gagal memperbarui. Periksa koneksi Anda.');
                    }
                } finally {
                    AgriFormHelper.setLoading(submitBtn, false);
                }
            });
        }
    });

    function filterNotesList(query) {
        const q = (query || '').toLowerCase().trim();
        const cards = document.querySelectorAll('.note-card');
        const clearBtn = document.getElementById('btn-clear-search');
        const noResults = document.getElementById('no-search-results');
        const counter = document.getElementById('visible-notes-count');

        if (clearBtn) {
            if (q.length > 0) clearBtn.classList.remove('hidden');
            else clearBtn.classList.add('hidden');
        }

        let visibleCount = 0;
        cards.forEach(card => {
            const title = card.getAttribute('data-title') || '';
            const content = card.getAttribute('data-content') || '';
            const isMatch = !q || title.includes(q) || content.includes(q);

            if (isMatch) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        if (counter) counter.textContent = visibleCount;

        if (noResults) {
            if (visibleCount === 0 && cards.length > 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }
    }

    function clearSearchNotes() {
        const input = document.getElementById('search-notes-input');
        if (input) {
            input.value = '';
            filterNotesList('');
            input.focus();
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
@endsection
