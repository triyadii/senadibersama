<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImportWeddingGuestsRequest;
use App\Http\Requests\StoreWeddingGuestsRequest;
use App\Http\Requests\UpdateInvitationSettingRequest;
use App\Models\InvitationSetting;
use App\Models\WeddingGuest;
use App\Models\WeddingWish;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class InvitationManagementController extends Controller
{
    /**
     * Display the storybook invitation management dashboard.
     */
    public function index(): View
    {
        $setting = InvitationSetting::current();
        $wishes = WeddingWish::query()->latest()->get();
        $guests = WeddingGuest::query()->latest()->get();

        $stats = [
            'total_wishes' => $wishes->count(),
            'attending_count' => $wishes->where('attendance', 'hadir')->count(),
            'attending_guests' => (int) $wishes->where('attendance', 'hadir')->sum('guest_count'),
            'maybe_count' => $wishes->where('attendance', 'ragu')->count(),
            'declined_count' => $wishes->where('attendance', 'berhalangan')->count(),
        ];

        $guestStats = [
            'total' => $guests->count(),
            'sent' => $guests->where('is_sent', true)->count(),
            'pending' => $guests->where('is_sent', false)->count(),
        ];

        return view('admin.invitation', [
            'setting' => $setting,
            'invitation' => $setting->toInvitationArray(),
            'gallerySlots' => $setting->normalizedGallery(),
            'frameOptions' => InvitationSetting::galleryFrameOptions(),
            'storyTopFontOptions' => InvitationSetting::loveStoryTopFontOptions(),
            'storyTopSizeOptions' => InvitationSetting::loveStoryTopSizeOptions(),
            'guests' => $guests,
            'guestsPayload' => $guests->map(fn (WeddingGuest $g): array => $g->toAdminPayload($setting))->values()->all(),
            'guestStats' => $guestStats,
            'defaultWhatsAppTemplate' => WeddingGuest::defaultWhatsAppTemplate(),
            'wishes' => $wishes,
            'stats' => $stats,
        ]);
    }

    /**
     * Update the storybook invitation settings, accounts, and uploaded imagery.
     */
    public function update(UpdateInvitationSettingRequest $request): RedirectResponse
    {
        $setting = InvitationSetting::current();
        $validated = $request->validated();

        $attributes = [
            'ring_left' => strtoupper(trim($validated['ring_left'])),
            'ring_right' => strtoupper(trim($validated['ring_right'])),
            'doves_subtitle' => $validated['doves_subtitle'],
            'opening_line_1' => $validated['opening_line_1'],
            'opening_line_2' => $validated['opening_line_2'],
            'bride_nickname' => $validated['bride_nickname'],
            'bride_full_name' => $validated['bride_full_name'],
            'bride_parents' => $validated['bride_parents'],
            'bride_instagram' => $validated['bride_instagram'] ?? null,
            'groom_nickname' => $validated['groom_nickname'],
            'groom_full_name' => $validated['groom_full_name'],
            'groom_parents' => $validated['groom_parents'],
            'groom_instagram' => $validated['groom_instagram'] ?? null,
            'event_date' => $validated['event_date'],
            'event_start_time' => $validated['event_start_time'],
            'akad_label' => $validated['akad_label'],
            'akad_time' => $validated['akad_time'],
            'reception_label' => $validated['reception_label'],
            'reception_time' => $validated['reception_time'],
            'venue_name' => $validated['venue_name'],
            'venue_address' => $validated['venue_address'],
            'venue_maps_url' => $validated['venue_maps_url'] ?? null,
            'gift_message' => $validated['gift_message'],
            'closing_line_1' => $validated['closing_line_1'],
            'closing_line_2' => $validated['closing_line_2'],
            'music_title' => isset($validated['music_title']) && trim((string) $validated['music_title']) !== ''
                ? trim((string) $validated['music_title'])
                : null,
            'love_story_title' => isset($validated['love_story_title']) && trim((string) $validated['love_story_title']) !== ''
                ? trim((string) $validated['love_story_title'])
                : 'Our Love Story',
            'love_story_text' => isset($validated['love_story_text']) && trim((string) $validated['love_story_text']) !== ''
                ? trim((string) $validated['love_story_text'])
                : null,
            'share_description' => isset($validated['share_description']) && trim((string) $validated['share_description']) !== ''
                ? trim((string) $validated['share_description'])
                : null,
        ];

        // Handle optional single-image uploads (bride portrait, groom portrait, living room)
        if ($request->hasFile('bride_portrait_file')) {
            $this->deleteStoredUpload($setting->bride_portrait_path);
            $attributes['bride_portrait_path'] = $request->file('bride_portrait_file')->store('invitation/uploads', 'public');
        }

        if ($request->hasFile('groom_portrait_file')) {
            $this->deleteStoredUpload($setting->groom_portrait_path);
            $attributes['groom_portrait_path'] = $request->file('groom_portrait_file')->store('invitation/uploads', 'public');
        }

        if ($request->hasFile('living_room_image_file')) {
            $this->deleteStoredUpload($setting->living_room_image_path);
            $attributes['living_room_image_path'] = $request->file('living_room_image_file')->store('invitation/uploads', 'public');
        }

        if ($request->hasFile('share_image_file')) {
            $this->deleteStoredUpload($setting->share_image_path);
            $attributes['share_image_path'] = $this->storeOptimizedShareImage($request->file('share_image_file'));
        }

        if ($request->hasFile('music_file')) {
            $musicFile = $request->file('music_file');
            $this->deleteStoredUpload($setting->music_path);
            $attributes['music_path'] = $musicFile->store('invitation/music', 'public');

            if ($attributes['music_title'] === null) {
                $originalBase = pathinfo($musicFile->getClientOriginalName(), PATHINFO_FILENAME);
                $cleanTitle = trim(preg_replace('/[-_]+/', ' ', $originalBase) ?? '');
                $attributes['music_title'] = $cleanTitle !== '' ? mb_substr($cleanTitle, 0, 120) : 'Lagu Latar Undangan';
            }
        }

        // Normalize dynamic gift accounts (filter out completely empty rows)
        $cleanGifts = [];

        foreach ($validated['gifts'] ?? [] as $giftRow) {
            $bank = trim((string) ($giftRow['bank'] ?? ''));
            $number = trim((string) ($giftRow['number'] ?? ''));
            $holder = trim((string) ($giftRow['holder'] ?? ''));

            if ($bank !== '' || $number !== '' || $holder !== '') {
                $cleanGifts[] = [
                    'bank' => $bank !== '' ? $bank : 'Bank',
                    'number' => $number,
                    'holder' => $holder,
                ];
            }
        }

        $attributes['gifts'] = $cleanGifts;

        // Normalize dynamic gallery items (add, remove, reorder, orientation & frame style)
        if ($request->has('gallery_submitted') || $request->has('gallery_items')) {
            $oldGalleryPaths = collect($setting->normalizedGallery())
                ->pluck('image_path')
                ->filter()
                ->values()
                ->all();

            $allowedOrientations = ['auto', 'landscape', 'portrait', 'square'];
            $allowedFrames = array_keys(InvitationSetting::galleryFrameOptions());
            $updatedGallery = [];
            $keptGalleryPaths = [];

            foreach ($request->input('gallery_items', []) as $index => $row) {
                if (! is_array($row)) {
                    continue;
                }

                $existingImage = isset($row['existing_image']) && is_string($row['existing_image']) && trim($row['existing_image']) !== ''
                    ? trim($row['existing_image'])
                    : null;
                $defaultAsset = isset($row['default_asset']) && is_string($row['default_asset']) && trim($row['default_asset']) !== ''
                    ? trim($row['default_asset'])
                    : null;

                $imagePath = $existingImage;

                if ($request->hasFile("gallery_items.{$index}.image_file")) {
                    $imagePath = $request->file("gallery_items.{$index}.image_file")->store('invitation/uploads', 'public');
                }

                // Skip brand-new empty rows that have neither an uploaded photo nor a default bundled image
                if ($imagePath === null && $defaultAsset === null) {
                    continue;
                }

                if ($imagePath !== null) {
                    $keptGalleryPaths[] = $imagePath;
                }

                $id = isset($row['id']) && is_string($row['id']) && trim($row['id']) !== ''
                    ? trim($row['id'])
                    : 'photo-'.uniqid();
                $caption = isset($row['caption']) && is_string($row['caption'])
                    ? trim($row['caption'])
                    : '';
                $orientation = isset($row['orientation']) && in_array($row['orientation'], $allowedOrientations, true)
                    ? $row['orientation']
                    : 'auto';
                $frame = isset($row['frame']) && in_array($row['frame'], $allowedFrames, true)
                    ? $row['frame']
                    : $allowedFrames[count($updatedGallery) % count($allowedFrames)];

                $updatedGallery[] = [
                    'id' => $id,
                    'caption' => $caption,
                    'orientation' => $orientation,
                    'frame' => $frame,
                    'default_asset' => $defaultAsset,
                    'image_path' => $imagePath,
                ];
            }

            foreach (array_diff($oldGalleryPaths, $keptGalleryPaths) as $orphanedPath) {
                $this->deleteStoredUpload($orphanedPath);
            }

            $attributes['gallery'] = $updatedGallery;
        }

        $setting->update($attributes);

        return redirect()
            ->route('admin.invitation.index')
            ->with('status', 'Data undangan berhasil disimpan! Perubahan langsung tampil di halaman undangan.');
    }

    /**
     * Reset a specific uploaded media slot back to its default storybook illustration.
     */
    public function resetMedia(string $slot): RedirectResponse
    {
        $setting = InvitationSetting::current();

        if ($slot === 'bride_portrait') {
            $this->deleteStoredUpload($setting->bride_portrait_path);
            $setting->update(['bride_portrait_path' => null]);
        } elseif ($slot === 'groom_portrait') {
            $this->deleteStoredUpload($setting->groom_portrait_path);
            $setting->update(['groom_portrait_path' => null]);
        } elseif ($slot === 'living_room') {
            $this->deleteStoredUpload($setting->living_room_image_path);
            $setting->update(['living_room_image_path' => null]);
        } elseif ($slot === 'share_image') {
            $this->deleteStoredUpload($setting->share_image_path);
            $setting->update(['share_image_path' => null]);
        } elseif ($slot === 'music') {
            $this->deleteStoredUpload($setting->music_path);
            $setting->update([
                'music_path' => null,
                'music_title' => null,
            ]);
        } else {
            $gallery = [];

            foreach ($setting->normalizedGallery() as $item) {
                $imagePath = $item['image_path'];

                if ($item['id'] === $slot) {
                    $this->deleteStoredUpload($imagePath);
                    $imagePath = null;
                }

                $gallery[] = [
                    'id' => $item['id'],
                    'caption' => $item['caption'],
                    'orientation' => $item['orientation'],
                    'frame' => $item['frame'],
                    'default_asset' => $item['default_asset'],
                    'image_path' => $imagePath,
                ];
            }

            $setting->update(['gallery' => $gallery]);
        }

        return redirect()
            ->route('admin.invitation.index')
            ->with('status', $slot === 'music' ? 'Lagu kustom dihapus dan dikembalikan ke kotak musik bawaan.' : 'Gambar berhasil dikembalikan ke ilustrasi bawaan.');
    }

    /**
     * Save one or multiple guest names (1 per line) into the persistent guest list.
     */
    public function storeGuests(StoreWeddingGuestsRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $groupLabel = isset($validated['group_label']) && trim((string) $validated['group_label']) !== ''
            ? trim((string) $validated['group_label'])
            : null;
        $phone = isset($validated['phone']) && trim((string) $validated['phone']) !== ''
            ? trim((string) $validated['phone'])
            : null;

        $lines = preg_split('/\r\n|\r|\n/', (string) $validated['guest_names']) ?: [];
        $names = array_values(array_unique(array_filter(array_map(
            static fn (string $line): string => mb_substr(trim($line), 0, 120),
            $lines,
        ), static fn (string $name): bool => $name !== '')));

        $addedCount = 0;
        $singleGuest = count($names) === 1;

        foreach ($names as $name) {
            if (WeddingGuest::query()->where('name', $name)->exists()) {
                continue;
            }

            WeddingGuest::query()->create([
                'name' => $name,
                'group_label' => $groupLabel,
                'phone' => $singleGuest ? $phone : null,
                'is_sent' => false,
            ]);

            $addedCount++;
        }

        $message = $addedCount > 0
            ? "{$addedCount} nama tamu berhasil disimpan ke daftar undangan!"
            : 'Semua nama tamu tersebut sudah ada di daftar.';

        if ($request->expectsJson()) {
            return response()->json($this->guestCollectionPayload($message, $addedCount));
        }

        return redirect()
            ->route('admin.invitation.index', ['#tamu'])
            ->with('status', $message);
    }

    /**
     * Download a ready-to-use CSV template for importing wedding guests.
     */
    public function downloadGuestTemplate(): Response
    {
        $rows = [
            ['nama', 'grup', 'no_wa'],
            ['Budi Santoso', 'Teman Kantor', '081234567890'],
            ['Keluarga Besar Bapak Ahmad', 'Keluarga', ''],
            ['Rania & Partner', 'Sahabat', '081398765432'],
        ];

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, "\xEF\xBB\xBF");

        foreach ($rows as $row) {
            fputcsv($stream, $row);
        }

        rewind($stream);
        $csv = (string) stream_get_contents($stream);
        fclose($stream);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="template-daftar-tamu.csv"',
        ]);
    }

    /**
     * Import wedding guests from a CSV or TXT file (supports comma or semicolon delimiters).
     */
    public function importGuests(ImportWeddingGuestsRequest $request): JsonResponse|RedirectResponse
    {
        $file = $request->file('import_file');
        $rawContent = (string) file_get_contents($file->getRealPath());
        $rawContent = preg_replace('/^\xEF\xBB\xBF/', '', $rawContent) ?? $rawContent;
        $lines = preg_split('/\r\n|\r|\n/', $rawContent) ?: [];

        $addedCount = 0;
        $skippedCount = 0;

        foreach ($lines as $lineIndex => $line) {
            $trimmedLine = trim($line);

            if ($trimmedLine === '') {
                continue;
            }

            $delimiter = substr_count($trimmedLine, ';') > substr_count($trimmedLine, ',') ? ';' : ',';
            $columns = str_getcsv($trimmedLine, $delimiter);

            $name = mb_substr(trim((string) ($columns[0] ?? '')), 0, 120);
            $group = mb_substr(trim((string) ($columns[1] ?? '')), 0, 60);
            $phone = mb_substr(trim((string) ($columns[2] ?? '')), 0, 30);

            if ($lineIndex === 0 && in_array(strtolower($name), ['nama', 'name', 'nama tamu', 'guest_name'], true)) {
                continue;
            }

            if ($name === '') {
                continue;
            }

            if (WeddingGuest::query()->where('name', $name)->exists()) {
                $skippedCount++;

                continue;
            }

            WeddingGuest::query()->create([
                'name' => $name,
                'group_label' => $group !== '' ? $group : null,
                'phone' => $phone !== '' ? $phone : null,
                'is_sent' => false,
            ]);

            $addedCount++;
        }

        $message = $addedCount > 0
            ? "Import berhasil! {$addedCount} tamu ditambahkan".($skippedCount > 0 ? " ({$skippedCount} duplikat dilewati)." : '.')
            : ($skippedCount > 0 ? "Semua {$skippedCount} tamu di file sudah ada di daftar." : 'Tidak ada baris nama tamu yang ditemukan di file.');

        if ($request->expectsJson()) {
            return response()->json($this->guestCollectionPayload($message, $addedCount, $skippedCount));
        }

        return redirect()
            ->route('admin.invitation.index', ['#tamu'])
            ->with('status', $message);
    }

    /**
     * Save or reset the dynamic WhatsApp invitation message template.
     */
    public function updateWhatsAppTemplate(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'whatsapp_template' => ['nullable', 'string', 'max:2000'],
        ], [
            'whatsapp_template.max' => 'Template pesan WhatsApp maksimal 2.000 karakter.',
        ]);

        $setting = InvitationSetting::current();
        $cleanTemplate = isset($validated['whatsapp_template']) && trim((string) $validated['whatsapp_template']) !== ''
            ? trim((string) $validated['whatsapp_template'])
            : null;

        $setting->update(['whatsapp_template' => $cleanTemplate]);

        $message = $cleanTemplate !== null
            ? 'Template pesan WhatsApp kustom berhasil disimpan!'
            : 'Template dikosongkan — menggunakan template pesan WhatsApp bawaan.';

        if ($request->expectsJson()) {
            return response()->json(array_merge(
                $this->guestCollectionPayload($message),
                [
                    'whatsapp_template' => $setting->whatsapp_template ?? '',
                    'effective_template' => $setting->effectiveWhatsAppTemplate(),
                    'is_custom_template' => $cleanTemplate !== null,
                ],
            ));
        }

        return redirect()
            ->route('admin.invitation.index', ['#tamu'])
            ->with('status', $message);
    }

    /**
     * Toggle whether a guest's invitation link has been sent.
     */
    public function toggleGuestSent(Request $request, WeddingGuest $guest): JsonResponse|RedirectResponse
    {
        $guest->update(['is_sent' => ! $guest->is_sent]);

        $message = $guest->is_sent
            ? "Undangan untuk {$guest->name} ditandai sudah terkirim."
            : "Undangan untuk {$guest->name} ditandai belum terkirim.";

        if ($request->expectsJson()) {
            $setting = InvitationSetting::current();

            return response()->json([
                'message' => $message,
                'guest' => $guest->toAdminPayload($setting),
                'stats' => $this->guestStats(),
            ]);
        }

        return redirect()
            ->route('admin.invitation.index', ['#tamu'])
            ->with('status', $message);
    }

    /**
     * Delete a guest from the saved guest list.
     */
    public function destroyGuest(Request $request, WeddingGuest $guest): JsonResponse|RedirectResponse
    {
        $guestName = $guest->name;
        $deletedId = $guest->id;
        $guest->delete();

        $message = "Tamu {$guestName} berhasil dihapus dari daftar.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'deleted_id' => $deletedId,
                'stats' => $this->guestStats(),
            ]);
        }

        return redirect()
            ->route('admin.invitation.index', ['#tamu'])
            ->with('status', $message);
    }

    /**
     * Build a consistent JSON response containing all guests and live summary counters.
     *
     * @return array<string, mixed>
     */
    private function guestCollectionPayload(string $message, int $addedCount = 0, int $skippedCount = 0): array
    {
        $setting = InvitationSetting::current();
        $guests = WeddingGuest::query()->latest()->get();

        return [
            'message' => $message,
            'added_count' => $addedCount,
            'skipped_count' => $skippedCount,
            'stats' => [
                'total' => $guests->count(),
                'sent' => $guests->where('is_sent', true)->count(),
                'pending' => $guests->where('is_sent', false)->count(),
            ],
            'guests' => $guests->map(fn (WeddingGuest $g): array => $g->toAdminPayload($setting))->values()->all(),
        ];
    }

    /**
     * Compute guest summary counters.
     *
     * @return array{total: int, sent: int, pending: int}
     */
    private function guestStats(): array
    {
        $total = WeddingGuest::query()->count();
        $sent = WeddingGuest::query()->where('is_sent', true)->count();

        return [
            'total' => $total,
            'sent' => $sent,
            'pending' => $total - $sent,
        ];
    }

    /**
     * Delete a guest wish/RSVP entry from the guestbook.
     */
    public function destroyWish(WeddingWish $wish): RedirectResponse
    {
        $wish->delete();

        return redirect()
            ->route('admin.invitation.index', ['#rsvp'])
            ->with('status', 'Ucapan tamu berhasil dihapus.');
    }

    /**
     * Store a WhatsApp-friendly 1200x630 JPEG thumbnail (< 250 KB) for reliable link previews.
     */
    private function storeOptimizedShareImage(UploadedFile $file): string
    {
        $raw = @file_get_contents($file->getRealPath());

        if ($raw !== false) {
            $jpegBytes = self::renderWhatsAppShareJpeg($raw);

            if ($jpegBytes !== null) {
                $path = 'invitation/uploads/share-'.uniqid().'.jpg';
                Storage::disk('public')->put($path, $jpegBytes);

                return $path;
            }
        }

        return $file->store('invitation/uploads', 'public');
    }

    /**
     * Render any uploaded image into a 1200x630 landscape JPEG under 250 KB for WhatsApp / Open Graph.
     */
    public static function renderWhatsAppShareJpeg(string $rawBytes): ?string
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagejpeg')) {
            return null;
        }

        $source = @imagecreatefromstring($rawBytes);

        if ($source === false) {
            return null;
        }

        $origW = imagesx($source);
        $origH = imagesy($source);

        if ($origW <= 0 || $origH <= 0) {
            imagedestroy($source);

            return null;
        }

        $targetW = 1200;
        $targetH = 630;
        $canvas = imagecreatetruecolor($targetW, $targetH);
        $cream = imagecolorallocate($canvas, 250, 245, 230);
        imagefill($canvas, 0, 0, $cream);

        if ($origW >= $origH) {
            // Landscape or square photo: clean cover crop to 1200x630 (slightly upper-centered to keep faces framed)
            $scale = max($targetW / $origW, $targetH / $origH);
            $srcCropW = (int) round($targetW / $scale);
            $srcCropH = (int) round($targetH / $scale);
            $srcX = max(0, (int) floor(($origW - $srcCropW) / 2));
            $srcY = max(0, (int) floor(($origH - $srcCropH) / 3));
            imagecopyresampled($canvas, $source, 0, 0, $srcX, $srcY, $targetW, $targetH, $srcCropW, $srcCropH);
        } else {
            // Portrait photo: blurred zoomed cover backdrop + centered full sharp portrait so faces are never cut off
            $blurW = 300;
            $blurH = 158;
            $blurThumb = imagecreatetruecolor($blurW, $blurH);
            $bgScale = max($blurW / $origW, $blurH / $origH);
            $bgCropW = (int) round($blurW / $bgScale);
            $bgCropH = (int) round($blurH / $bgScale);
            $bgSrcX = max(0, (int) floor(($origW - $bgCropW) / 2));
            $bgSrcY = max(0, (int) floor(($origH - $bgCropH) / 3));
            imagecopyresampled($blurThumb, $source, 0, 0, $bgSrcX, $bgSrcY, $blurW, $blurH, $bgCropW, $bgCropH);

            for ($i = 0; $i < 18; $i++) {
                imagefilter($blurThumb, IMG_FILTER_GAUSSIAN_BLUR);
            }

            imagecopyresampled($canvas, $blurThumb, 0, 0, 0, 0, $targetW, $targetH, $blurW, $blurH);
            imagedestroy($blurThumb);

            // Subtle warm veil over the blurred background for clean contrast
            imagealphablending($canvas, true);
            $veil = imagecolorallocatealpha($canvas, 35, 24, 28, 72);
            imagefilledrectangle($canvas, 0, 0, $targetW, $targetH, $veil);

            $fgScale = min($targetW / $origW, $targetH / $origH);
            $fgW = max(1, (int) round($origW * $fgScale));
            $fgH = max(1, (int) round($origH * $fgScale));
            $dstX = (int) floor(($targetW - $fgW) / 2);
            $dstY = (int) floor(($targetH - $fgH) / 2);
            imagecopyresampled($canvas, $source, $dstX, $dstY, 0, 0, $fgW, $fgH, $origW, $origH);
        }

        imagedestroy($source);
        imageinterlace($canvas, true);

        $maxBytes = 250 * 1024;
        $jpegBytes = '';

        foreach ([82, 74, 66, 58, 50] as $quality) {
            ob_start();
            imagejpeg($canvas, null, $quality);
            $candidate = (string) ob_get_clean();

            if ($candidate !== '') {
                $jpegBytes = $candidate;

                if (strlen($jpegBytes) <= $maxBytes) {
                    break;
                }
            }
        }

        imagedestroy($canvas);

        return $jpegBytes !== '' ? $jpegBytes : null;
    }

    /**
     * Delete an old uploaded file from the public disk if present.
     */
    private function deleteStoredUpload(?string $path): void
    {
        if (
            $path !== null
            && (
                str_starts_with($path, 'invitation/uploads/')
                || str_starts_with($path, 'invitation/music/')
                || str_starts_with($path, 'invitation/stories/')
            )
            && Storage::disk('public')->exists($path)
        ) {
            Storage::disk('public')->delete($path);
        }
    }
}
