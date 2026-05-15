<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi CineJoy</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #2D1B2E; padding-bottom: 10px; }
        .header h1 { color: #2D1B2E; margin: 0; font-size: 18px; }
        .filter-info { margin-bottom: 15px; font-style: italic; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #2D1B2E; color: white; padding: 8px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #ddd; }
        .footer { margin-top: 20px; padding: 10px; background: #f9f9f9; border-radius: 5px; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN TRANSAKSI CINEJOY</h1>
        <p>Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>
    <div class="filter-info">
        @if($filters['search']) Pencarian: "{{ $filters['search'] }}" | @endif
        Periode: {{ $filters['start_date'] ?? 'Semua' }} s/d {{ $filters['end_date'] ?? 'Semua' }}
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pelanggan</th>
                <th>Judul Film</th>
                <th>Kursi</th>
                <th>Total Harga</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>#CJOY-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $booking->user->name }}</td>
                <td>{{ $booking->movie->title }}</td>
                <td>{{ $booking->seats }}</td>
                <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                <td>{{ $booking->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="border: none;"><strong>Total Tiket Terjual:</strong></td>
                <td style="border: none;" class="text-right"><strong>{{ $totalTickets }} Tiket</strong></td>
            </tr>
            <tr>
                <td style="border: none;"><strong>Total Pendapatan:</strong></td>
                <td style="border: none;" class="text-right"><strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>
</body>
</html>