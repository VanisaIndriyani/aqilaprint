@extends('layouts.app')

@section('content')
<style>
    .customer-chat-shell {
        max-width: 980px;
    }
    .customer-chat-card {
        border: 0;
        border-radius: 1.1rem;
        overflow: hidden;
        box-shadow: 0 1.1rem 2.5rem rgba(2, 6, 23, 0.12);
    }
    .customer-chat-header {
        background: linear-gradient(90deg, rgba(15,23,42,0.96), rgba(37,99,235,0.96));
        color: #fff;
        border-bottom: 0;
        padding: 0.9rem 1rem;
    }
    .customer-chat-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .customer-chat-avatar {
        width: 42px;
        height: 42px;
        border-radius: 999px;
        background: rgba(255,255,255,0.16);
        border: 1px solid rgba(255,255,255,0.25);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
    }
    .customer-chat-subtitle {
        font-size: 0.8rem;
        opacity: 0.85;
    }
    .customer-chat-body {
        background: radial-gradient(circle at top left, rgba(227,242,255,0.9) 0, #f8fafc 45%, #f8fafc 100%);
        padding: 1rem;
    }
    .customer-chat-messages {
        max-height: 64vh;
        overflow: auto;
        padding-right: 4px;
    }
    .customer-chat-row {
        display: flex;
        margin-bottom: 0.75rem;
    }
    .customer-chat-row.me {
        justify-content: flex-end;
    }
    .customer-chat-row.them {
        justify-content: flex-start;
    }
    .customer-chat-bubble {
        max-width: min(720px, 86%);
        padding: 0.6rem 0.8rem;
        border-radius: 1rem;
        box-shadow: 0 0.35rem 1rem rgba(15,23,42,0.08);
        white-space: pre-wrap;
        word-break: break-word;
    }
    .customer-chat-bubble-me {
        background: linear-gradient(135deg, #0a2f6d, #12439c);
        color: #fff;
    }
    .customer-chat-bubble-admin {
        background: #ffffff;
        color: #0f172a;
        border: 1px solid rgba(148,163,184,0.35);
    }
    .customer-chat-bubble-ai {
        background: linear-gradient(135deg, #6d28d9, #4f46e5);
        color: #fff;
    }
    .customer-chat-meta {
        font-size: 0.72rem;
        margin-top: 0.25rem;
        opacity: 0.75;
    }
    .customer-chat-meta.me {
        color: rgba(255,255,255,0.8);
    }
    .customer-chat-meta.them {
        color: #64748b;
    }
    .customer-chat-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.15rem 0.5rem;
        border-radius: 999px;
        font-size: 0.72rem;
        background: rgba(255,255,255,0.16);
        border: 1px solid rgba(255,255,255,0.25);
    }
    .customer-chat-footer {
        background: #fff;
        border-top: 1px solid rgba(148,163,184,0.25);
        padding: 0.75rem 1rem;
    }
    .customer-chat-input {
        resize: none;
        border-radius: 0.9rem;
    }
</style>

<div class="container py-4 customer-chat-shell">
    <div class="card customer-chat-card">
        <div class="customer-chat-header">
            <div class="customer-chat-title">
                <span class="customer-chat-avatar">
                    <i class="bi bi-headset"></i>
                </span>
                <div class="flex-grow-1">
                    <div class="fw-semibold d-flex align-items-center gap-2">
                        Pesan Admin
                        @if(env('CHAT_AI_AUTO_REPLY', false))
                            <span class="customer-chat-chip">AI aktif</span>
                        @endif
                    </div>
                    <div class="customer-chat-subtitle">Balasan admin akan muncul di sini</div>
                </div>
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-house-door me-1"></i>Home
                </a>
            </div>
        </div>

        <div class="customer-chat-body">
            <div class="customer-chat-messages" id="customerChatMessages">
                @forelse($messages as $m)
                    @php
                        $isMe = $m->sender_role === 'customer';
                        $isAi = $m->sender_role === 'ai';
                        $metaClass = ($isMe || $isAi) ? 'me' : 'them';
                        $bubbleClass = $isMe ? 'customer-chat-bubble-me' : ($isAi ? 'customer-chat-bubble-ai' : 'customer-chat-bubble-admin');
                    @endphp
                    <div class="customer-chat-row {{ $isMe ? 'me' : 'them' }}">
                        <div class="customer-chat-bubble {{ $bubbleClass }}">
                            <div class="small">{!! nl2br(e($m->body)) !!}</div>
                            <div class="customer-chat-meta {{ $metaClass }}">
                                @if($isAi)
                                    AI •
                                @endif
                                {{ $m->created_at->format('d M Y H:i') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-5">
                        Belum ada pesan. Mulai chat dengan admin lewat form di bawah.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="customer-chat-footer">
            <form method="POST" action="{{ route('messages.send') }}" id="customerChatForm">
                @csrf
                <div class="d-flex gap-2 align-items-end">
                    <div class="flex-grow-1">
                        <textarea name="body" id="customerChatInput" rows="1" class="form-control customer-chat-input @error('body') is-invalid @enderror" placeholder="Tulis pesan...">{{ old('body') }}</textarea>
                        <div class="text-muted small mt-1">Enter untuk kirim • Shift+Enter untuk baris baru</div>
                        @error('body')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-1"></i>Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        var box = document.getElementById('customerChatMessages');
        var input = document.getElementById('customerChatInput');
        var form = document.getElementById('customerChatForm');
        if (box) box.scrollTop = box.scrollHeight;
        if (!input || !form) return;

        input.addEventListener('input', function () {
            input.style.height = '';
            input.style.height = Math.min(input.scrollHeight, 160) + 'px';
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                form.requestSubmit();
            }
        });
    })();
</script>
@endsection
