<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Paket Trip - Trans19 Adventure</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; margin: 0; padding: 40px; background: #fff; color: #111; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #FF5D02; padding-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 800; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 13px; }
        th { background: #111; color: #fff; text-align: left; padding: 12px; text-transform: uppercase; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .status-badge { padding: 4px 10px; border-radius: 6px; font-weight: 700; font-size: 11px; }
        .status-aktif { background: #E7F9F0; color: #20C997; }
        .status-nonaktif { background: #F1F3F5; color: #868E96; }
        .print-date { text-align: right; font-size: 11px; color: #888; margin-bottom: 10px; }
        @media print { .no-print { display: none; } body { padding: 0; } }
        .no-print-bar { background: #111; color: white; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; margin: -40px -40px 40px -40px; }
        .btn-print { padding: 8px 16px; background: #FF5D02; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 700; }
    </style>
</head>
<body>
    <div class="no-print no-print-bar">
        <span>Trans19 Data Paket Trip</span>
        <div>
            <a href="{{ route('admin.trips.index') }}" style="color: #aaa; text-decoration: none; margin-right: 20px; font-size: 13px;">Kembali</a>
            <button class="btn-print" onclick="window.print()">Simpan sebagai PDF</button>
        </div>
    </div>
    <div class="print-date">Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }}</div>
    <div class="header">
        <h1>DAFTAR PAKET WISATA (TRIP)</h1>
        <p>Trans19 Adventure - Adventure, Trail & Jeep Rental</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Paket</th>
                <th>Destinasi</th>
                <th>Harga Paket</th>
                <th>Status</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            @foreach($trips as $trip)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="font-weight: 700;">{{ $trip->name }}</td>
                <td>{{ $trip->destination }}</td>
                <td style="font-weight: 700;">Rp{{ number_format($trip->price, 0, ',', '.') }}</td>
                <td>
                    @php 
                        $status = strtolower($trip->status);
                        $class = ($status == 'aktif' || $status == 'a') ? 'status-aktif' : 'status-nonaktif';
                    @endphp
                    <span class="status-badge {{ $class }}">{{ $trip->status }}</span>
                </td>
                <td>{{ $trip->category ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
