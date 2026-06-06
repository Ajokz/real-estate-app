{{-- resources/views/seller/messages/conversations.blade.php --}}
@extends('layouts.seller')

@section('content')
<div class="h-[calc(100vh-80px)]">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 h-full overflow-hidden flex">
        
        <!-- Conversations Sidebar -->
        <div class="w-80 border-r border-gray-200 flex flex-col">
            <!-- Header -->
            <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">Inquiries</h2>
                @php
                    $totalUnread = \App\Models\Message::where('receiver_id', auth()->id())
                        ->where('is_read', false)
                        ->count();
                @endphp
                @if($totalUnread > 0)
                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">{{ $totalUnread }}</span>
                @endif
            </div>

            <!-- Search -->
            <div class="p-3">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Search inquiries..." 
                        class="w-full pl-10 pr-3 py-2 bg-gray-100 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Conversations List -->
            <div class="flex-1 overflow-y-auto">
                @forelse($conversations as $conversation)
                    @php
                        $unreadCount = $conversation->messages()
                            ->where('receiver_id', auth()->id())
                            ->where('is_read', false)
                            ->count();
                        $lastMessage = $conversation->lastMessage;
                    @endphp
                    <a href="{{ route('seller.inquiries.chat', $conversation) }}" 
                        class="flex items-center gap-3 p-3 hover:bg-gray-50 {{ request()->route('conversation')?->id === $conversation->id ? 'bg-blue-50 border-l-4 border-blue-600' : '' }}">
                        <div class="relative flex-shrink-0">
                            <img src="{{ $conversation->buyer->avatar_url }}" 
                                class="h-12 w-12 rounded-full object-cover"
                                onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($conversation->buyer->name) }}&background=3b82f6&color=fff&size=128'">
                            @if($unreadCount > 0)
                                <span class="absolute -top-1 -right-1 h-4 w-4 bg-red-500 rounded-full border-2 border-white"></span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <p class="font-semibold text-gray-900 truncate">{{ $conversation->buyer->name }}</p>
                                @if($lastMessage)
                                    <span class="text-xs text-gray-500">{{ $lastMessage->created_at->diffForHumans(null, true) }}</span>
                                @endif
                            </div>
                            <div class="flex items-center justify-between">
                                <p class="text-sm text-gray-500 truncate {{ $unreadCount > 0 ? 'font-semibold text-gray-900' : '' }}">
                                    @if($lastMessage)
                                        @if($lastMessage->sender_id === auth()->id())
                                            <span class="text-blue-600">You: </span>
                                        @endif
                                        {{ Str::limit($lastMessage->message, 30) }}
                                    @else
                                        New inquiry
                                    @endif
                                </p>
                                @if($unreadCount > 0)
                                    <span class="bg-blue-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $unreadCount }}</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400 mt-0.5 truncate">
                                Re: {{ Str::limit($conversation->property->title, 25) }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-1">No inquiries yet</h3>
                        <p class="text-gray-500 text-sm">Buyers will contact you about your properties</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Empty State -->
        <div class="flex-1 flex items-center justify-center bg-gray-50">
            <div class="text-center">
                <div class="h-20 w-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-headset text-blue-600 text-3xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Buyer Inquiries</h3>
                <p class="text-gray-500 max-w-sm">Select a conversation to respond to buyer inquiries about your properties.</p>
            </div>
        </div>
    </div>
</div>
@endsection