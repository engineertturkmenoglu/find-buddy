<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;

class MessageController extends Controller
{
    public function store(StoreMessageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Message::query()->create([
            'buddy_request_id' => $validated['buddy_request_id'],
            'sender_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return redirect()->to(route('home') . '#mesajlar')->with('status', 'Mesaj gönderildi.');
    }
}
