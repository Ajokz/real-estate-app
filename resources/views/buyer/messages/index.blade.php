@extends('layouts.buyer')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-xl font-semibold text-gray-900 mb-6">My Messages</h2>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @forelse($messages as $message)
        <div class="p-6 {{ !$message->is_read && $message->receiver_id === auth()->id() ? 'bg-blue-50' : '' }} border-b border-gray-100 last:border-0">
            <div class="flex items-start gap-4">
                <img src="{{ $message->receiver->avatar_url }}" 
                    class="h-12 w-12 rounded-full object-cover bg-gray-100 flex-shrink-0" 
                    alt=""
                    onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($message->receiver->name) }}&background=3b82f6&color=fff&size=128'">
                
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                        <div>
                            <p class="font-semibold text-gray-900">To: {{ $message->receiver->name }}</p>
                            <p class="text-sm text-gray-500">
                                Re: <a href="{{ route('buyer.properties.show', $message->property) }}" class="text-blue-600 hover:underline">{{ Str::limit($message->property->title, 40) }}</a>
                            </p>
                        </div>
                        <span class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border border-gray-200 mt-2">
                        <p class="text-gray-700">{{ $message->message }}</p>
                    </div>

                    @if($message->receiver_id === auth()->id())
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-2">
                            <i class="fas fa-reply mr-1"></i> Seller replied
                        </span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="p-12 text-center">
            <i class="fas fa-comments text-5xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-1">No messages yet</h3>
            <p class="text-gray-500">Start browsing properties and contact sellers.</p>
            <a href="{{ route('buyer.properties.index') }}" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Browse Properties
            </a>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $messages->links() }}
    </div>
</div>
@endsection