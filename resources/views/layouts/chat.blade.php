{{-- resources/views/layouts/chat.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Chat' }} - Real Estate App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Facebook Messenger Style */
        .chat-container {
            height: calc(100vh - 140px);
        }
        
        .messages-area {
            height: calc(100vh - 240px);
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #bcc0c4 #f0f2f5;
        }
        
        .messages-area::-webkit-scrollbar {
            width: 8px;
        }
        
        .messages-area::-webkit-scrollbar-track {
            background: #f0f2f5;
        }
        
        .messages-area::-webkit-scrollbar-thumb {
            background: #bcc0c4;
            border-radius: 4px;
        }

        .message-bubble {
            max-width: 65%;
            word-wrap: break-word;
            position: relative;
        }

        .message-sent {
            background: #0084ff;
            color: white;
            border-radius: 18px 18px 4px 18px;
        }

        .message-received {
            background: #e4e6eb;
            color: #050505;
            border-radius: 18px 18px 18px 4px;
        }

        .message-time {
            font-size: 11px;
            margin-top: 2px;
        }

        .message-sent .message-time {
            color: rgba(255,255,255,0.7);
        }

        .message-received .message-time {
            color: #65676b;
        }

        .chat-input {
            background: #f0f2f5;
            border-radius: 20px;
        }

        .chat-input:focus-within {
            background: #ffffff;
            box-shadow: 0 0 0 2px #0084ff;
        }

        .conversation-item:hover {
            background: #f2f2f2;
        }

        .conversation-item.active {
            background: #e7f3ff;
        }

        .online-dot {
            width: 8px;
            height: 8px;
            background: #31a24c;
            border-radius: 50%;
            position: absolute;
            bottom: 2px;
            right: 2px;
            border: 2px solid white;
        }

        .typing-indicator {
            display: none;
        }

        .typing-indicator.active {
            display: flex;
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            background: #90949c;
            border-radius: 50%;
            animation: typing 1.4s infinite;
            margin: 0 1px;
        }

        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-8px); }
        }

        .property-preview {
            background: #f0f2f5;
            border-left: 3px solid #0084ff;
        }

        .scroll-to-bottom {
            position: absolute;
            bottom: 80px;
            right: 20px;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .new-message-badge {
            background: #0084ff;
            color: white;
            font-size: 11px;
            min-width: 18px;
            height: 18px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 5px;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100">
    @yield('content')
    
    <script>
        // Auto-scroll to bottom on load
        document.addEventListener('DOMContentLoaded', function() {
            const messagesArea = document.getElementById('messages-area');
            if (messagesArea) {
                messagesArea.scrollTop = messagesArea.scrollHeight;
            }
        });

        // Enter key to send
        document.addEventListener('DOMContentLoaded', function() {
            const messageInput = document.getElementById('message-input');
            if (messageInput) {
                messageInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        document.getElementById('chat-form').submit();
                    }
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>