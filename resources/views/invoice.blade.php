<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $order->order_id }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 40px;
            background: #f4f4f4;
            color: #333;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 50px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .logo h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            color: #FF7E3D;
        }

        .invoice-info {
            text-align: right;
        }

        .invoice-info h2 {
            margin: 0;
            font-size: 32px;
            color: #111;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .detail-box h3 {
            font-size: 14px;
            text-transform: uppercase;
            color: #888;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }

        .detail-box p {
            margin: 5px 0;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        th {
            background: #f9f9f9;
            text-align: left;
            padding: 15px;
            font-size: 14px;
            color: #666;
            text-transform: uppercase;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .total-row {
            text-align: right;
            font-size: 20px;
            font-weight: 800;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            color: #888;
            font-size: 12px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .invoice-container { box-shadow: none; width: 100%; max-width: none; }
            .no-print { display: none; }
        }

        .btn-print {
            padding: 10px 20px;
            background: #FF7E3D;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 700;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center;">
        <button class="btn-print" onclick="window.print()">Cetak Invoice</button>
        <a href="/history" style="color: #666; text-decoration: none; margin-left: 15px;">Kembali ke Riwayat</a>
    </div>

    <div class="invoice-container">
        <div class="header">
            <div class="logo">
                <h1>Trans19 <span style="color: #111;">Adventure</span></h1>
            </div>
            <div class="invoice-info">
                <h2>INVOICE</h2>
                <p style="color: #666;">#{{ $order->order_id }}</p>
                <p style="color: #888; font-size: 12px;">Tanggal: {{ $order->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <div class="details-grid">
            <div class="detail-box">
                <h3>Ditagihkan Kepada:</h3>
                <p>{{ $user->name }}</p>
                <p>{{ $user->email }}</p>
                <p>{{ $user->phone ?? '-' }}</p>
                <p>{{ $user->address ?? '-' }}</p>
            </div>
            <div class="detail-box">
                <h3>Informasi Pembayaran:</h3>
                <p>Metode: {{ $order->payment_method ?? 'Transfer Bank' }}</p>
                <p>Status: <span style="color: {{ $order->status == 'Selesai' ? '#10B981' : ($order->status == 'Diproses' ? '#FF7E3D' : '#EF4444') }}">{{ $order->status }}</span></p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Deskripsi Unit / Trip</th>
                    <th>Periode</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div style="font-weight: 700;">{{ $order->unit_name }}</div>
                        <div style="font-size: 12px; color: #666;">Kategori: {{ $order->category }}</div>
                    </td>
                    <td>
                        {{ \Carbon\Carbon::parse($order->start_date)->format('d/m/Y') }} 
                        @if($order->end_date)
                            - {{ \Carbon\Carbon::parse($order->end_date)->format('d/m/Y') }}
                        @endif
                    </td>
                    <td style="text-align: right; font-weight: 700;">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="total-row">
            <span style="color: #666; font-size: 14px; text-transform: uppercase;">Total Pembayaran:</span>
            <div style="color: #FF7E3D; margin-top: 5px;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
        </div>

        <div class="footer">
            <p>Terima kasih telah berpetualang bersama Trans19 Adventure!</p>
            <p>Jl. Raya Coban Talun, Tulungrejo, Kec. Bumiaji, Kota Batu, Jawa Timur 65336</p>
        </div>
    </div>
</body>
</html>
