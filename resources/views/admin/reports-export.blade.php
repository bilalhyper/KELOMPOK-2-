<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendapatan - Trans19 Adventure</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 40px;
            background: #fff;
            color: #111;
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
            border-bottom: 3px solid #FF5D02;
            padding-bottom: 20px;
            position: relative;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            color: #111;
        }

        .header p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-box {
            background: #F8F9FA;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #eee;
        }

        .stat-box h3 {
            margin: 0;
            font-size: 12px;
            text-transform: uppercase;
            color: #888;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .stat-box .value {
            font-size: 20px;
            font-weight: 800;
            color: #111;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        th {
            background: #111;
            color: #fff;
            text-align: left;
            padding: 12px 15px;
            font-size: 13px;
            text-transform: uppercase;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .income-text {
            font-weight: 700;
            color: #111;
        }

        .order-text {
            color: #FF5D02;
            font-weight: 600;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            color: #999;
            font-size: 11px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .print-date {
            text-align: right;
            font-size: 12px;
            color: #888;
            margin-bottom: 20px;
        }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }

        .no-print-bar {
            background: #111;
            color: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: -40px -40px 40px -40px;
        }

        .btn-print {
            padding: 8px 16px;
            background: #FF5D02;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="no-print no-print-bar">
        <span>Trans19 Laporan Pendapatan</span>
        <div>
            <a href="{{ route('admin.reports') }}" style="color: #aaa; text-decoration: none; margin-right: 20px; font-size: 13px;">Kembali</a>
            <button class="btn-print" onclick="window.print()">Simpan sebagai PDF</button>
        </div>
    </div>

    <div class="print-date">
        Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }}
    </div>

    <div class="header">
        <h1>LAPORAN PENDAPATAN</h1>
        <p>Trans19 Adventure - Adventure, Trail & Jeep Rental</p>
    </div>

    @php
        $overallIncome = $monthlyReports->sum('total_income');
        $overallOrders = $monthlyReports->sum('total_orders');
        $avgPerOrder = $overallOrders > 0 ? $overallIncome / $overallOrders : 0;
    @endphp

    <div class="stats-row">
        <div class="stat-box">
            <h3>Total Pendapatan</h3>
            <div class="value">Rp{{ number_format($overallIncome, 0, ',', '.') }}</div>
        </div>
        <div class="stat-box">
            <h3>Total Pesanan</h3>
            <div class="value">{{ number_format($overallOrders, 0, ',', '.') }}</div>
        </div>
        <div class="stat-box">
            <h3>Rata-rata / Order</h3>
            <div class="value">Rp{{ number_format($avgPerOrder, 0, ',', '.') }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Periode Bulan</th>
                <th>Total Pesanan</th>
                <th style="text-align: right;">Pendapatan Kotor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($monthlyReports as $report)
            <tr>
                <td>{{ \Carbon\Carbon::create($report->year, $report->month, 1)->translatedFormat('F Y') }}</td>
                <td class="order-text">{{ $report->total_orders }} Pesanan</td>
                <td style="text-align: right;" class="income-text">Rp{{ number_format($report->total_income, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dihasilkan secara otomatis oleh sistem administrasi Trans19 Adventure.</p>
        <p>Jl. Raya Coban Talun, Tulungrejo, Kec. Bumiaji, Kota Batu, Jawa Timur 65336</p>
    </div>

    <script>
        // Optional: Auto-open print dialog
        window.onload = function() {
            // Uncomment the line below to show print dialog automatically
            // window.print();
        }
    </script>
</body>
</html>
