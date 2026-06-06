@extends('layouts.seller')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold text-gray-900">Buyer Inquiries</h2>
        <span class="text-sm text-gray-500">
            {{ $messages->where('is_read', false)->count() }} new unread
        </span>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @forelse($messages as $message)
        <div class="p-6 {{ !$message->is_read ? 'bg-blue-50' : '' }} border-b border-gray-100 last:border-0">
            <div class="flex items-start gap-4">
                <img src="{{ $message->sender->avatar_url }}" 
                    class="h-12 w-12 rounded-full object-cover bg-gray-100 flex-shrink-0" 
                    alt=""
                    onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($message->sender->name) }}&background=3b82f6&color=fff&size=128'">
                
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $message->sender->name }}</p>
                            <p class="text-sm text-gray-500">
                                Re: <a href="{{ route('seller.properties.show', $message->property) }}" class="text-blue-600 hover:underline">{{ Str::limit($message->property->title, 40) }}</a>
                            </p>
                        </div>
                        <span class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border border-gray-200 mt-2">
                        <p class="text-gray-700">{{ $message->message }}</p>
                        @if($message->phone)
                            <p class="text-sm text-gray-500 mt-2">
                                <i class="fas fa-phone mr-1"></i> Buyer phone: {{ $message->phone }}
                            </p>
                        @endif
                    </div>

                    <!-- Reply Form -->
                    <form action="{{ route('seller.messages.reply', $message) }}" method="POST" class="mt-3 flex gap-2">
                        @csrf
                        <input type="text" name="reply_message" required
                            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm"
                            placeholder="Type your reply...">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-reply mr-1"></i> Reply
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="p-12 text-center">
            <i class="fas fa-inbox text-5xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-1">No inquiries yet</h3>
            <p class="text-gray-500">Buyers will contact you when they're interested in your properties.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $messages->links() }}
    </div>
</div>
@endsection