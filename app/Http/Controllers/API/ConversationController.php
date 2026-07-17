<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $conversations = Conversation::where('buyer_id', $userId)
            ->orWhere('seller_id', $userId)
            ->with([
                'buyer:id,name,avatar',
                'seller:id,name,avatar',
                'product:id,title,price',
                'product.images' => fn($q) => $q->where('is_primary', true),
                'lastMessage',
            ])
            ->withCount(['messages as unread_count' => function ($q) use ($userId) {
                $q->where('sender_id', '!=', $userId)->where('is_read', false);
            }])
            ->orderByDesc('last_message_at')
            ->paginate(20);

        $conversations->getCollection()->transform(function ($conv) use ($userId) {
            $conv->other_user = $conv->buyer_id === $userId ? $conv->seller : $conv->buyer;
            unset($conv->buyer, $conv->seller);
            return $conv;
        });

        return response()->json($conversations);
    }

    public function store(Request $request)
    {
        $request->validate([
            'seller_id' => 'required|exists:users,id',
            'product_id' => 'nullable|exists:products,id',
        ]);

        if ($request->seller_id == $request->user()->id) {
            return response()->json(['message' => 'Vous ne pouvez pas vous envoyer un message.'], 422);
        }

        $conversation = Conversation::firstOrCreate([
            'buyer_id' => $request->user()->id,
            'seller_id' => $request->seller_id,
            'product_id' => $request->product_id,
        ]);

        $conversation->load(['buyer:id,name,avatar', 'seller:id,name,avatar', 'product:id,title,price']);

        return response()->json($conversation);
    }
}
