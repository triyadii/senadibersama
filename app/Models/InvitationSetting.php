<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\InvitationSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class InvitationSetting extends Model
{
    /** @use HasFactory<InvitationSettingFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ring_left',
        'ring_right',
        'doves_subtitle',
        'opening_line_1',
        'opening_line_2',
        'bride_nickname',
        'bride_full_name',
        'bride_parents',
        'bride_instagram',
        'bride_portrait_path',
        'groom_nickname',
        'groom_full_name',
        'groom_parents',
        'groom_instagram',
        'groom_portrait_path',
        'living_room_image_path',
        'music_title',
        'music_path',
        'love_story_title',
        'love_story_text',
        'love_story_photos',
        'love_stories',
        'event_date',
        'event_start_time',
        'akad_label',
        'akad_time',
        'reception_label',
        'reception_time',
        'venue_name',
        'venue_address',
        'venue_maps_url',
        'gift_message',
        'gifts',
        'gallery',
        'closing_line_1',
        'closing_line_2',
        'whatsapp_template',
        'share_image_path',
        'share_description',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'gifts' => 'array',
            'gallery' => 'array',
            'love_stories' => 'array',
            'love_story_photos' => 'array',
        ];
    }

    /**
     * Default attributes for a fresh storybook invitation.
     *
     * @return array<string, mixed>
     */
    public static function defaultAttributes(): array
    {
        return [
            'ring_left' => 'S',
            'ring_right' => 'A',
            'doves_subtitle' => "Finally tied\nthe knot!",
            'opening_line_1' => 'With the grace and blessing from Allah SWT',
            'opening_line_2' => 'We are pleased to invite you to the wedding of',
            'bride_nickname' => 'Sena',
            'bride_full_name' => 'Senadina Putri Wijaya',
            'bride_parents' => 'Putri kedua dari Bpk. Hendra Wijaya & Ibu Ratna Sari',
            'bride_instagram' => '@senadina.w',
            'bride_portrait_path' => null,
            'groom_nickname' => 'Adi',
            'groom_full_name' => 'Adiguna Febriansyach',
            'groom_parents' => 'Putra pertama dari Bpk. Bambang Kusuma & Ibu Dewi Lestari',
            'groom_instagram' => '@adiguna.f',
            'groom_portrait_path' => null,
            'living_room_image_path' => null,
            'music_title' => null,
            'music_path' => null,
            'love_story_title' => 'Our Love Story',
            'love_story_text' => "Berawal dari sebuah pertemuan sederhana yang tak pernah kami duga sebelumnya, obrolan ringan perlahan berubah menjadi rasa nyaman yang selalu ingin kami jaga.\n\nWaktu berjalan membawa kami melewati banyak cerita — tawa kecil di hari biasa, saling menguatkan di saat sulit, hingga akhirnya menyadari bahwa rumah terbaik adalah saat pulang ke satu sama lain.\n\nDengan penuh rasa syukur, kini kami melangkah menuju babak baru kehidupan bersama. Terima kasih telah menjadi bagian dari doa dan kebahagiaan kami.",
            'love_story_photos' => [],
            'love_stories' => null,
            'event_date' => '2026-06-21',
            'event_start_time' => '16:00',
            'akad_label' => 'AKAD',
            'akad_time' => '16.00 - 17.00 WIB',
            'reception_label' => 'RECEPTION',
            'reception_time' => '19.00 - 21.00 WIB',
            'venue_name' => 'Rumah Dua Sejoli',
            'venue_address' => 'Jl. Ngemplak No. 28, Ketabang, Genteng, Surabaya',
            'venue_maps_url' => 'https://maps.google.com/?q=Jl.+Ngemplak+No.+28+Ketabang+Genteng+Surabaya',
            'gift_message' => 'However, if you are thinking of blessing us with a gift, you can tap the button below or contact the bride, groom, or family member.',
            'gifts' => [
                [
                    'bank' => 'BCA',
                    'number' => '8290 4512 88',
                    'holder' => 'Senadina Putri Wijaya',
                ],
                [
                    'bank' => 'Mandiri',
                    'number' => '1420 0198 7765 2',
                    'holder' => 'Adiguna Febriansyach',
                ],
            ],
            'gallery' => self::defaultGallerySlots(),
            'closing_line_1' => "We'll see you",
            'closing_line_2' => 'at our wedding!',
            'whatsapp_template' => null,
            'share_image_path' => null,
            'share_description' => null,
        ];
    }

    /**
     * Available font options for optional text placed above Love Story photos.
     *
     * @return array<string, string>
     */
    public static function loveStoryTopFontOptions(): array
    {
        return [
            'hand' => 'Caveat (Tulisan Tangan)',
            'sans' => 'Patrick Hand (Rapi & Jelas)',
            'serif' => 'Cormorant Garamond (Serif Elegan)',
            'couple' => 'Great Vibes (Kaligrafi)',
            'script' => 'Homemade Apple (Script)',
        ];
    }

    /**
     * Available size presets for optional text placed above Love Story photos.
     *
     * @return array<string, string>
     */
    public static function loveStoryTopSizeOptions(): array
    {
        return [
            'xs' => 'Sangat Kecil',
            'sm' => 'Kecil',
            'md' => 'Sedang',
        ];
    }

    /**
     * Resolve calibrated Tailwind font and size classes for text above a Love Story photo.
     */
    public static function resolveLoveStoryTopTextClass(string $font, string $size): string
    {
        return match ($font) {
            'sans' => match ($size) {
                'xs' => 'font-sans text-[0.72rem] leading-tight',
                'md' => 'font-sans text-[0.95rem] leading-snug',
                default => 'font-sans text-[0.84rem] leading-tight',
            },
            'serif' => match ($size) {
                'xs' => 'font-serif italic text-[0.78rem] leading-tight',
                'md' => 'font-serif italic text-[1.04rem] leading-snug',
                default => 'font-serif italic text-[0.9rem] leading-tight',
            },
            'couple' => match ($size) {
                'xs' => 'font-couple text-[1.15rem] leading-tight',
                'md' => 'font-couple text-[1.58rem] leading-tight',
                default => 'font-couple text-[1.35rem] leading-tight',
            },
            'script' => match ($size) {
                'xs' => 'font-script text-[0.68rem] leading-relaxed',
                'md' => 'font-script text-[0.9rem] leading-relaxed',
                default => 'font-script text-[0.78rem] leading-relaxed',
            },
            default => match ($size) {
                'xs' => 'font-hand text-[0.95rem] leading-tight',
                'md' => 'font-hand text-[1.26rem] leading-snug',
                default => 'font-hand text-[1.1rem] leading-tight',
            },
        };
    }

    /**
     * Normalize uploaded inline Love Story photos with their insertion tag ([foto:1], [foto:2], ...).
     *
     * @return list<array{id: string, number: int, tag: string, path: string, url: string, caption: string, top_text: string, top_text_html: string, top_font: string, top_size: string, top_text_class: string, orientation: string, update_url: string, delete_url: string}>
     */
    public function normalizedLoveStoryPhotos(): array
    {
        $stored = is_array($this->love_story_photos) ? $this->love_story_photos : [];
        $allowedFonts = array_keys(self::loveStoryTopFontOptions());
        $allowedSizes = array_keys(self::loveStoryTopSizeOptions());
        $result = [];

        foreach (array_values($stored) as $index => $item) {
            if (! is_array($item) || empty($item['path']) || ! is_string($item['path'])) {
                continue;
            }

            $id = isset($item['id']) && is_string($item['id']) && trim($item['id']) !== ''
                ? trim($item['id'])
                : 'story-'.($index + 1);
            $number = isset($item['number']) && is_numeric($item['number']) && (int) $item['number'] > 0
                ? (int) $item['number']
                : ($index + 1);
            $path = trim($item['path']);
            $caption = isset($item['caption']) && is_string($item['caption'])
                ? trim($item['caption'])
                : '';
            $topText = isset($item['top_text']) && is_string($item['top_text'])
                ? trim($item['top_text'])
                : '';
            $topFont = isset($item['top_font']) && is_string($item['top_font']) && in_array($item['top_font'], $allowedFonts, true)
                ? $item['top_font']
                : 'hand';
            $topSize = isset($item['top_size']) && is_string($item['top_size']) && in_array($item['top_size'], $allowedSizes, true)
                ? $item['top_size']
                : 'sm';

            $result[] = [
                'id' => $id,
                'number' => $number,
                'tag' => "[foto:{$number}]",
                'path' => $path,
                'url' => self::resolveMediaUrl($path, ''),
                'caption' => $caption,
                'top_text' => $topText,
                'top_text_html' => $topText !== '' ? self::formatLoveStoryText($topText) : '',
                'top_font' => $topFont,
                'top_size' => $topSize,
                'top_text_class' => self::resolveLoveStoryTopTextClass($topFont, $topSize),
                'orientation' => self::detectImageOrientation($path, ''),
                'update_url' => route('admin.invitation.love-story.photos.update', ['photoId' => $id]),
                'delete_url' => route('admin.invitation.love-story.photos.destroy', ['photoId' => $id]),
            ];
        }

        return $result;
    }

    /**
     * Format Love Story text safely while supporting bold markup (**text**, *text*, <strong>text</strong>, <b>text</b>).
     */
    public static function formatLoveStoryText(string $text): string
    {
        $escaped = e($text);

        $formatted = preg_replace_callback(
            '/&lt;(strong|b)&gt;(.+?)&lt;\/\1&gt;/isu',
            static fn (array $matches): string => trim($matches[2]) !== ''
                ? '<strong class="font-bold text-crimson">'.$matches[2].'</strong>'
                : $matches[0],
            $escaped,
        ) ?? $escaped;

        $formatted = preg_replace_callback(
            '/\*\*(.+?)\*\*/su',
            static fn (array $matches): string => trim($matches[1]) !== ''
                ? '<strong class="font-bold text-crimson">'.$matches[1].'</strong>'
                : $matches[0],
            $formatted,
        ) ?? $formatted;

        return preg_replace(
            '/(?<!\*)\*(?!\s)([^*\r\n]+?)(?<!\s)\*(?!\*)/u',
            '<strong class="font-bold text-crimson">$1</strong>',
            $formatted,
        ) ?? $formatted;
    }

    /**
     * Parse love_story_text and inline [foto:N] tags into ordered text & photo rendering blocks.
     * Consecutive photo tags without text between them are grouped into a side-by-side photo_row block.
     * Any uploaded photo not explicitly tagged in the text is appended neatly at the end.
     *
     * @return list<array{type: string, content?: string, html?: string, photo?: array<string, mixed>, photos?: list<array<string, mixed>>}>
     */
    public function loveStoryBlocks(): array
    {
        $text = $this->love_story_text !== null && trim($this->love_story_text) !== ''
            ? trim($this->love_story_text)
            : (string) self::defaultAttributes()['love_story_text'];

        $photos = $this->normalizedLoveStoryPhotos();
        $photosByNumber = [];

        foreach ($photos as $photo) {
            $photosByNumber[$photo['number']] = $photo;
        }

        $usedNumbers = [];
        $blocks = [];
        $pendingPhotos = [];

        $flushPendingPhotos = static function () use (&$pendingPhotos, &$blocks): void {
            if ($pendingPhotos === []) {
                return;
            }

            if (count($pendingPhotos) === 1) {
                $blocks[] = [
                    'type' => 'photo',
                    'photo' => $pendingPhotos[0],
                ];
            } else {
                $blocks[] = [
                    'type' => 'photo_row',
                    'photos' => $pendingPhotos,
                ];
            }

            $pendingPhotos = [];
        };

        $parts = preg_split('/(\[foto:\d+\])/i', $text, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$text];

        foreach ($parts as $part) {
            if (preg_match('/^\[foto:(\d+)\]$/i', $part, $matches) === 1) {
                $num = (int) $matches[1];
                if (isset($photosByNumber[$num])) {
                    $pendingPhotos[] = $photosByNumber[$num];
                    $usedNumbers[$num] = true;
                }

                continue;
            }

            $cleanSegment = trim($part);
            if ($cleanSegment !== '') {
                $flushPendingPhotos();
                $blocks[] = [
                    'type' => 'text',
                    'content' => $cleanSegment,
                    'html' => self::formatLoveStoryText($cleanSegment),
                ];
            }
        }

        $flushPendingPhotos();

        // Automatically display any uploaded Love Story photo not yet tagged in the text
        $untaggedPhotos = [];

        foreach ($photos as $photo) {
            if (! isset($usedNumbers[$photo['number']])) {
                $untaggedPhotos[] = $photo;
            }
        }

        if (count($untaggedPhotos) === 1) {
            $blocks[] = [
                'type' => 'photo',
                'photo' => $untaggedPhotos[0],
            ];
        } elseif (count($untaggedPhotos) >= 2) {
            $blocks[] = [
                'type' => 'photo_row',
                'photos' => $untaggedPhotos,
            ];
        }

        return $blocks;
    }

    /**
     * Default storybook love story chapters shown until customized.
     *
     * @return list<array{date: string, title: string, story: string, image_path: ?string}>
     */
    public static function defaultLoveStories(): array
    {
        return [
            [
                'date' => '2021',
                'title' => 'Pertama Kali Bertemu',
                'story' => 'Dari obrolan santai sore itu, tak disangka langkah sederhana kami menjadi awal dari perjalanan panjang penuh tawa.',
                'image_path' => null,
            ],
            [
                'date' => '2023',
                'title' => 'Tumbuh Bersama',
                'story' => 'Melewati banyak musim, belajar saling memahami, dan menyadari bahwa rumah terbaik adalah saat pulang ke satu sama lain.',
                'image_path' => null,
            ],
            [
                'date' => '2025',
                'title' => 'Satu Langkah Lebih Dekat',
                'story' => 'Di hadapan keluarga tercinta, kami mengikat janji untuk melangkah menuju babak baru kehidupan bersama.',
                'image_path' => null,
            ],
            [
                'date' => '2026',
                'title' => 'Menuju Hari Bahagia',
                'story' => 'Kini tiba saatnya kami merayakan ikatan suci ini bersama orang-orang terkasih. Sampai bertemu di hari bahagia kami!',
                'image_path' => null,
            ],
        ];
    }

    /**
     * Normalize stored love story chapters with resolved optional photo URLs.
     *
     * @return list<array{date: string, title: string, story: string, image_path: ?string, image_url: ?string}>
     */
    public function normalizedLoveStories(): array
    {
        $source = is_array($this->love_stories) ? $this->love_stories : self::defaultLoveStories();
        $result = [];

        foreach ($source as $item) {
            if (! is_array($item)) {
                continue;
            }

            $date = trim((string) ($item['date'] ?? ''));
            $title = trim((string) ($item['title'] ?? ''));
            $story = trim((string) ($item['story'] ?? ''));
            $imagePath = isset($item['image_path']) && is_string($item['image_path']) && trim($item['image_path']) !== ''
                ? trim($item['image_path'])
                : null;

            if ($date === '' && $title === '' && $story === '') {
                continue;
            }

            $result[] = [
                'date' => $date,
                'title' => $title,
                'story' => $story,
                'image_path' => $imagePath,
                'image_url' => $imagePath !== null ? self::resolveMediaUrl($imagePath, '') : null,
            ];
        }

        return $result;
    }

    /**
     * Default 3-frame gallery items shown when no custom gallery has been saved yet.
     *
     * @return list<array{id: string, frame: string, caption: string, orientation: string, default_asset: string, image_path: ?string}>
     */
    public static function defaultGallerySlots(): array
    {
        return [
            [
                'id' => 'main-wall',
                'frame' => 'olive-wide',
                'caption' => 'Our Minimalist Studio Portrait',
                'orientation' => 'auto',
                'default_asset' => 'images/invitation/gallery-couple-main.jpg',
                'image_path' => null,
            ],
            [
                'id' => 'oval-pink',
                'frame' => 'pink-oval',
                'caption' => 'Capturing Forever Together',
                'orientation' => 'auto',
                'default_asset' => 'images/invitation/gallery-couple-closeup.jpg',
                'image_path' => null,
            ],
            [
                'id' => 'strip-1',
                'frame' => 'photobooth-top',
                'caption' => 'Sweet Candid Moment',
                'orientation' => 'auto',
                'default_asset' => 'images/invitation/gallery-couple-closeup.jpg',
                'image_path' => null,
            ],
        ];
    }

    /**
     * Available hand-drawn frame styles for gallery cards.
     *
     * @return array<string, string>
     */
    public static function galleryFrameOptions(): array
    {
        return [
            'olive-wide' => 'Hijau Olive (Gantung)',
            'pink-oval' => 'Oval Pink',
            'photobooth-top' => 'Biru Photobooth',
            'gold-tall' => 'Emas Klasik',
            'rose-tall' => 'Rose Scalloped',
        ];
    }

    /**
     * Fetch the singleton settings row, or build an unsaved default if the table is not migrated yet.
     */
    public static function current(): self
    {
        if (! Schema::hasTable('invitation_settings')) {
            return new self(self::defaultAttributes());
        }

        $setting = self::query()->first();

        if ($setting !== null) {
            return $setting;
        }

        return self::query()->create(self::defaultAttributes());
    }

    /**
     * Resolve either a stored public-disk upload path or a bundled public asset fallback.
     */
    public static function resolveMediaUrl(?string $storedPath, string $defaultAsset): string
    {
        if ($storedPath !== null && trim($storedPath) !== '') {
            if (str_starts_with($storedPath, 'http://') || str_starts_with($storedPath, 'https://')) {
                return $storedPath;
            }

            return asset('storage/'.ltrim($storedPath, '/'));
        }

        return asset($defaultAsset);
    }

    /**
     * Normalize dynamic gallery items (0..12 photos) with adaptive orientation & frame presentation.
     *
     * @return list<array{id: string, frame: string, caption: string, default_asset: string, image_path: ?string, src: string, orientation: string, resolved_orientation: string, img_class: string, frame_class: string, frame_rotation: string}>
     */
    public function normalizedGallery(): array
    {
        $source = is_array($this->gallery) ? $this->gallery : self::defaultGallerySlots();
        $allowedOrientations = ['auto', 'landscape', 'portrait', 'square'];
        $allowedFrames = array_keys(self::galleryFrameOptions());
        $fallbackDefaultsById = [
            'main-wall' => ['frame' => 'olive-wide', 'asset' => 'images/invitation/gallery-couple-main.jpg'],
            'oval-pink' => ['frame' => 'pink-oval', 'asset' => 'images/invitation/gallery-couple-closeup.jpg'],
            'strip-1' => ['frame' => 'photobooth-top', 'asset' => 'images/invitation/gallery-couple-closeup.jpg'],
            'strip-2' => ['frame' => 'photobooth-top', 'asset' => 'images/invitation/gallery-couple-main.jpg'],
            'solo-groom' => ['frame' => 'gold-tall', 'asset' => 'images/invitation/groom-portrait.jpg'],
            'solo-bride' => ['frame' => 'rose-tall', 'asset' => 'images/invitation/bride-portrait.jpg'],
        ];

        $totalCount = count($source);
        $result = [];

        foreach (array_values($source) as $index => $saved) {
            if (! is_array($saved)) {
                continue;
            }

            $id = isset($saved['id']) && is_string($saved['id']) && trim($saved['id']) !== ''
                ? trim($saved['id'])
                : 'photo-'.($index + 1);

            $legacy = $fallbackDefaultsById[$id] ?? null;

            $imagePath = isset($saved['image_path']) && is_string($saved['image_path']) && trim($saved['image_path']) !== ''
                ? trim($saved['image_path'])
                : null;

            $defaultAsset = isset($saved['default_asset']) && is_string($saved['default_asset']) && trim($saved['default_asset']) !== ''
                ? trim($saved['default_asset'])
                : ($legacy['asset'] ?? 'images/invitation/gallery-couple-main.jpg');

            $frame = isset($saved['frame']) && is_string($saved['frame']) && in_array($saved['frame'], $allowedFrames, true)
                ? $saved['frame']
                : ($legacy['frame'] ?? $allowedFrames[$index % count($allowedFrames)]);

            $caption = isset($saved['caption']) && is_string($saved['caption'])
                ? trim($saved['caption'])
                : '';

            $orientation = isset($saved['orientation']) && is_string($saved['orientation']) && in_array($saved['orientation'], $allowedOrientations, true)
                ? $saved['orientation']
                : 'auto';

            $detected = self::detectImageOrientation($imagePath, $defaultAsset);
            $resolvedOrientation = $orientation === 'auto' ? $detected : $orientation;
            $isCompactOnePage = $totalCount <= 3;
            $isTopHero = $totalCount === 1 || ($totalCount === 3 && $index === 0);
            $frameMeta = self::galleryFramePresentation($frame, $orientation, $resolvedOrientation, $isCompactOnePage, $isTopHero);

            $result[] = [
                'id' => $id,
                'frame' => $frame,
                'caption' => $caption,
                'default_asset' => $defaultAsset,
                'image_path' => $imagePath,
                'src' => self::resolveMediaUrl($imagePath, $defaultAsset),
                'orientation' => $orientation,
                'resolved_orientation' => $resolvedOrientation,
                'img_class' => $frameMeta['img_class'],
                'frame_class' => $frameMeta['frame_class'],
                'frame_rotation' => $frameMeta['rotation'],
            ];
        }

        return $result;
    }

    /**
     * Resolve adaptive Tailwind classes for each hand-drawn gallery frame.
     *
     * @return array{img_class: string, frame_class: string, rotation: string}
     */
    private static function galleryFramePresentation(
        string $frameType,
        string $mode,
        string $resolvedOrientation,
        bool $isCompactOnePage = true,
        bool $isTopHero = false,
    ): array {
        $isOval = $frameType === 'pink-oval';

        $heightCap = match (true) {
            $isCompactOnePage && $isTopHero => 'max-h-[25dvh]',
            $isCompactOnePage => 'max-h-[21dvh]',
            default => 'max-h-[240px]',
        };

        $roundedImg = match ($frameType) {
            'photobooth-top' => 'rounded-[2px]',
            'rose-tall' => 'rounded-lg',
            default => '',
        };

        $imgClass = match (true) {
            $isOval && $resolvedOrientation === 'landscape' => 'aspect-[4/3] w-full '.$heightCap.' rounded-[50%] object-cover object-center',
            $isOval && $resolvedOrientation === 'portrait' => 'aspect-[3/4] '.($isCompactOnePage ? 'h-[20dvh]' : 'w-full').' max-w-full rounded-[50%] object-cover object-top',
            $isOval => 'aspect-square '.($isCompactOnePage ? 'h-[19dvh]' : 'w-full').' max-w-full rounded-[50%] object-cover object-center',
            $mode === 'landscape' => 'aspect-[4/3] w-full '.$heightCap.' object-cover object-center '.$roundedImg,
            $mode === 'portrait' => 'aspect-[3/4] '.($isCompactOnePage ? ($isTopHero ? 'h-[24dvh]' : 'h-[21dvh]') : 'w-full').' max-w-full object-cover object-top '.$roundedImg,
            $mode === 'square' => 'aspect-square '.($isCompactOnePage ? ($isTopHero ? 'h-[23dvh]' : 'h-[19dvh]') : 'w-full').' max-w-full object-cover object-center '.$roundedImg,
            default => 'block h-auto w-auto max-w-full '.$heightCap.' object-contain '.$roundedImg,
        };

        $frameStyle = match ($frameType) {
            'olive-wide' => ['frame_class' => 'inline-block max-w-full rounded-[4px] border-[5px] border-sage bg-white p-1 shadow-sm ring-1 ring-[#6B7E52]/50', 'rotation' => '0.8deg'],
            'pink-oval' => ['frame_class' => 'inline-block max-w-full rounded-[50%] border-[5px] border-blush bg-white p-1.5 shadow-sm ring-2 ring-blush/50 ring-offset-2 ring-offset-paper', 'rotation' => '-2.5deg'],
            'gold-tall' => ['frame_class' => 'inline-block max-w-full rounded-[4px] border-[4px] border-[#DFB353] bg-white p-1 shadow-xs ring-1 ring-[#B3872D]/50', 'rotation' => '1.5deg'],
            'rose-tall' => ['frame_class' => 'inline-block max-w-full rounded-xl border-[4px] border-[#DC8CA2] bg-white p-1 shadow-xs ring-1 ring-crimson/25', 'rotation' => '-1.5deg'],
            default => ['frame_class' => 'inline-block max-w-full rounded-md border-[4px] border-dashed border-slate-pastel bg-white p-1 shadow-xs', 'rotation' => '2deg'],
        };

        return [
            'img_class' => trim($imgClass),
            'frame_class' => $frameStyle['frame_class'],
            'rotation' => $frameStyle['rotation'],
        ];
    }

    /**
     * Inspect local image dimensions to classify orientation as landscape, portrait, or square.
     */
    public static function detectImageOrientation(?string $storedPath, string $defaultAsset): string
    {
        $absolutePath = null;

        if ($storedPath !== null && trim($storedPath) !== '' && ! str_starts_with($storedPath, 'http://') && ! str_starts_with($storedPath, 'https://')) {
            $candidate = Storage::disk('public')->path(ltrim($storedPath, '/'));
            if (is_file($candidate)) {
                $absolutePath = $candidate;
            }
        }

        if ($absolutePath === null) {
            $fallback = public_path(ltrim($defaultAsset, '/'));
            if (is_file($fallback)) {
                $absolutePath = $fallback;
            }
        }

        if ($absolutePath === null) {
            return 'square';
        }

        $size = @getimagesize($absolutePath);

        if (! is_array($size) || empty($size[0]) || empty($size[1])) {
            return 'square';
        }

        $width = (int) $size[0];
        $height = (int) $size[1];

        if ($width > $height * 1.08) {
            return 'landscape';
        }

        if ($height > $width * 1.08) {
            return 'portrait';
        }

        return 'square';
    }

    /**
     * Return the active WhatsApp template, falling back to the built-in default when empty.
     */
    public function effectiveWhatsAppTemplate(): string
    {
        if ($this->whatsapp_template !== null && trim($this->whatsapp_template) !== '') {
            return trim($this->whatsapp_template);
        }

        return WeddingGuest::defaultWhatsAppTemplate();
    }

    /**
     * Resolve Open Graph / WhatsApp link preview image URL, dimensions, and MIME type.
     *
     * @param  list<array<string, mixed>>  $gallery
     * @return array{image_url: string, image_width: int, image_height: int, image_mime: string, is_custom: bool, description: string}
     */
    private function resolveShareMetadata(array $gallery, Carbon $eventDate): array
    {
        $isCustom = $this->share_image_path !== null && trim($this->share_image_path) !== '';
        $storedPath = $isCustom ? trim((string) $this->share_image_path) : null;
        $fallbackAsset = 'images/invitation/gallery-couple-main.jpg';

        if (! $isCustom && isset($gallery[0])) {
            if (! empty($gallery[0]['image_path'])) {
                $storedPath = (string) $gallery[0]['image_path'];
            } elseif (! empty($gallery[0]['default_asset'])) {
                $fallbackAsset = (string) $gallery[0]['default_asset'];
            }
        }

        $imageUrl = self::resolveMediaUrl($storedPath, $fallbackAsset);
        $absolutePath = null;

        if ($storedPath !== null && ! str_starts_with($storedPath, 'http://') && ! str_starts_with($storedPath, 'https://')) {
            $candidate = Storage::disk('public')->path(ltrim($storedPath, '/'));
            if (is_file($candidate)) {
                $absolutePath = $candidate;
            }
        }

        if ($absolutePath === null) {
            $candidate = public_path(ltrim($fallbackAsset, '/'));
            if (is_file($candidate)) {
                $absolutePath = $candidate;
            }
        }

        $width = 1200;
        $height = 630;
        $mime = 'image/jpeg';

        if ($absolutePath !== null) {
            $info = @getimagesize($absolutePath);
            if (is_array($info) && ! empty($info[0]) && ! empty($info[1])) {
                $width = (int) $info[0];
                $height = (int) $info[1];
                $mime = is_string($info['mime'] ?? null) ? $info['mime'] : 'image/jpeg';
            }
        }

        $defaultDescription = $eventDate->format('d F Y').' · '.$this->venue_name
            .' — Dengan penuh rasa syukur kami mengundang Anda menghadiri hari bahagia '
            .$this->bride_nickname.' & '.$this->groom_nickname.'.';

        $description = $this->share_description !== null && trim($this->share_description) !== ''
            ? trim($this->share_description)
            : $defaultDescription;

        return [
            'image_url' => $imageUrl,
            'image_width' => $width,
            'image_height' => $height,
            'image_mime' => $mime,
            'is_custom' => $isCustom,
            'description' => $description,
        ];
    }

    /**
     * Build the structured payload expected by the public storybook Blade view.
     *
     * @return array<string, mixed>
     */
    public function toInvitationArray(): array
    {
        $eventDate = $this->event_date instanceof Carbon
            ? $this->event_date->copy()
            : Carbon::parse((string) ($this->event_date ?? '2026-06-21'));

        $weekStart = $eventDate->copy()->startOfWeek(Carbon::MONDAY);
        $weekDays = [];

        for ($offset = 0; $offset < 7; $offset++) {
            $cursor = $weekStart->copy()->addDays($offset);
            $weekDays[] = [
                'day' => $cursor->format('D'),
                'date' => (int) $cursor->day,
            ];
        }

        $startTime = preg_match('/^\d{2}:\d{2}$/', (string) $this->event_start_time) === 1
            ? (string) $this->event_start_time
            : '16:00';

        $gifts = is_array($this->gifts) ? array_values($this->gifts) : [];
        $gallery = $this->normalizedGallery();

        return [
            'couple' => [
                'short_title' => $this->bride_nickname.' & '.$this->groom_nickname,
                'ring_left' => $this->ring_left,
                'ring_right' => $this->ring_right,
                'doves_subtitle' => $this->doves_subtitle,
                'opening_line_1' => $this->opening_line_1,
                'opening_line_2' => $this->opening_line_2,
                'closing_line_1' => $this->closing_line_1,
                'closing_line_2' => $this->closing_line_2,
                'living_room_image' => self::resolveMediaUrl($this->living_room_image_path, 'images/invitation/living-room-sofa.jpg'),
                'bride' => [
                    'nickname' => $this->bride_nickname,
                    'full_name' => $this->bride_full_name,
                    'parents' => $this->bride_parents,
                    'instagram' => $this->bride_instagram,
                    'portrait' => self::resolveMediaUrl($this->bride_portrait_path, 'images/invitation/bride-portrait.jpg'),
                ],
                'groom' => [
                    'nickname' => $this->groom_nickname,
                    'full_name' => $this->groom_full_name,
                    'parents' => $this->groom_parents,
                    'instagram' => $this->groom_instagram,
                    'portrait' => self::resolveMediaUrl($this->groom_portrait_path, 'images/invitation/groom-portrait.jpg'),
                ],
            ],
            'event' => [
                'date_value' => $eventDate->format('Y-m-d'),
                'month_year' => strtoupper($eventDate->format('F Y')),
                'iso_datetime' => $eventDate->format('Y-m-d').'T'.$startTime.':00+07:00',
                'highlight_day' => (int) $eventDate->day,
                'week_days' => $weekDays,
                'akad_label' => $this->akad_label,
                'akad_time' => $this->akad_time,
                'reception_label' => $this->reception_label,
                'reception_time' => $this->reception_time,
            ],
            'venue' => [
                'name' => $this->venue_name,
                'address' => $this->venue_address,
                'maps_url' => $this->venue_maps_url ?: 'https://maps.google.com/?q='.urlencode($this->venue_name.' '.$this->venue_address),
            ],
            'gift_message' => $this->gift_message,
            'gifts' => $gifts,
            'gallery' => $gallery,
            'share' => $this->resolveShareMetadata($gallery, $eventDate),
            'love_story' => [
                'title' => $this->love_story_title !== null && trim($this->love_story_title) !== ''
                    ? trim($this->love_story_title)
                    : 'Our Love Story',
                'text' => $this->love_story_text !== null && trim($this->love_story_text) !== ''
                    ? trim($this->love_story_text)
                    : (string) self::defaultAttributes()['love_story_text'],
                'photos' => $this->normalizedLoveStoryPhotos(),
                'blocks' => $this->loveStoryBlocks(),
            ],
            'music' => [
                'url' => $this->music_path !== null && trim($this->music_path) !== ''
                    ? self::resolveMediaUrl($this->music_path, '')
                    : null,
                'title' => $this->music_title !== null && trim($this->music_title) !== ''
                    ? trim($this->music_title)
                    : ($this->music_path ? 'Lagu Latar Undangan' : 'Kotak Musik Bawaan'),
                'is_custom' => $this->music_path !== null && trim($this->music_path) !== '',
            ],
        ];
    }
}
