<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MessageController extends Controller
{
    // Get or create conversation
    private function getOrCreateConversation(Property $property, $buyerId, $sellerId)
    {
        $conversation = Conversation::where('property_id', $property->id)
            ->where('buyer_id', $buyerId)
            ->where('seller_id', $sellerId)
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'property_id' => $property->id,
                'buyer_id' => $buyerId,
                'seller_id' => $sellerId,
                'last_message_at' => now(),
            ]);
        }

        return $conversation;
    }

    // Buyer sends first message to seller (from property page)
    public function store(Request $request, Property $property)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:2000',
            'phone' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        if ($property->status !== 'available') {
            return redirect()->back()
                ->with('error', 'This property is no longer available.');
        }

        $buyerId = auth()->id();
        $sellerId = $property->seller_id;

        // Get or create conversation
        $conversation = $this->getOrCreateConversation($property, $buyerId, $sellerId);

        $message = Message::create([
            'property_id' => $property->id,
            'sender_id' => $buyerId,
            'receiver_id' => $sellerId,
            'message' => $request->message,
            'phone' => $request->phone,
            'is_read' => false,
        ]);

        // Update conversation last message time
        $conversation->update(['last_message_at' => now()]);

        return redirect()->route('buyer.messages.chat', $conversation)
            ->with('success', 'Message sent! You can now chat with the seller.');
    }

    // Send message from chat interface
    public function sendMessage(Request $request, Conversation $conversation)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        // Verify user is part of conversation
        if ($conversation->buyer_id !== auth()->id() && $conversation->seller_id !== auth()->id()) {
            abort(403);
        }

        $receiverId = auth()->id() === $conversation->buyer_id 
            ? $conversation->seller_id 
            : $conversation->buyer_id;

        $message = Message::create([
            'property_id' => $conversation->property_id,
            'sender_id' => auth()->id(),
            'receiver_id' => $receiverId,
            'message' => $request->message,
            'is_read' => false,
        ]);

        // Update conversation
        $conversation->update(['last_message_at' => now()]);

        return redirect()->back();
    }

    // Buyer views their conversations list
    public function buyerConversations()
    {
        $conversations = Conversation::where('buyer_id', auth()->id())
            ->with(['property', 'seller', 'lastMessage'])
            ->orderBy('last_message_at', 'desc')
            ->get();

        return view('buyer.messages.conversations', [
            'title' => 'My Messages',
            'conversations' => $conversations,
        ]);
    }

    // Buyer chat view
    public function buyerChat(Conversation $conversation)
    {
        // Verify ownership
        if ($conversation->buyer_id !== auth()->id()) {
            abort(403);
        }

        // Mark messages as read
        Message::where('property_id', $conversation->property_id)
            ->where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $messages = Message::where('property_id', $conversation->property_id)
            ->where(function ($query) use ($conversation) {
                $query->where(function ($q) use ($conversation) {
                    $q->where('sender_id', $conversation->buyer_id)
                      ->where('receiver_id', $conversation->seller_id);
                })->orWhere(function ($q) use ($conversation) {
                    $q->where('sender_id', $conversation->seller_id)
                      ->where('receiver_id', $conversation->buyer_id);
                });
            })
            ->with(['sender'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('buyer.messages.chat', [
            'title' => 'Chat with ' . $conversation->seller->name,
            'conversation' => $conversation,
            'messages' => $messages,
            'property' => $conversation->property,
            'otherUser' => $conversation->seller,
        ]);
    }

    // Seller views their conversations list
    public function sellerConversations()
    {
        $conversations = Conversation::where('seller_id', auth()->id())
            ->with(['property', 'buyer', 'lastMessage'])
            ->orderBy('last_message_at', 'desc')
            ->get();

        return view('seller.messages.conversations', [
            'title' => 'Buyer Inquiries',
            'conversations' => $conversations,
        ]);
    }

    // Seller chat view
    public function sellerChat(Conversation $conversation)
    {
        // Verify ownership
        if ($conversation->seller_id !== auth()->id()) {
            abort(403);
        }

        // Mark messages as read
        Message::where('property_id', $conversation->property_id)
            ->where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $messages = Message::where('property_id', $conversation->property_id)
            ->where(function ($query) use ($conversation) {
                $query->where(function ($q) use ($conversation) {
                    $q->where('sender_id', $conversation->buyer_id)
                      ->where('receiver_id', $conversation->seller_id);
                })->orWhere(function ($q) use ($conversation) {
                    $q->where('sender_id', $conversation->seller_id)
                      ->where('receiver_id', $conversation->buyer_id);
                });
            })
            ->with(['sender'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('seller.messages.chat', [
            'title' => 'Chat with ' . $conversation->buyer->name,
            'conversation' => $conversation,
            'messages' => $messages,
            'property' => $conversation->property,
            'otherUser' => $conversation->buyer,
        ]);
    }

    // Get unread count for navbar (AJAX)
    public function unreadCount()
    {
        $count = Message::where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }
}