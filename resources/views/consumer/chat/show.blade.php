@extends('layouts.app')
@section('title', 'Chat Pesanan')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">
    {{-- Header --}}
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('consumer.orders.show', $order) }}"
           class="w-9 h-9 rounded-xl bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition flex-shrink-0">
            <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-lg font-bold text-gray-800">Chat Pesanan</h1>
            <p class="text-xs text-gray-400 font-mono">{{ $order->order_number }} · {{ $order->merchant->store_name }}</p>
        </div>
    </div>

    {{-- Chat Box --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col" style="height: 65vh;">
        {{-- Messages --}}
        <div class="flex-1 overflow-y-auto p-4 space-y-3" id="chat-messages">
            @forelse($messages as $msg)
            <div class="flex {{ $msg->sender_role === 'consumer' ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-xs lg:max-w-md">
                    @if($msg->sender_role === 'merchant')
                    <p class="text-xs text-gray-400 mb-1 ml-1">{{ $order->merchant->store_name }}</p>
                    @endif
                    <div class="px-4 py-2.5 rounded-2xl text-sm
                        {{ $msg->sender_role === 'consumer'
                            ? 'bg-green-600 text-white rounded-br-sm'
                            : 'bg-gray-100 text-gray-800 rounded-bl-sm' }}">
                        {{ $msg->body }}
                    </div>
                    <p class="text-xs text-gray-400 mt-1 {{ $msg->sender_role === 'consumer' ? 'text-right mr-1' : 'ml-1' }}">
                        {{ $msg->created_at->format('H:i') }}
                    </p>
                </div>
            </div>
            @empty
            <div class="flex items-center justify-center h-full">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-400">Belum ada pesan. Mulai chat dengan merchant!</p>
                </div>
            </div>
            @endforelse
        </div>

        {{-- Input --}}
        <div class="border-t border-gray-100 p-3">
            @if(in_array($order->status, ['completed', 'cancelled']))
                <div class="text-center text-sm text-gray-400 py-2">
                    <svg class="w-4 h-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                    </svg>
                    Pesanan sudah selesai — chat tidak dapat dikirim
                </div>
            @else
            <div class="flex gap-2">
                <input type="text" id="chat-input"
                    placeholder="Tulis pesan..."
                    class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                <button id="chat-send"
                    class="bg-green-600 text-white px-4 py-2.5 rounded-xl hover:bg-green-700 transition flex items-center gap-1.5 text-sm font-semibold">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/>
                    </svg>
                    Kirim
                </button>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
const orderId   = {{ $order->id }};
const pollUrl   = "{{ route('consumer.orders.chat.poll', $order) }}";
const sendUrl   = "{{ route('consumer.orders.chat.send', $order) }}";
const csrfToken = document.querySelector('meta[name=csrf-token]').content;
const box       = document.getElementById('chat-messages');
const input     = document.getElementById('chat-input');
const btn       = document.getElementById('chat-send');

function scrollBottom() {
    box.scrollTop = box.scrollHeight;
}

function renderMessages(messages) {
    if (messages.length === 0) return;
    box.innerHTML = '';
    messages.forEach(m => {
        const isMe = m.sender_role === 'consumer';
        box.innerHTML += `
        <div class="flex ${isMe ? 'justify-end' : 'justify-start'}">
            <div class="max-w-xs lg:max-w-md">
                ${!isMe ? `<p class="text-xs text-gray-400 mb-1 ml-1">${m.sender_name}</p>` : ''}
                <div class="px-4 py-2.5 rounded-2xl text-sm ${isMe ? 'bg-green-600 text-white rounded-br-sm' : 'bg-gray-100 text-gray-800 rounded-bl-sm'}">
                    ${m.body}
                </div>
                <p class="text-xs text-gray-400 mt-1 ${isMe ? 'text-right mr-1' : 'ml-1'}">${m.time}</p>
            </div>
        </div>`;
    });
    scrollBottom();
}

function poll() {
    fetch(pollUrl)
        .then(r => r.json())
        .then(data => renderMessages(data))
        .catch(() => {});
}

function sendMessage() {
    const body = input.value.trim();
    if (!body) return;
    input.value = '';
    btn.disabled = true;

    fetch(sendUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ body })
    })
    .then(() => { poll(); btn.disabled = false; })
    .catch(() => { btn.disabled = false; });
}

btn.addEventListener('click', sendMessage);
input.addEventListener('keydown', e => { if (e.key === 'Enter') sendMessage(); });

// Poll setiap 5 detik
poll();
setInterval(poll, 5000);
scrollBottom();
</script>
@endpush
@endsection
