<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Undangan — {{ $invitation['couple']['short_title'] }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Great+Vibes&family=Homemade+Apple&family=Instrument+Sans:wght@400;500;600;700&family=Patrick+Hand&display=swap" rel="stylesheet">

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
            <a href="#tamu" class="shrink-0 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-crimson ring-1 ring-crimson/15 transition hover:bg-crimson hover:text-paper">7. Daftar Tamu (<span id="nav-guest-count">{{ $guestStats['total'] }}</span>)</a>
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

                            {{-- WhatsApp / Social Link Share Thumbnail (Open Graph) --}}
                            <div class="sm:col-span-2 rounded-2xl border border-sage/35 bg-[#F4F8EF] p-3.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <label class="text-xs font-bold text-[#3F572B]">Thumbnail Preview Share WhatsApp (Open Graph)</label>
                                        <p class="text-[11px] text-[#5B7346]">Gambar &amp; deskripsi yang muncul otomatis saat link undangan dibagikan di WhatsApp. Otomatis dikompres ke JPEG ringan agar selalu tampil di WA.</p>
                                    </div>
                                    @if ($setting->share_image_path)
                                        <button
                                            type="button"
                                            data-reset-media="{{ route('admin.invitation.media.reset', 'share_image') }}"
                                            data-reset-confirm="Hapus gambar share khusus dan gunakan foto galeri pertama sebagai thumbnail WA?"
                                            class="cursor-pointer text-[11px] font-semibold text-crimson underline"
                                        >
                                            Reset ke Foto Galeri
                                        </button>
                                    @endif
                                </div>

                                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-[170px_1fr] sm:items-center">
                                    {{-- Mini WhatsApp Link Preview Card Mockup --}}
                                    <div class="overflow-hidden rounded-xl border border-sage/30 bg-white shadow-2xs">
                                        <img
                                            id="preview-share-image"
                                            src="{{ $invitation['share']['image_url'] }}"
                                            alt="Preview Thumbnail Share WhatsApp"
                                            class="aspect-[1.91/1] w-full object-cover"
                                        >
                                        <div class="px-2.5 py-1.5">
                                            <p class="truncate text-[11px] font-bold text-[#1F2C24]">The Wedding of {{ $invitation['couple']['short_title'] }}</p>
                                            <p class="line-clamp-2 text-[10px] leading-snug text-[#5B6B60]">{{ $invitation['share']['description'] }}</p>
                                        </div>
                                    </div>

                                    <div class="space-y-2.5">
                                        <div>
                                            <label for="share_image_file" class="block text-[11px] font-semibold text-[#3F572B]">Unggah Foto Share Khusus (Opsional — disarankan Landscape 1200×630)</label>
                                            <input
                                                id="share_image_file"
                                                type="file"
                                                name="share_image_file"
                                                accept="image/*"
                                                data-preview-target="preview-share-image"
                                                class="mt-1 block w-full text-xs text-rose-ink file:mr-2 file:cursor-pointer file:rounded-full file:border-0 file:bg-sage/20 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-[#3F572B] hover:file:bg-sage/30"
                                            >
                                        </div>
                                        <div>
                                            <label for="share_description" class="block text-[11px] font-semibold text-[#3F572B]">Deskripsi Singkat Preview WA (Opsional)</label>
                                            <input
                                                id="share_description"
                                                name="share_description"
                                                type="text"
                                                maxlength="260"
                                                value="{{ old('share_description', $setting->share_description) }}"
                                                placeholder="Otomatis menampilkan tanggal & lokasi jika dikosongkan..."
                                                class="mt-1 w-full rounded-xl border border-sage/35 bg-white px-3 py-1.5 text-xs focus:border-sage focus:outline-none"
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- =========================================================== --}}
                    {{-- SECTION 2: LOVE STORY (TEKS NARASI BEBAS + SISIPKAN FOTO)   --}}
                    {{-- =========================================================== --}}
                    <section id="lovestory" class="scroll-mt-28 rounded-3xl border border-crimson/12 bg-[#FAF5E6] p-5 shadow-xs sm:p-6">
                        <div class="border-b border-crimson/10 pb-3">
                            <p class="text-[11px] font-semibold tracking-widest text-gold-ink uppercase">Scene 5 · Cerita Cinta</p>
                            <h2 class="text-lg font-bold text-crimson">Love Story &amp; Sisipkan Foto</h2>
                            <p class="mt-0.5 text-xs text-rose-ink">Tulis kisah cinta dalam paragraf bebas, lalu unggah foto dan klik <strong>+ Sisipkan ke Teks</strong> untuk meletakkan foto di posisi mana saja dalam cerita.</p>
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
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <label for="love_story_text" class="block text-xs font-semibold text-[#5C343E]">Isi Teks Love Story</label>
                                    <button
                                        id="btn-story-bold"
                                        type="button"
                                        title="Tebalkan teks terpilih (Ctrl+B)"
                                        class="inline-flex cursor-pointer items-center gap-1 rounded-full border border-crimson/25 bg-white px-3 py-1 text-[11px] font-bold text-crimson shadow-2xs transition hover:bg-crimson hover:text-paper"
                                    >
                                        <span class="font-extrabold">B</span>
                                        <span class="font-semibold">Tebal (Bold)</span>
                                    </button>
                                </div>
                                <textarea
                                    id="love_story_text"
                                    name="love_story_text"
                                    rows="8"
                                    placeholder="Tulis kisah perjalanan cinta kalian di sini... Gunakan **kalimat tebal** untuk bold, dan [foto:1] [foto:2] agar foto tampil sebaris/berdampingan."
                                    class="mt-1.5 w-full rounded-2xl border border-crimson/20 bg-white px-3.5 py-3 text-sm leading-relaxed focus:border-crimson focus:outline-none"
                                >{{ old('love_story_text', $invitation['love_story']['text']) }}</textarea>
                                <p class="mt-1 text-[11px] leading-relaxed text-rose-ink/80">
                                    Blok kalimat lalu klik <strong>B Tebal (Bold)</strong> (<code>Ctrl+B</code>), atau tulis <code>**kalimat**</code> / <code>*kalimat*</code> / <code>&lt;strong&gt;kalimat&lt;/strong&gt;</code>.
                                    Untuk foto <strong>sebaris/berdampingan</strong>, letakkan tag berurutan seperti <code>[foto:1] [foto:2]</code> atau klik <strong>+ Sebaris</strong> pada foto di bawah.
                                </p>
                            </div>

                            {{-- Inline AJAX Love Story Photo Manager --}}
                            <div class="rounded-2xl border border-crimson/12 bg-white/80 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <p class="text-xs font-bold text-crimson">Foto untuk Disisipkan di Love Story (Upload Langsung Tanpa Reload)</p>
                                        <p class="text-[11px] text-rose-ink">Mendukung foto <strong>landscape</strong> maupun <strong>portrait</strong> (JPG, PNG, WEBP — maks 5 MB, hingga 10 foto).</p>
                                    </div>
                                    <span id="story-photo-count" class="rounded-full bg-crimson/10 px-2.5 py-0.5 text-[11px] font-semibold text-crimson">
                                        {{ count($invitation['love_story']['photos']) }} Foto
                                    </span>
                                </div>

                                <div id="story-photo-feedback" class="mt-2.5 hidden rounded-xl px-3.5 py-2 text-xs font-semibold"></div>

                                {{-- Upload Controls (uses fetch AJAX, NOT nested <form>) --}}
                                <div class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                                    <div>
                                        <label for="story_photo_file" class="block text-[11px] font-semibold text-[#5C343E]">Pilih File Foto</label>
                                        <input
                                            id="story_photo_file"
                                            type="file"
                                            accept="image/*"
                                            class="mt-1 block w-full rounded-xl border border-crimson/20 bg-white px-2.5 py-1.5 text-xs text-rose-ink file:mr-2 file:cursor-pointer file:rounded-full file:border-0 file:bg-crimson/10 file:px-3 file:py-1 file:text-[11px] file:font-semibold file:text-crimson"
                                        >
                                    </div>
                                    <div>
                                        <label for="story_photo_caption" class="block text-[11px] font-semibold text-[#5C343E]">Keterangan Foto (Opsional)</label>
                                        <input
                                            id="story_photo_caption"
                                            type="text"
                                            maxlength="120"
                                            placeholder="Contoh: Pertemuan pertama di 2021"
                                            class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-xs focus:border-crimson focus:outline-none"
                                        >
                                    </div>
                                    <button
                                        id="btn-upload-story-photo"
                                        type="button"
                                        data-upload-url="{{ route('admin.invitation.love-story.photos.store') }}"
                                        class="cursor-pointer rounded-full bg-crimson px-4 py-2 text-xs font-semibold text-paper shadow-xs transition hover:bg-crimson-soft"
                                    >
                                        ⬆ Unggah Foto
                                    </button>
                                </div>

                                {{-- Uploaded Story Photos Grid --}}
                                <div id="story-photos-grid" class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2"></div>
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
                {{-- SECTION 7: DAFTAR NAMA TAMU (AJAX, IMPORT CSV & WA TEMPLATE)--}}
                {{-- =========================================================== --}}
                <section id="tamu" class="scroll-mt-28 rounded-3xl border border-crimson/12 bg-[#FAF5E6] p-5 shadow-xs sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-crimson/10 pb-3">
                        <div>
                            <p class="text-[11px] font-semibold tracking-widest text-gold-ink uppercase">Manajemen Tamu · AJAX Tanpa Reload</p>
                            <h2 class="text-lg font-bold text-crimson">Daftar Nama Tamu, Import CSV &amp; Template WA</h2>
                            <p class="mt-0.5 text-xs text-rose-ink">Semua aksi tambah, import, tandai terkirim, hapus, dan simpan template WA berjalan langsung tanpa reload halaman.</p>
                        </div>
                        <div class="flex items-center gap-1.5 text-[11px] font-semibold">
                            <span class="rounded-full bg-crimson/10 px-2.5 py-1 text-crimson">Total: <span id="guest-stat-total">{{ $guestStats['total'] }}</span></span>
                            <span class="rounded-full bg-sage/20 px-2.5 py-1 text-[#4D6438]">Terkirim: <span id="guest-stat-sent">{{ $guestStats['sent'] }}</span></span>
                            <span class="rounded-full bg-gold/20 px-2.5 py-1 text-[#8B6820]">Belum: <span id="guest-stat-pending">{{ $guestStats['pending'] }}</span></span>
                        </div>
                    </div>

                    {{-- Inline AJAX Feedback Banner --}}
                    <div id="guest-ajax-feedback" class="mt-3 hidden rounded-2xl px-4 py-2.5 text-xs font-semibold"></div>

                    {{-- Top Grid: Manual Add + CSV Import --}}
                    <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
                        {{-- Form A: Tambah Tamu Manual (AJAX) --}}
                        <form id="guest-add-form" action="{{ route('admin.invitation.guests.store') }}" method="POST" class="flex flex-col justify-between space-y-3 rounded-2xl border border-crimson/12 bg-white/80 p-4">
                            @csrf
                            <div class="space-y-2.5">
                                <p class="text-xs font-bold text-crimson">A. Tambah Manual (1 Nama per Baris)</p>
                                <textarea
                                    id="guest_names"
                                    name="guest_names"
                                    rows="3"
                                    required
                                    placeholder="Budi Santoso&#10;Rania &amp; Partner&#10;Keluarga Besar Bapak Ahmad"
                                    class="w-full rounded-xl border border-crimson/20 bg-white px-3 py-2 text-sm focus:border-crimson focus:outline-none"
                                ></textarea>

                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                    <input
                                        id="guest_group_label"
                                        name="group_label"
                                        type="text"
                                        placeholder="Grup (Opsional: Keluarga/Kantor)"
                                        class="w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-xs focus:border-crimson focus:outline-none"
                                    >
                                    <input
                                        id="guest_phone"
                                        name="phone"
                                        type="text"
                                        placeholder="No. WA (Opsional, utk 1 tamu)"
                                        class="w-full rounded-xl border border-crimson/20 bg-white px-3 py-1.5 text-xs focus:border-crimson focus:outline-none"
                                    >
                                </div>
                            </div>

                            <div class="flex justify-end pt-1">
                                <button
                                    type="submit"
                                    class="cursor-pointer rounded-full bg-crimson px-4 py-2 text-xs font-semibold text-paper shadow-xs transition hover:bg-crimson-soft"
                                >
                                    + Simpan ke Daftar Tamu
                                </button>
                            </div>
                        </form>

                        {{-- Form B: Import Tamu dari CSV/Excel + Download Template (AJAX) --}}
                        <form id="guest-import-form" action="{{ route('admin.invitation.guests.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col justify-between space-y-3 rounded-2xl border border-crimson/12 bg-white/80 p-4">
                            @csrf
                            <div class="space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-xs font-bold text-crimson">B. Import Tamu (CSV / Excel)</p>
                                    <a
                                        href="{{ route('admin.invitation.guests.template') }}"
                                        class="inline-flex items-center gap-1 rounded-full border border-sage/45 bg-[#F3F7EE] px-3 py-1 text-[11px] font-semibold text-[#4D6438] transition hover:bg-sage/25"
                                    >
                                        <span>⬇ Unduh Template CSV</span>
                                    </a>
                                </div>
                                <p class="text-[11px] leading-relaxed text-rose-ink">
                                    Gunakan template CSV (kolom: <code>nama</code>, <code>grup</code>, <code>no_wa</code>). Bisa dibuka &amp; diedit di Excel atau Google Sheets lalu simpan sebagai CSV (koma <code>,</code> atau titik koma <code>;</code> keduanya didukung).
                                </p>
                                <input
                                    id="guest_import_file"
                                    name="import_file"
                                    type="file"
                                    accept=".csv,.txt,text/csv,text/plain"
                                    required
                                    class="block w-full rounded-xl border border-crimson/20 bg-white px-2.5 py-2 text-xs text-rose-ink file:mr-2.5 file:cursor-pointer file:rounded-full file:border-0 file:bg-crimson/10 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-crimson hover:file:bg-crimson/20"
                                >
                            </div>

                            <div class="flex justify-end pt-1">
                                <button
                                    type="submit"
                                    class="cursor-pointer rounded-full border border-crimson bg-white px-4 py-2 text-xs font-semibold text-crimson shadow-xs transition hover:bg-crimson hover:text-paper"
                                >
                                    ⬆ Import Daftar Tamu
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Form C: Template Pesan WhatsApp Dinamis (AJAX) --}}
                    <form id="wa-template-form" action="{{ route('admin.invitation.guests.whatsapp-template') }}" method="POST" class="mt-4 space-y-2.5 rounded-2xl border border-crimson/12 bg-white/80 p-4">
                        @csrf
                        @method('PUT')
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-xs font-bold text-crimson">C. Template Tulisan Pesan WhatsApp (Dinamis)</p>
                                <p class="text-[11px] text-rose-ink">Kosongkan kotak ini jika ingin otomatis memakai template bawaan.</p>
                            </div>
                            <span
                                id="wa-template-status-badge"
                                class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ ! empty($setting->whatsapp_template) ? 'bg-sage/20 text-[#4D6438]' : 'bg-gold/20 text-[#8B6820]' }}"
                            >
                                {{ ! empty($setting->whatsapp_template) ? 'Template Kustom Aktif' : 'Menggunakan Template Bawaan' }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                            <span class="text-rose-ink">Variabel otomatis (klik untuk sisipkan):</span>
                            @foreach (['{nama}', '{pasangan}', '{link}', '{tanggal}', '{tempat}'] as $token)
                                <button
                                    type="button"
                                    data-insert-token="{{ $token }}"
                                    class="cursor-pointer rounded-full border border-crimson/20 bg-[#FAF5E6] px-2 py-0.5 font-mono text-[11px] font-semibold text-crimson hover:bg-crimson hover:text-paper"
                                >
                                    {{ $token }}
                                </button>
                            @endforeach
                        </div>

                        <textarea
                            id="whatsapp_template_input"
                            name="whatsapp_template"
                            rows="5"
                            placeholder="{{ $defaultWhatsAppTemplate }}"
                            class="w-full rounded-xl border border-crimson/20 bg-white px-3.5 py-2.5 text-xs leading-relaxed focus:border-crimson focus:outline-none"
                        >{{ $setting->whatsapp_template ?? '' }}</textarea>

                        <div class="flex flex-wrap items-center justify-end gap-2">
                            <button
                                id="btn-reset-wa-template"
                                type="button"
                                class="cursor-pointer rounded-full border border-crimson/25 px-3.5 py-1.5 text-xs font-semibold text-rose-ink transition hover:border-crimson hover:text-crimson"
                            >
                                Pakai Template Bawaan
                            </button>
                            <button
                                type="submit"
                                class="cursor-pointer rounded-full bg-crimson px-4 py-1.5 text-xs font-semibold text-paper shadow-xs transition hover:bg-crimson-soft"
                            >
                                Simpan Template WA ✓
                            </button>
                        </div>
                    </form>

                    {{-- Search Bar & Live AJAX-Rendered Saved Guest List --}}
                    <div class="mt-4">
                        <input
                            id="guest-search-input"
                            type="search"
                            placeholder="Cari nama tamu atau grup..."
                            class="w-full rounded-xl border border-crimson/20 bg-white px-3.5 py-2 text-sm focus:border-crimson focus:outline-none"
                        >
                    </div>

                    <div id="saved-guests-list" class="mt-3 space-y-2.5"></div>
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

            // =================================================================
            // INLINE LOVE STORY PHOTO UPLOADER & CURSOR TAG INSERTER (AJAX)
            // =================================================================
            const storyTextarea = document.getElementById('love_story_text');
            const storyBoldBtn = document.getElementById('btn-story-bold');
            const storyPhotoFile = document.getElementById('story_photo_file');
            const storyPhotoCaption = document.getElementById('story_photo_caption');
            const storyPhotoUploadBtn = document.getElementById('btn-upload-story-photo');
            const storyPhotosGrid = document.getElementById('story-photos-grid');
            const storyPhotoFeedback = document.getElementById('story-photo-feedback');
            const storyPhotoCount = document.getElementById('story-photo-count');
            const pageCsrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            let storyPhotos = @json($invitation['love_story']['photos']);
            const storyTopFontOptions = @json($storyTopFontOptions);
            const storyTopSizeOptions = @json($storyTopSizeOptions);

            const resolveTopTextPreviewClass = (font, size) => {
                const map = {
                    sans: {
                        xs: 'font-sans text-[0.72rem] leading-tight',
                        sm: 'font-sans text-[0.84rem] leading-tight',
                        md: 'font-sans text-[0.95rem] leading-snug',
                    },
                    serif: {
                        xs: 'font-serif italic text-[0.78rem] leading-tight',
                        sm: 'font-serif italic text-[0.9rem] leading-tight',
                        md: 'font-serif italic text-[1.04rem] leading-snug',
                    },
                    couple: {
                        xs: 'font-couple text-[1.15rem] leading-tight',
                        sm: 'font-couple text-[1.35rem] leading-tight',
                        md: 'font-couple text-[1.58rem] leading-tight',
                    },
                    script: {
                        xs: 'font-script text-[0.68rem] leading-relaxed',
                        sm: 'font-script text-[0.78rem] leading-relaxed',
                        md: 'font-script text-[0.9rem] leading-relaxed',
                    },
                    hand: {
                        xs: 'font-hand text-[0.95rem] leading-tight',
                        sm: 'font-hand text-[1.1rem] leading-tight',
                        md: 'font-hand text-[1.26rem] leading-snug',
                    },
                };
                const fontGroup = map[font] || map.hand;
                return fontGroup[size] || fontGroup.sm;
            };

            const showStoryFeedback = (message, isError = false) => {
                if (!storyPhotoFeedback) return;
                storyPhotoFeedback.textContent = (isError ? '✕ ' : '✓ ') + message;
                storyPhotoFeedback.className = isError
                    ? 'mt-2.5 rounded-xl border border-crimson/30 bg-[#FDF0F3] px-3.5 py-2 text-xs font-semibold text-crimson'
                    : 'mt-2.5 rounded-xl border border-sage/40 bg-[#EDF3E6] px-3.5 py-2 text-xs font-semibold text-[#3F572B]';
            };

            const applyBoldToLoveStory = () => {
                if (!storyTextarea) return;
                const value = storyTextarea.value;
                const start = storyTextarea.selectionStart ?? value.length;
                const end = storyTextarea.selectionEnd ?? value.length;
                const selected = value.slice(start, end);

                if (selected.length === 0) {
                    const placeholder = 'teks tebal';
                    const insertion = `**${placeholder}**`;
                    storyTextarea.value = value.slice(0, start) + insertion + value.slice(end);
                    storyTextarea.focus();
                    storyTextarea.setSelectionRange(start + 2, start + 2 + placeholder.length);
                    return;
                }

                if (selected.startsWith('**') && selected.endsWith('**') && selected.length > 4) {
                    const unwrapped = selected.slice(2, -2);
                    storyTextarea.value = value.slice(0, start) + unwrapped + value.slice(end);
                    storyTextarea.focus();
                    storyTextarea.setSelectionRange(start, start + unwrapped.length);
                    return;
                }

                if (start >= 2 && value.slice(start - 2, start) === '**' && value.slice(end, end + 2) === '**') {
                    storyTextarea.value = value.slice(0, start - 2) + selected + value.slice(end + 2);
                    storyTextarea.focus();
                    storyTextarea.setSelectionRange(start - 2, end - 2);
                    return;
                }

                const wrapped = `**${selected}**`;
                storyTextarea.value = value.slice(0, start) + wrapped + value.slice(end);
                storyTextarea.focus();
                storyTextarea.setSelectionRange(start + 2, start + 2 + selected.length);
            };

            storyBoldBtn?.addEventListener('click', applyBoldToLoveStory);
            storyTextarea?.addEventListener('keydown', (event) => {
                if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'b') {
                    event.preventDefault();
                    applyBoldToLoveStory();
                }
            });

            const insertTagIntoLoveStory = (tag) => {
                if (!storyTextarea) return;
                const start = storyTextarea.selectionStart ?? storyTextarea.value.length;
                const end = storyTextarea.selectionEnd ?? storyTextarea.value.length;
                const before = storyTextarea.value.slice(0, start);
                const after = storyTextarea.value.slice(end);
                const prefix = before.length > 0 && !before.endsWith('\n') ? '\n\n' : '';
                const suffix = after.length > 0 && !after.startsWith('\n') ? '\n\n' : '\n';
                const insertion = `${prefix}${tag}${suffix}`;
                storyTextarea.value = before + insertion + after;
                const newPos = before.length + insertion.length;
                storyTextarea.focus();
                storyTextarea.setSelectionRange(newPos, newPos);
                showStoryFeedback(`Tag ${tag} disisipkan ke teks Love Story! Jangan lupa klik "Simpan Perubahan" untuk menyimpan teks.`);
            };

            const insertTagInlineIntoLoveStory = (tag) => {
                if (!storyTextarea) return;
                const start = storyTextarea.selectionStart ?? storyTextarea.value.length;
                const end = storyTextarea.selectionEnd ?? storyTextarea.value.length;
                let before = storyTextarea.value.slice(0, start);
                const after = storyTextarea.value.slice(end);

                const trimmedBefore = before.replace(/[ \t\r\n]+$/, '');
                if (/\[foto:\d+\]$/i.test(trimmedBefore)) {
                    before = trimmedBefore;
                    const insertion = ` ${tag}`;
                    storyTextarea.value = before + insertion + after;
                    const newPos = before.length + insertion.length;
                    storyTextarea.focus();
                    storyTextarea.setSelectionRange(newPos, newPos);
                } else {
                    const needsSpace = before.length > 0 && !/\s$/.test(before);
                    const insertion = `${needsSpace ? ' ' : ''}${tag}`;
                    storyTextarea.value = before + insertion + after;
                    const newPos = before.length + insertion.length;
                    storyTextarea.focus();
                    storyTextarea.setSelectionRange(newPos, newPos);
                }
                showStoryFeedback(`Tag ${tag} disisipkan sebaris! Foto yang berurutan tampil berdampingan. Klik "Simpan Perubahan" untuk menerapkan.`);
            };

            const renderStoryPhotos = () => {
                if (!storyPhotosGrid) return;
                if (storyPhotoCount) {
                    storyPhotoCount.textContent = `${storyPhotos.length} Foto`;
                }
                storyPhotosGrid.innerHTML = '';

                if (storyPhotos.length === 0) {
                    const empty = document.createElement('p');
                    empty.className = 'sm:col-span-2 rounded-xl border border-dashed border-crimson/20 bg-[#FAF5E6]/60 p-3.5 text-center text-xs text-rose-ink';
                    empty.textContent = 'Belum ada foto Love Story. Pilih file di atas lalu klik "⬆ Unggah Foto".';
                    storyPhotosGrid.appendChild(empty);
                    return;
                }

                storyPhotos.forEach((photo) => {
                    const card = document.createElement('div');
                    card.className = 'flex flex-col gap-2.5 rounded-xl border border-crimson/12 bg-[#FAF5E6]/65 p-3';

                    const headRow = document.createElement('div');
                    headRow.className = 'flex items-start gap-3';

                    const thumbWrap = document.createElement('div');
                    thumbWrap.className = 'flex h-18 w-18 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-crimson/15 bg-white p-0.5';

                    const img = document.createElement('img');
                    img.src = photo.url;
                    img.alt = photo.caption || photo.tag;
                    img.className = 'max-h-full max-w-full rounded-sm object-contain';
                    thumbWrap.appendChild(img);

                    const body = document.createElement('div');
                    body.className = 'min-w-0 flex-1 space-y-1.5';

                    const topRow = document.createElement('div');
                    topRow.className = 'flex flex-wrap items-center gap-1.5';

                    const tagPill = document.createElement('span');
                    tagPill.className = 'rounded-full bg-crimson/10 px-2 py-0.5 font-mono text-[11px] font-bold text-crimson';
                    tagPill.textContent = photo.tag;
                    topRow.appendChild(tagPill);

                    const oriPill = document.createElement('span');
                    oriPill.className = 'rounded-full bg-gold/18 px-2 py-0.5 text-[10px] font-semibold text-gold-ink capitalize';
                    oriPill.textContent = photo.orientation || 'auto';
                    topRow.appendChild(oriPill);

                    const btnRow = document.createElement('div');
                    btnRow.className = 'flex flex-wrap items-center gap-1.5';

                    const insertBtn = document.createElement('button');
                    insertBtn.type = 'button';
                    insertBtn.className = 'cursor-pointer rounded-full bg-crimson px-2.5 py-1 text-[11px] font-semibold text-paper transition hover:bg-crimson-soft';
                    insertBtn.textContent = '+ Sisipkan';
                    insertBtn.addEventListener('click', () => insertTagIntoLoveStory(photo.tag));

                    const inlineBtn = document.createElement('button');
                    inlineBtn.type = 'button';
                    inlineBtn.title = 'Sisipkan berdampingan dengan foto sebelumnya dalam satu baris';
                    inlineBtn.className = 'cursor-pointer rounded-full border border-gold/50 bg-gold/15 px-2.5 py-1 text-[11px] font-semibold text-gold-ink transition hover:bg-gold hover:text-white';
                    inlineBtn.textContent = '+ Sebaris';
                    inlineBtn.addEventListener('click', () => insertTagInlineIntoLoveStory(photo.tag));

                    const deleteBtn = document.createElement('button');
                    deleteBtn.type = 'button';
                    deleteBtn.className = 'cursor-pointer rounded-full border border-crimson/25 bg-white px-2.5 py-1 text-[11px] font-semibold text-crimson transition hover:bg-crimson hover:text-paper';
                    deleteBtn.textContent = 'Hapus';
                    deleteBtn.addEventListener('click', async () => {
                        if (!confirm(`Hapus foto ${photo.tag} dari Love Story?`)) return;
                        deleteBtn.disabled = true;
                        try {
                            const res = await fetch(photo.delete_url, {
                                method: 'DELETE',
                                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': pageCsrf },
                            });
                            const data = await res.json();
                            if (!res.ok) throw new Error(data.message || 'Gagal menghapus foto.');
                            storyPhotos = data.photos || [];
                            if (data.deleted_tag && storyTextarea) {
                                storyTextarea.value = storyTextarea.value.replaceAll(data.deleted_tag, '').replace(/\n{3,}/g, '\n\n').trim();
                            }
                            renderStoryPhotos();
                            showStoryFeedback(data.message);
                        } catch (err) {
                            showStoryFeedback(err.message || 'Gagal menghapus foto.', true);
                        } finally {
                            deleteBtn.disabled = false;
                        }
                    });

                    btnRow.append(insertBtn, inlineBtn, deleteBtn);
                    body.append(topRow, btnRow);
                    headRow.append(thumbWrap, body);

                    // Per-photo text & font configuration box (top text above photo + font + size + bottom caption)
                    const metaBox = document.createElement('div');
                    metaBox.className = 'space-y-2 border-t border-crimson/10 pt-2.5';

                    const topTextLabel = document.createElement('label');
                    topTextLabel.className = 'block text-[11px] font-semibold text-[#5C343E]';
                    topTextLabel.textContent = 'Tulisan di Atas Foto (Opsional, dukung **bold**)';

                    const topTextInput = document.createElement('input');
                    topTextInput.type = 'text';
                    topTextInput.maxLength = 160;
                    topTextInput.value = photo.top_text || '';
                    topTextInput.placeholder = 'Contoh: Lanjut ke DM nih hehe...';
                    topTextInput.className = 'mt-1 w-full rounded-lg border border-crimson/20 bg-white px-2.5 py-1.5 text-xs focus:border-crimson focus:outline-none';
                    topTextLabel.appendChild(topTextInput);

                    const fontGrid = document.createElement('div');
                    fontGrid.className = 'grid grid-cols-2 gap-1.5';

                    const fontSelect = document.createElement('select');
                    fontSelect.ariaLabel = 'Pilih jenis font teks atas foto';
                    fontSelect.className = 'w-full rounded-lg border border-crimson/20 bg-white px-2 py-1 text-[11px] text-[#5C343E] focus:border-crimson focus:outline-none';
                    Object.entries(storyTopFontOptions).forEach(([key, label]) => {
                        const opt = document.createElement('option');
                        opt.value = key;
                        opt.textContent = label;
                        if ((photo.top_font || 'hand') === key) opt.selected = true;
                        fontSelect.appendChild(opt);
                    });

                    const sizeSelect = document.createElement('select');
                    sizeSelect.ariaLabel = 'Pilih ukuran font teks atas foto';
                    sizeSelect.className = 'w-full rounded-lg border border-crimson/20 bg-white px-2 py-1 text-[11px] text-[#5C343E] focus:border-crimson focus:outline-none';
                    Object.entries(storyTopSizeOptions).forEach(([key, label]) => {
                        const opt = document.createElement('option');
                        opt.value = key;
                        opt.textContent = `Ukuran: ${label}`;
                        if ((photo.top_size || 'sm') === key) opt.selected = true;
                        sizeSelect.appendChild(opt);
                    });

                    fontGrid.append(fontSelect, sizeSelect);

                    const previewBox = document.createElement('div');
                    previewBox.className = 'rounded-lg border border-dashed border-crimson/15 bg-paper px-2.5 py-1.5 text-center text-rose-ink';

                    const updatePreview = () => {
                        const raw = topTextInput.value.trim();
                        if (!raw) {
                            previewBox.classList.add('hidden');
                            return;
                        }
                        previewBox.classList.remove('hidden');
                        previewBox.className = `rounded-lg border border-dashed border-crimson/15 bg-paper px-2.5 py-1.5 text-center text-rose-ink ${resolveTopTextPreviewClass(fontSelect.value, sizeSelect.value)}`;
                        previewBox.textContent = raw.replace(/\*\*(.+?)\*\*/g, '$1').replace(/<\/?(?:strong|b)>/gi, '');
                    };
                    topTextInput.addEventListener('input', updatePreview);
                    fontSelect.addEventListener('change', updatePreview);
                    sizeSelect.addEventListener('change', updatePreview);
                    updatePreview();

                    const bottomRow = document.createElement('div');
                    bottomRow.className = 'flex items-center gap-1.5';

                    const captionInput = document.createElement('input');
                    captionInput.type = 'text';
                    captionInput.maxLength = 120;
                    captionInput.value = photo.caption || '';
                    captionInput.placeholder = 'Keterangan bawah foto (opsional)...';
                    captionInput.className = 'min-w-0 flex-1 rounded-lg border border-crimson/20 bg-white px-2.5 py-1 text-[11px] focus:border-crimson focus:outline-none';

                    const saveMetaBtn = document.createElement('button');
                    saveMetaBtn.type = 'button';
                    saveMetaBtn.className = 'shrink-0 cursor-pointer rounded-full bg-sage px-3 py-1 text-[11px] font-semibold text-white shadow-2xs transition hover:opacity-90';
                    saveMetaBtn.textContent = 'Simpan Teks';
                    saveMetaBtn.addEventListener('click', async () => {
                        saveMetaBtn.disabled = true;
                        saveMetaBtn.textContent = 'Menyimpan...';
                        try {
                            const res = await fetch(photo.update_url, {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    Accept: 'application/json',
                                    'X-CSRF-TOKEN': pageCsrf,
                                },
                                body: JSON.stringify({
                                    top_text: topTextInput.value,
                                    top_font: fontSelect.value,
                                    top_size: sizeSelect.value,
                                    caption: captionInput.value,
                                }),
                            });
                            const data = await res.json();
                            if (!res.ok) {
                                const errMsg = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Gagal menyimpan pengaturan foto.');
                                showStoryFeedback(errMsg, true);
                                return;
                            }
                            storyPhotos = data.photos || [];
                            renderStoryPhotos();
                            showStoryFeedback(data.message);
                            const iframe = document.getElementById('live-invitation-iframe');
                            if (iframe) {
                                iframe.src = iframe.src;
                            }
                        } catch {
                            showStoryFeedback('Kendala koneksi saat menyimpan teks foto.', true);
                        } finally {
                            saveMetaBtn.disabled = false;
                            saveMetaBtn.textContent = 'Simpan Teks';
                        }
                    });

                    bottomRow.append(captionInput, saveMetaBtn);
                    metaBox.append(topTextLabel, fontGrid, previewBox, bottomRow);

                    [topTextInput, captionInput].forEach((inp) => {
                        inp.addEventListener('keydown', (event) => {
                            if (event.key === 'Enter') {
                                event.preventDefault();
                                saveMetaBtn.click();
                            }
                        });
                    });

                    card.append(headRow, metaBox);
                    storyPhotosGrid.appendChild(card);
                });
            };

            storyPhotoUploadBtn?.addEventListener('click', async () => {
                const file = storyPhotoFile?.files?.[0];
                if (!file) {
                    showStoryFeedback('Pilih file foto terlebih dahulu sebelum mengunggah.', true);
                    return;
                }
                storyPhotoUploadBtn.disabled = true;
                storyPhotoUploadBtn.textContent = 'Mengunggah...';
                try {
                    const formData = new FormData();
                    formData.append('photo_file', file);
                    formData.append('caption', storyPhotoCaption?.value || '');

                    const res = await fetch(storyPhotoUploadBtn.dataset.uploadUrl, {
                        method: 'POST',
                        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': pageCsrf },
                        body: formData,
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        const errMsg = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Gagal mengunggah foto.');
                        showStoryFeedback(errMsg, true);
                        return;
                    }
                    storyPhotos = data.photos || [];
                    renderStoryPhotos();
                    if (storyPhotoFile) storyPhotoFile.value = '';
                    if (storyPhotoCaption) storyPhotoCaption.value = '';
                    showStoryFeedback(data.message);
                } catch {
                    showStoryFeedback('Kendala koneksi saat mengunggah foto Love Story.', true);
                } finally {
                    storyPhotoUploadBtn.disabled = false;
                    storyPhotoUploadBtn.textContent = '⬆ Unggah Foto';
                }
            });

            renderStoryPhotos();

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

            // =================================================================
            // ZERO-RELOAD AJAX GUEST MANAGER + CSV IMPORT + DYNAMIC WA TEMPLATE
            // =================================================================
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const guestListEl = document.getElementById('saved-guests-list');
            const guestFeedbackEl = document.getElementById('guest-ajax-feedback');
            const guestSearchInput = document.getElementById('guest-search-input');
            const guestAddForm = document.getElementById('guest-add-form');
            const guestImportForm = document.getElementById('guest-import-form');
            const waTemplateForm = document.getElementById('wa-template-form');
            const waTemplateInput = document.getElementById('whatsapp_template_input');
            const waTemplateBadge = document.getElementById('wa-template-status-badge');
            const resetWaTemplateBtn = document.getElementById('btn-reset-wa-template');

            let guestItems = @json($guestsPayload);

            const copyTextReliable = async (value) => {
                const fallback = () => {
                    const temp = document.createElement('textarea');
                    temp.value = value;
                    temp.style.position = 'fixed';
                    temp.style.opacity = '0';
                    document.body.appendChild(temp);
                    temp.select();
                    document.execCommand('copy');
                    temp.remove();
                };
                try {
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(value);
                    } else {
                        fallback();
                    }
                } catch {
                    fallback();
                }
            };

            let feedbackTimer = null;
            const showGuestFeedback = (message, isError = false) => {
                if (!guestFeedbackEl) return;
                if (feedbackTimer) clearTimeout(feedbackTimer);
                guestFeedbackEl.textContent = (isError ? '✕ ' : '✓ ') + message;
                guestFeedbackEl.className = isError
                    ? 'mt-3 rounded-2xl border border-crimson/30 bg-[#FDF0F3] px-4 py-2.5 text-xs font-semibold text-crimson'
                    : 'mt-3 rounded-2xl border border-sage/40 bg-[#EDF3E6] px-4 py-2.5 text-xs font-semibold text-[#3F572B]';
                feedbackTimer = setTimeout(() => {
                    guestFeedbackEl.classList.add('hidden');
                }, 4500);
            };

            const updateGuestStats = (stats) => {
                if (!stats) return;
                const totalEl = document.getElementById('guest-stat-total');
                const sentEl = document.getElementById('guest-stat-sent');
                const pendingEl = document.getElementById('guest-stat-pending');
                const navEl = document.getElementById('nav-guest-count');
                if (totalEl) totalEl.textContent = String(stats.total ?? 0);
                if (sentEl) sentEl.textContent = String(stats.sent ?? 0);
                if (pendingEl) pendingEl.textContent = String(stats.pending ?? 0);
                if (navEl) navEl.textContent = String(stats.total ?? 0);
            };

            const renderGuestCards = () => {
                if (!guestListEl) return;
                const query = (guestSearchInput?.value || '').trim().toLowerCase();
                const filtered = guestItems.filter((g) => {
                    if (!query) return true;
                    return `${g.name} ${g.group_label || ''} ${g.phone || ''}`.toLowerCase().includes(query);
                });

                guestListEl.innerHTML = '';

                if (filtered.length === 0) {
                    const empty = document.createElement('p');
                    empty.className = 'rounded-2xl border border-dashed border-crimson/20 bg-white/55 p-5 text-center text-xs text-rose-ink';
                    empty.textContent = guestItems.length === 0
                        ? 'Belum ada nama tamu yang tersimpan. Tambahkan secara manual atau import file CSV di atas.'
                        : 'Tidak ada tamu yang cocok dengan pencarian.';
                    guestListEl.appendChild(empty);
                    return;
                }

                filtered.forEach((guest) => {
                    const card = document.createElement('div');
                    card.className = 'flex flex-col justify-between gap-3 rounded-2xl border border-crimson/12 bg-white/85 p-3.5 shadow-2xs';

                    const top = document.createElement('div');
                    top.className = 'min-w-0';

                    const headerLine = document.createElement('div');
                    headerLine.className = 'flex flex-wrap items-center gap-1.5';

                    const nameEl = document.createElement('span');
                    nameEl.className = 'text-sm font-bold text-crimson';
                    nameEl.textContent = guest.name;
                    headerLine.appendChild(nameEl);

                    if (guest.group_label) {
                        const grp = document.createElement('span');
                        grp.className = 'rounded-full bg-gold/18 px-2 py-0.5 text-[10px] font-semibold text-gold-ink';
                        grp.textContent = guest.group_label;
                        headerLine.appendChild(grp);
                    }

                    if (guest.phone) {
                        const ph = document.createElement('span');
                        ph.className = 'rounded-full bg-slate-pastel/20 px-2 py-0.5 text-[10px] font-semibold text-[#476072]';
                        ph.textContent = guest.phone;
                        headerLine.appendChild(ph);
                    }

                    const statusBadge = document.createElement('span');
                    statusBadge.className = guest.is_sent
                        ? 'rounded-full bg-sage/20 px-2 py-0.5 text-[10px] font-semibold text-[#4D6438]'
                        : 'rounded-full bg-crimson/10 px-2 py-0.5 text-[10px] font-semibold text-crimson';
                    statusBadge.textContent = guest.is_sent ? 'Terkirim ✓' : 'Belum Dikirim';
                    headerLine.appendChild(statusBadge);

                    const urlEl = document.createElement('p');
                    urlEl.className = 'mt-1 truncate text-xs text-rose-ink';
                    urlEl.textContent = guest.invitation_url;

                    top.appendChild(headerLine);
                    top.appendChild(urlEl);

                    const actions = document.createElement('div');
                    actions.className = 'flex flex-wrap items-center gap-1.5 border-t border-crimson/8 pt-2.5';

                    const copyLinkBtn = document.createElement('button');
                    copyLinkBtn.type = 'button';
                    copyLinkBtn.className = 'cursor-pointer rounded-full bg-crimson px-3.5 py-1.5 text-xs font-semibold text-paper shadow-2xs transition hover:bg-crimson-soft';
                    copyLinkBtn.textContent = '🔗 Salin Link';
                    copyLinkBtn.addEventListener('click', async () => {
                        await copyTextReliable(guest.invitation_url);
                        copyLinkBtn.textContent = '✓ Link Tersalin!';
                        setTimeout(() => { copyLinkBtn.textContent = '🔗 Salin Link'; }, 1600);
                    });

                    const copyWaBtn = document.createElement('button');
                    copyWaBtn.type = 'button';
                    copyWaBtn.className = 'cursor-pointer rounded-full border border-crimson/25 bg-white px-3 py-1.5 text-xs font-semibold text-crimson transition hover:bg-crimson/5';
                    copyWaBtn.textContent = '📋 Salin Teks WA';
                    copyWaBtn.addEventListener('click', async () => {
                        await copyTextReliable(guest.wa_message);
                        copyWaBtn.textContent = '✓ Teks Tersalin!';
                        setTimeout(() => { copyWaBtn.textContent = '📋 Salin Teks WA'; }, 1600);
                    });

                    const waLink = document.createElement('a');
                    waLink.href = guest.wa_share_url;
                    waLink.target = '_blank';
                    waLink.rel = 'noopener noreferrer';
                    waLink.className = 'rounded-full bg-[#25D366] px-3 py-1.5 text-xs font-semibold text-white transition hover:opacity-90';
                    waLink.textContent = 'WhatsApp ↗';

                    const toggleBtn = document.createElement('button');
                    toggleBtn.type = 'button';
                    toggleBtn.className = 'cursor-pointer rounded-full border border-sage/40 bg-[#F3F7EE] px-3 py-1.5 text-xs font-semibold text-[#4D6438] transition hover:bg-sage/25';
                    toggleBtn.textContent = guest.is_sent ? 'Batal Terkirim' : 'Tandai Terkirim';
                    toggleBtn.addEventListener('click', async () => {
                        toggleBtn.disabled = true;
                        try {
                            const res = await fetch(guest.toggle_url, {
                                method: 'PATCH',
                                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
                            });
                            const data = await res.json();
                            if (!res.ok) throw new Error(data.message || 'Gagal mengubah status.');
                            guestItems = guestItems.map((item) => item.id === guest.id ? data.guest : item);
                            updateGuestStats(data.stats);
                            renderGuestCards();
                            showGuestFeedback(data.message);
                        } catch (err) {
                            showGuestFeedback(err.message || 'Gagal mengubah status.', true);
                        } finally {
                            toggleBtn.disabled = false;
                        }
                    });

                    const deleteBtn = document.createElement('button');
                    deleteBtn.type = 'button';
                    deleteBtn.className = 'ml-auto cursor-pointer rounded-full border border-crimson/20 px-2.5 py-1.5 text-xs font-semibold text-crimson transition hover:bg-crimson hover:text-paper';
                    deleteBtn.textContent = 'Hapus';
                    deleteBtn.addEventListener('click', async () => {
                        if (!confirm(`Hapus ${guest.name} dari daftar tamu?`)) return;
                        deleteBtn.disabled = true;
                        try {
                            const res = await fetch(guest.delete_url, {
                                method: 'DELETE',
                                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
                            });
                            const data = await res.json();
                            if (!res.ok) throw new Error(data.message || 'Gagal menghapus tamu.');
                            guestItems = guestItems.filter((item) => item.id !== guest.id);
                            updateGuestStats(data.stats);
                            renderGuestCards();
                            showGuestFeedback(data.message);
                        } catch (err) {
                            showGuestFeedback(err.message || 'Gagal menghapus tamu.', true);
                        } finally {
                            deleteBtn.disabled = false;
                        }
                    });

                    actions.append(copyLinkBtn, copyWaBtn, waLink, toggleBtn, deleteBtn);
                    card.append(top, actions);
                    guestListEl.appendChild(card);
                });
            };

            // AJAX Add Manual Guests
            guestAddForm?.addEventListener('submit', async (event) => {
                event.preventDefault();
                const btn = guestAddForm.querySelector('button[type="submit"]');
                if (btn) { btn.disabled = true; btn.textContent = 'Menyimpan...'; }
                try {
                    const formData = new FormData(guestAddForm);
                    const res = await fetch(guestAddForm.action, {
                        method: 'POST',
                        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
                        body: formData,
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        const errMsg = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Gagal menyimpan tamu.');
                        showGuestFeedback(errMsg, true);
                        return;
                    }
                    guestItems = data.guests || [];
                    updateGuestStats(data.stats);
                    renderGuestCards();
                    guestAddForm.reset();
                    showGuestFeedback(data.message);
                } catch {
                    showGuestFeedback('Kendala koneksi saat menyimpan tamu.', true);
                } finally {
                    if (btn) { btn.disabled = false; btn.textContent = '+ Simpan ke Daftar Tamu'; }
                }
            });

            // AJAX Import CSV Guests
            guestImportForm?.addEventListener('submit', async (event) => {
                event.preventDefault();
                const btn = guestImportForm.querySelector('button[type="submit"]');
                if (btn) { btn.disabled = true; btn.textContent = 'Mengimport...'; }
                try {
                    const formData = new FormData(guestImportForm);
                    const res = await fetch(guestImportForm.action, {
                        method: 'POST',
                        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
                        body: formData,
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        const errMsg = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Gagal mengimport file.');
                        showGuestFeedback(errMsg, true);
                        return;
                    }
                    guestItems = data.guests || [];
                    updateGuestStats(data.stats);
                    renderGuestCards();
                    guestImportForm.reset();
                    showGuestFeedback(data.message);
                } catch {
                    showGuestFeedback('Kendala koneksi saat import file.', true);
                } finally {
                    if (btn) { btn.disabled = false; btn.textContent = '⬆ Import Daftar Tamu'; }
                }
            });

            // AJAX Save Dynamic WhatsApp Template
            const submitWaTemplate = async (templateValue) => {
                if (!waTemplateForm) return;
                const btn = waTemplateForm.querySelector('button[type="submit"]');
                if (btn) { btn.disabled = true; btn.textContent = 'Menyimpan...'; }
                try {
                    const res = await fetch(waTemplateForm.action, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ whatsapp_template: templateValue }),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        const errMsg = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Gagal menyimpan template WA.');
                        showGuestFeedback(errMsg, true);
                        return;
                    }
                    guestItems = data.guests || [];
                    renderGuestCards();
                    if (waTemplateBadge) {
                        waTemplateBadge.textContent = data.is_custom_template ? 'Template Kustom Aktif' : 'Menggunakan Template Bawaan';
                        waTemplateBadge.className = data.is_custom_template
                            ? 'rounded-full bg-sage/20 px-2.5 py-0.5 text-[11px] font-semibold text-[#4D6438]'
                            : 'rounded-full bg-gold/20 px-2.5 py-0.5 text-[11px] font-semibold text-[#8B6820]';
                    }
                    showGuestFeedback(data.message);
                } catch {
                    showGuestFeedback('Kendala koneksi saat menyimpan template WA.', true);
                } finally {
                    if (btn) { btn.disabled = false; btn.textContent = 'Simpan Template WA ✓'; }
                }
            };

            waTemplateForm?.addEventListener('submit', (event) => {
                event.preventDefault();
                submitWaTemplate(waTemplateInput?.value || '');
            });

            resetWaTemplateBtn?.addEventListener('click', () => {
                if (waTemplateInput) waTemplateInput.value = '';
                submitWaTemplate('');
            });

            // Clickable placeholder variable chips for WA template
            document.querySelectorAll('[data-insert-token]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (!waTemplateInput) return;
                    const token = btn.dataset.insertToken || '';
                    const start = waTemplateInput.selectionStart ?? waTemplateInput.value.length;
                    const end = waTemplateInput.selectionEnd ?? waTemplateInput.value.length;
                    waTemplateInput.value = waTemplateInput.value.slice(0, start) + token + waTemplateInput.value.slice(end);
                    waTemplateInput.focus();
                    waTemplateInput.setSelectionRange(start + token.length, start + token.length);
                });
            });

            guestSearchInput?.addEventListener('input', renderGuestCards);
            renderGuestCards();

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

