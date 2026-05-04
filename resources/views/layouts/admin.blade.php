@extends('layouts.app')

@section('content')
<style>
    .admin-layout {
        display: flex;
        min-height: 100vh;
    }
    .admin-sidebar {
        position: fixed;
        inset-block: 0;
        inset-inline-start: 0;
        width: 260px;
        background: linear-gradient(180deg, #0a2f6d, #020617);
        padding: 1.5rem 1.25rem;
        box-shadow: 0 1.2rem 2.4rem rgba(15,23,42,0.75);
        color: #e5f0ff;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }
    .admin-main {
        margin-left: 260px;
        padding: 1rem 2rem 2rem 2rem;
        width: 100%;
    }
    .admin-sidebar-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.35rem;
        background-color: #ffffff;
        border-radius: 1rem;
        padding: 0.6rem 0.9rem 0.8rem;
        box-shadow: 0 0.6rem 1.6rem rgba(2, 6, 23, 0.18);
    }
    .admin-sidebar-logo img {
        height: 44px;
        width: auto;
        padding: 0;
    }
    .admin-sidebar-text {
        margin-bottom: 1.25rem;
        text-align: center;
    }
    .admin-sidebar-title {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        opacity: 0.9;
        color: #e0d20e;
        text-align: center;
    }
    .admin-sidebar-subtitle {
        font-size: 0.95rem;
        font-weight: 600;
        color: #e0d20e;
        text-align: center;
    }
    .admin-menu {
        list-style: none;
        padding: 0;
        margin: 0 0 0.75rem 0;
    }
    .admin-menu li + li {
        margin-top: 0.25rem;
    }
    .admin-menu-link {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.55rem 0.75rem;
        border-radius: 0.75rem;
        font-size: 0.9rem;
        color: #e5f0ff;
        text-decoration: none;
        transition: background-color 0.15s ease, color 0.15s ease, transform 0.12s ease;
    }
    .admin-menu-link i {
        width: 1.2rem;
        text-align: center;
        font-size: 1rem;
    }
    .admin-menu-link:hover {
        background-color: rgba(148, 163, 184, 0.22);
        transform: translateX(2px);
    }
    .admin-menu-link.active {
        background: linear-gradient(90deg, #e0d20eff, #dbdf11ff);
        color: #022c22;
    }
    .admin-menu-link.active i {
        color: #022c22;
    }
    .admin-sidebar-footer {
        margin-top: 1.25rem;
        font-size: 0.75rem;
        opacity: 0.7;
    }
    .admin-user-toggle {
        border-radius: 999px;
        padding: 0.25rem 0.75rem;
        background-color: #ffffff;
        color: #0f172a;
        box-shadow: 0 0.35rem 1rem rgba(15,23,42,0.12);
        border: none;
    }
    .admin-user-avatar {
        width: 32px;
        height: 32px;
        border-radius: 999px;
    }
    .admin-user-avatar i {
        font-size: 1.1rem;
    }
    .admin-topbar {
        position: sticky;
        top: 1rem;
        z-index: 30;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.6rem 1.25rem;
        border-radius: 999px;
        background: linear-gradient(90deg, rgba(15,23,42,0.96), rgba(37,99,235,0.96));
        color: #e5f0ff;
        box-shadow: 0 0.9rem 2.4rem rgba(15,23,42,0.35);
        margin-bottom: 1.25rem;
        border: 1px solid rgba(148, 163, 184, 0.35);
        backdrop-filter: blur(10px);
    }
    @media (max-width: 991.98px) {
        .admin-sidebar {
            position: static;
            width: 100%;
            flex-direction: row;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem 1rem;
        }
        .admin-main {
            margin-left: 0;
            padding-inline: 1rem;
        }
        .admin-sidebar-text {
            margin-bottom: 0.5rem;
        }
    }
    @media (max-width: 575.98px) {
        .admin-layout {
            flex-direction: column;
        }
        .admin-sidebar {
            padding: 1rem;
        }
        .admin-main {
            padding: 0.75rem 1rem 1.5rem;
        }
        .admin-topbar {
            position: static;
            margin-top: 0.75rem;
            border-radius: 1rem;
        }
        .admin-menu {
            width: 100%;
        }
        .admin-menu-link {
            justify-content: flex-start;
        }
    }
</style>
@php
    $unreadChatCount = \App\Models\ChatMessage::where('sender_role', 'customer')->whereNull('read_at')->count();
@endphp
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-logo">
            <img src="{{ asset('img/lo.png') }}" alt="AqilaPrint">
        </div>
        <div class="admin-sidebar-text">
            <div class="admin-sidebar-title">Admin</div>
            <div class="admin-sidebar-subtitle">Dashboard Percetakan</div>
        </div>
        <ul class="admin-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="admin-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Ringkasan</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products.index') }}" class="admin-menu-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Produk & Stok</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.orders.index') }}" class="admin-menu-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span>Pesanan & Status</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.messages.index') }}" class="admin-menu-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-left-text"></i>
                    <span>Chat Customer</span>
                    @if($unreadChatCount > 0)
                        <span class="ms-auto badge rounded-pill bg-warning text-dark">{{ $unreadChatCount }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.google.index') }}" class="admin-menu-link {{ request()->routeIs('admin.google.*') ? 'active' : '' }}">
                    <i class="bi bi-google"></i>
                    <span>Google Drive</span>
                </a>
            </li>
        </ul>
    </aside>
    <main class="admin-main">
        <div class="admin-topbar">
            <div class="d-none d-md-flex flex-column">
                <span class="small text-white-50">AqilaPrint</span>
                <span class="fw-semibold">Panel Admin</span>
            </div>
            @auth
            <div class="dropdown">
                <button class="admin-user-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="admin-user-avatar bg-primary text-white d-inline-flex justify-content-center align-items-center">
                        <i class="bi bi-person-fill"></i>
                    </span>
                    <span class="d-none d-md-inline text-muted small">{{ auth()->user()->name }}</span>
                    <i class="bi bi-chevron-down text-muted small"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.profile.edit') }}">Edit profil</a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
            @endauth
        </div>
        @yield('admin-content')
    </main>
</div>
@endsection

