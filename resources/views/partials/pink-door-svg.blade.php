{{-- Interactive Classical Archway with 3D Opening Pink Door, Potted Topiaries, and Ginger Cat --}}
<div id="pink-door-portal" class="pink-door-perspective relative mx-auto w-full max-w-[340px] select-none">
    <svg viewBox="0 0 360 365" class="w-full overflow-visible" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Pintu lengkung merah muda dengan kucing oranye di tangga">
        <defs>
            <linearGradient id="warmInteriorGlow" x1="50%" y1="0%" x2="50%" y2="100%">
                <stop offset="0%" stop-color="#FFF9E8" />
                <stop offset="65%" stop-color="#FCE4EC" />
                <stop offset="100%" stop-color="#F2B8C9" />
            </linearGradient>
            <linearGradient id="pinkDoorPaint" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#EEB2C2" />
                <stop offset="100%" stop-color="#DE95AA" />
            </linearGradient>
        </defs>

        {{-- Floating Hearts & Sparkles above doorway --}}
        <g class="anim-float" transform="translate(92, 16)">
            <path d="M8 14 C2 9 0 4 4 2 C7 0 9 3 9 5 C10 2 13 0 15 2 C18 4 16 9 8 14Z" fill="#9E243F" />
            <path d="M22 22 C18 18 17 15 19 13 C21 12 22 14 23 15 C24 13 26 12 27 14 C29 16 27 19 22 22Z" stroke="#9E243F" stroke-width="1.5" fill="none" />
        </g>
        <path class="anim-twinkle" d="M286 38 Q290 52 302 56 Q290 60 286 74 Q282 60 270 56 Q282 52 286 38Z" fill="#DFB04A" />

        {{-- Left Potted Topiary Tree --}}
        <g class="anim-sway" style="transform-origin: 48px 312px;">
            {{-- Sculpted green foliage --}}
            <ellipse cx="48" cy="186" rx="14" ry="16" fill="#98AE7B" stroke="#7A8F5E" stroke-width="1.4" />
            <ellipse cx="48" cy="210" rx="22" ry="15" fill="#A5BA87" stroke="#7A8F5E" stroke-width="1.4" />
            <ellipse cx="48" cy="233" rx="26" ry="15" fill="#8FA573" stroke="#7A8F5E" stroke-width="1.4" />
            {{-- Stem --}}
            <path d="M48 246 L48 260" stroke="#7D5E4C" stroke-width="3" stroke-linecap="round" />
            {{-- Dusty blue classical urn --}}
            <path d="M31 258 L65 258 L60 274 C58 282 54 287 48 289 C42 287 38 282 36 274 Z" fill="#8FA6B8" stroke="#687D8F" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M44 289 L52 289 L55 304 L41 304 Z" fill="#7D95A7" stroke="#687D8F" stroke-width="1.4" />
            <rect x="36" y="304" width="24" height="7" rx="2" fill="#8FA6B8" stroke="#687D8F" stroke-width="1.4" />
        </g>

        {{-- Right Potted Topiary Tree --}}
        <g class="anim-sway" style="transform-origin: 312px 312px; animation-delay: -1.8s;">
            <ellipse cx="312" cy="186" rx="14" ry="16" fill="#98AE7B" stroke="#7A8F5E" stroke-width="1.4" />
            <ellipse cx="312" cy="210" rx="22" ry="15" fill="#A5BA87" stroke="#7A8F5E" stroke-width="1.4" />
            <ellipse cx="312" cy="233" rx="26" ry="15" fill="#8FA573" stroke="#7A8F5E" stroke-width="1.4" />
            <path d="M312 246 L312 260" stroke="#7D5E4C" stroke-width="3" stroke-linecap="round" />
            <path d="M295 258 L329 258 L324 274 C322 282 318 287 312 289 C306 287 302 282 300 274 Z" fill="#8FA6B8" stroke="#687D8F" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M308 289 L316 289 L319 304 L305 304 Z" fill="#7D95A7" stroke="#687D8F" stroke-width="1.4" />
            <rect x="300" y="304" width="24" height="7" rx="2" fill="#8FA6B8" stroke="#687D8F" stroke-width="1.4" />
        </g>

        {{-- Classical White Arched Doorway Frame --}}
        <g stroke="#8E4E5A" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            {{-- Outer Arch --}}
            <path d="M96 300 L96 132 C96 78 134 46 180 46 C226 46 264 78 264 132 L264 300" fill="#FDFBF4" />
            {{-- Arch Molding Lines --}}
            <path d="M108 132 C108 86 140 58 180 58 C220 58 252 86 252 132" fill="none" />
            {{-- Keystone at top center --}}
            <path d="M170 42 L190 42 L187 63 L173 63 Z" fill="#FAF5E6" />
            {{-- Left Pilaster Column --}}
            <rect x="92" y="132" width="26" height="168" fill="#FDFBF4" />
            <line x1="101" y1="142" x2="101" y2="290" stroke-opacity="0.45" />
            <line x1="109" y1="142" x2="109" y2="290" stroke-opacity="0.45" />
            <rect x="88" y="124" width="34" height="10" rx="1.5" fill="#FAF5E6" />
            {{-- Right Pilaster Column --}}
            <rect x="242" y="132" width="26" height="168" fill="#FDFBF4" />
            <line x1="251" y1="142" x2="251" y2="290" stroke-opacity="0.45" />
            <line x1="259" y1="142" x2="259" y2="290" stroke-opacity="0.45" />
            <rect x="238" y="124" width="34" height="10" rx="1.5" fill="#FAF5E6" />
            {{-- Fanlight transom spokes --}}
            <path d="M118 132 C118 93 146 68 180 68 C214 68 242 93 242 132 Z" fill="#FAF5E6" />
            <line x1="180" y1="68" x2="180" y2="128" stroke-opacity="0.45" />
            <line x1="138" y1="86" x2="176" y2="128" stroke-opacity="0.45" />
            <line x1="222" y1="86" x2="184" y2="128" stroke-opacity="0.45" />
        </g>

        {{-- Warm Glowing Room Peek Behind the Door (visible as door opens!) --}}
        <rect x="122" y="132" width="116" height="168" fill="url(#warmInteriorGlow)" stroke="#8E4E5A" stroke-width="1.4" />
        {{-- Tiny silhouette hint of pink sofa inside --}}
        <rect x="148" y="254" width="64" height="24" rx="8" fill="#E38BA4" opacity="0.55" />
        <circle cx="180" cy="212" r="26" fill="#FFFDF5" opacity="0.45" />

        {{-- The Swinging Pastel Pink Front Door --}}
        <g class="pink-door-leaf" style="transform-box: fill-box; transform-origin: left center;">
            <rect x="122" y="132" width="116" height="168" fill="url(#pinkDoorPaint)" stroke="#8E4E5A" stroke-width="1.8" />
            {{-- Upper recessed panel --}}
            <rect x="136" y="148" width="88" height="60" rx="3" fill="#F2BDCB" fill-opacity="0.5" stroke="#8E4E5A" stroke-width="1.3" />
            {{-- Lower two recessed panels --}}
            <rect x="136" y="220" width="38" height="64" rx="2" fill="#F2BDCB" fill-opacity="0.45" stroke="#8E4E5A" stroke-width="1.3" />
            <rect x="186" y="220" width="38" height="64" rx="2" fill="#F2BDCB" fill-opacity="0.45" stroke="#8E4E5A" stroke-width="1.3" />
            {{-- Cute dark wine heart knocker (exact video nod!) --}}
            <path d="M180 185 C171 178 168 170 173 166 C177 163 180 167 180 170 C180 167 183 163 187 166 C192 170 189 178 180 185Z" fill="#5A1C33" />
            {{-- Dark maroon vintage doorknob --}}
            <rect x="224" y="206" width="8" height="22" rx="3" fill="#5A1C33" />
            <circle cx="228" cy="217" r="4.5" fill="#7B2846" stroke="#FAF5E6" stroke-width="0.9" />
        </g>

        {{-- Three White Classical Front Steps --}}
        <g fill="#FDFBF4" stroke="#8E4E5A" stroke-width="1.6" stroke-linejoin="round">
            <rect x="84" y="300" width="192" height="14" />
            <rect x="74" y="314" width="212" height="15" />
            <rect x="64" y="329" width="232" height="16" />
        </g>

        {{-- Adorable Fluffy Ginger Cat sitting on the steps facing the pink door --}}
        <g transform="translate(136, 256)">
            {{-- Soft shadow on steps --}}
            <ellipse cx="42" cy="70" rx="24" ry="5" fill="#9E6248" opacity="0.16" />
            {{-- Wagging curled tail --}}
            <path class="anim-cat-tail" d="M26 63 C10 66 -2 62 -4 52 C-6 44 2 40 7 45 C10 49 8 54 16 55" stroke="#E59B56" stroke-width="8.5" stroke-linecap="round" fill="none" />
            <path class="anim-cat-tail" d="M26 63 C10 66 -2 62 -4 52 C-6 44 2 40 7 45 C10 49 8 54 16 55" stroke="#C57B3A" stroke-width="1.4" stroke-linecap="round" fill="none" />
            {{-- Fluffy ginger body (seen from behind) --}}
            <path d="M24 67 C21 50 26 32 38 28 C51 24 63 36 62 54 C61 65 55 71 42 71 C31 71 25 70 24 67Z" fill="#EEAE6B" stroke="#C57B3A" stroke-width="1.5" />
            {{-- Subtle tabby back stripes --}}
            <path d="M35 39 Q43 42 51 39" stroke="#D1843E" stroke-width="2" stroke-linecap="round" opacity="0.65" />
            <path d="M32 48 Q42 52 53 48" stroke="#D1843E" stroke-width="2" stroke-linecap="round" opacity="0.65" />
            <path d="M34 57 Q42 60 51 57" stroke="#D1843E" stroke-width="1.8" stroke-linecap="round" opacity="0.55" />
            {{-- Cat head looking slightly right toward doorknob --}}
            <circle cx="44" cy="20" r="14" fill="#F2B878" stroke="#C57B3A" stroke-width="1.5" />
            {{-- Ears --}}
            <path d="M32 14 L29 2 L40 9 Z" fill="#F2B878" stroke="#C57B3A" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M56 14 L59 2 L48 9 Z" fill="#F2B878" stroke="#C57B3A" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M33 12 L31 6 L37 10 Z" fill="#F3B8C4" />
            <path d="M55 12 L57 6 L51 10 Z" fill="#F3B8C4" />
            {{-- Head stripe tufts --}}
            <path d="M40 10 L41 15 M44 9 L44 15 M48 10 L47 15" stroke="#D1843E" stroke-width="1.6" stroke-linecap="round" />
            {{-- Tiny paws peeking --}}
            <ellipse cx="32" cy="70" rx="5.5" ry="3.2" fill="#FCE7CC" stroke="#C57B3A" stroke-width="1.2" />
            <ellipse cx="52" cy="70" rx="5.5" ry="3.2" fill="#FCE7CC" stroke="#C57B3A" stroke-width="1.2" />
        </g>
    </svg>

    {{-- Invisible clickable hit target over the pink door --}}
    <button
        id="btn-enter-pink-door"
        type="button"
        aria-label="Ketuk pintu merah muda untuk masuk ke ruang tamu"
        class="group absolute left-1/2 top-[35%] flex h-[44%] w-[34%] -translate-x-1/2 cursor-pointer flex-col items-center justify-end pb-4 focus:outline-none"
    >
        <span class="rounded-full border border-crimson/30 bg-paper/92 px-3 py-1 text-xs font-medium tracking-wide text-crimson shadow-sm backdrop-blur-xs transition-transform duration-300 group-hover:scale-105">
            Ketuk Pintu ✨
        </span>
    </button>
</div>

