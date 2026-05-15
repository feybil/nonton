<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi CineJoy</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #2D1B2E; padding-bottom: 10px; }
        .header h1 { color: #2D1B2E; margin: 0; }
        .info-filter { margin-bottom: 20px; font-style: italic; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #2D1B2E; color: white; padding: 10px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #eee; }
        .total-box { background-color: #FDF7ED; padding: 15px; border-radius: 10px; margin-top: 20px; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>CINEJOY - LAPORAN TRANSAKSI</h1>
        <p>Dicetak pada: {{ now()->format('d F Y, H:i') }}</p>
    </div>

    <div class="info-filter">
        @if($filters['start_date'] || $filters['end_date'])
            Periode: {{ $filters['start_date'] ?? 'Awal' }} s/d {{ $filters['end_date'] ?? 'Sekarang' }} <br>
        @endif
        @if($filters['search'])
            Pencarian: "{{ $filters['search'] }}"
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Film</th>
                <th>Kursi</th>
                <th>Total Harga</th>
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
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-box">
        <table style="margin: 0; border: none;">
            <tr>
                <td style="border:none;"><strong>Total Tiket Terjual:</strong></td>
                <td style="border:none;" class="text-right"><strong>{{ $totalTickets }} Tiket</strong></td>
            </tr>
            <tr>
                <td style="border:none;"><strong>Total Pendapatan:</strong></td>
                <td style="border:none;" class="text-right"><strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>
</body>
</html>