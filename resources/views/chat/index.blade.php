@extends('layouts.app')

@section('title', __('chat.community_hub'))

@section('content')
<div class="h-[calc(100vh-160px)] flex gap-8">
    <!-- Channels List -->
    <aside class="w-64 flex flex-col gap-6">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-50 flex-grow overflow-y-auto no-scrollbar">
            <h3 class="font-headline text-xs font-bold text-slate-400 uppercase tracking-widest mb-6 px-2">{{ __('chat.active_network') }}</h3>
            <div class="space-y-2">
                @foreach ($channels as $chan)
                    <a href="{{ route('chat.index', $chan->id) }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ $channel->id == $chan->id ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'text-slate-500 hover:bg-slate-50' }}">
                        <span class="material-symbols-outlined text-lg">
                            {{ $chan->type == 'global' ? 'public' : ($chan->type == 'classe' ? 'school' : 'group') }}
                        </span>
                        <span class="font-bold text-sm">{{ $chan->name ?? __('chat.'.$chan->type.'_chat') }}</span>
                    </a>
                @endforeach
            </div>

            <h3 class="font-headline text-xs font-bold text-slate-400 uppercase tracking-widest mt-10 mb-6 px-2">{{ __('chat.friends') }}</h3>
            <div class="space-y-4 px-2">
                <div class="flex items-center gap-3 group cursor-pointer">
                    <div class="relative">
                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-500">JD</div>
                        <span class="absolute bottom-0 right-0 w-2 h-2 bg-green-500 rounded-full border-2 border-white"></span>
                    </div>
                    <span class="text-xs font-bold text-slate-600 group-hover:text-primary transition-colors">Jane Doe</span>
                </div>
            </div>
        </div>
    </aside>

    <!-- Chat Area -->
    <main class="flex-grow flex flex-col bg-white rounded-3xl shadow-sm border border-slate-50 overflow-hidden">
        <!-- Chat Header -->
        <header class="p-6 border-b border-slate-50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined">{{ $channel->type == 'global' ? 'public' : 'groups' }}</span>
                </div>
                <div>
                    <h4 class="font-headline font-bold text-slate-900">{{ $channel->name ?? __('chat.'.$channel->type.'_chat') }}</h4>
                    <p class="text-[10px] text-green-500 font-bold uppercase tracking-widest">12 {{ __('chat.online') }}</p>
                </div>
            </div>
            <button class="w-10 h-10 rounded-xl hover:bg-slate-50 text-slate-400 transition-colors flex items-center justify-center">
                <span class="material-symbols-outlined">more_vert</span>
            </button>
        </header>

        <!-- Messages -->
        <div id="message-container" class="flex-grow p-8 overflow-y-auto space-y-6 no-scrollbar scrolling-touch">
            @forelse ($messages as $msg)
                <div class="flex gap-4 {{ $msg->user_id == auth()->id() ? 'flex-row-reverse' : '' }}">
                    <div class="w-9 h-9 rounded-full bg-slate-100 flex-shrink-0 flex items-center justify-center text-[10px] font-bold text-slate-500">
                        {{ strtoupper(substr($msg->user->name, 0, 2)) }}
                    </div>
                    <div class="max-w-[70%] {{ $msg->user_id == auth()->id() ? 'items-end' : '' }} flex flex-col gap-1.5">
                        <div class="flex items-center gap-2 {{ $msg->user_id == auth()->id() ? 'flex-row-reverse' : '' }}">
                            <span class="text-[10px] font-bold text-slate-900">{{ $msg->user->name }}</span>
                            <span class="text-[8px] font-bold text-slate-400 uppercase">{{ $msg->created_at->format('H:i') }}</span>
                        </div>
                        <div class="px-4 py-3 rounded-2xl text-sm leading-relaxed {{ $msg->user_id == auth()->id() ? 'bg-primary text-white rounded-tr-none shadow-md shadow-primary/10' : 'bg-slate-50 text-slate-700 rounded-tl-none' }}">
                            {{ $msg->content }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="h-full flex flex-col items-center justify-center text-slate-400 gap-4 opacity-40">
                    <span class="material-symbols-outlined text-6xl">forum</span>
                    <p class="text-sm font-bold uppercase tracking-widest">{{ __('chat.no_messages') }}</p>
                </div>
            @endforelse
        </div>

        <!-- Input -->
        <footer class="p-6 pt-0">
            <form id="chat-form" onsubmit="event.preventDefault(); sendMessage();" class="bg-slate-50 p-2 rounded-2xl flex items-center gap-2 focus-within:bg-white focus-within:ring-2 focus-within:ring-primary/10 transition-all border border-transparent focus-within:border-slate-100">
                <button type="button" class="w-10 h-10 rounded-xl text-slate-400 hover:text-primary transition-colors flex items-center justify-center">
                    <span class="material-symbols-outlined">add_circle</span>
                </button>
                <input id="message-input" type="text" placeholder="{{ __('chat.type_message') }}" class="flex-grow bg-transparent border-none focus:ring-0 text-sm py-3 px-2 outline-none">
                <button type="submit" class="w-10 h-10 rounded-xl bg-primary text-white shadow-lg shadow-primary/20 hover:scale-105 transition-all flex items-center justify-center">
                    <span class="material-symbols-outlined text-xl">send</span>
                </button>
            </form>
        </footer>
    </main>
</div>

@push('scripts')
@vite(['resources/js/app.js'])
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('message-container');
        const channelId = "{{ $channel->id }}";
        const userId = "{{ auth()->id() }}";
        
        container.scrollTop = container.scrollHeight;

        // Écouter les messages en temps réel avec Echo
        if (window.Echo) {
            window.Echo.join(`chat.${channelId}`)
                .listen('MessageSent', (e) => {
                    appendMessage(e.message);
                });
        }

        window.sendMessage = function() {
            const input = document.getElementById('message-input');
            const content = input.value.trim();
            if (!content) return;

            fetch('{{ route("chat.send", $channel->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ content: content })
            })
            .then(response => response.json())
            .then(data => {
                input.value = '';
                appendMessage(data.message);
            });
        }

        function appendMessage(msg) {
            const isMe = msg.user_id == userId;
            const msgHtml = `
                <div class="flex gap-4 ${isMe ? 'flex-row-reverse' : ''}">
                    <div class="w-9 h-9 rounded-full bg-slate-100 flex-shrink-0 flex items-center justify-center text-[10px] font-bold text-slate-500">
                        ${msg.user.name.substring(0, 2).toUpperCase()}
                    </div>
                    <div class="max-w-[70%] ${isMe ? 'items-end' : ''} flex flex-col gap-1.5">
                        <div class="flex items-center gap-2 ${isMe ? 'flex-row-reverse' : ''}">
                            <span class="text-[10px] font-bold text-slate-900">${msg.user.name}</span>
                            <span class="text-[8px] font-bold text-slate-400 uppercase">{{ __('chat.just_now') }}</span>
                        </div>
                        <div class="px-4 py-3 rounded-2xl text-sm leading-relaxed ${isMe ? 'bg-primary text-white rounded-tr-none shadow-md shadow-primary/10' : 'bg-slate-50 text-slate-700 rounded-tl-none'}">
                            ${msg.content}
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', msgHtml);
            container.scrollTop = container.scrollHeight;
        }
    });
</script>
@endpush
@endsection
