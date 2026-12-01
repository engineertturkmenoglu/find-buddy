<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\UserPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'city' => $validated['city'],
                'skill_level' => $validated['skill_level'],
                'gender' => $validated['gender'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'availability' => isset($validated['availability']) ? ['note' => $validated['availability']] : null,
                'is_premium' => (bool) ($validated['is_premium'] ?? false),
            ],
        );

        $user->hobbies()->sync($validated['hobbies']);

        // Silinecek fotoğraflar (sadece bu kullanıcıya ait olanlar)
        if (!empty($validated['remove_photos'])) {
            $toRemove = $user->photos()->whereIn('id', $validated['remove_photos'])->get();
            foreach ($toRemove as $photo) {
                Storage::disk('public')->delete($photo->path);
                $photo->delete();
            }
        }

        // Yeni fotoğraflar (max 5 toplam)
        if (!empty($validated['photos'])) {
            $currentCount = $user->photos()->count();
            $maxNew = 5 - $currentCount;
            $newFiles = array_slice($request->file('photos'), 0, $maxNew);
            $sortStart = $user->photos()->max('sort_order') + 1;
            $dir = 'user-photos/' . $user->id;
            foreach ($newFiles as $i => $file) {
                $path = $file->store($dir, 'public');
                $user->photos()->create([
                    'path' => $path,
                    'sort_order' => $sortStart + $i,
                ]);
            }
        }

        return redirect()->route('home')->with('status', 'Profil güncellendi.');
    }
}
