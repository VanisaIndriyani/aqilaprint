<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AqilaPrint - Percetakan Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #12439c;
            --primary-blue-dark: #0a2f6d;
            --accent-yellow: #ffc107;
            --accent-green: #28a745;
            --accent-red: #dc3545;
            --soft-blue: #e6f0ff;
        }
        body {
            background: radial-gradient(circle at top left, #e3f2ff 0, #f8fafc 40%, #f8fafc 100%);
            min-height: 100vh;
        }
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: linear-gradient(90deg, var(--primary-blue-dark), var(--primary-blue));
            box-shadow: 0 0.5rem 1.2rem rgba(10, 47, 109, 0.45);
        }
        .navbar .nav-link,
        .navbar-brand {
            color: #fff;
        }
        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: var(--accent-yellow);
        }
        .navbar-brand-logo {
            height: 36px;
            width: auto;
            padding: 4px 10px;
            background-color: #ffffff;
            border-radius: 999px;
            box-shadow: 0 0.35rem 0.9rem rgba(15,23,42,0.35);
        }
        .btn-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
        }
        .btn-primary:hover {
            background-color: var(--primary-blue-dark);
            border-color: var(--primary-blue-dark);
        }
        .btn-warning {
            background-color: var(--accent-yellow);
            border-color: var(--accent-yellow);
            color: #212529;
        }
        .btn-success {
            background-color: var(--accent-green);
            border-color: var(--accent-green);
        }
        .btn-danger {
            background-color: var(--accent-red);
            border-color: var(--accent-red);
        }
        .badge-warning {
            background-color: var(--accent-yellow);
            color: #212529;
        }
        .app-shell {
            padding-bottom: 3rem;
        }
        .auth-body {
            background-color: #f8fafc;
        }
        .auth-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .auth-card {
            max-width: 900px;
            width: 100%;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 1.2rem 2.4rem rgba(15,23,42,0.12);
            background-color: #ffffff;
        }
        .auth-card-left {
            background: linear-gradient(135deg, #ffffff, var(--soft-blue));
            color: #0f172a;
        }
        .auth-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.6rem 1.1rem;
            border-radius: 999px;
            background-color: #ffffff;
            box-shadow:
                0 0 0 3px rgba(255, 193, 7, 0.9),
                0 0.9rem 2rem rgba(0, 0, 0, 0.55);
        }
        .auth-logo img {
            height: 44px;
            width: auto;
            display: block;
        }
        .card-soft {
            background-color: #ffffff;
            border: none;
            box-shadow: 0 0.4rem 1.2rem rgba(15, 23, 42, 0.08);
            border-radius: 1rem;
        }
        .hero-section {
            background: linear-gradient(135deg, #ffffff, var(--soft-blue));
            border-radius: 1.5rem;
            padding: 2.5rem 2.25rem;
            box-shadow: 0 0.7rem 2rem rgba(15, 23, 42, 0.12);
        }
        .bg-soft-blue {
            background-color: var(--soft-blue);
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            background-color: rgba(13,110,253,0.08);
            color: var(--primary-blue-dark);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .hero-badge span {
            display: inline-block;
            width: 0.6rem;
            height: 0.6rem;
            border-radius: 999px;
            background: radial-gradient(circle at 30% 30%, var(--accent-yellow), var(--primary-blue));
        }
        .section-title {
            font-weight: 600;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            font-size: 0.78rem;
            color: #64748b;
        }
        .nav-icon-btn {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            background-color: rgba(15,23,42,0.18);
            border: 1px solid rgba(255,255,255,0.25);
        }
        .nav-icon-btn:hover {
            background-color: rgba(15,23,42,0.28);
            color: var(--accent-yellow);
        }
        .nav-icon-wrapper {
            position: relative;
        }
        .nav-icon-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            min-width: 18px;
            height: 18px;
            border-radius: 999px;
            background-color: var(--accent-yellow);
            color: #1f2933;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
        }
        .chat-fab {
            position: fixed;
            right: 18px;
            bottom: 18px;
            z-index: 1045;
        }
        .chat-fab-btn {
            width: 54px;
            height: 54px;
            border-radius: 999px;
            border: 0;
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary-blue-dark), var(--primary-blue));
            box-shadow: 0 0.9rem 2rem rgba(15,23,42,0.35);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .chat-fab-btn:hover {
            filter: brightness(1.05);
        }
        .chat-bubble {
            white-space: pre-wrap;
            word-break: break-word;
        }
        .chat-modal-dialog {
            position: fixed;
            right: 18px;
            top: 86px;
            bottom: 88px;
            margin: 0;
            width: 420px;
            max-width: calc(100vw - 36px);
        }
        @media (max-width: 575.98px) {
            .chat-modal-dialog {
                right: 12px;
                left: 12px;
                width: auto;
                max-width: none;
                top: 78px;
                bottom: 78px;
            }
        }
        .chat-modal-content {
            border: 0;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 1.25rem 3rem rgba(2, 6, 23, 0.35);
        }
        .chat-modal-header {
            background: linear-gradient(90deg, rgba(15,23,42,0.96), rgba(37,99,235,0.96));
            color: #ffffff;
            border-bottom: 0;
        }
        .chat-modal-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .chat-modal-avatar {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            background: rgba(255,255,255,0.16);
            border: 1px solid rgba(255,255,255,0.25);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .chat-modal-subtitle {
            font-size: 0.78rem;
            opacity: 0.85;
        }
        .chat-modal-body {
            background: radial-gradient(circle at top left, rgba(227,242,255,0.9) 0, #f8fafc 45%, #f8fafc 100%);
            padding: 0.9rem 0.9rem 0.6rem;
        }
        .chat-messages {
            max-height: 52vh;
            overflow: auto;
            padding-right: 4px;
        }
        .chat-row {
            display: flex;
            margin-bottom: 0.7rem;
        }
        .chat-row.is-me {
            justify-content: flex-end;
        }
        .chat-row.is-them {
            justify-content: flex-start;
        }
        .chat-bubble-box {
            max-width: 86%;
            padding: 0.55rem 0.75rem;
            border-radius: 1rem;
            box-shadow: 0 0.35rem 1rem rgba(15,23,42,0.08);
        }
        .chat-bubble-me {
            background: linear-gradient(135deg, var(--primary-blue-dark), var(--primary-blue));
            color: #ffffff;
        }
        .chat-bubble-admin {
            background: #ffffff;
            color: #0f172a;
            border: 1px solid rgba(148,163,184,0.35);
        }
        .chat-bubble-ai {
            background: linear-gradient(135deg, #6d28d9, #4f46e5);
            color: #ffffff;
        }
        .chat-meta {
            font-size: 0.72rem;
            margin-top: 0.25rem;
            opacity: 0.75;
        }
        .chat-meta.me {
            color: rgba(255,255,255,0.8);
        }
        .chat-meta.them {
            color: #64748b;
        }
        .chat-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.15rem 0.5rem;
            border-radius: 999px;
            font-size: 0.7rem;
            background: rgba(255,255,255,0.16);
            border: 1px solid rgba(255,255,255,0.25);
        }
        .chat-modal-footer {
            background: #ffffff;
            border-top: 1px solid rgba(148,163,184,0.25);
            padding: 0.65rem 0.75rem;
        }
        .chat-input {
            resize: none;
            border-radius: 0.9rem;
        }
        footer {
            background-color: var(--primary-blue-dark);
            color: #fff;
            box-shadow: 0 -0.35rem 1.2rem rgba(15, 23, 42, 0.25);
        }
    </style>
@php
    $isAuthPage = request()->routeIs('login','register');
    $isAdminPage = request()->routeIs('admin.*');
@endphp
</head>
<body class="{{ $isAuthPage ? 'auth-body' : '' }}">
    @unless($isAuthPage || $isAdminPage)
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/') }}">
                <img src="{{ asset('img/lo.png') }}" alt="AqilaPrint" class="navbar-brand-logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-house-door me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}" href="{{ route('catalog.index') }}">
                            <i class="bi bi-grid me-1"></i> Katalog Produk
                        </a>
                    </li>
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                        @endif
                    @endauth
                </ul>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    @php
                        $cartCount = auth()->check() ? \App\Models\CartItem::where('user_id', auth()->id())->count() : 0;
                        $unreadChatCount = 0;
                        if (auth()->check() && auth()->user()->role !== 'admin') {
                            $unreadChatCount = \App\Models\ChatMessage::whereIn('sender_role', ['admin', 'ai'])
                                ->whereNull('read_at')
                                ->whereIn('thread_id', function ($q) {
                                    $q->select('id')
                                        ->from('chat_threads')
                                        ->where('customer_id', auth()->id());
                                })
                                ->count();
                        }
                    @endphp
                    <div class="nav-icon-wrapper">
                        <a href="{{ route('cart.index') }}" class="nav-icon-btn text-decoration-none">
                            <i class="bi bi-cart3"></i>
                        </a>
                        @if($cartCount > 0)
                            <span class="nav-icon-badge">{{ $cartCount }}</span>
                        @endif
                    </div>
                    @guest
                        <a href="{{ route('login') }}" class="nav-icon-btn text-decoration-none" title="Masuk">
                            <i class="bi bi-box-arrow-in-right"></i>
                        </a>
                    @else
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-none d-md-inline text-white-50 small">Hi, {{ auth()->user()->name }}</span>
                            <div class="dropdown">
                                <button class="nav-icon-btn border-0 d-inline-flex align-items-center justify-content-center"
                                        type="button"
                                        id="userMenuButton"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                    <i class="bi bi-person-circle"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenuButton">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('orders.index') }}">
                                            <i class="bi bi-receipt-cutoff me-2"></i> Pesanan saya
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}" class="mb-0">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>
    @endunless
    @if($isAuthPage)
        <main class="auth-shell">
            @yield('content')
        </main>
    @else
        <main class="container-fluid px-3 px-md-4">
            @yield('content')
        </main>
    @endif
    @unless($isAuthPage)
  
    @endunless
    @guest
        @if(!$isAdminPage && !$isAuthPage)
            <div class="chat-fab">
                <a href="{{ route('messages.index') }}" class="chat-fab-btn text-decoration-none" aria-label="Login dulu untuk chat" title="Login dulu untuk chat">
                    <i class="bi bi-chat-dots fs-4"></i>
                </a>
            </div>
        @endif
    @endguest
    @auth
        @if(auth()->user()->role !== 'admin' && !$isAdminPage && !$isAuthPage)
            <div class="chat-fab">
                <button type="button" class="chat-fab-btn" data-bs-toggle="modal" data-bs-target="#chatModal" aria-label="Pesan Admin">
                    <i class="bi bi-chat-dots fs-4"></i>
                    @if($unreadChatCount > 0)
                        <span class="nav-icon-badge">{{ $unreadChatCount }}</span>
                    @endif
                </button>
            </div>

            <div class="modal fade" id="chatModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false">
                <div class="modal-dialog modal-dialog-scrollable chat-modal-dialog">
                    <div class="modal-content chat-modal-content">
                        <div class="modal-header chat-modal-header">
                            <div class="chat-modal-title">
                                <span class="chat-modal-avatar">
                                    <i class="bi bi-headset"></i>
                                </span>
                                <div>
                                    <div class="fw-semibold d-flex align-items-center gap-2">
                                        Pesan Admin
                                        @if(env('CHAT_AI_AUTO_REPLY', false))
                                            <span class="chat-chip">AI aktif</span>
                                        @endif
                                    </div>
                                    <div class="chat-modal-subtitle">Tanya admin di sini</div>
                                </div>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body chat-modal-body">
                            <div class="chat-messages" id="chatModalBody">
                                <div class="text-center text-muted small py-4" id="chatModalLoading">Memuat chat...</div>
                            </div>
                        </div>
                        <div class="chat-modal-footer">
                            <form id="chatModalForm" class="w-100">
                                <div class="d-flex gap-2 align-items-end">
                                    <div class="flex-grow-1">
                                        <textarea class="form-control chat-input" id="chatModalInput" rows="1" placeholder="Tulis pesan..."></textarea>
                                       
                                    </div>
                                    <button type="submit" class="btn btn-primary" id="chatModalSendBtn">
                                        <i class="bi bi-send me-1"></i>Kirim
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endauth
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: {!! json_encode(session('success')) !!},
                confirmButtonColor: '#0d6efd'
            });
        </script>
    @endif
    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Terjadi kesalahan',
                text: {!! json_encode(session('error')) !!},
                confirmButtonColor: '#dc3545'
            });
        </script>
    @endif
    @auth
        @if(auth()->user()->role !== 'admin' && !$isAdminPage && !$isAuthPage)
            <script>
                (function () {
                    var modalEl = document.getElementById('chatModal');
                    var bodyEl = document.getElementById('chatModalBody');
                    var loadingEl = document.getElementById('chatModalLoading');
                    var formEl = document.getElementById('chatModalForm');
                    var inputEl = document.getElementById('chatModalInput');
                    var btnEl = document.getElementById('chatModalSendBtn');
                    if (!modalEl || !bodyEl || !formEl || !inputEl || !btnEl) return;

                    var tokenEl = document.querySelector('meta[name="csrf-token"]');
                    var csrf = tokenEl ? tokenEl.getAttribute('content') : '';
                    var fetchUrl = @json(route('messages.json'));
                    var sendUrl = @json(route('messages.send_json'));

                    function formatTime(iso) {
                        try {
                            var d = new Date(iso);
                            return d.toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
                        } catch (e) {
                            return '';
                        }
                    }

                    function scrollBottom() {
                        bodyEl.scrollTop = bodyEl.scrollHeight;
                    }

                    function render(messages) {
                        bodyEl.innerHTML = '';
                        if (!messages || messages.length === 0) {
                            var empty = document.createElement('div');
                            empty.className = 'text-center text-muted py-5';
                            empty.textContent = 'Belum ada pesan. Mulai chat dengan admin.';
                            bodyEl.appendChild(empty);
                            return;
                        }

                        messages.forEach(function (m) {
                            var role = m.sender_role || '';
                            var isMe = role === 'customer';
                            var isAi = role === 'ai';

                            var row = document.createElement('div');
                            row.className = 'chat-row ' + (isMe ? 'is-me' : 'is-them');

                            var bubble = document.createElement('div');
                            bubble.className = 'chat-bubble-box chat-bubble ' + (isMe ? 'chat-bubble-me' : (isAi ? 'chat-bubble-ai' : 'chat-bubble-admin'));

                            var text = document.createElement('div');
                            text.className = 'small';
                            text.textContent = m.body || '';

                            var meta = document.createElement('div');
                            meta.className = 'chat-meta ' + ((isMe || isAi) ? 'me' : 'them');
                            meta.textContent = (isAi ? 'AI • ' : '') + formatTime(m.created_at);

                            bubble.appendChild(text);
                            bubble.appendChild(meta);
                            row.appendChild(bubble);
                            bodyEl.appendChild(row);
                        });
                    }

                    async function loadMessages() {
                        if (loadingEl) loadingEl.style.display = 'block';
                        try {
                            var res = await fetch(fetchUrl, { headers: { 'Accept': 'application/json' } });
                            var data = await res.json();
                            if (!res.ok) throw new Error(data.message || 'Gagal memuat chat.');
                            render(data.messages || []);
                            scrollBottom();
                        } catch (e) {
                            bodyEl.innerHTML = '';
                            var err = document.createElement('div');
                            err.className = 'text-center text-muted py-4';
                            err.textContent = e.message || 'Terjadi kesalahan';
                            bodyEl.appendChild(err);
                        } finally {
                            if (loadingEl) loadingEl.style.display = 'none';
                        }
                    }

                    async function sendMessage(body) {
                        btnEl.disabled = true;
                        try {
                            var res = await fetch(sendUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrf
                                },
                                body: JSON.stringify({ body: body })
                            });
                            var data = await res.json();
                            if (!res.ok) throw new Error(data.message || 'Gagal mengirim pesan.');
                            inputEl.value = '';
                            inputEl.style.height = '';
                            await loadMessages();
                        } finally {
                            btnEl.disabled = false;
                        }
                    }

                    modalEl.addEventListener('shown.bs.modal', function () {
                        loadMessages();
                        inputEl.focus();
                    });

                    inputEl.addEventListener('input', function () {
                        inputEl.style.height = '';
                        inputEl.style.height = Math.min(inputEl.scrollHeight, 140) + 'px';
                    });

                    inputEl.addEventListener('keydown', function (e) {
                        if (e.key === 'Enter' && !e.shiftKey) {
                            e.preventDefault();
                            formEl.requestSubmit();
                        }
                    });

                    formEl.addEventListener('submit', function (e) {
                        e.preventDefault();
                        var body = (inputEl.value || '').trim();
                        if (!body) return;
                        sendMessage(body);
                    });
                })();
            </script>
        @endif
    @endauth
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.password-toggle').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var targetSelector = this.getAttribute('data-target');
                    var input = document.querySelector(targetSelector);
                    if (!input) return;
                    var isPassword = input.getAttribute('type') === 'password';
                    input.setAttribute('type', isPassword ? 'text' : 'password');
                    var icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('bi-eye');
                        icon.classList.toggle('bi-eye-slash');
                    }
                });
            });
        });
    </script>
</body>
</html>
