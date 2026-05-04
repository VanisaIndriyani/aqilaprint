@extends('layouts.admin')

@section('admin-content')
<style>
    .admin-inbox-shell {
        max-width: 1200px;
        margin: 0 auto;
    }
    .admin-inbox-card {
        border: 0;
        border-radius: 1.1rem;
        overflow: hidden;
        box-shadow: 0 1.1rem 2.5rem rgba(2, 6, 23, 0.12);
    }
    .admin-inbox-header {
        background: linear-gradient(90deg, rgba(15,23,42,0.96), rgba(37,99,235,0.96));
        color: #ffffff;
        border-bottom: 0;
        padding: 0.95rem 1rem;
    }
    .admin-inbox-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .admin-inbox-avatar {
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
    .admin-inbox-subtitle {
        font-size: 0.82rem;
        opacity: 0.85;
    }
    .admin-inbox-table thead th {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
        background-color: rgba(226, 232, 240, 0.7);
        border-bottom: 0;
    }
    .admin-inbox-table th:nth-child(1),
    .admin-inbox-table td:nth-child(1) {
        width: 28%;
    }
    .admin-inbox-table th:nth-child(2),
    .admin-inbox-table td:nth-child(2) {
        width: 52%;
    }
    .admin-inbox-table th:nth-child(3),
    .admin-inbox-table td:nth-child(3) {
        width: 10%;
        white-space: nowrap;
    }
    .admin-inbox-table th:nth-child(4),
    .admin-inbox-table td:nth-child(4) {
        width: 10%;
        white-space: nowrap;
    }
    .admin-inbox-table tbody tr {
        transition: background-color 0.15s ease, transform 0.12s ease;
    }
    .admin-inbox-table tbody tr:hover {
        background-color: rgba(59, 130, 246, 0.06);
    }
    .admin-inbox-snippet {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .admin-inbox-pill {
        border-radius: 999px;
        padding: 0.25rem 0.55rem;
        font-size: 0.78rem;
        font-weight: 600;
    }
    .admin-inbox-action {
        border-radius: 0.85rem;
    }
</style>
<div class="container-fluid">
    <div class="admin-inbox-shell">
    <div class="card admin-inbox-card">
        <div class="admin-inbox-header">
            <div class="admin-inbox-title">
                <span class="admin-inbox-avatar">
                    <i class="bi bi-chat-left-text"></i>
                </span>
                <div class="flex-grow-1">
                    <div class="fw-semibold">Chat Customer</div>
                    <div class="admin-inbox-subtitle">Lihat dan balas pesan customer.</div>
                </div>
                <div class="text-white-50 small">
                    Total: {{ $threads->total() }}
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 admin-inbox-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Pesan terakhir</th>
                        <th class="text-center">Belum dibaca</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($threads as $t)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-primary text-white" style="width: 34px; height: 34px;">
                                        <i class="bi bi-person-fill"></i>
                                    </span>
                                    <div>
                                        <div class="fw-semibold">{{ $t->customer?->name ?? 'Customer' }}</div>
                                        <div class="text-muted small">{{ $t->customer?->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted">
                                @php
                                    $last = $t->latestMessage;
                                    $snippet = $last ? mb_strimwidth($last->body, 0, 80, '...') : 'Belum ada pesan';
                                @endphp
                                <div class="admin-inbox-snippet">{{ $snippet }}</div>
                                <div class="small text-muted">{{ $last?->created_at?->format('d M Y H:i') ?? '-' }}</div>
                            </td>
                            <td class="text-center">
                                @if(($t->unread_for_admin_messages_count ?? 0) > 0)
                                    <span class="badge bg-warning text-dark admin-inbox-pill">{{ $t->unread_for_admin_messages_count }}</span>
                                @else
                                    <span class="text-muted small">0</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.messages.show', $t) }}" class="btn btn-sm btn-primary admin-inbox-action">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Buka
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada chat masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($threads, 'links'))
            <div class="card-footer bg-white border-0">
                {{ $threads->links() }}
            </div>
        @endif
    </div>
    </div>
</div>
@endsection
