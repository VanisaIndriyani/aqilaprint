<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pesanan</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .subtitle {
            font-size: 12px;
            margin-bottom: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #cccccc;
            padding: 4px 6px;
        }
        th {
            background-color: #f3f4f6;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .small {
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="title">Laporan Pesanan</div>
    <div class="subtitle">
        Dicetak pada {{ $generatedAt->format('d/m/Y H:i') }}<br>
        @if(!empty($filters['status']) || !empty($filters['payment_status']))
            <span class="small">
                Filter:
                @if(!empty($filters['status']))
                    Status pesanan = {{ $filters['status'] }}
                @endif
                @if(!empty($filters['payment_status']))
                    @if(!empty($filters['status'])) | @endif
                    Status pembayaran = {{ $filters['payment_status'] }}
                @endif
            </span>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 80px;">Tanggal</th>
                <th>Customer</th>
                <th style="width: 90px;">Total</th>
                <th style="width: 70px;">Status</th>
                <th style="width: 90px;">Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $index => $order)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                <td>{{ $order->user->name }}</td>
                <td class="text-right">Rp {{ number_format($order->total,0,',','.') }}</td>
                <td class="text-center">{{ $order->status }}</td>
                <td class="text-center">{{ $order->payment_status }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center small">Tidak ada data pesanan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

