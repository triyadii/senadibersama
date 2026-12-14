<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Undangan — {{ $invitation['couple']['short_title'] }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=Homemade+Apple&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#F6EFE0] text-[#3F232A] antialiased" style="font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;">
    {{-- Sticky Top Studio Header --}}
    <header class="sticky top-0 z-40 border-b border-crimson/12 bg-[#FAF5E6]/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-crimson/10 font-script text-lg text-crimson">
                    ♡
                </div>
                <div>
                    <h1 class="text-base font-bold text-crimson sm:text-lg">
                        Studio Manajemen Undangan
                    </h1>
                    <p class="text-xs text-rose-ink">
                        Cukup isi form &amp; unggah foto — tampilan storybook otomatis berubah
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('invitation.show') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-full border border-crimson/25 bg-white px-4 py-2 text-xs font-semibold text-crimson shadow-xs transition hover:bg-crimson/5"
                >
                    <span>Lihat Undangan</span>
                    <span>↗</span>
                </a>
                <button
                    type="submit"
                    form="invitation-settings-form"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-crimson px-5 py-2 text-xs font-semibold text-paper shadow-sm transition hover:bg-crimson-soft"
                >
                    <span>Simpan Perubahan</span>
                </button>
                <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex cursor-pointer items-center gap-1 rounded-full border border-crimson/20 bg-white/80 px-3.5 py-2 text-xs font-semibold text-rose-ink transition hover:border-crimson hover:text-crimson"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        {{-- Quick Section Navigation Tabs --}}
        <nav aria-label="Navigasi bagian form" class="mx-auto flex max-w-7xl items-center gap-1.5 overflow-x-auto px-4 pb-2.5 sm:px-6">
            <a href="#mempelai" class="shrink-0 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-crimson ring-1 ring-crimson/15 transition hover:bg-crimson hover:text-paper">1. Mempelai &amp; Teks</a>
            <a href="#lovestory" class="shrink-0 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-crimson ring-1 ring-crimson/15 transition hover:bg-crimson hover:text-paper">2. Love Story</a>
            <a href="#acara" class="shrink-0 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-crimson ring-1 ring-crimson/15 transition hover:bg-crimson hover:text-paper">3. Acara &amp; Lokasi</a>
            <a href="#gift" class="shrink-0 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-crimson ring-1 ring-crimson/15 transition hover:bg-crimson hover:text-paper">4. Amplop Digital</a>
            <a href="#galeri" class="shrink-0 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-crimson ring-1 ring-crimson/15 transition hover:bg-crimson hover:text-paper">5. Galeri Foto</a>
            <a href="#musik" class="shrink-0 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-crimson ring-1 ring-crimson/15 transition hover:bg-crimson hover:text-paper">6. Musik Latar</a>
            <a href="#tamu" class="shrink-0 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-crimson ring-1 ring-crimson/15 transition hover:bg-crimson hover:text-paper">7. Daftar Tamu ({{ $guestStats['total'] }})</a>
            <a href="#rsvp" class="shrink-0 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-crimson ring-1 ring-crimson/15 transition hover:bg-crimson hover:text-paper">8. RSVP &amp; Ucapan ({{ $stats['total_wishes'] }})</a>
        </nav>
    </header>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
        {{-- Status / Error Alerts --}}
        @if (session('status'))
            <div class="mb-5 flex items-center justify-between rounded-2xl border border-sage/40 bg-[#EDF3E6] px-4 py-3 text-sm font-medium text-[#3F572B] shadow-xs">
                <span>✓ {{ session('status') }}</span>
                <a href="{{ route('invitation.show') }}" target="_blank" class="text-xs font-bold underline">Buka Undangan ↗</a>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-2xl border border-crimson/30 bg-[#FDF0F3] px-4 py-3 text-sm text-crimson shadow-xs">
                <p class="font-semibold">Ada data yang perlu diperbaiki:</p>
                <ul class="mt-1 list-disc pl-5 text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_390px]">
            {{-- LEFT COLUMN: FORMS & TOOLS --}}
            <div class="space-y-6">
                <form
                    id="invitation-settings-form"
                    action="{{ route('admin.invitation.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-6"
                >
                    @csrf
                    @method('PUT')

                    {{-- =========================================================== --}}
                    {{-- SECTION 1: MEMPELAI, SAMPUL & TEKS CERITA                   --}}
                    {{-- =========================================================== --}}
                    <section id="mempelai" class="scroll-mt-28 rounded-3xl border border-crimson/12 bg-[#FAF5E6] p-5 shadow-xs sm:p-6">
                        <div class="border-b border-crimson/10 pb-3">
                            <p class="text-[11px] font-semibold tracking-widest text-gold-ink uppercase">Scene 1 – 4</p>
                            <h2 class="text-lg font-bold text-crimson">Data Mempelai, Sampul &amp; Teks Pembuka</h2>
                        </div>

                        {{-- Couple Portraits & Biodata --}}
                        <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                            {{-- Bride Card --}}
                            <div class="rounded-2xl border border-blush/50 bg-white/80 p-4">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-sm font-bold text-crimson">Mempelai Wanita (The Bride)</h3>
                                    @if ($setting->bride_portrait_path)
                                        <button
                                            type="button"
                                            data-reset-media="{{ route('admin.invitation.media.reset', 'bride_portrait') }}"
                                            class="cursor-pointer text-[11px] font-medium text-rose-ink underline hover:text-crimson"
                                        >
                                            Reset Ilustrasi
                                        </button>
                                    @endif
                                </div>

                                <div class="mt-3 flex items-center gap-3.5">
                                    <img
                                        id="preview-bride-portrait"
                                        src="{{ $invitation['couple']['bride']['portrait'] }}"
                                        alt="Preview Mempelai Wanita"
                                        class="h-20 w-16 shrink-0 rounded-xl border-2 border-gold/60 object-cover object-top shadow-xs"
                                    >
                                    <div class="min-w-0 flex-1">
                                        <label class="block text-xs font-semibold text-[#5C343E]">Foto / Ilustrasi Potret</label>
                                        <input
                                            type="file"
                                            name="bride_portrait_file"
                                            accept="image/*"
                                            data-preview-target="preview-bride-portrait"
                                            class="mt-1 block w-full text-xs text-rose-ink file:mr-2 file:cursor-pointer file:rounded-full file:border-0 file:bg-crimson/10 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-crimson hover:file:bg-crimson/20"
                                        >
                                        <p class="mt-1 text-[11px] text-rose-ink/75">Rasio 3:4 (potret), maks 5 MB.</p>
                                    </div>
                                </div>

                                <div class="mt-4 space-y-3">
                                    <div>
                                        <label for="bride_nickname" class="block text-xs font-semibold text-[#5C343E]">Nama Panggilan (Tampil di Sampul)</label>
                                        <input id="bride_nickname" name="bride_nickname" type="text" required value="{{ old('bride_nickname', $setting->bride_nickname) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                    <div>
                                        <label for="bride_full_name" class="block text-xs font-semibold text-[#5C343E]">Nama Lengkap</label>
                                        <input id="bride_full_name" name="bride_full_name" type="text" required value="{{ old('bride_full_name', $setting->bride_full_name) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                    <div>
                                        <label for="bride_parents" class="block text-xs font-semibold text-[#5C343E]">Keterangan Orang Tua</label>
                                        <input id="bride_parents" name="bride_parents" type="text" required value="{{ old('bride_parents', $setting->bride_parents) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                    <div>
                                        <label for="bride_instagram" class="block text-xs font-semibold text-[#5C343E]">Instagram (Opsional)</label>
                                        <input id="bride_instagram" name="bride_instagram" type="text" value="{{ old('bride_instagram', $setting->bride_instagram) }}" placeholder="@username" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            {{-- Groom Card --}}
                            <div class="rounded-2xl border border-slate-pastel/50 bg-white/80 p-4">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-sm font-bold text-crimson">Mempelai Pria (The Groom)</h3>
                                    @if ($setting->groom_portrait_path)
                                        <button
                                            type="button"
                                            data-reset-media="{{ route('admin.invitation.media.reset', 'groom_portrait') }}"
                                            class="cursor-pointer text-[11px] font-medium text-rose-ink underline hover:text-crimson"
                                        >
                                            Reset Ilustrasi
                                        </button>
                                    @endif
                                </div>

                                <div class="mt-3 flex items-center gap-3.5">
                                    <img
                                        id="preview-groom-portrait"
                                        src="{{ $invitation['couple']['groom']['portrait'] }}"
                                        alt="Preview Mempelai Pria"
                                        class="h-20 w-16 shrink-0 rounded-xl border-2 border-gold/60 object-cover object-top shadow-xs"
                                    >
                                    <div class="min-w-0 flex-1">
                                        <label class="block text-xs font-semibold text-[#5C343E]">Foto / Ilustrasi Potret</label>
                                        <input
                                            type="file"
                                            name="groom_portrait_file"
                                            accept="image/*"
                                            data-preview-target="preview-groom-portrait"
                                            class="mt-1 block w-full text-xs text-rose-ink file:mr-2 file:cursor-pointer file:rounded-full file:border-0 file:bg-crimson/10 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-crimson hover:file:bg-crimson/20"
                                        >
                                        <p class="mt-1 text-[11px] text-rose-ink/75">Rasio 3:4 (potret), maks 5 MB.</p>
                                    </div>
                                </div>

                                <div class="mt-4 space-y-3">
                                    <div>
                                        <label for="groom_nickname" class="block text-xs font-semibold text-[#5C343E]">Nama Panggilan (Tampil di Sampul)</label>
                                        <input id="groom_nickname" name="groom_nickname" type="text" required value="{{ old('groom_nickname', $setting->groom_nickname) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                    <div>
                                        <label for="groom_full_name" class="block text-xs font-semibold text-[#5C343E]">Nama Lengkap</label>
                                        <input id="groom_full_name" name="groom_full_name" type="text" required value="{{ old('groom_full_name', $setting->groom_full_name) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                    <div>
                                        <label for="groom_parents" class="block text-xs font-semibold text-[#5C343E]">Keterangan Orang Tua</label>
                                        <input id="groom_parents" name="groom_parents" type="text" required value="{{ old('groom_parents', $setting->groom_parents) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                    <div>
                                        <label for="groom_instagram" class="block text-xs font-semibold text-[#5C343E]">Instagram (Opsional)</label>
                                        <input id="groom_instagram" name="groom_instagram" type="text" value="{{ old('groom_instagram', $setting->groom_instagram) }}" placeholder="@username" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Ring Initials & Story Texts --}}
                        <div class="mt-5 grid grid-cols-1 gap-4 rounded-2xl border border-crimson/10 bg-white/70 p-4 sm:grid-cols-2">
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="ring_left" class="block text-xs font-semibold text-[#5C343E]">Inisial Cincin Kiri</label>
                                    <input id="ring_left" name="ring_left" type="text" maxlength="4" required value="{{ old('ring_left', $setting->ring_left) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-center text-sm font-bold uppercase focus:border-crimson focus:outline-none">
                                </div>
                                <div>
                                    <label for="ring_right" class="block text-xs font-semibold text-[#5C343E]">Inisial Cincin Kanan</label>
                                    <input id="ring_right" name="ring_right" type="text" maxlength="4" required value="{{ old('ring_right', $setting->ring_right) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-center text-sm font-bold uppercase focus:border-crimson focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label for="doves_subtitle" class="block text-xs font-semibold text-[#5C343E]">Subjudul Scene Merpati</label>
                                <textarea id="doves_subtitle" name="doves_subtitle" rows="2" required class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">{{ old('doves_subtitle', $setting->doves_subtitle) }}</textarea>
                            </div>

                            <div>
                                <label for="opening_line_1" class="block text-xs font-semibold text-[#5C343E]">Teks Pembuka Baris 1 (Pintu Pink)</label>
                                <input id="opening_line_1" name="opening_line_1" type="text" required value="{{ old('opening_line_1', $setting->opening_line_1) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                            </div>

                            <div>
                                <label for="opening_line_2" class="block text-xs font-semibold text-[#5C343E]">Teks Pembuka Baris 2 (Pintu Pink)</label>
                                <input id="opening_line_2" name="opening_line_2" type="text" required value="{{ old('opening_line_2', $setting->opening_line_2) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                            </div>

                            <div>
                                <label for="closing_line_1" class="block text-xs font-semibold text-[#5C343E]">Teks Penutup Baris 1</label>
                                <input id="closing_line_1" name="closing_line_1" type="text" required value="{{ old('closing_line_1', $setting->closing_line_1) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                            </div>

                            <div>
                                <label for="closing_line_2" class="block text-xs font-semibold text-[#5C343E]">Teks Penutup Baris 2</label>
                                <input id="closing_line_2" name="closing_line_2" type="text" required value="{{ old('closing_line_2', $setting->closing_line_2) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                            </div>

                            {{-- Optional Living Room Background Override --}}
                            <div class="sm:col-span-2 flex flex-wrap items-center gap-4 border-t border-crimson/10 pt-3">
                                <img
                                    id="preview-living-room"
                                    src="{{ $invitation['couple']['living_room_image'] }}"
                                    alt="Preview Ruang Tamu"
                                    class="h-16 w-22 rounded-xl border border-crimson/15 bg-paper object-cover"
                                >
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between">
                                        <label class="text-xs font-semibold text-[#5C343E]">Ilustrasi Ruang Tamu (Opsional — Sofa &amp; Kucing)</label>
                                        @if ($setting->living_room_image_path)
                                            <button type="button" data-reset-media="{{ route('admin.invitation.media.reset', 'living_room') }}" class="cursor-pointer text-[11px] text-rose-ink underline">Reset Bawaan</button>
                                        @endif
                                    </div>
                                    <input
                                        type="file"
                                        name="living_room_image_file"
                                        accept="image/*"
                                        data-preview-target="preview-living-room"
                                        class="mt-1 block w-full text-xs text-rose-ink file:mr-2 file:cursor-pointer file:rounded-full file:border-0 file:bg-crimson/10 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-crimson"
                                    >
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- =========================================================== --}}
                    {{-- SECTION 2: LOVE STORY (TEKS NARASI BEBAS)                   --}}
                    {{-- =========================================================== --}}
                    <section id="lovestory" class="scroll-mt-28 rounded-3xl border border-crimson/12 bg-[#FAF5E6] p-5 shadow-xs sm:p-6">
                        <div class="border-b border-crimson/10 pb-3">
                            <p class="text-[11px] font-semibold tracking-widest text-gold-ink uppercase">Scene 5 · Cerita Cinta</p>
                            <h2 class="text-lg font-bold text-crimson">Love Story</h2>
                            <p class="mt-0.5 text-xs text-rose-ink">Tulis kisah cinta kalian dalam bentuk teks paragraf bebas. Tekan Enter untuk membuat paragraf baru.</p>
                        </div>

                        <div class="mt-4 space-y-4">
                            <div>
                                <label for="love_story_title" class="block text-xs font-semibold text-[#5C343E]">Judul Halaman Love Story</label>
                                <input
                                    id="love_story_title"
                                    name="love_story_title"
                                    type="text"
                                    value="{{ old('love_story_title', $setting->love_story_title ?: 'Our Love Story') }}"
                                    placeholder="Our Love Story"
                                    class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none sm:max-w-sm"
                                >
                            </div>

                            <div>
                                <label for="love_story_text" class="block text-xs font-semibold text-[#5C343E]">Isi Teks Love Story</label>
                                <textarea
                                    id="love_story_text"
                                    name="love_story_text"
                                    rows="8"
                                    placeholder="Tulis kisah perjalanan cinta kalian di sini..."
                                    class="mt-1 w-full rounded-2xl border border-crimson/20 bg-white px-3.5 py-3 text-sm leading-relaxed focus:border-crimson focus:outline-none"
                                >{{ old('love_story_text', $invitation['love_story']['text']) }}</textarea>
                                <p class="mt-1 text-[11px] text-rose-ink/75">Maksimal 4.000 karakter. Jeda baris (Enter) otomatis ditampilkan rapi pada undangan.</p>
                            </div>
                        </div>
                    </section>

                    {{-- =========================================================== --}}
                    {{-- SECTION 3: SAVE THE DATE, JADWAL & LOKASI                   --}}
                    {{-- =========================================================== --}}
                    <section id="acara" class="scroll-mt-28 rounded-3xl border border-crimson/12 bg-[#FAF5E6] p-5 shadow-xs sm:p-6">
                        <div class="border-b border-crimson/10 pb-3">
                            <p class="text-[11px] font-semibold tracking-widest text-gold-ink uppercase">Scene 6</p>
                            <h2 class="text-lg font-bold text-crimson">Save the Date, Jadwal Acara &amp; Lokasi</h2>
                            <p class="mt-0.5 text-xs text-rose-ink">Strip kalender 7 hari, lingkaran hati merah, countdown, dan file kalender <code>.ics</code> otomatis mengikuti tanggal di bawah.</p>
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="event_date" class="block text-xs font-semibold text-[#5C343E]">Tanggal Utama Acara</label>
                                <input id="event_date" name="event_date" type="date" required value="{{ old('event_date', $invitation['event']['date_value']) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                            </div>
                            <div>
                                <label for="event_start_time" class="block text-xs font-semibold text-[#5C343E]">Jam Mulai (untuk Countdown WIB)</label>
                                <input id="event_start_time" name="event_start_time" type="time" required value="{{ old('event_start_time', $setting->event_start_time) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                            </div>

                            <div class="rounded-2xl border border-crimson/10 bg-white/75 p-3.5 space-y-2.5">
                                <label for="akad_label" class="block text-xs font-semibold text-gold-ink">Sesi 1 (Kiri Pita)</label>
                                <input id="akad_label" name="akad_label" type="text" required value="{{ old('akad_label', $setting->akad_label) }}" placeholder="AKAD" class="w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-xs font-bold uppercase focus:border-crimson focus:outline-none">
                                <input id="akad_time" name="akad_time" type="text" required value="{{ old('akad_time', $setting->akad_time) }}" placeholder="16.00 - 17.00 WIB" class="w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                            </div>

                            <div class="rounded-2xl border border-crimson/10 bg-white/75 p-3.5 space-y-2.5">
                                <label for="reception_label" class="block text-xs font-semibold text-gold-ink">Sesi 2 (Kanan Pita)</label>
                                <input id="reception_label" name="reception_label" type="text" required value="{{ old('reception_label', $setting->reception_label) }}" placeholder="RECEPTION" class="w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-xs font-bold uppercase focus:border-crimson focus:outline-none">
                                <input id="reception_time" name="reception_time" type="text" required value="{{ old('reception_time', $setting->reception_time) }}" placeholder="19.00 - 21.00 WIB" class="w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="venue_name" class="block text-xs font-semibold text-[#5C343E]">Nama Tempat / Gedung</label>
                                <input id="venue_name" name="venue_name" type="text" required value="{{ old('venue_name', $setting->venue_name) }}" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="venue_address" class="block text-xs font-semibold text-[#5C343E]">Alamat Lengkap</label>
                                <textarea id="venue_address" name="venue_address" rows="2" required class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">{{ old('venue_address', $setting->venue_address) }}</textarea>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="venue_maps_url" class="block text-xs font-semibold text-[#5C343E]">Link Google Maps (Opsional — otomatis dicari jika kosong)</label>
                                <input id="venue_maps_url" name="venue_maps_url" type="url" value="{{ old('venue_maps_url', $setting->venue_maps_url) }}" placeholder="https://maps.google.com/..." class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">
                            </div>
                        </div>
                    </section>

                    {{-- =========================================================== --}}
                    {{-- SECTION 3: WEDDING GIFT & AMPLOP DIGITAL                    --}}
                    {{-- =========================================================== --}}
                    <section id="gift" class="scroll-mt-28 rounded-3xl border border-crimson/12 bg-[#FAF5E6] p-5 shadow-xs sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-crimson/10 pb-3">
                            <div>
                                <p class="text-[11px] font-semibold tracking-widest text-gold-ink uppercase">Scene 6</p>
                                <h2 class="text-lg font-bold text-crimson">Wedding Gift &amp; Rekening Amplop Digital</h2>
                            </div>
                            <button
                                id="btn-add-gift-row"
                                type="button"
                                class="cursor-pointer rounded-full border border-crimson/25 bg-white px-3.5 py-1.5 text-xs font-semibold text-crimson transition hover:bg-crimson hover:text-paper"
                            >
                                + Tambah Rekening
                            </button>
                        </div>

                        <div class="mt-4">
                            <label for="gift_message" class="block text-xs font-semibold text-[#5C343E]">Pesan Pengantar Wedding Gift</label>
                            <textarea id="gift_message" name="gift_message" rows="2" required class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none">{{ old('gift_message', $setting->gift_message) }}</textarea>
                        </div>

                        @php($giftRows = old('gifts', $invitation['gifts']))
                        <div id="gift-rows-container" class="mt-4 space-y-3">
                            @forelse ($giftRows as $index => $gift)
                                <div class="gift-row grid grid-cols-1 gap-2.5 rounded-2xl border border-crimson/12 bg-white/80 p-3.5 sm:grid-cols-[120px_1fr_1fr_auto] sm:items-end">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-rose-ink">Bank / E-Wallet</label>
                                        <input type="text" name="gifts[{{ $index }}][bank]" value="{{ $gift['bank'] ?? '' }}" placeholder="BCA / GoPay" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-rose-ink">Nomor Rekening / HP</label>
                                        <input type="text" name="gifts[{{ $index }}][number]" value="{{ $gift['number'] ?? '' }}" placeholder="8290 4512 88" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-rose-ink">Atas Nama</label>
                                        <input type="text" name="gifts[{{ $index }}][holder]" value="{{ $gift['holder'] ?? '' }}" placeholder="Nama Pemilik Rekening" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                    <button type="button" data-remove-gift-row class="cursor-pointer rounded-xl border border-crimson/20 px-3 py-1.5 text-xs font-semibold text-crimson hover:bg-crimson/10">Hapus</button>
                                </div>
                            @empty
                                <div class="gift-row grid grid-cols-1 gap-2.5 rounded-2xl border border-crimson/12 bg-white/80 p-3.5 sm:grid-cols-[120px_1fr_1fr_auto] sm:items-end">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-rose-ink">Bank / E-Wallet</label>
                                        <input type="text" name="gifts[0][bank]" placeholder="BCA" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-rose-ink">Nomor Rekening / HP</label>
                                        <input type="text" name="gifts[0][number]" placeholder="1234 5678 90" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-rose-ink">Atas Nama</label>
                                        <input type="text" name="gifts[0][holder]" placeholder="Nama Pemilik" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-sm focus:border-crimson focus:outline-none">
                                    </div>
                                    <button type="button" data-remove-gift-row class="cursor-pointer rounded-xl border border-crimson/20 px-3 py-1.5 text-xs font-semibold text-crimson hover:bg-crimson/10">Hapus</button>
                                </div>
                            @endforelse
                        </div>
                    </section>

                    {{-- =========================================================== --}}
                    {{-- SECTION 5: GALERI FOTO DINAMIS (TAMBAH / HAPUS / ORIENTASI) --}}
                    {{-- =========================================================== --}}
                    <section id="galeri" class="scroll-mt-28 rounded-3xl border border-crimson/12 bg-[#FAF5E6] p-5 shadow-xs sm:p-6">
                        <input type="hidden" name="gallery_submitted" value="1">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-crimson/10 pb-3">
                            <div>
                                <p class="text-[11px] font-semibold tracking-widest text-gold-ink uppercase">Scene 7 · Dinamis</p>
                                <h2 class="text-lg font-bold text-crimson">Dinding Galeri Foto Dinamis</h2>
                                <p class="mt-0.5 text-xs text-rose-ink">Tambah atau kurangi foto sesuka hati (maks 12). Pilih <strong>Otomatis</strong>, <strong>Landscape</strong>, atau <strong>Portrait</strong> — bingkai langsung menyesuaikan. <em>Tips: 1–3 foto pas 1 layar tanpa scroll!</em></p>
                            </div>
                            <button
                                id="btn-add-gallery-row"
                                type="button"
                                class="cursor-pointer rounded-full border border-crimson/25 bg-white px-3.5 py-1.5 text-xs font-semibold text-crimson transition hover:bg-crimson hover:text-paper"
                            >
                                + Tambah Foto
                            </button>
                        </div>

                        <div id="gallery-rows-container" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @forelse ($gallerySlots as $index => $slot)
                                @php($selectedOrientation = old("gallery_items.{$index}.orientation", $slot['orientation'] ?? 'auto'))
                                @php($selectedFrame = old("gallery_items.{$index}.frame", $slot['frame'] ?? 'olive-wide'))
                                <div class="gallery-item-row rounded-2xl border border-crimson/12 bg-white/85 p-3.5 shadow-2xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-1.5">
                                            <span class="gallery-badge rounded-full bg-crimson/10 px-2.5 py-0.5 text-[11px] font-bold text-crimson">
                                                Foto #{{ $index + 1 }}
                                            </span>
                                            <span
                                                data-gallery-orientation-badge
                                                class="rounded-full bg-gold/18 px-2 py-0.5 text-[10px] font-semibold text-gold-ink capitalize"
                                            >
                                                {{ $slot['resolved_orientation'] }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <button type="button" data-move-gallery="up" title="Geser maju" class="cursor-pointer rounded-lg border border-crimson/20 px-1.5 py-0.5 text-[11px] font-bold text-crimson hover:bg-crimson/10">↑</button>
                                            <button type="button" data-move-gallery="down" title="Geser mundur" class="cursor-pointer rounded-lg border border-crimson/20 px-1.5 py-0.5 text-[11px] font-bold text-crimson hover:bg-crimson/10">↓</button>
                                            <button type="button" data-remove-gallery-row class="cursor-pointer rounded-lg border border-crimson/20 px-2 py-0.5 text-[11px] font-semibold text-crimson hover:bg-crimson hover:text-paper">Hapus</button>
                                        </div>
                                    </div>

                                    <input type="hidden" name="gallery_items[{{ $index }}][id]" value="{{ $slot['id'] }}">
                                    <input type="hidden" name="gallery_items[{{ $index }}][existing_image]" value="{{ $slot['image_path'] ?? '' }}">
                                    <input type="hidden" name="gallery_items[{{ $index }}][default_asset]" value="{{ $slot['default_asset'] ?? '' }}">

                                    <div class="mt-2.5 flex items-start gap-3">
                                        <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-crimson/15 bg-[#FAF5E6] p-1">
                                            <img
                                                data-gallery-preview
                                                src="{{ $slot['src'] }}"
                                                alt="{{ $slot['caption'] ?: 'Foto Galeri' }}"
                                                class="max-h-full max-w-full rounded-md object-contain"
                                            >
                                        </div>
                                        <div class="min-w-0 flex-1 space-y-1.5">
                                            <input
                                                type="file"
                                                name="gallery_items[{{ $index }}][image_file]"
                                                accept="image/*"
                                                data-gallery-file-input
                                                class="block w-full text-xs text-rose-ink file:mr-2 file:cursor-pointer file:rounded-full file:border-0 file:bg-crimson/10 file:px-2.5 file:py-1 file:text-[11px] file:font-semibold file:text-crimson"
                                            >
                                            <input
                                                type="text"
                                                name="gallery_items[{{ $index }}][caption]"
                                                value="{{ old("gallery_items.{$index}.caption", $slot['caption']) }}"
                                                placeholder="Keterangan foto (opsional)..."
                                                class="w-full rounded-xl border border-crimson/20 bg-white px-2.5 py-1.5 text-xs focus:border-crimson focus:outline-none"
                                            >
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <select
                                                    name="gallery_items[{{ $index }}][orientation]"
                                                    aria-label="Orientasi foto"
                                                    class="w-full rounded-xl border border-crimson/20 bg-white px-2 py-1 text-[11px] text-[#5C343E] focus:border-crimson focus:outline-none"
                                                >
                                                    <option value="auto" @selected($selectedOrientation === 'auto')>Otomatis</option>
                                                    <option value="landscape" @selected($selectedOrientation === 'landscape')>Landscape</option>
                                                    <option value="portrait" @selected($selectedOrientation === 'portrait')>Portrait</option>
                                                    <option value="square" @selected($selectedOrientation === 'square')>Kotak 1:1</option>
                                                </select>
                                                <select
                                                    name="gallery_items[{{ $index }}][frame]"
                                                    aria-label="Gaya bingkai"
                                                    class="w-full rounded-xl border border-crimson/20 bg-white px-2 py-1 text-[11px] text-[#5C343E] focus:border-crimson focus:outline-none"
                                                >
                                                    @foreach ($frameOptions as $frameKey => $frameLabel)
                                                        <option value="{{ $frameKey }}" @selected($selectedFrame === $frameKey)>{{ $frameLabel }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="gallery-empty-hint sm:col-span-2 rounded-2xl border border-dashed border-crimson/20 bg-white/60 p-5 text-center text-xs text-rose-ink">
                                    Belum ada foto galeri. Klik <strong>+ Tambah Foto</strong> untuk mengunggah foto.
                                </p>
                            @endforelse
                        </div>

                        <div class="mt-5 flex justify-end">
                            <button
                                type="submit"
                                class="cursor-pointer rounded-full bg-crimson px-6 py-2.5 text-sm font-semibold text-paper shadow-sm transition hover:bg-crimson-soft"
                            >
                                Simpan Semua Perubahan ✓
                            </button>
                        </div>
                    </section>

                    {{-- =========================================================== --}}
                    {{-- SECTION 5: MUSIK LATAR / UPLOAD LAGU UNDANGAN               --}}
                    {{-- =========================================================== --}}
                    <section id="musik" class="scroll-mt-28 rounded-3xl border border-crimson/12 bg-[#FAF5E6] p-5 shadow-xs sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-crimson/10 pb-3">
                            <div>
                                <p class="text-[11px] font-semibold tracking-widest text-gold-ink uppercase">Audio Latar</p>
                                <h2 class="text-lg font-bold text-crimson">Musik / Lagu Latar Undangan</h2>
                                <p class="mt-0.5 text-xs text-rose-ink">Unggah file lagu sendiri (MP3, M4A, WAV, OGG, AAC — maks 15 MB). Jika kosong, otomatis memutar melodi kotak musik bawaan.</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $invitation['music']['is_custom'] ? 'bg-sage/20 text-[#4D6438]' : 'bg-gold/20 text-[#8B6820]' }}">
                                {{ $invitation['music']['is_custom'] ? '♪ Lagu Kustom Aktif' : '♪ Kotak Musik Bawaan' }}
                            </span>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="music_title" class="block text-xs font-semibold text-[#5C343E]">Judul Lagu / Artis (Opsional)</label>
                                <input
                                    id="music_title"
                                    name="music_title"
                                    type="text"
                                    value="{{ old('music_title', $setting->music_title) }}"
                                    placeholder="Contoh: Nadhif Basalamah - Penjaga Hati"
                                    class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none"
                                >
                                <p class="mt-1 text-[11px] text-rose-ink/75">Otomatis mengambil nama file jika dikosongkan saat mengunggah lagu.</p>
                            </div>

                            <div>
                                <div class="flex items-center justify-between">
                                    <label for="music_file" class="block text-xs font-semibold text-[#5C343E]">Unggah File Lagu</label>
                                    @if ($invitation['music']['is_custom'])
                                        <button
                                            type="button"
                                            data-reset-media="{{ route('admin.invitation.media.reset', 'music') }}"
                                            data-reset-confirm="Hapus lagu kustom ini dan kembali ke kotak musik bawaan?"
                                            class="cursor-pointer text-[11px] font-medium text-crimson underline hover:text-crimson-soft"
                                        >
                                            Hapus Lagu Kustom
                                        </button>
                                    @endif
                                </div>
                                <input
                                    id="music_file"
                                    name="music_file"
                                    type="file"
                                    accept=".mp3,.wav,.ogg,.m4a,.aac,audio/*"
                                    class="mt-1 block w-full rounded-xl border border-crimson/20 bg-white px-2.5 py-1.5 text-xs text-rose-ink file:mr-2.5 file:cursor-pointer file:rounded-full file:border-0 file:bg-crimson/10 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-crimson hover:file:bg-crimson/20"
                                >
                            </div>

                            {{-- Live Audio Player Preview --}}
                            <div class="sm:col-span-2 rounded-2xl border border-crimson/12 bg-white/80 p-3.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span id="music-preview-label" class="text-xs font-semibold text-crimson">
                                        {{ $invitation['music']['is_custom'] ? '♪ '.$invitation['music']['title'] : 'Belum ada file lagu kustom — menggunakan Kotak Musik Bawaan' }}
                                    </span>
                                    <span class="text-[11px] text-gold-ink">Otomatis berputar saat tamu klik "Buka Undangan"</span>
                                </div>

                                <audio
                                    id="preview-music-player"
                                    controls
                                    preload="metadata"
                                    @if ($invitation['music']['url']) src="{{ $invitation['music']['url'] }}" @endif
                                    class="mt-2.5 h-10 w-full {{ $invitation['music']['url'] ? '' : 'hidden' }}"
                                ></audio>
                            </div>
                        </div>

                        <div class="mt-4 flex justify-end">
                            <button
                                type="submit"
                                class="cursor-pointer rounded-full bg-crimson px-6 py-2.5 text-sm font-semibold text-paper shadow-sm transition hover:bg-crimson-soft"
                            >
                                Simpan Lagu &amp; Perubahan ✓
                            </button>
                        </div>
                    </section>
                </form>

                {{-- =========================================================== --}}
                {{-- SECTION 7: DAFTAR NAMA TAMU TERSIMPAN & SALIN LINK          --}}
                {{-- =========================================================== --}}
                <section id="tamu" class="scroll-mt-28 rounded-3xl border border-crimson/12 bg-[#FAF5E6] p-5 shadow-xs sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-crimson/10 pb-3">
                        <div>
                            <p class="text-[11px] font-semibold tracking-widest text-gold-ink uppercase">Manajemen Tamu · Tersimpan di Database</p>
                            <h2 class="text-lg font-bold text-crimson">Daftar Nama Tamu &amp; Link Undangan</h2>
                            <p class="mt-0.5 text-xs text-rose-ink">Simpan nama tamu (bisa 1 nama atau banyak sekaligus, 1 nama per baris) lalu salin link personalnya kapan saja.</p>
                        </div>
                        <div class="flex items-center gap-1.5 text-[11px] font-semibold">
                            <span class="rounded-full bg-crimson/10 px-2.5 py-1 text-crimson">Total: {{ $guestStats['total'] }}</span>
                            <span class="rounded-full bg-sage/20 px-2.5 py-1 text-[#4D6438]">Terkirim: {{ $guestStats['sent'] }}</span>
                            <span class="rounded-full bg-gold/20 px-2.5 py-1 text-[#8B6820]">Belum: {{ $guestStats['pending'] }}</span>
                        </div>
                    </div>

                    {{-- Form Tambah & Simpan Nama Tamu --}}
                    <form action="{{ route('admin.invitation.guests.store') }}" method="POST" class="mt-4 space-y-3 rounded-2xl border border-crimson/12 bg-white/75 p-4">
                        @csrf
                        <div>
                            <label for="guest_names" class="block text-xs font-semibold text-[#5C343E]">Tambah Nama Tamu (1 nama per baris)</label>
                            <textarea
                                id="guest_names"
                                name="guest_names"
                                rows="3"
                                required
                                placeholder="Contoh:&#10;Budi Santoso&#10;Rania &amp; Partner&#10;Keluarga Besar Bapak Ahmad"
                                class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none"
                            >{{ old('guest_names') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label for="guest_group_label" class="block text-xs font-semibold text-[#5C343E]">Grup / Kategori (Opsional)</label>
                                <input
                                    id="guest_group_label"
                                    name="group_label"
                                    type="text"
                                    value="{{ old('group_label') }}"
                                    placeholder="Keluarga / Teman Kantor / Sahabat"
                                    class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none"
                                >
                            </div>
                            <div>
                                <label for="guest_phone" class="block text-xs font-semibold text-[#5C343E]">No. WhatsApp (Opsional — untuk 1 tamu)</label>
                                <input
                                    id="guest_phone"
                                    name="phone"
                                    type="text"
                                    value="{{ old('phone') }}"
                                    placeholder="081234567890"
                                    class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button
                                type="submit"
                                class="cursor-pointer rounded-full bg-crimson px-5 py-2 text-xs font-semibold text-paper shadow-xs transition hover:bg-crimson-soft"
                            >
                                + Simpan ke Daftar Tamu
                            </button>
                        </div>
                    </form>

                    {{-- Search Bar & Saved Guest List --}}
                    @if ($guests->isNotEmpty())
                        <div class="mt-4">
                            <input
                                id="guest-search-input"
                                type="search"
                                placeholder="Cari nama tamu atau grup..."
                                class="w-full rounded-xl border border-crimson/20 bg-white px-3.5 py-2 text-sm focus:border-crimson focus:outline-none"
                            >
                        </div>
                    @endif

                    <div id="saved-guests-list" class="mt-3 space-y-2.5">
                        @forelse ($guests as $guest)
                            @php($guestUrl = $guest->invitationUrl())
                            @php($waMessage = $guest->whatsAppMessage($invitation['couple']['short_title']))
                            @php($waShareUrl = $guest->whatsAppShareUrl($invitation['couple']['short_title']))
                            <div
                                data-guest-card
                                data-search-text="{{ strtolower($guest->name.' '.($guest->group_label ?? '')) }}"
                                class="flex flex-col justify-between gap-3 rounded-2xl border border-crimson/12 bg-white/85 p-3.5 shadow-2xs"
                            >
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="text-sm font-bold text-crimson">{{ $guest->name }}</span>
                                            @if ($guest->group_label)
                                                <span class="rounded-full bg-gold/18 px-2 py-0.5 text-[10px] font-semibold text-gold-ink">{{ $guest->group_label }}</span>
                                            @endif
                                            <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $guest->is_sent ? 'bg-sage/20 text-[#4D6438]' : 'bg-crimson/10 text-crimson' }}">
                                                {{ $guest->is_sent ? 'Terkirim ✓' : 'Belum Dikirim' }}
                                            </span>
                                        </div>
                                        <p class="mt-1 truncate text-xs text-rose-ink">{{ $guestUrl }}</p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5 border-t border-crimson/8 pt-2.5">
                                    <button
                                        type="button"
                                        data-copy-value="{{ $guestUrl }}"
                                        data-copy-default="🔗 Salin Link"
                                        class="cursor-pointer rounded-full bg-crimson px-3.5 py-1.5 text-xs font-semibold text-paper shadow-2xs transition hover:bg-crimson-soft"
                                    >
                                        🔗 Salin Link
                                    </button>

                                    <button
                                        type="button"
                                        data-copy-value="{{ $waMessage }}"
                                        data-copy-default="📋 Salin Teks WA"
                                        class="cursor-pointer rounded-full border border-crimson/25 bg-white px-3 py-1.5 text-xs font-semibold text-crimson transition hover:bg-crimson/5"
                                    >
                                        📋 Salin Teks WA
                                    </button>

                                    <a
                                        href="{{ $waShareUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="rounded-full bg-[#25D366] px-3 py-1.5 text-xs font-semibold text-white transition hover:opacity-90"
                                    >
                                        WhatsApp ↗
                                    </a>

                                    <form action="{{ route('admin.invitation.guests.toggle-sent', $guest) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="cursor-pointer rounded-full border border-sage/40 bg-[#F3F7EE] px-3 py-1.5 text-xs font-semibold text-[#4D6438] transition hover:bg-sage/25"
                                        >
                                            {{ $guest->is_sent ? 'Batal Terkirim' : 'Tandai Terkirim' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.invitation.guests.destroy', $guest) }}" method="POST" class="ml-auto inline" onsubmit="return confirm('Hapus {{ addslashes($guest->name) }} dari daftar tamu?')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="cursor-pointer rounded-full border border-crimson/20 px-2.5 py-1.5 text-xs font-semibold text-crimson transition hover:bg-crimson hover:text-paper"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="rounded-2xl border border-dashed border-crimson/20 bg-white/55 p-5 text-center text-xs text-rose-ink">
                                Belum ada nama tamu yang tersimpan. Tambahkan nama tamu di form atas untuk membuat &amp; menyalin link undangannya.
                            </p>
                        @endforelse
                    </div>
                </section>

                {{-- =========================================================== --}}
                {{-- SECTION 6: MANAJEMEN RSVP & BUKU TAMU                       --}}
                {{-- =========================================================== --}}
                <section id="rsvp" class="scroll-mt-28 rounded-3xl border border-crimson/12 bg-[#FAF5E6] p-5 shadow-xs sm:p-6">
                    <div class="border-b border-crimson/10 pb-3">
                        <p class="text-[11px] font-semibold tracking-widest text-gold-ink uppercase">Moderasi Tamu</p>
                        <h2 class="text-lg font-bold text-crimson">Ringkasan RSVP &amp; Buku Ucapan</h2>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <div class="rounded-2xl border border-crimson/12 bg-white/80 p-3 text-center">
                            <p class="text-[11px] font-semibold text-rose-ink">Total Ucapan</p>
                            <p class="mt-1 text-2xl font-bold text-crimson">{{ $stats['total_wishes'] }}</p>
                        </div>
                        <div class="rounded-2xl border border-sage/30 bg-[#F3F7EE] p-3 text-center">
                            <p class="text-[11px] font-semibold text-[#4D6438]">Konfirmasi Hadir</p>
                            <p class="mt-1 text-2xl font-bold text-[#4D6438]">{{ $stats['attending_count'] }}</p>
                        </div>
                        <div class="rounded-2xl border border-gold/30 bg-[#FCF7EA] p-3 text-center">
                            <p class="text-[11px] font-semibold text-[#8B6820]">Estimasi Tamu</p>
                            <p class="mt-1 text-2xl font-bold text-[#8B6820]">{{ $stats['attending_guests'] }} org</p>
                        </div>
                        <div class="rounded-2xl border border-crimson/12 bg-white/80 p-3 text-center">
                            <p class="text-[11px] font-semibold text-rose-ink">Ragu / Tidak</p>
                            <p class="mt-1 text-2xl font-bold text-rose-ink">{{ $stats['maybe_count'] + $stats['declined_count'] }}</p>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2.5">
                        @forelse ($wishes as $wish)
                            <div class="flex flex-col justify-between gap-3 rounded-2xl border border-crimson/12 bg-white/80 p-3.5 sm:flex-row sm:items-start">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-bold text-crimson">{{ $wish->guest_name }}</span>
                                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $wish->attendanceBadgeClass() }}">
                                            {{ $wish->attendanceLabel() }} · {{ $wish->guest_count }} org
                                        </span>
                                        <span class="text-[11px] text-gold-ink">{{ $wish->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <p class="mt-1.5 text-sm leading-relaxed text-[#5D3942]">{{ $wish->message }}</p>
                                </div>

                                <form action="{{ route('admin.invitation.wishes.destroy', $wish) }}" method="POST" onsubmit="return confirm('Hapus ucapan dari {{ addslashes($wish->guest_name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="shrink-0 cursor-pointer rounded-xl border border-crimson/20 px-3 py-1.5 text-xs font-semibold text-crimson transition hover:bg-crimson hover:text-paper">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="rounded-2xl border border-dashed border-crimson/20 bg-white/50 p-6 text-center text-sm text-rose-ink">
                                Belum ada ucapan atau RSVP yang masuk.
                            </p>
                        @endforelse
                    </div>
                </section>
            </div>

            {{-- RIGHT COLUMN: STICKY LIVE PHONE PREVIEW (Desktop XL) --}}
            <aside class="sticky top-28 hidden xl:block">
                <div class="rounded-[34px] border border-crimson/15 bg-[#FAF5E6] p-3 shadow-xl">
                    <div class="mb-2 flex items-center justify-between px-2">
                        <span class="text-xs font-bold text-crimson">Live Preview Undangan</span>
                        <button
                            id="btn-reload-preview"
                            type="button"
                            class="cursor-pointer rounded-full border border-crimson/20 bg-white px-2.5 py-0.5 text-[11px] font-semibold text-crimson hover:bg-crimson/5"
                        >
                            ↻ Muat Ulang
                        </button>
                    </div>
                    <div class="overflow-hidden rounded-[26px] border border-crimson/15 bg-paper shadow-inner">
                        <iframe
                            id="live-invitation-iframe"
                            src="{{ route('invitation.show') }}"
                            title="Live Preview Undangan Storybook"
                            class="h-[680px] w-full border-0"
                        ></iframe>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    {{-- Hidden Form for Resetting Individual Media Slots --}}
    <form id="reset-media-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Instant client-side image preview + automatic landscape/portrait detection
            document.querySelectorAll('[data-preview-target]').forEach((input) => {
                input.addEventListener('change', (event) => {
                    const file = event.target.files?.[0];
                    const imgEl = document.getElementById(input.dataset.previewTarget);
                    const badgeEl = input.dataset.orientationBadge
                        ? document.getElementById(input.dataset.orientationBadge)
                        : null;
                    if (file && imgEl) {
                        const objectUrl = URL.createObjectURL(file);
                        imgEl.onload = () => {
                            if (badgeEl && imgEl.naturalWidth && imgEl.naturalHeight) {
                                const w = imgEl.naturalWidth;
                                const h = imgEl.naturalHeight;
                                badgeEl.textContent = w > h * 1.08 ? 'Landscape' : (h > w * 1.08 ? 'Portrait' : 'Square');
                            }
                        };
                        imgEl.src = objectUrl;
                    }
                });
            });

            // Live client-side preview for uploaded music file
            const musicInput = document.getElementById('music_file');
            const musicPlayer = document.getElementById('preview-music-player');
            const musicPreviewLabel = document.getElementById('music-preview-label');
            const musicTitleInput = document.getElementById('music_title');

            musicInput?.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file || !musicPlayer) return;
                musicPlayer.src = URL.createObjectURL(file);
                musicPlayer.classList.remove('hidden');
                const cleanName = file.name.replace(/\.[^/.]+$/, '').replace(/[-_]+/g, ' ').trim();
                if (musicPreviewLabel) {
                    musicPreviewLabel.textContent = `♪ Preview lagu baru: ${cleanName} (klik Simpan untuk menerapkan)`;
                }
                if (musicTitleInput && musicTitleInput.value.trim() === '') {
                    musicTitleInput.value = cleanName;
                }
            });

            // Reset individual uploaded media back to default illustration/audio
            const resetForm = document.getElementById('reset-media-form');
            document.querySelectorAll('[data-reset-media]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (!resetForm) return;
                    const message = btn.dataset.resetConfirm || 'Kembalikan gambar ini ke ilustrasi bawaan?';
                    if (confirm(message)) {
                        resetForm.action = btn.dataset.resetMedia;
                        resetForm.submit();
                    }
                });
            });

            // Dynamic Gallery Photo Repeater (Add, Remove, Reorder, Live Orientation Detection)
            const galleryContainer = document.getElementById('gallery-rows-container');
            const addGalleryBtn = document.getElementById('btn-add-gallery-row');
            const frameOptionsList = @json($frameOptions);
            const frameKeys = Object.keys(frameOptionsList);

            const reindexGalleryRows = () => {
                if (!galleryContainer) return;
                const rows = Array.from(galleryContainer.querySelectorAll('.gallery-item-row'));
                rows.forEach((row, idx) => {
                    const badge = row.querySelector('.gallery-badge');
                    if (badge) badge.textContent = `Foto #${idx + 1}`;
                    row.querySelectorAll('input[name], select[name]').forEach((field) => {
                        field.name = field.name.replace(/gallery_items\[\d+\]/, `gallery_items[${idx}]`);
                    });
                });
            };

            const bindGalleryRowHandlers = (row) => {
                const fileInput = row.querySelector('[data-gallery-file-input]');
                const previewImg = row.querySelector('[data-gallery-preview]');
                const orientationBadge = row.querySelector('[data-gallery-orientation-badge]');

                fileInput?.addEventListener('change', (event) => {
                    const file = event.target.files?.[0];
                    if (file && previewImg) {
                        const objectUrl = URL.createObjectURL(file);
                        previewImg.classList.remove('hidden');
                        previewImg.onload = () => {
                            if (orientationBadge && previewImg.naturalWidth && previewImg.naturalHeight) {
                                const w = previewImg.naturalWidth;
                                const h = previewImg.naturalHeight;
                                orientationBadge.textContent = w > h * 1.08 ? 'Landscape' : (h > w * 1.08 ? 'Portrait' : 'Square');
                            }
                        };
                        previewImg.src = objectUrl;
                    }
                });

                row.querySelector('[data-remove-gallery-row]')?.addEventListener('click', () => {
                    row.remove();
                    reindexGalleryRows();
                });

                row.querySelector('[data-move-gallery="up"]')?.addEventListener('click', () => {
                    const prev = row.previousElementSibling;
                    if (prev && prev.classList.contains('gallery-item-row')) {
                        galleryContainer?.insertBefore(row, prev);
                        reindexGalleryRows();
                    }
                });

                row.querySelector('[data-move-gallery="down"]')?.addEventListener('click', () => {
                    const next = row.nextElementSibling;
                    if (next && next.classList.contains('gallery-item-row')) {
                        galleryContainer?.insertBefore(next, row);
                        reindexGalleryRows();
                    }
                });
            };

            galleryContainer?.querySelectorAll('.gallery-item-row').forEach(bindGalleryRowHandlers);

            addGalleryBtn?.addEventListener('click', () => {
                if (!galleryContainer) return;
                const count = galleryContainer.querySelectorAll('.gallery-item-row').length;
                if (count >= 12) {
                    alert('Maksimal 12 foto galeri.');
                    return;
                }
                galleryContainer.querySelector('.gallery-empty-hint')?.remove();
                const defaultFrame = frameKeys[count % frameKeys.length] || 'olive-wide';
                const frameSelectHtml = frameKeys
                    .map((k) => `<option value="${k}" ${k === defaultFrame ? 'selected' : ''}>${frameOptionsList[k]}</option>`)
                    .join('');
                const uniqueId = `photo-${Date.now()}-${count}`;

                const row = document.createElement('div');
                row.className = 'gallery-item-row rounded-2xl border border-crimson/12 bg-white/85 p-3.5 shadow-2xs';
                row.innerHTML = `
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5">
                            <span class="gallery-badge rounded-full bg-crimson/10 px-2.5 py-0.5 text-[11px] font-bold text-crimson">Foto #${count + 1}</span>
                            <span data-gallery-orientation-badge class="rounded-full bg-gold/18 px-2 py-0.5 text-[10px] font-semibold text-gold-ink">Auto</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <button type="button" data-move-gallery="up" title="Geser maju" class="cursor-pointer rounded-lg border border-crimson/20 px-1.5 py-0.5 text-[11px] font-bold text-crimson hover:bg-crimson/10">↑</button>
                            <button type="button" data-move-gallery="down" title="Geser mundur" class="cursor-pointer rounded-lg border border-crimson/20 px-1.5 py-0.5 text-[11px] font-bold text-crimson hover:bg-crimson/10">↓</button>
                            <button type="button" data-remove-gallery-row class="cursor-pointer rounded-lg border border-crimson/20 px-2 py-0.5 text-[11px] font-semibold text-crimson hover:bg-crimson hover:text-paper">Hapus</button>
                        </div>
                    </div>
                    <input type="hidden" name="gallery_items[${count}][id]" value="${uniqueId}">
                    <input type="hidden" name="gallery_items[${count}][existing_image]" value="">
                    <input type="hidden" name="gallery_items[${count}][default_asset]" value="">
                    <div class="mt-2.5 flex items-start gap-3">
                        <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-dashed border-crimson/25 bg-[#FAF5E6] p-1">
                            <img data-gallery-preview src="" alt="Preview foto baru" class="hidden max-h-full max-w-full rounded-md object-contain">
                        </div>
                        <div class="min-w-0 flex-1 space-y-1.5">
                            <input type="file" name="gallery_items[${count}][image_file]" accept="image/*" data-gallery-file-input class="block w-full text-xs text-rose-ink file:mr-2 file:cursor-pointer file:rounded-full file:border-0 file:bg-crimson/10 file:px-2.5 file:py-1 file:text-[11px] file:font-semibold file:text-crimson">
                            <input type="text" name="gallery_items[${count}][caption]" placeholder="Keterangan foto (opsional)..." class="w-full rounded-xl border border-crimson/20 bg-white px-2.5 py-1.5 text-xs focus:border-crimson focus:outline-none">
                            <div class="grid grid-cols-2 gap-1.5">
                                <select name="gallery_items[${count}][orientation]" aria-label="Orientasi foto" class="w-full rounded-xl border border-crimson/20 bg-white px-2 py-1 text-[11px] text-[#5C343E] focus:border-crimson focus:outline-none">
                                    <option value="auto" selected>Otomatis</option>
                                    <option value="landscape">Landscape</option>
                                    <option value="portrait">Portrait</option>
                                    <option value="square">Kotak 1:1</option>
                                </select>
                                <select name="gallery_items[${count}][frame]" aria-label="Gaya bingkai" class="w-full rounded-xl border border-crimson/20 bg-white px-2 py-1 text-[11px] text-[#5C343E] focus:border-crimson focus:outline-none">
                                    ${frameSelectHtml}
                                </select>
                            </div>
                        </div>
                    </div>
                `;
                galleryContainer.appendChild(row);
                bindGalleryRowHandlers(row);
                reindexGalleryRows();
            });

            // Dynamic Gift Bank Account Repeater
            const giftContainer = document.getElementById('gift-rows-container');
            const addGiftBtn = document.getElementById('btn-add-gift-row');
            let giftCounter = giftContainer ? giftContainer.querySelectorAll('.gift-row').length : 0;

            const bindRemoveHandlers = () => {
                giftContainer?.querySelectorAll('[data-remove-gift-row]').forEach((btn) => {
                    btn.onclick = () => {
                        const rows = giftContainer.querySelectorAll('.gift-row');
                        if (rows.length > 1) {
                            btn.closest('.gift-row')?.remove();
                        } else {
                            btn.closest('.gift-row')?.querySelectorAll('input').forEach((inp) => { inp.value = ''; });
                        }
                    };
                });
            };
            bindRemoveHandlers();

            addGiftBtn?.addEventListener('click', () => {
                if (!giftContainer) return;
                const idx = giftCounter++;
                const row = document.createElement('div');
                row.className = 'gift-row grid grid-cols-1 gap-2.5 rounded-2xl border border-crimson/12 bg-white/80 p-3.5 sm:grid-cols-[120px_1fr_1fr_auto] sm:items-end';
                row.innerHTML = `
                    <div>
                        <label class="block text-[11px] font-semibold text-rose-ink">Bank / E-Wallet</label>
                        <input type="text" name="gifts[${idx}][bank]" placeholder="BCA / Mandiri" class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-sm focus:border-crimson focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-rose-ink">Nomor Rekening / HP</label>
                        <input type="text" name="gifts[${idx}][number]" placeholder="Nomor rekening..." class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-sm focus:border-crimson focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-rose-ink">Atas Nama</label>
                        <input type="text" name="gifts[${idx}][holder]" placeholder="Nama pemilik..." class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-sm focus:border-crimson focus:outline-none">
                    </div>
                    <button type="button" data-remove-gift-row class="cursor-pointer rounded-xl border border-crimson/20 px-3 py-1.5 text-xs font-semibold text-crimson hover:bg-crimson/10">Hapus</button>
                `;
                giftContainer.appendChild(row);
                bindRemoveHandlers();
            });

            // Saved Guest List: 1-Click Copy Link / WA Text + Live Filter
            const copyFallback = (value) => {
                const temp = document.createElement('textarea');
                temp.value = value;
                temp.style.position = 'fixed';
                temp.style.opacity = '0';
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                temp.remove();
            };

            document.querySelectorAll('[data-copy-value]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const value = btn.dataset.copyValue || '';
                    const defaultLabel = btn.dataset.copyDefault || btn.textContent;
                    try {
                        if (navigator.clipboard && window.isSecureContext) {
                            await navigator.clipboard.writeText(value);
                        } else {
                            copyFallback(value);
                        }
                        btn.textContent = '✓ Tersalin!';
                        setTimeout(() => { btn.textContent = defaultLabel; }, 1600);
                    } catch {
                        copyFallback(value);
                        btn.textContent = '✓ Tersalin!';
                        setTimeout(() => { btn.textContent = defaultLabel; }, 1600);
                    }
                });
            });

            const guestSearchInput = document.getElementById('guest-search-input');
            guestSearchInput?.addEventListener('input', () => {
                const query = guestSearchInput.value.trim().toLowerCase();
                document.querySelectorAll('[data-guest-card]').forEach((card) => {
                    const hay = card.dataset.searchText || '';
                    card.classList.toggle('hidden', query !== '' && !hay.includes(query));
                });
            });

            // Reload Live Preview iframe
            document.getElementById('btn-reload-preview')?.addEventListener('click', () => {
                const iframe = document.getElementById('live-invitation-iframe');
                if (iframe) {
                    iframe.src = iframe.src;
                }
            });
        });
    </script>
</body>
</html>

