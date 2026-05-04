@extends('layouts.admin')

@section('admin-content')
<style>
    .admin-chat-shell {
        max-width: 1100px;
        margin: 0 auto;
    }
    .admin-chat-card {
        border: 0;
        border-radius: 1.1rem;
        overflow: hidden;
        box-shadow: 0 1.1rem 2.5rem rgba(2, 6, 23, 0.12);
    }
    .admin-chat-header {
        background: linear-gradient(90deg, rgba(15,23,42,0.96), rgba(37,99,235,0.96));
        color: #fff;
        border-bottom: 0;
        padding: 0.9rem 1rem;
    }
    .admin-chat-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .admin-chat-avatar {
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
    .admin-chat-subtitle {
        font-size: 0.8rem;
        opacity: 0.85;
    }
    .admin-chat-body {
        background: radial-gradient(circle at top left, rgba(227,242,255,0.9) 0, #f8fafc 45%, #f8fafc 100%);
        padding: 1rem;
    }
    .admin-chat-messages {
        max-height: 62vh;
        overflow: auto;
        padding-right: 4px;
    }
    .admin-chat-row {
        display: flex;
        margin-bottom: 0.75rem;
        align-items: flex-start;
    }
    .admin-chat-row.me {
        justify-content: flex-end;
    }
    .admin-chat-row.them {
        justify-content: flex-start;
    }
    .admin-chat-bubble {
        max-width: min(560px, 86%);
        padding: 0.55rem 0.75rem;
        border-radius: 1rem;
        box-shadow: 0 0.35rem 1rem rgba(15,23,42,0.08);
        white-space: pre-wrap;
        word-break: break-word;
        line-height: 1.35;
        display: inline-flex;
        flex-direction: column;
        gap: 0.25rem;
        align-self: flex-start;
    }
    .admin-chat-bubble-me {
        background: linear-gradient(135deg, #0a2f6d, #12439c);
        color: #fff;
    }
    .admin-chat-bubble-customer {
        background: #ffffff;
        color: #0f172a;
        border: 1px solid rgba(148,163,184,0.35);
    }
    .admin-chat-bubble-ai {
        background: linear-gradient(135deg, #6d28d9, #4f46e5);
        color: #fff;
    }
    .admin-chat-meta {
        font-size: 0.72rem;
        margin-top: 0.25rem;
        opacity: 0.75;
    }
    .admin-chat-meta.me {
        color: rgba(255,255,255,0.8);
    }
    .admin-chat-meta.them {
        color: #64748b;
    }
    .admin-chat-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.15rem 0.5rem;
        border-radius: 999px;
        font-size: 0.72rem;
        background: rgba(255,255,255,0.16);
        border: 1px solid rgba(255,255,255,0.25);
    }
    .admin-chat-footer {
        background: #fff;
        border-top: 1px solid rgba(148,163,184,0.25);
        padding: 0.75rem 1rem;
    }
    .admin-chat-input {
        resize: none;
        border-radius: 0.9rem;
    }
    .admin-chat-actions .btn {
        border-radius: 0.85rem;
    }
    .admin-chat-actions .btn-outline-light {
        border-color: rgba(255,255,255,0.35);
        color: #fff;
    }
    .admin-chat-actions .btn-outline-light:hover {
        background-color: rgba(255,255,255,0.12);
    }
</style>
<div class="container-fluid">
    <div class="admin-chat-shell">
        <div class="card admin-chat-card">
            <div class="admin-chat-header">
                <div class="admin-chat-title">
                    <span class="admin-chat-avatar">
                        <i class="bi bi-person-circle"></i>
                    </span>
                    <div class="flex-grow-1">
                        <div class="fw-semibold d-flex align-items-center gap-2">
                            Chat: {{ $thread->customer?->name ?? 'Customer' }}
                            @if(env('CHAT_AI_AUTO_REPLY', false))
                                <span class="admin-chat-chip">AI aktif</span>
                            @endif
                        </div>
                        <div class="admin-chat-subtitle">{{ $thread->customer?->email ?? '-' }}</div>
                    </div>
                    <div class="admin-chat-actions d-flex gap-2">
                        <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-outline-light">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="admin-chat-body">
                <div class="admin-chat-messages" id="adminChatMessages">
                    @forelse($messages as $m)
                        @php
                            $isAi = $m->sender_role === 'ai';
                            $isMe = $m->sender_role === 'admin';
                            $metaClass = ($isMe || $isAi) ? 'me' : 'them';
                            $bubbleClass = $isMe ? 'admin-chat-bubble-me' : ($isAi ? 'admin-chat-bubble-ai' : 'admin-chat-bubble-customer');
                        @endphp
                        <div class="admin-chat-row {{ ($isMe || $isAi) ? 'me' : 'them' }}">
                            <div class="admin-chat-bubble {{ $bubbleClass }}">
                                <div class="small">{!! nl2br(e($m->body)) !!}</div>
                                <div class="admin-chat-meta {{ $metaClass }}">
                                    @if($isAi)
                                        AI •
                                    @endif
                                    {{ $m->created_at->format('d M Y H:i') }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            Belum ada pesan.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="admin-chat-footer">
                <form method="POST" action="{{ route('admin.messages.send', $thread) }}" id="adminChatForm">
                    @csrf
                    <div class="d-flex flex-column flex-md-row gap-2 align-items-md-end">
                        <div class="flex-grow-1">
                            <textarea name="body" id="replyBody" rows="1" class="form-control admin-chat-input @error('body') is-invalid @enderror" placeholder="Tulis balasan...">{{ old('body') }}</textarea>
                            <div class="text-muted small mt-1">Enter untuk kirim • Shift+Enter untuk baris baru</div>
                            @error('body')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary" id="btnAiDraft">
                                <i class="bi bi-magic me-1"></i>Draft AI
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send me-1"></i>Kirim
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var btn = document.getElementById('btnAiDraft');
        var textarea = document.getElementById('replyBody');
        var messagesEl = document.getElementById('adminChatMessages');
        var formEl = document.getElementById('adminChatForm');
        if (messagesEl) messagesEl.scrollTop = messagesEl.scrollHeight;
        if (!btn || !textarea || !formEl) return;

        textarea.addEventListener('input', function () {
            textarea.style.height = '';
            textarea.style.height = Math.min(textarea.scrollHeight, 180) + 'px';
        });

        textarea.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                formEl.requestSubmit();
            }
        });

        btn.addEventListener('click', async function () {
            var tokenEl = document.querySelector('meta[name="csrf-token"]');
            var token = tokenEl ? tokenEl.getAttribute('content') : '';
            btn.disabled = true;
            btn.classList.add('disabled');

            try {
                var res = await fetch(@json(route('admin.messages.ai_draft', $thread)), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({ instruction: '' })
                });

                var data = await res.json();
                if (!res.ok) {
                    throw new Error(data.message || 'Gagal membuat draft.');
                }
                textarea.value = data.reply || '';
                textarea.dispatchEvent(new Event('input'));
                textarea.focus();
            } catch (e) {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: e.message || 'Terjadi kesalahan'
                    });
                } else {
                    alert(e.message || 'Terjadi kesalahan');
                }
            } finally {
                btn.disabled = false;
                btn.classList.remove('disabled');
            }
        });
    })();
</script>
@endsection
