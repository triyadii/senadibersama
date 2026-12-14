{{-- Hand-drawn symmetrical crimson line-art doves carrying ribbon & golden wedding rings --}}
<svg viewBox="0 0 360 220" class="mx-auto w-full max-w-[330px] overflow-visible" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Dua merpati membawa pita dan cincin emas">
    <defs>
        <linearGradient id="goldRingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#F6D87B" />
            <stop offset="48%" stop-color="#DDA237" />
            <stop offset="100%" stop-color="#B87D1F" />
        </linearGradient>
    </defs>

    {{-- Decorative top flower & gold sparkle --}}
    <g class="anim-twinkle" transform="translate(174, 24)">
        <path d="M0 -8 C2 -3 5 -2 8 0 C3 2 2 5 0 8 C-2 3 -5 2 -8 0 C-3 -2 -2 -5 0 -8Z" fill="none" stroke="#9E243F" stroke-width="1.2" opacity="0.7" />
        <circle cx="0" cy="0" r="1.5" fill="#D5A33E" />
    </g>
    <path class="anim-twinkle-delay" d="M266 18 Q269 30 278 33 Q269 36 266 48 Q263 36 254 33 Q263 30 266 18Z" fill="#DFB04A" />

    {{-- Left Dove --}}
    <g class="anim-dove-left">
        {{-- Back wing --}}
        <path d="M98 76 C84 52 58 34 38 30 C44 46 53 60 66 72 C52 67 36 65 24 68 C39 78 58 84 74 88" stroke="#9E243F" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" />
        {{-- Main body & head --}}
        <path d="M74 88 C62 104 60 124 72 138 C86 152 114 146 130 126 C140 113 144 97 142 86 C141 78 134 73 126 75 C119 77 115 83 112 88 C105 84 99 79 98 76" fill="#FAF5E6" stroke="#9E243F" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
        {{-- Tail feathers --}}
        <path d="M72 138 L46 154 C54 156 63 155 71 150 L56 164 C66 162 76 157 83 148" stroke="#9E243F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        {{-- Front wing detail --}}
        <path d="M110 92 C92 70 67 52 46 47 C54 63 66 77 82 88 C70 84 56 83 45 86 C60 95 79 102 98 103" fill="#FAF5E6" stroke="#9E243F" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" />
        {{-- Beak & eye --}}
        <path d="M142 84 L152 87 L142 91" stroke="#9E243F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        <circle cx="133" cy="83" r="1.8" fill="#9E243F" />
    </g>

    {{-- Right Dove (mirrored organically) --}}
    <g class="anim-dove-right">
        {{-- Back wing --}}
        <path d="M262 76 C276 52 302 34 322 30 C316 46 307 60 294 72 C308 67 324 65 336 68 C321 78 302 84 286 88" stroke="#9E243F" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" />
        {{-- Main body & head --}}
        <path d="M286 88 C298 104 300 124 288 138 C274 152 246 146 230 126 C220 113 216 97 218 86 C219 78 226 73 234 75 C241 77 245 83 248 88 C255 84 261 79 262 76" fill="#FAF5E6" stroke="#9E243F" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
        {{-- Tail feathers --}}
        <path d="M288 138 L314 154 C306 156 297 155 289 150 L304 164 C294 162 284 157 277 148" stroke="#9E243F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        {{-- Front wing detail --}}
        <path d="M250 92 C268 70 293 52 314 47 C306 63 294 77 278 88 C290 84 304 83 315 86 C300 95 281 102 262 103" fill="#FAF5E6" stroke="#9E243F" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" />
        {{-- Beak & eye --}}
        <path d="M218 84 L208 87 L218 91" stroke="#9E243F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        <circle cx="227" cy="83" r="1.8" fill="#9E243F" />
    </g>

    {{-- Flowing Ribbons from Beaks to Rings + Loose Tails --}}
    <g>
        {{-- Left ribbon trailing down --}}
        <path d="M150 88 C134 114 112 146 86 168 C94 172 103 173 111 168 C128 148 141 118 153 91" stroke="#9E243F" stroke-width="1.8" stroke-linecap="round" fill="none" />
        {{-- Left ribbon holding ring --}}
        <path d="M150 88 C163 94 167 118 168 140" stroke="#9E243F" stroke-width="1.9" stroke-linecap="round" />
        <path d="M153 89 C168 92 175 116 175 140" stroke="#9E243F" stroke-width="1.6" stroke-linecap="round" />

        {{-- Right ribbon trailing down --}}
        <path d="M210 88 C226 114 248 146 274 168 C266 172 257 173 249 168 C232 148 219 118 207 91" stroke="#9E243F" stroke-width="1.8" stroke-linecap="round" fill="none" />
        {{-- Right ribbon holding ring --}}
        <path d="M210 88 C197 94 193 118 192 140" stroke="#9E243F" stroke-width="1.9" stroke-linecap="round" />
        <path d="M207 89 C192 92 185 116 185 140" stroke="#9E243F" stroke-width="1.6" stroke-linecap="round" />
    </g>

    {{-- Intertwined Golden Wedding Rings with Couple Initials --}}
    <g class="anim-ring-sway" transform="translate(180, 146)">
        {{-- Left gold ring --}}
        <g transform="translate(-10, 4) rotate(-14)">
            <ellipse cx="0" cy="0" rx="13" ry="16" stroke="url(#goldRingGrad)" stroke-width="5.2" fill="none" />
            <ellipse cx="-1" cy="-1" rx="13" ry="16" stroke="#FFF4C2" stroke-width="1.1" opacity="0.65" fill="none" />
            <text x="-3" y="4" fill="#8C5911" font-size="9" font-family="'Cormorant Garamond', serif" font-weight="700">{{ $ringLeft }}</text>
        </g>
        {{-- Right gold ring --}}
        <g transform="translate(10, 4) rotate(14)">
            <ellipse cx="0" cy="0" rx="13" ry="16" stroke="url(#goldRingGrad)" stroke-width="5.2" fill="none" />
            <ellipse cx="1" cy="-1" rx="13" ry="16" stroke="#FFF4C2" stroke-width="1.1" opacity="0.65" fill="none" />
            <text x="-3" y="4" fill="#8C5911" font-size="9" font-family="'Cormorant Garamond', serif" font-weight="700">{{ $ringRight }}</text>
        </g>
    </g>
</svg>

