<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request, Conversation $conversation)
    {
        $userId = $request->user()->id;
        if ($conversation->buyer_id !== $userId && $conversation->seller_id !== $userId) {
            return response()->json(['message' => 'Non autorise.'], 403);
        }

        // Mark messages as read
        $conversation->messages()
            ->where('sender_id', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = $conversation->messages()
            ->with('sender:id,name,avatar')
            ->latest()
            ->paginate(50);

        return response()->json($messages);
    }

    public function store(Request $request, Conversation $conversation)
    {
        $userId = $request->user()->id;
        if ($conversation->buyer_id !== $userId && $conversation->seller_id !== $userId) {
            return response()->json(['message' => 'Non autorise.'], 403);
        }

        $validated = $request->validate([
            'content' => 'required_without:image|nullable|string|max:2000',
            'image' => 'nullable|image|max:10240',
            'is_offer' => 'boolean',
            'offer_amount' => 'nullable|numeric|min:0',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('messages', 'public');
        }

        $message = $conversation->messages()->create([
            'sender_id' => $userId,
            'content' => $validated['content'] ?? null,
            'image' => $imagePath,
            'is_offer' => $validated['is_offer'] ?? false,
            'offer_amount' => $validated['offer_amount'] ?? null,
        ]);

        $conversation->update(['last_message_at' => now()]);

        $message->load('sender:id,name,avatar');

        // TODO: Send push notification to the other user

        return response()->json($message, 201);
    }
}
