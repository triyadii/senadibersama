<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php($ogTitle = 'The Wedding of '.$invitation['couple']['short_title'].($guestName ? ' — Undangan untuk '.$guestName : ''))
    @php($ogDescription = $invitation['share']['description'])
    @php($ogImage = $invitation['share']['image_url'])
    <title>{{ $ogTitle }}</title>
    <meta name="description" content="{{ $ogDescription }}">

    {{-- Open Graph / WhatsApp / Facebook Link Preview --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="The Wedding of {{ $invitation['couple']['short_title'] }}">
    <meta property="og:url" content="{{ url()->full() }}">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDescription }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:url" content="{{ $ogImage }}">
    <meta property="og:image:secure_url" content="{{ $ogImage }}">
    <meta property="og:image:type" content="{{ $invitation['share']['image_mime'] }}">
    <meta property="og:image:width" content="{{ $invitation['share']['image_width'] }}">
    <meta property="og:image:height" content="{{ $invitation['share']['image_height'] }}">
    <meta property="og:image:alt" content="The Wedding of {{ $invitation['couple']['short_title'] }}">
    <link rel="image_src" href="{{ $ogImage }}">

    {{-- Twitter / X Large Preview Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $ogDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Great+Vibes&family=Homemade+Apple&family=Patrick+Hand&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="desk-backdrop min-h-dvh selection:bg-blush/40 selection:text-crimson">
    <div class="flex min-h-dvh w-full flex-col items-center justify-center sm:py-5">
        {{-- Main Storybook Canvas Viewport (9:16 mobile-first stage, centered on desktop) --}}
        <main
            id="storybook-stage"
            class="storybook-viewport storybook-paper sm:rounded-[30px]"
            aria-label="Undangan Pernikahan Interaktif {{ $invitation['couple']['short_title'] }}"
        >
            {{-- Auto-Play Hairline Progress Bar --}}
            <div class="scroll-hide pointer-events-none absolute left-0 right-0 top-0 z-40 h-1 bg-crimson/10">
                <div id="autoplay-progress" class="h-full w-0 bg-crimson/70"></div>
            </div>

            {{-- Optional Custom Uploaded Background Music --}}
            @if (! empty($invitation['music']['url']))
                <audio
                    id="wedding-bg-audio"
                    src="{{ $invitation['music']['url'] }}"
                    autoplay
                    loop
                    playsinline
                    preload="auto"
                    class="hidden"
                ></audio>
            @endif

            {{-- Floating Minimal Top Controls --}}
            <header class="pointer-events-none absolute left-0 right-0 top-3 z-30 flex items-center justify-between gap-2 px-3.5">
                <div class="pointer-events-auto flex min-w-0 items-center gap-1.5">
                    <button
                        id="btn-audio-toggle"
                        type="button"
                        aria-label="Putar atau matikan musik latar: {{ $invitation['music']['title'] }}"
                        title="{{ $invitation['music']['title'] }}"
                        aria-pressed="false"
                        class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-crimson/20 bg-paper/88 text-crimson shadow-xs backdrop-blur-xs transition hover:scale-105 hover:bg-paper"
                    >
                        {{-- Muted icon --}}
                        <svg data-audio="off" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" />
                            <line x1="23" y1="9" x2="17" y2="15" />
                            <line x1="17" y1="9" x2="23" y2="15" />
                        </svg>
                        {{-- Playing icon --}}
                        <svg data-audio="on" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" />
                            <path d="M15.54 8.46a5 5 0 0 1 0 7.07" />
                            <path d="M19.07 4.93a10 10 0 0 1 0 14.14" />
                        </svg>
                    </button>

                    @if ($invitation['music']['is_custom'])
                        <span
                            id="audio-now-playing"
                            class="hidden max-w-[115px] truncate rounded-full border border-crimson/15 bg-paper/85 px-2.5 py-1 text-[11px] font-medium text-crimson shadow-xs backdrop-blur-xs"
                        >
                            ♪ {{ $invitation['music']['title'] }}
                        </span>
                    @endif
                </div>

                <div class="pointer-events-auto flex items-center gap-1.5">
                    <button
                        id="btn-autoplay"
                        type="button"
                        class="scroll-hide flex cursor-pointer items-center gap-1 rounded-full border border-crimson/20 bg-paper/90 px-2.5 py-1 text-xs font-medium text-crimson shadow-xs backdrop-blur-xs transition hover:bg-crimson hover:text-paper"
                    >
                        <span class="text-[10px]">▶</span>
                        <span id="autoplay-label">Putar Cinema</span>
                    </button>

                    <button
                        id="btn-mode-toggle"
                        type="button"
                        class="cursor-pointer rounded-full border border-crimson/20 bg-paper/90 px-2.5 py-1 text-xs font-medium text-crimson shadow-xs backdrop-blur-xs transition hover:bg-paper-deep"
                    >
                        <span id="mode-toggle-label">Mode Gulir</span>
                    </button>

                    <button
                        type="button"
                        data-open-modal="wishes-modal"
                        class="flex cursor-pointer items-center gap-1 rounded-full border border-crimson/20 bg-paper/90 px-2.5 py-1 text-xs font-medium text-crimson shadow-xs backdrop-blur-xs transition hover:bg-paper-deep"
                    >
                        <span>RSVP</span>
                        <span id="wish-count-badge" class="rounded-full bg-crimson/12 px-1.5 text-[10px] font-bold">{{ $wishes->count() }}</span>
                    </button>
                </div>
            </header>

            {{-- ================================================================= --}}
            {{-- SCENE 0: COVER — "THE WEDDING OF Sena & Adi" (Video 00:00–00:05) --}}
            {{-- ================================================================= --}}
            <section
                data-scene="0"
                data-transition="zoom-down"
                class="scene-layer is-active flex flex-col items-center justify-between px-6 pb-20 pt-16 text-center"
            >
                {{-- Corner Doodles matching Scene 1 --}}
                {{-- Top-Left Hand-Drawn Pink Ribbon Bow --}}
                <svg viewBox="0 0 130 90" class="anim-float pointer-events-none absolute -left-2 top-14 w-32 opacity-90" fill="none">
                    <path d="M52 38 C32 16 8 18 14 38 C18 52 38 48 52 38Z" stroke="#B94861" stroke-width="2" fill="#F4C7D2" fill-opacity="0.35" />
                    <path d="M56 38 C76 16 102 22 94 40 C88 53 68 48 56 38Z" stroke="#B94861" stroke-width="2" fill="#F4C7D2" fill-opacity="0.35" />
                    <circle cx="54" cy="39" r="5" fill="#FAF5E6" stroke="#B94861" stroke-width="2" />
                    <path d="M50 43 C38 60 20 68 6 70" stroke="#B94861" stroke-width="2" stroke-linecap="round" />
                    <path d="M58 43 C74 60 98 66 122 52" stroke="#B94861" stroke-width="2" stroke-linecap="round" />
                    <path d="M58 45 C75 66 102 72 124 60" stroke="#B94861" stroke-width="1.3" stroke-linecap="round" opacity="0.65" />
                </svg>

                {{-- Top-Right Hand-Drawn Tulip --}}
                <svg viewBox="0 0 110 140" class="anim-sway pointer-events-none absolute right-2 top-12 w-24 opacity-95" fill="none">
                    <path d="M58 62 C52 88 46 112 38 134" stroke="#7E9663" stroke-width="2.3" stroke-linecap="round" />
                    <path d="M51 96 C66 86 82 78 90 66 C78 86 64 98 49 106Z" fill="#95AC7A" stroke="#738A59" stroke-width="1.4" />
                    <path d="M47 104 C38 92 34 78 36 66 C42 82 47 92 50 104Z" fill="#A5BA8A" stroke="#738A59" stroke-width="1.4" />
                    <path d="M44 48 C40 30 50 18 62 20 C75 22 79 37 73 50 C68 60 50 61 44 48Z" fill="#E9B2BE" stroke="#A6485D" stroke-width="1.6" />
                    <path d="M50 26 C55 34 57 44 55 56" stroke="#A6485D" stroke-width="1.3" opacity="0.6" />
                    <path d="M68 25 C64 34 62 45 62 56" stroke="#A6485D" stroke-width="1.3" opacity="0.6" />
                </svg>

                {{-- Scattered 4-Point Warm Gold Sparkles --}}
                <svg viewBox="0 0 40 40" class="anim-twinkle pointer-events-none absolute left-[46%] top-20 w-7">
                    <path d="M20 2 Q22 18 36 20 Q22 22 20 38 Q18 22 4 20 Q18 18 20 2Z" fill="#DFB04A" />
                </svg>
                <svg viewBox="0 0 40 40" class="anim-twinkle-delay pointer-events-none absolute right-6 top-[40%] w-9">
                    <path d="M20 2 Q23 18 38 20 Q23 22 20 38 Q17 22 2 20 Q17 18 20 2Z" fill="#DFB04A" />
                </svg>
                <svg viewBox="0 0 40 40" class="anim-twinkle pointer-events-none absolute left-5 top-[50%] w-8">
                    <path d="M20 2 Q23 18 38 20 Q23 22 20 38 Q17 22 2 20 Q17 18 20 2Z" fill="#E2B657" />
                </svg>
                <svg viewBox="0 0 40 40" class="anim-twinkle-delay pointer-events-none absolute bottom-28 left-[52%] w-6">
                    <path d="M20 2 Q22 18 36 20 Q22 22 20 38 Q18 22 4 20 Q18 18 20 2Z" fill="#DFB04A" />
                </svg>

                {{-- Bottom-Left Hand-Drawn Pink Cosmos Flower --}}
                <svg viewBox="0 0 120 150" class="anim-sway pointer-events-none absolute bottom-12 left-1 w-28 opacity-95" fill="none" style="animation-delay: -2.2s;">
                    <path d="M46 66 C52 94 56 122 58 144" stroke="#859C68" stroke-width="2.2" stroke-linecap="round" />
                    <path d="M51 112 C34 102 22 96 14 96 C24 108 38 115 53 118Z" fill="#9BB17E" stroke="#758C5A" stroke-width="1.3" />
                    <path d="M55 122 C70 112 84 106 94 108 C82 119 68 126 56 128Z" fill="#9BB17E" stroke="#758C5A" stroke-width="1.3" />
                    <g transform="translate(46, 52)">
                        <ellipse cx="0" cy="-20" rx="10" ry="16" fill="#F1C0CE" stroke="#B04D64" stroke-width="1.5" />
                        <ellipse cx="19" cy="-8" rx="10" ry="16" transform="rotate(64 19 -8)" fill="#F1C0CE" stroke="#B04D64" stroke-width="1.5" />
                        <ellipse cx="13" cy="16" rx="10" ry="16" transform="rotate(135 13 16)" fill="#F1C0CE" stroke="#B04D64" stroke-width="1.5" />
                        <ellipse cx="-14" cy="14" rx="10" ry="16" transform="rotate(-135 -14 14)" fill="#F1C0CE" stroke="#B04D64" stroke-width="1.5" />
                        <ellipse cx="-19" cy="-9" rx="10" ry="16" transform="rotate(-64 -19 -9)" fill="#F1C0CE" stroke="#B04D64" stroke-width="1.5" />
                        <circle cx="0" cy="0" r="7.5" fill="#E6B84D" stroke="#B04D64" stroke-width="1.3" />
                    </g>
                </svg>

                {{-- Bottom-Right Tiny Daisy Cluster --}}
                <svg viewBox="0 0 110 120" class="anim-float-slow pointer-events-none absolute bottom-14 right-2 w-24 opacity-90" fill="none">
                    <g transform="translate(74, 34)">
                        <circle cx="0" cy="-10" r="6" fill="#F3C5D1" stroke="#A6485D" stroke-width="1.2" />
                        <circle cx="10" cy="0" r="6" fill="#F3C5D1" stroke="#A6485D" stroke-width="1.2" />
                        <circle cx="0" cy="10" r="6" fill="#F3C5D1" stroke="#A6485D" stroke-width="1.2" />
                        <circle cx="-10" cy="0" r="6" fill="#F3C5D1" stroke="#A6485D" stroke-width="1.2" />
                        <circle cx="0" cy="0" r="4.5" fill="#DFB04A" />
                    </g>
                    <path d="M52 74 C50 92 48 106 46 116" stroke="#859C68" stroke-width="2" stroke-linecap="round" />
                    <g transform="translate(52, 68)">
                        <circle cx="0" cy="-8" r="5.5" fill="#F8E2C8" stroke="#A6485D" stroke-width="1.2" />
                        <circle cx="8" cy="2" r="5.5" fill="#F8E2C8" stroke="#A6485D" stroke-width="1.2" />
                        <circle cx="-8" cy="2" r="5.5" fill="#F8E2C8" stroke="#A6485D" stroke-width="1.2" />
                        <circle cx="0" cy="8" r="5.5" fill="#F8E2C8" stroke="#A6485D" stroke-width="1.2" />
                        <circle cx="0" cy="0" r="4" fill="#8DA272" />
                    </g>
                </svg>

                <div class="h-6"></div>

                {{-- Center Arched Typography & Swirling Couple Calligraphy --}}
                <div class="relative z-10 flex flex-col items-center">
                    {{-- Arched "THE WEDDING OF" --}}
                    <svg viewBox="0 0 280 62" class="stagger-1 -mb-3 w-64 overflow-visible">
                        <defs>
                            <path id="weddingArchPath" d="M 30,54 A 125,95 0 0,1 250,54" />
                        </defs>
                        <text fill="#9E243F" font-family="'Caveat', cursive" font-size="22" font-weight="700" letter-spacing="3.5">
                            <textPath href="#weddingArchPath" startOffset="50%" text-anchor="middle">
                                THE WEDDING OF
                            </textPath>
                        </text>
                    </svg>

                    <h1 class="stagger-2 font-script text-[2.85rem] leading-[1.35] text-crimson drop-shadow-[0_1px_0_rgba(255,255,255,0.7)] sm:text-[3.1rem]">
                        {{ $invitation['couple']['bride']['nickname'] }}
                        <span class="block -my-2 text-4xl text-crimson-soft">&amp;</span>
                        {{ $invitation['couple']['groom']['nickname'] }}
                    </h1>

                    @if ($guestName)
                        <div class="stagger-3 mt-5 rounded-2xl border border-crimson/20 bg-white/60 px-5 py-2.5 shadow-xs backdrop-blur-xs">
                            <p class="text-xs tracking-wider text-gold-ink uppercase">Kepada Yth.</p>
                            <p class="font-hand text-2xl font-bold text-crimson">{{ $guestName }}</p>
                        </div>
                    @else
                        <p class="stagger-3 mt-5 font-hand text-xl tracking-wide text-gold-ink">
                            {{ $invitation['event']['month_year'] }} · {{ $invitation['venue']['name'] }}
                        </p>
                    @endif

                    <button
                        id="btn-open-invitation"
                        type="button"
                        class="stagger-4 group mt-6 inline-flex cursor-pointer items-center gap-2 rounded-full border-2 border-crimson bg-crimson px-6 py-2.5 font-hand text-xl font-semibold tracking-wide text-paper shadow-md transition-all duration-300 hover:-translate-y-0.5 hover:bg-crimson-soft hover:shadow-lg"
                    >
                        <span>Buka Undangan</span>
                        <span class="transition-transform duration-300 group-hover:translate-x-1">♡</span>
                    </button>
                </div>

                <p class="scroll-hide relative z-10 text-xs tracking-wide text-rose-ink/80">
                    Geser atau klik tombol di atas untuk memulai cerita
                </p>
            </section>

            {{-- ================================================================= --}}
            {{-- SCENE 1: TWO DOVES & GOLD RINGS (Video 00:06–00:12)              --}}
            {{-- ================================================================= --}}
            <section
                data-scene="1"
                data-transition="zoom-down"
                class="scene-layer flex flex-col items-center justify-center px-6 pb-20 pt-16 text-center"
            >
                {{-- Small doodle flowers & pink painterly starburst (exact video match!) --}}
                <svg viewBox="0 0 80 80" class="anim-float-slow pointer-events-none absolute right-5 top-[58%] w-10 opacity-80" fill="none">
                    <path d="M40 20 C44 10 54 14 48 24 C58 24 58 34 48 34 C54 44 44 50 40 40 C36 50 26 44 32 34 C22 34 22 24 32 24 C26 14 36 10 40 20Z" stroke="#9E243F" stroke-width="1.4" />
                    <circle cx="40" cy="30" r="3" fill="#D5A33E" />
                </svg>

                {{-- Signature Bold Pink Painterly Asterisk/Starburst Bottom-Right --}}
                <svg viewBox="0 0 90 90" class="anim-sway pointer-events-none absolute bottom-16 right-6 w-20 opacity-90" fill="none">
                    <path d="M45 8 L45 82 M12 28 L78 62 M76 22 L14 68" stroke="#DE6A88" stroke-width="8.5" stroke-linecap="round" />
                    <circle cx="45" cy="45" r="5" fill="#FAF5E6" opacity="0.35" />
                </svg>

                <div class="stagger-1 w-full">
                    @include('partials.doves-svg', [
                        'ringLeft' => $invitation['couple']['ring_left'],
                        'ringRight' => $invitation['couple']['ring_right'],
                    ])
                </div>

                <div class="stagger-2 mt-4">
                    <h2 class="font-script text-3xl text-crimson sm:text-4xl">
                        {{ $invitation['couple']['short_title'] }}
                    </h2>
                    <p class="stagger-3 mt-3 whitespace-pre-line font-hand text-3xl font-semibold leading-snug text-crimson-soft">{{ $invitation['couple']['doves_subtitle'] }}</p>
                </div>
            </section>

            {{-- ================================================================= --}}
            {{-- SCENE 2: PINK ARCHWAY DOOR & GINGER CAT (Video 00:13–00:17)      --}}
            {{-- ================================================================= --}}
            <section
                data-scene="2"
                data-transition="door-portal"
                class="scene-layer flex flex-col items-center justify-center px-5 pb-20 pt-14 text-center"
            >
                <div class="stagger-1 w-full">
                    @include('partials.pink-door-svg')
                </div>

                <div class="stagger-2 relative mt-2 max-w-[290px]">
                    {{-- Surrounding golden sparkles --}}
                    <svg viewBox="0 0 32 32" class="anim-twinkle pointer-events-none absolute -left-8 top-3 w-7">
                        <path d="M16 1 Q18 14 31 16 Q18 18 16 31 Q14 18 1 16 Q14 14 16 1Z" fill="#DFB04A" />
                    </svg>
                    <svg viewBox="0 0 32 32" class="anim-twinkle-delay pointer-events-none absolute -right-7 top-6 w-5">
                        <path d="M16 1 Q18 14 31 16 Q18 18 16 31 Q14 18 1 16 Q14 14 16 1Z" fill="#DFB04A" />
                    </svg>

                    <p class="font-hand text-[1.45rem] font-medium leading-tight text-gold-ink">
                        {{ $invitation['couple']['opening_line_1'] }}
                    </p>
                    <p class="mt-1.5 font-hand text-[1.5rem] font-semibold leading-tight text-gold-ink">
                        {{ $invitation['couple']['opening_line_2'] }}
                    </p>
                </div>
            </section>

            {{-- ================================================================= --}}
            {{-- SCENE 3: COZY LIVING ROOM + ZOOM BRIDE + PAN GROOM (00:18–00:35) --}}
            {{-- ================================================================= --}}
            <section
                data-scene="3"
                data-transition="pan-down"
                class="scene-layer flex flex-col items-center justify-center overflow-hidden px-3 pb-16 pt-12"
            >
                {{-- Sub-camera container that smoothly zooms to Bride and pans to Groom --}}
                <div
                    id="living-room-camera"
                    data-focus="full"
                    class="living-room-camera relative flex h-full w-full flex-col items-center justify-center"
                >
                    {{-- Classical White Archway Frame enclosing the cozy living room --}}
                    <div class="relative mx-auto flex w-full max-w-[390px] flex-col items-center">
                        {{-- Sketched arch top border --}}
                        <svg viewBox="0 0 400 84" class="pointer-events-none -mb-5 w-full" fill="none">
                            <path d="M22 82 L22 46 C22 18 100 6 200 6 C300 6 378 18 378 46 L378 82" stroke="#9A5360" stroke-width="1.6" />
                            <path d="M36 82 L36 52 C36 28 108 18 200 18 C292 18 364 28 364 52 L364 82" stroke="#9A5360" stroke-width="1.2" opacity="0.65" />
                            {{-- Floating hearts & sparkles inside top wall --}}
                            <g class="anim-float" transform="translate(205, 34)">
                                <path d="M8 14 C2 9 0 4 4 2 C7 0 9 3 9 5 C10 2 13 0 15 2 C18 4 16 9 8 14Z" fill="#9E243F" />
                                <path d="M22 22 C18 18 17 15 19 13 C21 12 22 14 23 15 C24 13 26 12 27 14 C29 16 27 19 22 22Z" stroke="#9E243F" stroke-width="1.4" />
                            </g>
                            <path class="anim-twinkle" d="M138 38 Q140 46 148 48 Q140 50 138 58 Q136 50 128 48 Q136 46 138 38Z" fill="#DFB04A" />
                        </svg>

                        {{-- Room Interior Wall + Portraits + Living Room Illustration --}}
                        <div class="relative w-full border-x border-[#9A5360]/45 bg-paper/40 px-2 pb-1 pt-2">
                            {{-- Two Ornate Baroque Gold Portrait Frames Hanging on Wall --}}
                            <div class="relative z-20 mx-auto -mb-14 grid w-[84%] grid-cols-2 items-end gap-5 sm:-mb-16 sm:gap-6">
                                {{-- LEFT FRAME: GROOM --}}
                                <button
                                    type="button"
                                    data-room-target="groom"
                                    aria-label="Fokus ke potret mempelai pria {{ $invitation['couple']['groom']['full_name'] }}"
                                    class="group relative mx-auto w-full max-w-[132px] cursor-pointer focus:outline-none"
                                >
                                    <div class="relative aspect-[3/4] w-full rounded-[6px] border-[5px] border-[#D7A447] bg-[#F5EFE2] p-[3px] shadow-[0_6px_14px_rgba(115,68,36,0.22)] ring-2 ring-[#B88329]/55 transition-transform duration-300 group-hover:scale-[1.03]">
                                        {{-- Baroque corner gold ornaments --}}
                                        <span class="pointer-events-none absolute -left-2 -top-2 h-4 w-4 rounded-full border-2 border-[#B88329] bg-[#E8C067]"></span>
                                        <span class="pointer-events-none absolute -right-2 -top-2 h-4 w-4 rounded-full border-2 border-[#B88329] bg-[#E8C067]"></span>
                                        <span class="pointer-events-none absolute -bottom-2 -left-2 h-4 w-4 rounded-full border-2 border-[#B88329] bg-[#E8C067]"></span>
                                        <span class="pointer-events-none absolute -bottom-2 -right-2 h-4 w-4 rounded-full border-2 border-[#B88329] bg-[#E8C067]"></span>
                                        <span class="pointer-events-none absolute -top-2.5 left-1/2 h-3 w-8 -translate-x-1/2 rounded-full border border-[#B88329] bg-[#E8C067]"></span>

                                        <img
                                            src="{{ $invitation['couple']['groom']['portrait'] }}"
                                            alt="Ilustrasi {{ $invitation['couple']['groom']['full_name'] }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full rounded-[2px] object-cover object-top"
                                        >
                                    </div>
                                </button>

                                {{-- RIGHT FRAME: BRIDE --}}
                                <button
                                    type="button"
                                    data-room-target="bride"
                                    aria-label="Fokus ke potret mempelai wanita {{ $invitation['couple']['bride']['full_name'] }}"
                                    class="group relative mx-auto w-full max-w-[132px] cursor-pointer focus:outline-none"
                                >
                                    <div class="relative aspect-[3/4] w-full rounded-[6px] border-[5px] border-[#D7A447] bg-[#F2BAC8] p-[3px] shadow-[0_6px_14px_rgba(115,68,36,0.22)] ring-2 ring-[#B88329]/55 transition-transform duration-300 group-hover:scale-[1.03]">
                                        <span class="pointer-events-none absolute -left-2 -top-2 h-4 w-4 rounded-full border-2 border-[#B88329] bg-[#E8C067]"></span>
                                        <span class="pointer-events-none absolute -right-2 -top-2 h-4 w-4 rounded-full border-2 border-[#B88329] bg-[#E8C067]"></span>
                                        <span class="pointer-events-none absolute -bottom-2 -left-2 h-4 w-4 rounded-full border-2 border-[#B88329] bg-[#E8C067]"></span>
                                        <span class="pointer-events-none absolute -bottom-2 -right-2 h-4 w-4 rounded-full border-2 border-[#B88329] bg-[#E8C067]"></span>
                                        <span class="pointer-events-none absolute -top-2.5 left-1/2 h-3 w-8 -translate-x-1/2 rounded-full border border-[#B88329] bg-[#E8C067]"></span>

                                        <img
                                            src="{{ $invitation['couple']['bride']['portrait'] }}"
                                            alt="Ilustrasi {{ $invitation['couple']['bride']['full_name'] }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full rounded-[2px] object-cover object-top"
                                        >
                                    </div>
                                </button>
                            </div>

                            {{-- Generated Cozy Pink Sofa + Ginger Cat + Soccer Ball + Lamps --}}
                            <img
                                src="{{ $invitation['couple']['living_room_image'] }}"
                                alt="Ruang tamu ilustrasi sofa pink dengan kucing oranye dan bola"
                                loading="lazy"
                                decoding="async"
                                class="blend-watercolor pointer-events-none relative z-10 mx-auto w-full select-none"
                            >
                        </div>

                        {{-- Sketched Bottom Classical Steps --}}
                        <div class="w-[104%] border border-[#9A5360]/55 bg-[#FDFBF4] py-1"></div>
                        <div class="w-[108%] border border-t-0 border-[#9A5360]/55 bg-[#FDFBF4] py-1.5"></div>
                    </div>
                </div>

                {{-- Floating Calligraphic Overlay when Camera Zooms to BRIDE (Beat 4) --}}
                <div
                    id="bride-focus-overlay"
                    class="scroll-only-caption pointer-events-none absolute inset-x-4 top-16 z-30 flex flex-col items-center text-center opacity-0 translate-y-3 transition-all duration-700"
                >
                    <div class="rounded-2xl border border-crimson/15 bg-paper/92 px-5 py-3 shadow-sm backdrop-blur-xs">
                        <p class="text-[11px] tracking-[0.2em] text-gold-ink uppercase">The Bride</p>
                        <h3 class="mt-0.5 font-couple text-[2.15rem] leading-[1.2] text-crimson sm:text-[2.35rem]">
                            {{ $invitation['couple']['bride']['full_name'] }}
                        </h3>
                        <p class="mt-1 text-xs leading-snug text-rose-ink">
                            {{ $invitation['couple']['bride']['parents'] }}
                        </p>
                        <p class="mt-0.5 text-xs text-gold-ink">{{ $invitation['couple']['bride']['instagram'] }}</p>
                    </div>
                </div>

                {{-- Floating Calligraphic Overlay when Camera Pans to GROOM (Beat 5) --}}
                <div
                    id="groom-focus-overlay"
                    class="scroll-only-caption pointer-events-none absolute inset-x-4 bottom-24 z-30 flex flex-col items-center text-center opacity-0 translate-y-3 transition-all duration-700"
                >
                    <div class="rounded-2xl border border-crimson/15 bg-paper/92 px-5 py-3 shadow-sm backdrop-blur-xs">
                        <p class="text-[11px] tracking-[0.2em] text-gold-ink uppercase">The Groom</p>
                        <h3 class="mt-0.5 font-couple text-[2.15rem] leading-[1.2] text-crimson sm:text-[2.35rem]">
                            {{ $invitation['couple']['groom']['full_name'] }}
                        </h3>
                        <p class="mt-1 text-xs leading-snug text-rose-ink">
                            {{ $invitation['couple']['groom']['parents'] }}
                        </p>
                        <p class="mt-0.5 text-xs text-gold-ink">{{ $invitation['couple']['groom']['instagram'] }}</p>
                    </div>
                </div>

                {{-- Quick Interactive Focus Pills (Full Room / Bride / Groom) --}}
                <div id="room-tap-hint" class="scroll-hide absolute bottom-16 left-1/2 z-30 flex -translate-x-1/2 items-center gap-1.5 rounded-full border border-crimson/20 bg-paper/90 px-2 py-1 shadow-xs backdrop-blur-xs transition-opacity duration-500">
                    <button type="button" data-room-target="full" class="cursor-pointer rounded-full px-2.5 py-0.5 text-xs text-crimson hover:bg-crimson/10">Ruang Tamu</button>
                    <button type="button" data-room-target="bride" class="cursor-pointer rounded-full px-2.5 py-0.5 text-xs text-crimson hover:bg-crimson/10">Lihat {{ $invitation['couple']['bride']['nickname'] }}</button>
                    <button type="button" data-room-target="groom" class="cursor-pointer rounded-full px-2.5 py-0.5 text-xs text-crimson hover:bg-crimson/10">Lihat {{ $invitation['couple']['groom']['nickname'] }}</button>
                </div>
            </section>

            {{-- ================================================================= --}}
            {{-- SCENE 4: OUR LOVE STORY — HANDWRITTEN STORYBOOK LETTER            --}}
            {{-- ================================================================= --}}
            <section
                data-scene="4"
                data-transition="pan-right"
                class="scene-layer flex flex-col items-center justify-center px-6 pb-20 pt-16 text-center"
            >
                {{-- Floating Hand-Drawn Doodles matching the stationery vibe --}}
                <svg viewBox="0 0 40 40" class="anim-twinkle pointer-events-none absolute left-5 top-16 w-7">
                    <path d="M20 2 Q22 18 36 20 Q22 22 20 38 Q18 22 4 20 Q18 18 20 2Z" fill="#DFB04A" />
                </svg>
                <svg viewBox="0 0 40 40" class="anim-twinkle-delay pointer-events-none absolute right-5 top-24 w-6">
                    <path d="M20 2 Q22 18 36 20 Q22 22 20 38 Q18 22 4 20 Q18 18 20 2Z" fill="#DFB04A" />
                </svg>
                <svg viewBox="0 0 80 80" class="anim-sway pointer-events-none absolute bottom-16 right-4 w-12 opacity-75" fill="none">
                    <path d="M40 20 C44 10 54 14 48 24 C58 24 58 34 48 34 C54 44 44 50 40 40 C36 50 26 44 32 34 C22 34 22 24 32 24 C26 14 36 10 40 20Z" stroke="#B94861" stroke-width="1.5" />
                    <circle cx="40" cy="30" r="3" fill="#D5A33E" />
                </svg>

                {{-- Delicate Top Ribbon Bow --}}
                <svg viewBox="0 0 120 44" class="stagger-1 w-24 opacity-85" fill="none">
                    <path d="M60 20 C46 6 28 10 34 22 C38 30 52 26 60 20Z" stroke="#9E243F" stroke-width="1.8" fill="#F4C7D2" fill-opacity="0.3" />
                    <path d="M60 20 C74 6 92 10 86 22 C82 30 68 26 60 20Z" stroke="#9E243F" stroke-width="1.8" fill="#F4C7D2" fill-opacity="0.3" />
                    <path d="M58 22 C48 34 38 38 26 40 M62 22 C72 34 82 38 94 40" stroke="#9E243F" stroke-width="1.7" stroke-linecap="round" />
                </svg>

                {{-- Heading --}}
                <div class="stagger-1 relative z-10 mt-1 flex items-center justify-center gap-2">
                    <svg viewBox="0 0 26 24" class="w-5" fill="none">
                        <path d="M13 21 C5 15 3 9 7 6 C10 4 12 7 13 9 C14 7 16 4 19 6 C23 9 21 15 13 21Z" fill="#E7A1B5" stroke="#9E243F" stroke-width="1.6" />
                    </svg>
                    <h2 class="font-script text-[1.8rem] leading-tight text-crimson sm:text-[2rem]">
                        {{ $invitation['love_story']['title'] }}
                    </h2>
                    <svg viewBox="0 0 26 24" class="w-5" fill="none">
                        <path d="M13 21 C5 15 3 9 7 6 C10 4 12 7 13 9 C14 7 16 4 19 6 C23 9 21 15 13 21Z" stroke="#9E243F" stroke-width="1.6" />
                    </svg>
                </div>

                {{-- Continuous Handwritten Love Story Text + Inline Washi-Taped Polaroid Photos --}}
                <div
                    data-inner-scroll
                    class="stagger-2 paper-scroll relative z-10 mt-4 max-h-[60dvh] w-full max-w-[355px] space-y-4 overflow-y-auto px-2 py-2"
                >
                    @foreach ($invitation['love_story']['blocks'] as $block)
                        @if ($block['type'] === 'photo_row' && ! empty($block['photos']))
                            @php($rowPhotos = $block['photos'])
                            @php($gridClass = count($rowPhotos) === 3 ? 'grid-cols-3 gap-2' : 'grid-cols-2 gap-2.5')
                            <div
                                data-story-photo-row
                                class="my-3 grid w-full {{ $gridClass }} items-end"
                            >
                                @foreach ($rowPhotos as $storyPhoto)
                                    <figure class="relative flex flex-col items-center">
                                        @if (! empty($storyPhoto['top_text_html']))
                                            <p
                                                data-story-photo-top-text="{{ $storyPhoto['tag'] }}"
                                                class="mb-2 max-w-full whitespace-pre-line px-1 text-center text-rose-ink {{ $storyPhoto['top_text_class'] }}"
                                            >{!! $storyPhoto['top_text_html'] !!}</p>
                                        @endif

                                        {{-- Cute Pastel Washi Tape Accent on Top --}}
                                        <span
                                            aria-hidden="true"
                                            class="pointer-events-none relative z-20 -mb-2 h-3 w-10 rounded-xs bg-blush/55 shadow-2xs"
                                            style="transform: rotate({{ $loop->even ? '3deg' : '-3deg' }});"
                                        ></span>

                                        <button
                                            type="button"
                                            data-lightbox-src="{{ $storyPhoto['url'] }}"
                                            data-lightbox-caption="{{ $storyPhoto['caption'] !== '' ? $storyPhoto['caption'] : $invitation['love_story']['title'] }}"
                                            data-story-photo-tag="{{ $storyPhoto['tag'] }}"
                                            class="gallery-frame-btn relative z-10 flex w-full cursor-pointer flex-col items-center rounded-md border border-crimson/15 bg-white p-1.5 pb-2 shadow-md"
                                            style="transform: rotate({{ $loop->even ? '1.2deg' : '-1.2deg' }});"
                                        >
                                            <img
                                                src="{{ $storyPhoto['url'] }}"
                                                alt="{{ $storyPhoto['caption'] !== '' ? $storyPhoto['caption'] : 'Foto Love Story' }}"
                                                class="mx-auto block max-h-[185px] w-full rounded-[3px] object-contain"
                                            >
                                            @if ($storyPhoto['caption'] !== '')
                                                <span class="mt-1 block font-hand text-sm leading-tight text-crimson/90">
                                                    {{ $storyPhoto['caption'] }}
                                                </span>
                                            @endif
                                        </button>
                                    </figure>
                                @endforeach
                            </div>
                        @elseif ($block['type'] === 'photo' && isset($block['photo']))
                            <figure class="relative mx-auto my-3 flex flex-col items-center">
                                @if (! empty($block['photo']['top_text_html']))
                                    <p
                                        data-story-photo-top-text="{{ $block['photo']['tag'] }}"
                                        class="mb-2 max-w-[270px] whitespace-pre-line px-1 text-center text-rose-ink {{ $block['photo']['top_text_class'] }}"
                                    >{!! $block['photo']['top_text_html'] !!}</p>
                                @endif

                                {{-- Cute Pastel Washi Tape Accent on Top --}}
                                <span
                                    aria-hidden="true"
                                    class="pointer-events-none relative z-20 -mb-2.5 h-3.5 w-14 rounded-xs bg-blush/55 shadow-2xs"
                                    style="transform: rotate({{ $loop->even ? '3deg' : '-3deg' }});"
                                ></span>

                                <button
                                    type="button"
                                    data-lightbox-src="{{ $block['photo']['url'] }}"
                                    data-lightbox-caption="{{ $block['photo']['caption'] !== '' ? $block['photo']['caption'] : $invitation['love_story']['title'] }}"
                                    data-story-photo-tag="{{ $block['photo']['tag'] }}"
                                    class="gallery-frame-btn relative z-10 inline-block max-w-[270px] cursor-pointer rounded-md border border-crimson/15 bg-white p-2 pb-2.5 shadow-md"
                                    style="transform: rotate({{ $loop->even ? '1.6deg' : '-1.6deg' }});"
                                >
                                    <img
                                        src="{{ $block['photo']['url'] }}"
                                        alt="{{ $block['photo']['caption'] !== '' ? $block['photo']['caption'] : 'Foto Love Story' }}"
                                        class="mx-auto block max-h-[220px] w-auto max-w-full rounded-[3px] object-contain"
                                    >
                                    @if ($block['photo']['caption'] !== '')
                                        <span class="mt-1.5 block font-hand text-base leading-tight text-crimson/90">
                                            {{ $block['photo']['caption'] }}
                                        </span>
                                    @endif
                                </button>
                            </figure>
                        @elseif ($block['type'] === 'text' && ! empty($block['content']))
                            <div class="whitespace-pre-line font-hand text-[1.32rem] leading-[1.65] text-rose-ink sm:text-[1.4rem]">{!! $block['html'] ?? e($block['content']) !!}</div>
                        @endif
                    @endforeach

                    <p class="stagger-3 pt-2 font-script text-xl text-crimson">
                        — {{ $invitation['couple']['short_title'] }} ♡
                    </p>
                </div>
            </section>

            {{-- ================================================================= --}}
            {{-- SCENE 5: SAVE THE DATE + CALENDAR + VENUE (Video 00:36–00:47)    --}}
            {{-- ================================================================= --}}
            <section
                data-scene="5"
                data-transition="pan-down"
                class="scene-layer flex flex-col items-center justify-center px-6 pb-20 pt-14 text-center"
            >
                {{-- Decorative Clover, Sparkles & Corner Florals matching 00:45 --}}
                <svg viewBox="0 0 40 40" class="anim-twinkle pointer-events-none absolute right-6 top-20 w-8">
                    <path d="M20 2 Q22 18 36 20 Q22 22 20 38 Q18 22 4 20 Q18 18 20 2Z" fill="#DFB04A" />
                </svg>
                <svg viewBox="0 0 40 40" class="anim-twinkle-delay pointer-events-none absolute left-5 top-[30%] w-6">
                    <path d="M20 2 Q22 18 36 20 Q22 22 20 38 Q18 22 4 20 Q18 18 20 2Z" fill="#DFB04A" />
                </svg>
                {{-- Green 3-Leaf Clover Right --}}
                <svg viewBox="0 0 48 52" class="anim-float pointer-events-none absolute right-5 top-[34%] w-8" fill="none">
                    <circle cx="24" cy="14" r="8" fill="#8DA272" />
                    <circle cx="15" cy="24" r="8" fill="#8DA272" />
                    <circle cx="33" cy="24" r="8" fill="#8DA272" />
                    <path d="M24 25 C24 36 27 42 30 48" stroke="#6E8453" stroke-width="2.2" stroke-linecap="round" />
                </svg>
                {{-- Soft Purple Blossom Bottom-Right --}}
                <svg viewBox="0 0 60 60" class="anim-sway pointer-events-none absolute bottom-20 right-4 w-12 opacity-85" fill="none">
                    <ellipse cx="30" cy="16" rx="7" ry="12" fill="#B5A4C9" stroke="#7E6B96" stroke-width="1.3" />
                    <ellipse cx="44" cy="28" rx="7" ry="12" transform="rotate(72 44 28)" fill="#B5A4C9" stroke="#7E6B96" stroke-width="1.3" />
                    <ellipse cx="38" cy="44" rx="7" ry="12" transform="rotate(144 38 44)" fill="#B5A4C9" stroke="#7E6B96" stroke-width="1.3" />
                    <ellipse cx="22" cy="44" rx="7" ry="12" transform="rotate(-144 22 44)" fill="#B5A4C9" stroke="#7E6B96" stroke-width="1.3" />
                    <ellipse cx="16" cy="28" rx="7" ry="12" transform="rotate(-72 16 28)" fill="#B5A4C9" stroke="#7E6B96" stroke-width="1.3" />
                    <circle cx="30" cy="30" r="5" fill="#DFB04A" />
                </svg>

                {{-- Cupid Arrow + "Save the Date" Heading --}}
                <div class="stagger-1 relative flex items-center justify-center gap-1">
                    <svg viewBox="0 0 54 40" class="-mr-2 w-12" fill="none">
                        <path d="M5 10 L46 31" stroke="#9E243F" stroke-width="1.8" stroke-linecap="round" />
                        <path d="M5 10 L14 8 M5 10 L9 18" stroke="#9E243F" stroke-width="1.6" stroke-linecap="round" />
                        <path d="M46 31 L39 32 M46 31 L43 24" stroke="#9E243F" stroke-width="1.6" stroke-linecap="round" />
                        <path d="M26 26 C20 21 18 15 22 13 C25 11 27 14 27 16 C28 13 31 11 33 13 C36 15 34 21 26 26Z" fill="#FAF5E6" stroke="#9E243F" stroke-width="1.8" />
                    </svg>
                    <h2 class="font-script text-[2.1rem] leading-tight text-crimson">
                        Save<br><span class="-mt-1 block text-[1.95rem]">the Date</span>
                    </h2>
                    <svg viewBox="0 0 26 26" class="-ml-1 -mt-6 w-6" fill="none">
                        <path d="M13 22 C6 16 4 10 8 7 C11 5 13 8 13 10 C14 7 17 5 19 7 C22 10 20 16 13 22Z" stroke="#9E243F" stroke-width="1.8" />
                    </svg>
                </div>

                {{-- Live Countdown Pill --}}
                <p
                    id="wedding-countdown"
                    data-target="{{ $invitation['event']['iso_datetime'] }}"
                    class="stagger-1 mt-2 rounded-full border border-crimson/18 bg-white/60 px-3.5 py-0.5 font-hand text-base font-semibold text-rose-ink"
                >
                    Menghitung hari...
                </p>

                {{-- Mini 7-Day Calendar Strip with Hand-Drawn Red Heart on Wedding Day --}}
                <div class="stagger-2 mt-5 w-full max-w-[360px]">
                    <p class="font-hand text-xl font-bold tracking-[0.28em] text-[#5B5B5B]">
                        {{ $invitation['event']['month_year'] }}
                    </p>
                    <div class="mt-2.5 grid grid-cols-7 items-center border-t border-[#7B7B7B]/45 pt-2.5">
                        @foreach ($invitation['event']['week_days'] as $item)
                            @php($isHighlight = $item['date'] === $invitation['event']['highlight_day'])
                            <div class="relative flex flex-col items-center py-1">
                                <span class="font-hand text-sm {{ $isHighlight ? 'font-bold text-crimson' : 'text-[#666]' }}">
                                    {{ $item['day'] }}
                                </span>
                                <span class="relative mt-0.5 flex h-10 w-10 items-center justify-center font-hand text-xl {{ $isHighlight ? 'font-bold text-crimson' : 'text-[#555]' }}">
                                    @if ($isHighlight)
                                        <svg viewBox="0 0 48 46" class="anim-heart-circle pointer-events-none absolute inset-0 h-full w-full" fill="none">
                                            <path d="M24 41 C9 30 4 19 9 11 C13 4 21 6 24 12 C27 6 35 4 39 11 C44 19 39 30 24 41Z" stroke="#C8344E" stroke-width="2.1" stroke-linecap="round" />
                                        </svg>
                                    @endif
                                    <span class="relative z-10">{{ $item['date'] }}</span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Two-Column Schedule Separated by Hand-Drawn Crimson Ribbon Bow --}}
                <div class="stagger-3 mt-6 grid w-full max-w-[350px] grid-cols-[1fr_auto_1fr] items-center gap-2">
                    <div>
                        <p class="font-hand text-lg font-bold tracking-widest text-gold-ink">{{ $invitation['event']['akad_label'] }}</p>
                        <p class="mt-0.5 font-hand text-xl font-semibold text-gold-ink">
                            {{ $invitation['event']['akad_time'] }}
                        </p>
                    </div>

                    {{-- Center Crimson Ribbon Bow --}}
                    <svg viewBox="0 0 64 56" class="w-14" fill="none">
                        <path d="M32 22 C20 8 6 12 10 24 C13 33 24 29 32 22Z" stroke="#9E243F" stroke-width="2.1" />
                        <path d="M32 22 C44 8 58 12 54 24 C51 33 40 29 32 22Z" stroke="#9E243F" stroke-width="2.1" />
                        <path d="M30 24 C26 36 22 44 18 52" stroke="#9E243F" stroke-width="2.1" stroke-linecap="round" />
                        <path d="M34 24 C38 36 42 44 46 52" stroke="#9E243F" stroke-width="2.1" stroke-linecap="round" />
                    </svg>

                    <div>
                        <p class="font-hand text-lg font-bold tracking-widest text-gold-ink">{{ $invitation['event']['reception_label'] }}</p>
                        <p class="mt-0.5 font-hand text-xl font-semibold text-gold-ink">
                            {{ $invitation['event']['reception_time'] }}
                        </p>
                    </div>
                </div>

                {{-- House-Heart Venue Icon + Venue Name + Address --}}
                <div class="stagger-4 mt-6 flex flex-col items-center">
                    <svg viewBox="0 0 54 48" class="w-11" fill="none">
                        <path d="M7 24 L27 7 L47 24" stroke="#7A7A7A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M13 21 L13 42 L41 42 L41 21" stroke="#7A7A7A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M27 36 C22 32 21 28 24 26 C26 25 27 27 27 28 C27 27 28 25 30 26 C33 28 32 32 27 36Z" stroke="#9E243F" stroke-width="1.6" />
                    </svg>
                    <h3 class="mt-1.5 font-script text-2xl text-crimson">
                        {{ $invitation['venue']['name'] }}
                    </h3>
                    <p class="mt-1.5 max-w-[270px] font-hand text-lg leading-snug text-gold-ink">
                        {{ $invitation['venue']['address'] }}
                    </p>

                    <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                        <a
                            href="{{ $invitation['venue']['maps_url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 rounded-full border border-crimson/30 bg-white/75 px-3.5 py-1.5 text-xs font-medium text-crimson shadow-xs transition hover:bg-crimson hover:text-paper"
                        >
                            <span>📍 Google Maps</span>
                        </a>
                        <a
                            href="{{ route('invitation.calendar') }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-gold-ink/35 bg-white/75 px-3.5 py-1.5 text-xs font-medium text-gold-ink shadow-xs transition hover:bg-gold-ink hover:text-paper"
                        >
                            <span>📅 Simpan Kalender</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- ================================================================= --}}
            {{-- SCENE 6: WEDDING GIFT & ENVELOPE (Video 00:48–00:53)             --}}
            {{-- ================================================================= --}}
            <section
                data-scene="6"
                data-transition="zoom-pan-right"
                class="scene-layer flex flex-col items-center justify-between px-6 pb-20 pt-12 text-center"
            >
                {{-- Top Flowing Hand-Sketched Ribbon Bow (exact 00:49 visual) --}}
                <svg viewBox="0 0 380 95" class="pointer-events-none -mt-1 w-full max-w-[380px]" fill="none">
                    <path d="M8 22 C86 64 166 56 238 22" stroke="#5A454B" stroke-width="1.8" stroke-linecap="round" />
                    <path d="M12 31 C88 70 168 62 240 28" stroke="#5A454B" stroke-width="1.2" opacity="0.6" stroke-linecap="round" />
                    <path d="M240 25 C212 4 190 12 204 28 C214 38 232 32 240 25Z" stroke="#5A454B" stroke-width="1.8" fill="#FAF5E6" />
                    <path d="M244 25 C276 4 304 16 288 32 C276 42 256 33 244 25Z" stroke="#5A454B" stroke-width="1.8" fill="#FAF5E6" />
                    <path d="M248 28 C306 50 352 72 368 94" stroke="#5A454B" stroke-width="1.8" stroke-linecap="round" />
                    <path d="M245 34 C298 56 340 76 356 95" stroke="#5A454B" stroke-width="1.1" opacity="0.55" stroke-linecap="round" />
                </svg>

                {{-- Center Tilted Gift Box + Heart Envelope + Blessing Copy --}}
                <div class="relative z-10 flex flex-col items-center">
                    {{-- Gift Box & Envelope SVG --}}
                    <svg viewBox="0 0 280 125" class="stagger-1 w-64 overflow-visible" fill="none">
                        {{-- Sparkles --}}
                        <path class="anim-twinkle" d="M238 56 Q241 68 252 71 Q241 74 238 86 Q235 74 224 71 Q235 68 238 56Z" fill="#DFB04A" />
                        <path class="anim-twinkle-delay" d="M28 54 L36 62 M36 54 L28 62 M32 52 L32 64" stroke="#D15472" stroke-width="1.8" stroke-linecap="round" />
                        <path class="anim-twinkle" d="M104 10 L110 16 M110 10 L104 16 M107 8 L107 18" stroke="#D15472" stroke-width="1.6" stroke-linecap="round" />

                        {{-- Tilted Gift Box --}}
                        <g transform="translate(52, 26) rotate(-13)">
                            <rect x="0" y="0" width="76" height="72" rx="2" fill="#FAF5E6" stroke="#80676E" stroke-width="1.7" />
                            <line x1="38" y1="0" x2="38" y2="72" stroke="#D96584" stroke-width="3" />
                            <line x1="0" y1="36" x2="76" y2="36" stroke="#D96584" stroke-width="3" />
                            <path d="M38 36 C25 22 14 26 20 36 C25 44 33 40 38 36Z" stroke="#D96584" stroke-width="2" fill="#FAF5E6" />
                            <path d="M38 36 C51 22 62 26 56 36 C51 44 43 40 38 36Z" stroke="#D96584" stroke-width="2" fill="#FAF5E6" />
                            <path d="M38 36 L28 54 M38 36 L48 54" stroke="#D96584" stroke-width="1.9" stroke-linecap="round" />
                        </g>

                        {{-- Tilted Love Envelope --}}
                        <g transform="translate(142, 34) rotate(5)">
                            <rect x="0" y="0" width="84" height="58" rx="3" fill="#FAF5E6" stroke="#A6485D" stroke-width="1.8" />
                            <path d="M2 2 L42 32 L82 2" stroke="#A6485D" stroke-width="1.7" stroke-linejoin="round" />
                            {{-- Heart Wax Seal --}}
                            <path d="M42 38 C36 33 34 28 38 26 C40 25 42 27 42 29 C42 27 44 25 46 26 C50 28 48 33 42 38Z" fill="#FAF5E6" stroke="#C8344E" stroke-width="1.8" />
                            {{-- Cute Green Stamp --}}
                            <rect x="64" y="37" width="12" height="14" rx="1.5" stroke="#8DA272" stroke-width="1.4" stroke-dasharray="2 1.5" />
                        </g>
                    </svg>

                    <div class="stagger-2 mt-2 max-w-[300px] space-y-2 font-hand text-[1.28rem] leading-snug text-rose-ink">
                        <p>Sharing the joy with you is our greatest gift.</p>
                        <p>{{ $invitation['gift_message'] }}</p>
                        <p class="font-semibold text-crimson">Thank you ♡</p>
                    </div>

                    <div class="stagger-3 mt-4 flex flex-wrap items-center justify-center gap-2">
                        <button
                            type="button"
                            data-open-modal="gift-modal"
                            class="cursor-pointer rounded-full border border-crimson bg-crimson px-4 py-1.5 font-hand text-lg font-semibold text-paper shadow-xs transition hover:bg-crimson-soft"
                        >
                            🎁 Amplop Digital
                        </button>
                        <button
                            type="button"
                            data-open-modal="wishes-modal"
                            class="cursor-pointer rounded-full border border-crimson/35 bg-white/80 px-4 py-1.5 font-hand text-lg font-semibold text-crimson shadow-xs transition hover:bg-crimson/10"
                        >
                            💌 Kirim Ucapan
                        </button>
                    </div>
                </div>

                {{-- Bottom Corner Props: Lit Taper Candles (Left) + Ribbon Glass Bottle (Right) --}}
                <div class="pointer-events-none flex w-full items-end justify-between px-1">
                    {{-- Two Lit Taper Candles --}}
                    <svg viewBox="0 0 95 110" class="w-20" fill="none">
                        {{-- Left Flame --}}
                        <path class="anim-flame" d="M28 18 C32 25 32 32 28 34 C24 32 24 25 28 18Z" fill="#F2B830" />
                        <rect x="25" y="34" width="6" height="52" rx="2" fill="#F5D372" stroke="#C8932B" stroke-width="1.2" />
                        <path d="M18 86 L38 86 L33 96 L36 106 L20 106 L23 96 Z" fill="#A6485D" stroke="#7A2D40" stroke-width="1.3" />

                        {{-- Right Taller Candle --}}
                        <path class="anim-flame" style="animation-delay: -0.5s;" d="M58 6 C62 13 62 20 58 22 C54 20 54 13 58 6Z" fill="#F2B830" />
                        <rect x="55" y="22" width="6" height="64" rx="2" fill="#F5D372" stroke="#C8932B" stroke-width="1.2" />
                        <path d="M48 86 L68 86 L63 96 L66 106 L50 106 L53 96 Z" fill="#A6485D" stroke="#7A2D40" stroke-width="1.3" />
                    </svg>

                    {{-- Glass Bottle Tied with Pink Ribbon --}}
                    <svg viewBox="0 0 90 115" class="w-20" fill="none">
                        <path d="M42 14 L52 14 L52 38 C64 44 68 56 68 72 L68 102 C68 107 62 110 47 110 C32 110 26 107 26 102 L26 72 C26 56 30 44 42 38 Z" fill="#E8CF78" fill-opacity="0.55" stroke="#8F6E32" stroke-width="1.8" />
                        <rect x="41" y="10" width="12" height="6" rx="2" fill="#C9A255" stroke="#8F6E32" stroke-width="1.4" />
                        {{-- Pink Ribbon Bow on Neck --}}
                        <path d="M47 36 C34 28 24 32 29 40 C34 46 42 40 47 36Z" stroke="#C84064" stroke-width="2" fill="#F4C2CF" />
                        <path d="M47 36 C60 28 70 32 65 40 C60 46 52 40 47 36Z" stroke="#C84064" stroke-width="2" fill="#F4C2CF" />
                        <path d="M46 39 C40 54 34 68 28 78 M48 39 C54 54 60 66 64 78" stroke="#C84064" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div>
            </section>

            {{-- ================================================================= --}}
            {{-- SCENE 7: PHOTO GALLERY WALL & CLOSING (Video 00:54–01:00)        --}}
            {{-- ================================================================= --}}
            <section
                data-scene="7"
                data-transition="pan-right"
                class="scene-layer flex flex-col items-center justify-between px-4 pb-20 pt-14 text-center"
            >
                {{-- Top-Left Sketch Ribbon + Top-Right Bold Pink Starburst (matching 00:59!) --}}
                <svg viewBox="0 0 140 60" class="pointer-events-none absolute left-3 top-12 w-32 opacity-80" fill="none">
                    <path d="M60 26 C38 8 18 14 26 28 C32 38 50 32 60 26Z" stroke="#5A454B" stroke-width="1.6" />
                    <path d="M62 26 C84 8 106 16 96 30 C88 40 72 33 62 26Z" stroke="#5A454B" stroke-width="1.6" />
                    <path d="M58 29 C40 46 22 52 8 56 M66 29 C86 44 110 46 132 36" stroke="#5A454B" stroke-width="1.5" stroke-linecap="round" />
                </svg>

                <svg viewBox="0 0 80 80" class="anim-sway pointer-events-none absolute right-2 top-14 w-16 opacity-90" fill="none">
                    <path d="M40 8 L40 72 M12 24 L68 56 M66 20 L14 60" stroke="#DE6A88" stroke-width="8" stroke-linecap="round" />
                </svg>

                {{-- Dynamic Adaptive Gallery Wall (1–3 photos = full 1 page no scroll; 4+ photos = adaptive scrollable masonry) --}}
                @php($galleryCount = count($invitation['gallery']))
                @if ($galleryCount === 0)
                    <div class="stagger-1 relative z-10 flex flex-1 items-center justify-center px-4">
                        <p class="rounded-2xl border border-dashed border-crimson/25 bg-white/60 px-6 py-4 font-hand text-xl text-rose-ink">
                            Momen bahagia kami akan segera hadir di sini ♡
                        </p>
                    </div>
                @elseif ($galleryCount <= 3)
                    <div class="stagger-1 relative z-10 mt-5 flex w-full max-w-[375px] flex-1 flex-col items-center justify-center gap-3.5">
                        @if ($galleryCount === 1 || $galleryCount === 3)
                            @php($heroPhoto = $invitation['gallery'][0])
                            <div class="flex w-full flex-col items-center">
                                @if ($heroPhoto['frame'] === 'olive-wide')
                                    <svg viewBox="0 0 140 20" class="mx-auto -mb-1 w-28" fill="none">
                                        <circle cx="70" cy="4" r="3" fill="#8DA272" />
                                        <path d="M70 5 L28 19 M70 5 L112 19" stroke="#8DA272" stroke-width="1.6" />
                                    </svg>
                                @endif
                                <button
                                    type="button"
                                    data-lightbox-src="{{ $heroPhoto['src'] }}"
                                    data-lightbox-caption="{{ $heroPhoto['caption'] }}"
                                    data-orientation="{{ $heroPhoto['resolved_orientation'] }}"
                                    class="gallery-frame-btn cursor-pointer {{ $heroPhoto['frame_class'] }}"
                                    style="transform: rotate({{ $heroPhoto['frame_rotation'] }});"
                                >
                                    <img src="{{ $heroPhoto['src'] }}" alt="{{ $heroPhoto['caption'] }}" loading="lazy" decoding="async" class="{{ $heroPhoto['img_class'] }}">
                                </button>
                            </div>
                        @endif

                        @if ($galleryCount >= 2)
                            <div class="grid w-full grid-cols-2 items-center justify-items-center gap-3.5">
                                @foreach ($galleryCount === 3 ? array_slice($invitation['gallery'], 1, 2) : $invitation['gallery'] as $photo)
                                    <div class="flex w-full flex-col items-center justify-center">
                                        @if ($photo['frame'] === 'olive-wide')
                                            <svg viewBox="0 0 140 18" class="mx-auto -mb-1 w-24" fill="none">
                                                <circle cx="70" cy="4" r="3" fill="#8DA272" />
                                                <path d="M70 5 L28 17 M70 5 L112 17" stroke="#8DA272" stroke-width="1.6" />
                                            </svg>
                                        @endif
                                        <button
                                            type="button"
                                            data-lightbox-src="{{ $photo['src'] }}"
                                            data-lightbox-caption="{{ $photo['caption'] }}"
                                            data-orientation="{{ $photo['resolved_orientation'] }}"
                                            class="gallery-frame-btn cursor-pointer {{ $photo['frame_class'] }}"
                                            style="transform: rotate({{ $photo['frame_rotation'] }});"
                                        >
                                            <img src="{{ $photo['src'] }}" alt="{{ $photo['caption'] }}" loading="lazy" decoding="async" class="{{ $photo['img_class'] }}">
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div
                        data-inner-scroll
                        class="stagger-1 paper-scroll relative z-10 mt-5 w-full max-w-[385px] flex-1 overflow-y-auto px-1 pb-2 pt-2"
                    >
                        <div class="columns-2 gap-3">
                            @foreach ($invitation['gallery'] as $photo)
                                <div class="mb-3.5 break-inside-avoid pt-1 text-center">
                                    @if ($photo['frame'] === 'olive-wide')
                                        <svg viewBox="0 0 140 20" class="mx-auto -mb-1 w-24" fill="none">
                                            <circle cx="70" cy="4" r="3" fill="#8DA272" />
                                            <path d="M70 5 L28 19 M70 5 L112 19" stroke="#8DA272" stroke-width="1.6" />
                                        </svg>
                                    @endif
                                    <button
                                        type="button"
                                        data-lightbox-src="{{ $photo['src'] }}"
                                        data-lightbox-caption="{{ $photo['caption'] }}"
                                        data-orientation="{{ $photo['resolved_orientation'] }}"
                                        class="gallery-frame-btn cursor-pointer {{ $photo['frame_class'] }}"
                                        style="transform: rotate({{ $photo['frame_rotation'] }});"
                                    >
                                        <img src="{{ $photo['src'] }}" alt="{{ $photo['caption'] }}" loading="lazy" decoding="async" class="{{ $photo['img_class'] }}">
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Closing Script + Scented Candle Jar Doodle + Replay/Wishes CTAs --}}
                <div class="stagger-2 relative mt-4 flex w-full flex-col items-center">
                    {{-- Left Gold Sparkle --}}
                    <svg viewBox="0 0 40 40" class="anim-twinkle pointer-events-none absolute -top-2 left-3 w-9">
                        <path d="M20 2 Q22 18 36 20 Q22 22 20 38 Q18 22 4 20 Q18 18 20 2Z" fill="#DFB04A" />
                    </svg>

                    {{-- Right Cute Scented Candle Jar Doodle (exact video 01:00 touch!) --}}
                    <svg viewBox="0 0 64 78" class="anim-float-slow pointer-events-none absolute -bottom-1 right-2 w-12 opacity-90" fill="none">
                        <rect x="12" y="16" width="40" height="52" rx="7" fill="#FAF5E6" stroke="#6E575D" stroke-width="1.8" />
                        <ellipse cx="32" cy="18" rx="18" ry="5" fill="#F2E9D3" stroke="#6E575D" stroke-width="1.6" />
                        <path class="anim-flame" d="M32 4 C35 9 35 14 32 16 C29 14 29 9 32 4Z" fill="#EBB434" />
                        <rect x="20" y="32" width="24" height="22" rx="2" stroke="#6E575D" stroke-width="1.2" />
                        <line x1="25" y1="40" x2="39" y2="40" stroke="#9E243F" stroke-width="1.2" />
                        <line x1="27" y1="46" x2="37" y2="46" stroke="#9E243F" stroke-width="1.1" />
                    </svg>

                    <p class="font-hand text-2xl font-medium text-gold-ink">
                        {{ $invitation['couple']['closing_line_1'] }}
                    </p>
                    <h2 class="font-script text-2xl text-crimson sm:text-[1.75rem]">
                        {{ $invitation['couple']['closing_line_2'] }}
                    </h2>

                    <div class="mt-3.5 flex flex-wrap items-center justify-center gap-2">
                        <button
                            type="button"
                            data-open-modal="wishes-modal"
                            class="cursor-pointer rounded-full border border-crimson bg-crimson px-4 py-1.5 font-hand text-base font-semibold text-paper shadow-xs transition hover:bg-crimson-soft"
                        >
                            Tulis Ucapan &amp; RSVP ♡
                        </button>
                        <button
                            id="btn-replay-story"
                            type="button"
                            class="cursor-pointer rounded-full border border-crimson/30 bg-white/80 px-3.5 py-1.5 font-hand text-base font-semibold text-crimson shadow-xs transition hover:bg-crimson/10"
                        >
                            ↺ Putar Ulang
                        </button>
                    </div>
                </div>
            </section>

            {{-- Floating Minimal Bottom Story Navigation Bar (Cinema Mode Only) --}}
            <nav
                aria-label="Navigasi cerita undangan"
                class="scroll-hide absolute bottom-3 left-3 right-3 z-30 flex items-center justify-between rounded-full border border-crimson/15 bg-paper/92 px-3 py-2 shadow-sm backdrop-blur-xs"
            >
                <button
                    id="btn-prev-beat"
                    type="button"
                    aria-label="Bab sebelumnya"
                    class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full text-crimson transition hover:bg-crimson/10"
                >
                    ←
                </button>

                <div class="flex flex-col items-center gap-1">
                    <div id="story-dots" class="flex items-center gap-1.5"></div>
                    <span id="story-beat-label" class="text-[11px] tracking-wide text-rose-ink">1/10 · Sampul</span>
                </div>

                <button
                    id="btn-next-beat"
                    type="button"
                    aria-label="Bab berikutnya"
                    class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full text-crimson transition hover:bg-crimson/10"
                >
                    →
                </button>
            </nav>
        </main>
    </div>

    {{-- ===================================================================== --}}
    {{-- MODAL 1: AMPLOP DIGITAL / WEDDING GIFT                                --}}
    {{-- ===================================================================== --}}
    <div id="gift-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#3C2229]/45 p-4 backdrop-blur-xs flex">
        <div class="storybook-paper relative w-full max-w-sm rounded-3xl border border-crimson/20 p-6 shadow-2xl">
            <button type="button" data-close-modal aria-label="Tutup" class="absolute right-4 top-4 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-crimson hover:bg-crimson/10">✕</button>

            <p class="text-xs tracking-[0.2em] text-gold-ink uppercase">Wedding Gift</p>
            <h3 class="mt-1 font-script text-2xl text-crimson">Amplop Digital</h3>
            <p class="mt-2 text-sm leading-relaxed text-rose-ink">
                Doa restu Bapak/Ibu/Saudara/i adalah hadiah terindah bagi kami. Bila berkenan memberi tanda kasih, dapat melalui rekening berikut:
            </p>

            <div class="mt-4 space-y-3">
                @foreach ($invitation['gifts'] as $gift)
                    <div class="rounded-2xl border border-crimson/15 bg-white/75 p-4 shadow-xs">
                        <div class="flex items-center justify-between">
                            <span class="rounded-full bg-crimson/10 px-2.5 py-0.5 text-xs font-bold text-crimson">{{ $gift['bank'] }}</span>
                            <button
                                type="button"
                                data-copy-text="{{ $gift['number'] }}"
                                class="cursor-pointer rounded-full border border-crimson/25 px-3 py-1 text-xs font-medium text-crimson transition hover:bg-crimson hover:text-paper"
                            >
                                Salin Nomor
                            </button>
                        </div>
                        <p class="mt-2.5 font-hand text-2xl font-bold tracking-wider text-crimson">{{ $gift['number'] }}</p>
                        <p class="text-xs text-gold-ink">a.n. {{ $gift['holder'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- MODAL 2: BUKU TAMU, DOA & RSVP (Real Laravel + SQLite Endpoint)       --}}
    {{-- ===================================================================== --}}
    <div id="wishes-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#3C2229]/45 p-4 backdrop-blur-xs flex">
        <div class="storybook-paper relative flex max-h-[88dvh] w-full max-w-md flex-col rounded-3xl border border-crimson/20 p-5 shadow-2xl">
            <button type="button" data-close-modal aria-label="Tutup" class="absolute right-4 top-4 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-crimson hover:bg-crimson/10">✕</button>

            <p class="text-xs tracking-[0.2em] text-gold-ink uppercase">RSVP &amp; Guestbook</p>
            <h3 class="mt-1 font-script text-2xl text-crimson">Ucapan &amp; Doa</h3>

            <form id="wish-form" action="{{ route('invitation.wishes.store') }}" method="POST" class="mt-3 space-y-2.5">
                @csrf
                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                    <input
                        type="text"
                        name="guest_name"
                        value="{{ $guestName ?? '' }}"
                        required
                        placeholder="Nama kamu..."
                        class="w-full rounded-xl border border-crimson/20 bg-white/80 px-3.5 py-2 text-sm text-crimson placeholder:text-rose-ink/55 focus:border-crimson focus:outline-none"
                    >
                    <div class="flex gap-2">
                        <select
                            name="attendance"
                            class="w-full rounded-xl border border-crimson/20 bg-white/80 px-3 py-2 text-sm text-crimson focus:border-crimson focus:outline-none"
                        >
                            <option value="hadir">Hadir</option>
                            <option value="ragu">Masih Ragu</option>
                            <option value="berhalangan">Berhalangan</option>
                        </select>
                        <select
                            name="guest_count"
                            aria-label="Jumlah tamu"
                            class="w-20 rounded-xl border border-crimson/20 bg-white/80 px-2 py-2 text-sm text-crimson focus:border-crimson focus:outline-none"
                        >
                            <option value="1">1 org</option>
                            <option value="2">2 org</option>
                            <option value="3">3 org</option>
                            <option value="4">4 org</option>
                        </select>
                    </div>
                </div>

                <textarea
                    name="message"
                    rows="2"
                    required
                    placeholder="Tulis doa & ucapan terbaik untuk {{ $invitation['couple']['short_title'] }}..."
                    class="w-full rounded-xl border border-crimson/20 bg-white/80 px-3.5 py-2 text-sm text-crimson placeholder:text-rose-ink/55 focus:border-crimson focus:outline-none"
                ></textarea>

                <div id="wish-feedback" class="hidden"></div>

                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-full bg-crimson py-2 font-hand text-lg font-semibold text-paper shadow-xs transition hover:bg-crimson-soft"
                >
                    Kirim Ucapan &amp; RSVP ♡
                </button>
            </form>

            {{-- Scrollable Guestbook List --}}
            <div id="wishes-list" class="paper-scroll mt-4 flex-1 space-y-2.5 overflow-y-auto pr-1">
                @foreach ($wishes as $wish)
                    <article class="rounded-2xl border border-crimson/12 bg-white/65 p-3.5 shadow-xs">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="font-hand text-xl font-bold text-crimson">{{ $wish->guest_name }}</h4>
                            <span class="rounded-full px-2.5 py-0.5 text-xs {{ $wish->attendanceBadgeClass() }}">
                                {{ $wish->attendanceLabel() }} · {{ $wish->guest_count }} org
                            </span>
                        </div>
                        <p class="mt-1.5 text-sm leading-relaxed text-rose-ink">{{ $wish->message }}</p>
                        <p class="mt-1.5 text-[11px] text-gold-ink">{{ $wish->created_at?->diffForHumans() }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- MODAL 3: GALLERY LIGHTBOX                                             --}}
    {{-- ===================================================================== --}}
    <div id="gallery-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#2A171C]/80 p-5 backdrop-blur-xs flex">
        <div class="relative flex max-w-md flex-col items-center">
            <button type="button" data-close-modal aria-label="Tutup foto" class="mb-3 self-end rounded-full bg-paper/90 px-3 py-1 text-xs font-semibold text-crimson hover:bg-paper">Tutup ✕</button>
            <img id="lightbox-image" src="" alt="Preview foto galeri" class="max-h-[75dvh] rounded-2xl border-4 border-paper object-contain shadow-2xl">
            <p id="lightbox-caption" class="mt-3 font-hand text-2xl text-paper"></p>
        </div>
    </div>
</body>
</html>
