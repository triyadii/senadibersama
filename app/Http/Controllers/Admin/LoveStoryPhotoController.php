<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLoveStoryPhotoRequest;
use App\Models\InvitationSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LoveStoryPhotoController extends Controller
{
    /**
     * Upload a photo to be inserted inline inside the Love Story narrative (AJAX).
     */
    public function store(StoreLoveStoryPhotoRequest $request): JsonResponse|RedirectResponse
    {
        $setting = InvitationSetting::current();
        $existing = is_array($setting->love_story_photos) ? array_values($setting->love_story_photos) : [];

        if (count($existing) >= 10) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Maksimal 10 foto untuk Love Story.'], 422);
            }

            return redirect()
                ->route('admin.invitation.index', ['#lovestory'])
                ->withErrors(['photo_file' => 'Maksimal 10 foto untuk Love Story.']);
        }

        $maxNumber = 0;

        foreach ($existing as $item) {
            if (is_array($item) && isset($item['number']) && is_numeric($item['number'])) {
                $maxNumber = max($maxNumber, (int) $item['number']);
            }
        }

        $nextNumber = $maxNumber + 1;
        $storedPath = $request->file('photo_file')->store('invitation/stories', 'public');
        $caption = trim((string) ($request->validated()['caption'] ?? ''));

        $newItem = [
            'id' => 'story-'.uniqid(),
            'number' => $nextNumber,
            'path' => $storedPath,
            'caption' => $caption,
        ];

        $existing[] = $newItem;
        $setting->update(['love_story_photos' => $existing]);
        $setting->refresh();

        $photos = $setting->normalizedLoveStoryPhotos();
        $created = collect($photos)->firstWhere('id', $newItem['id']);
        $message = "Foto [foto:{$nextNumber}] berhasil diunggah! Klik \"+ Sisipkan ke Teks\" untuk meletakkannya di cerita.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'photo' => $created,
                'photos' => $photos,
            ], 201);
        }

        return redirect()
            ->route('admin.invitation.index', ['#lovestory'])
            ->with('status', $message);
    }

    /**
     * Delete an uploaded Love Story photo from storage and settings (AJAX).
     */
    public function destroy(Request $request, string $photoId): JsonResponse|RedirectResponse
    {
        $setting = InvitationSetting::current();
        $existing = is_array($setting->love_story_photos) ? array_values($setting->love_story_photos) : [];

        $remaining = [];
        $deletedTag = null;

        foreach ($existing as $item) {
            if (is_array($item) && ($item['id'] ?? null) === $photoId) {
                $path = is_string($item['path'] ?? null) ? $item['path'] : null;

                if ($path !== null && str_starts_with($path, 'invitation/stories/') && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }

                $num = isset($item['number']) ? (int) $item['number'] : 0;
                $deletedTag = $num > 0 ? "[foto:{$num}]" : null;

                continue;
            }

            $remaining[] = $item;
        }

        $setting->update(['love_story_photos' => $remaining]);
        $setting->refresh();

        $message = $deletedTag !== null
            ? "Foto {$deletedTag} berhasil dihapus."
            : 'Foto Love Story berhasil dihapus.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'deleted_id' => $photoId,
                'deleted_tag' => $deletedTag,
                'photos' => $setting->normalizedLoveStoryPhotos(),
            ]);
        }

        return redirect()
            ->route('admin.invitation.index', ['#lovestory'])
            ->with('status', $message);
    }
}
