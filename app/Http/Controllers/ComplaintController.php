<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reported_user_id' => ['required', 'exists:users,id'],
            'buddy_request_id' => ['nullable', 'exists:buddy_requests,id'],
            'description' => ['required', 'string', 'max:2000'],
            'screenshot' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ], [
            'description.required' => 'Şikayet açıklaması zorunludur.',
            'description.max' => 'Açıklama en fazla 2000 karakter olabilir.',
            'screenshot.image' => 'Sadece resim dosyası yükleyebilirsiniz.',
            'screenshot.max' => 'Ekran görüntüsü en fazla 5 MB olabilir.',
        ]);

        $user = $request->user();

        if ((int) $validated['reported_user_id'] === (int) $user->id) {
            return back()->withErrors(['reported_user_id' => 'Kendinizi şikayet edemezsiniz.']);
        }

        $screenshotPath = null;
        if ($request->hasFile('screenshot')) {
            $screenshotPath = $request->file('screenshot')->store('complaints', 'public');
        }

        Complaint::query()->create([
            'reporter_id' => $user->id,
            'reported_user_id' => $validated['reported_user_id'],
            'buddy_request_id' => $validated['buddy_request_id'] ?? null,
            'description' => $validated['description'],
            'screenshot_path' => $screenshotPath,
        ]);

        return redirect()->route('home')->with('status', 'Şikayetiniz alındı. İncelenecektir.');
    }
}
