<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserPhoto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class UserPhotoSeeder extends Seeder
{
    /**
     * Tüm kullanıcılara en az 1, en fazla 4 fotoğraf ekler (kayıtta zorunlu olduğu için).
     * Görseller picsum.photos üzerinden alınır (seed sırasında internet gerekir).
     */
    public function run(): void
    {
        $userIds = User::query()->pluck('id');

        foreach ($userIds as $userId) {
            $existingCount = UserPhoto::query()->where('user_id', $userId)->count();
            if ($existingCount >= 3) {
                continue;
            }
            $count = random_int(3, 4);
            $count = min($count, 5 - $existingCount);
            if ($count <= 0) {
                continue;
            }
            $dir = 'user-photos/' . $userId;

            for ($i = 0; $i < $count; $i++) {
                $imageContent = $this->fetchRandomImage() ?? $this->placeholderJpeg();
                $filename = 'seed-' . uniqid() . '.jpg';
                $path = $dir . '/' . $filename;
                Storage::disk('public')->put($path, $imageContent);

                UserPhoto::query()->create([
                    'user_id' => $userId,
                    'path' => $path,
                    'sort_order' => $i,
                ]);
            }
        }
    }

    private function fetchRandomImage(): ?string
    {
        $url = 'https://picsum.photos/400/500?' . uniqid();
        try {
            $response = Http::timeout(10)->get($url);
            if ($response->successful()) {
                $body = $response->body();
                if (strlen($body) >= 1000) {
                    return $body;
                }
            }
        } catch (\Throwable) {
            // Ağ yoksa placeholder kullan
        }

        return $this->placeholderJpeg();
    }

    /** İnternet yokken kullanılacak minimal geçerli JPEG (1x1 piksel) */
    private function placeholderJpeg(): string
    {
        return (string) base64_decode(
            '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAMCAgMCAgMDAwMEAwMEBQgFBQQEBQoHBwYIDAoMDAsKCwsNDhIQDQ4RDgsLEBYQERMUFRUVDA8XGBYUGBIUFRT/wAALCAABAAEBAREA/8QAFAABAAAAAAAAAAAAAAAAAAAACf/EABQQAQAAAAAAAAAAAAAAAAAAAAD/2gAIAQEAAD8AKp//2Q==',
            true
        );
    }
}
