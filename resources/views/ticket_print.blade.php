<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; }
        .ticket-box { border: 2px dashed #D1C6E6; padding: 20px; width: 400px; border-radius: 10px; }
        .header { background: #D1C6E6; padding: 10px; text-align: center; font-weight: bold; }
        .info { margin-top: 15px; font-size: 14px; }
        .total { font-size: 18px; font-weight: bold; margin-top: 10px; color: #2D1B2E; }
    </style>
</head>
<body>
    <div class="ticket-box">
        <div class="header">CINEJOY TICKET</div>
        <div class="info">
            <p><strong>Nama:</strong> {{ $booking->user->name }}</p>
            <p><strong>Film:</strong> {{ $booking->movie->title }}</p>
            <p><strong>Kursi:</strong> {{ $booking->seats }}</p>
            <p><strong>ID Pesanan:</strong> #CJ-{{ $booking->id }}</p>
        </div>
        <hr>
        <div class="total">Total: Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
        <p style="font-size: 10px; color: gray;">Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>