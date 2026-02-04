<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - Trans19 Adventure</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; margin: 0; padding: 40px; background: #fff; color: #111; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #FF5D02; padding-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 800; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 12px; }
        th { background: #111; color: #fff; text-align: left; padding: 10px; text-transform: uppercase; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .status-badge { padding: 4px 8px; border-radius: 4px; font-weight: 700; font-size: 10px; }
        .status-diproses { background: #FFF5F0; color: #FF922B; }
        .status-selesai { background: #E7F9F0; color: #20C997; }
        .status-dibatalkan { background: #FFF0F0; color: #FF6B6B; }
        .print-date { text-align: right; font-size: 11px; color: #888; margin-bottom: 10px; }
        @media print { .no-print { display: none; } body { padding: 0; } }
        .no-print-bar { background: #111; color: white; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; margin: -40px -40px 40px -40px; }
        .btn-print { padding: 8px 16px; background: #FF5D02; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 700; }
    </style>
</head>
<body>
    <div class="no-print no-print-bar">
        <span>Trans19 Data Pesanan</span>
        <div>
            <a href="{{ route('admin.orders') }}" style="color: #aaa; text-decoration: none; margin-right: 20px; font-size: 13px;">Kembali</a>
            <button class="btn-print" onclick="window.print()">Simpan sebagai PDF</button>
        </div>
    </div>
    <div class="print-date">Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }}</div>
    <div class="header">
        <h1>DAFTAR PESANAN PELANGGAN</h1>
        <p>Trans19 Adventure - Adventure, Trail & Jeep Rental</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID Order</th>
                <th>Pelanggan</th>
                <th>Unit/Trip</th>
                <th>Periode Sewa</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Tanggal Order</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td style="font-weight: 700;">#{{ $order->order_id }}</td>
                <td>
                    <div>{{ $order->user->name ?? 'Guest' }}</div>
                    <div style="font-size: 10px; color: #666;">{{ $order->user->phone ?? '-' }}</div>
                </td>
                <td>{{ $order->unit_name }} ({{ $order->category }})</td>
                <td>
                    {{ \Carbon\Carbon::parse($order->start_date)->format('d/m/Y') }} 
                    {{ $order->end_date ? '- ' . \Carbon\Carbon::parse($order->end_date)->format('d/m/Y') : '' }}
                </td>
                <td style="font-weight: 700;">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td>
                    <span class="status-badge status-{{ strtolower(str_replace(' ', '', $order->status)) }}">
                        {{ $order->status }}
                    </span>
                </td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
