{{-- resources/views/buyer/messages/chat.blade.php --}}
@extends('layouts.buyer')

@section('content')
<div class="flex h-[calc(100vh-64px)]">
    <!-- Conversations Sidebar -->
    <div class="w-80 bg-white border-r border-gray-200 flex flex-col">
        <!-- Header -->
        <div class="p-4 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Messages</h2>
        </div>

        <!-- Search -->
        <div class="p-3">
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" placeholder="Search messages..." 
                    class="w-full pl-10 pr-3 py-2 bg-gray-100 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <!-- Conversations List -->
        <div class="flex-1 overflow-y-auto">
            @php
                $conversations = \App\Models\Conversation::where('buyer_id', auth()->id())
                    ->with(['property', 'seller', 'lastMessage'])
                    ->orderBy('last_message_at', 'desc')
                    ->get();
            @endphp
            
            @forelse($conversations as $conv)
                @php
                    $unreadCount = $conv->messages()
                        ->where('receiver_id', auth()->id())
                        ->where('is_read', false)
                        ->count();
                    $lastMsg = $conv->lastMessage;
                @endphp
                <a href="{{ route('buyer.messages.chat', $conv) }}" 
                    class="flex items-center gap-3 p-3 hover:bg-gray-50 {{ $conversation->id === $conv->id ? 'bg-blue-50 border-l-4 border-blue-600' : '' }}">
                    <div class="relative flex-shrink-0">
                        <img src="{{ $conv->seller->avatar_url }}" 
                            class="h-12 w-12 rounded-full object-cover"
                            onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($conv->seller->name) }}&background=3b82f6&color=fff&size=128'">
                        @if($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 h-4 w-4 bg-red-500 rounded-full border-2 border-white"></span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <p class="font-semibold text-gray-900 truncate">{{ $conv->seller->name }}</p>
                            @if($lastMsg)
                                <span class="text-xs text-gray-500">{{ $lastMsg->created_at->diffForHumans(null, true) }}</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-500 truncate {{ $unreadCount > 0 ? 'font-semibold text-gray-900' : '' }}">
                                @if($lastMsg)
                                    @if($lastMsg->sender_id === auth()->id())
                                        <span class="text-blue-600">You: </span>
                                    @endif
                                    {{ Str::limit($lastMsg->message, 25) }}
                                @else
                                    No messages
                                @endif
                            </p>
                            @if($unreadCount > 0)
                                <span class="bg-blue-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $unreadCount }}</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-400 truncate">
                            {{ Str::limit($conv->property->title, 20) }}
                        </p>
                    </div>
                </a>
            @empty
                <div class="p-8 text-center">
                    <i class="fas fa-comments text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500 text-sm">No conversations yet</p>
                    <a href="{{ route('buyer.properties.index') }}" class="text-blue-600 text-sm hover:underline mt-2 inline-block">
                        Browse properties
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Chat Area -->
    <div class="flex-1 flex flex-col bg-gray-50">
        <!-- Chat Header -->
        <div class="bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <img src="{{ $otherUser->avatar_url }}" 
                        class="h-10 w-10 rounded-full object-cover"
                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($otherUser->name) }}&background=3b82f6&color=fff&size=128'">
                </div>
                <div>
                    <h1 class="font-semibold text-gray-900">{{ $otherUser->name }}</h1>
                    <p class="text-xs text-gray-500">Seller</p>
                </div>
            </div>
            <a href="{{ route('buyer.properties.show', $property) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                <i class="fas fa-external-link-alt mr-1"></i> View Property
            </a>
        </div>

        <!-- Property Preview -->
        <div class="mx-4 mt-4 p-3 bg-white rounded-lg border-l-4 border-blue-600 flex items-center gap-3">
            @php
                $propImage = $property->primary_image;
            @endphp
            @if($propImage)
                <img src="{{ $propImage }}" class="h-14 w-14 rounded-lg object-cover flex-shrink-0" alt="">
            @else
                <div class="h-14 w-14 rounded-lg bg-gray-300 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-image text-gray-500"></i>
                </div>
            @endif
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-gray-900 text-sm truncate">{{ $property->title }}</p>
                <p class="text-blue-600 font-bold">{{ $property->formatted_price }}</p>
                <p class="text-xs text-gray-500">{{ $property->city }}, {{ $property->state }}</p>
            </div>
            <a href="{{ route('buyer.properties.show', $property) }}" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>

        <!-- Messages -->
        <div id="messages-area" class="flex-1 overflow-y-auto px-4 py-4 space-y-1">
            @php
                $currentDate = null;
            @endphp
            
            @foreach($messages as $message)
                @php
                    $messageDate = $message->created_at->format('Y-m-d');
                    $showDate = $messageDate !== $currentDate;
                    $currentDate = $messageDate;
                @endphp
                
                @if($showDate)
                    <div class="flex justify-center my-4">
                        <span class="text-xs text-gray-500 bg-gray-200 px-3 py-1 rounded-full">
                            @if($message->created_at->isToday())
                                Today
                            @elseif($message->created_at->isYesterday())
                                Yesterday
                            @else
                                {{ $message->created_at->format('F j, Y') }}
                            @endif
                        </span>
                    </div>
                @endif

                <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }} mb-2">
                    <div class="flex items-end gap-2 max-w-[70%]">
                        @if($message->sender_id !== auth()->id())
                            <img src="{{ $message->sender->avatar_url }}" 
                                class="h-8 w-8 rounded-full object-cover flex-shrink-0 mb-1"
                                onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($message->sender->name) }}&background=3b82f6&color=fff&size=128'">
                        @endif
                        
                        <div class="px-4 py-2 {{ $message->sender_id === auth()->id() ? 'bg-blue-600 text-white rounded-2xl rounded-br-sm' : 'bg-white text-gray-900 rounded-2xl rounded-bl-sm shadow-sm' }}">
                            <p class="text-sm leading-relaxed">{{ $message->message }}</p>
                            <div class="flex items-center gap-1 mt-1 {{ $message->sender_id === auth()->id() ? 'justify-end text-blue-200' : 'text-gray-400' }}">
                                <span class="text-xs">{{ $message->created_at->format('g:i A') }}</span>
                                @if($message->sender_id === auth()->id())
                                    @if($message->is_read)
                                        <i class="fas fa-check-double text-xs"></i>
                                    @else
                                        <i class="fas fa-check text-xs"></i>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Input Area -->
        <div class="bg-white border-t border-gray-200 px-4 py-3">
            <form action="{{ route('buyer.messages.send', $conversation) }}" method="POST" class="flex items-center gap-2">
                @csrf
                <button type="button" class="p-2 text-gray-500 hover:text-gray-700 rounded-full hover:bg-gray-100 transition">
                    <i class="fas fa-plus-circle text-xl"></i>
                </button>
                
                <div class="flex-1 bg-gray-100 rounded-full flex items-center px-4 py-2 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500 transition">
                    <input type="text" name="message" 
                        class="flex-1 bg-transparent outline-none text-sm"
                        placeholder="Type a message..."
                        autocomplete="off"
                        autofocus>
                    <button type="button" class="p-1 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-smile text-lg"></i>
                    </button>
                </div>
                
                <button type="submit" class="p-2 text-blue-600 hover:bg-blue-50 rounded-full transition">
                    <i class="fas fa-paper-plane text-xl"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection