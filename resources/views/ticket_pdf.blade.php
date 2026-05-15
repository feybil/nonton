<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CineJoy Ticket - {{ $booking->id }}</title>
    <style>
        @page { margin: 0; }
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            background-color: #FEF9F0; /* Krem khas CineJoy */
            color: #2D1B2E;
            margin: 0;
            padding: 0;
        }
        .ticket-wrapper {
            padding: 50px;
        }
        .ticket-card {
            background-color: #ffffff;
            border-radius: 30px;
            overflow: hidden;
            border: 2px solid #D1C6E6;
            position: relative;
        }
        /* Efek Sobekan Tiket */
        .ticket-card::before, .ticket-card::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 40px;
            height: 40px;
            background-color: #FEF9F0;
            border-radius: 50%;
            margin-top: -20px;
            border: 2px solid #D1C6E6;
            z-index: 10;
        }
        .ticket-card::before { left: -22px; }
        .ticket-card::after { right: -22px; }

        .header {
            background-color: #2D1B2E;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 3px;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 12px;
            opacity: 0.8;
            text-transform: uppercase;
        }

        .content {
            padding: 40px;
        }
        .invoice-info {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px dashed #D1C6E6;
        }
        .invoice-info table {
            width: 100%;
        }
        .invoice-info td {
            font-size: 12px;
            color: #777;
        }
        .invoice-info .val {
            color: #2D1B2E;
            font-weight: bold;
            text-align: right;
        }

        .movie-title {
            font-size: 22px;
            font-weight: bold;
            color: #2D1B2E;
            margin-bottom: 20px;
            text-align: center;
            font-style: italic;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
        }
        .details-table th {
            text-align: left;
            padding: 12px;
            background-color: #D1C6E6;
            color: #2D1B2E;
            font-size: 13px;
            border-radius: 10px 0 0 10px;
        }
        .details-table td {
            padding: 12px;
            border-bottom: 1px solid #FDF7ED;
            font-size: 14px;
        }
        .details-table .label {
            font-weight: bold;
            color: #555;
            width: 40%;
        }

        .total-section {
            margin-top: 30px;
            background-color: #BBE2D0; /* Hijau Mint aksen */
            padding: 20px;
            border-radius: 20px;
            text-align: center;
        }
        .total-label {
            font-size: 12px;
            color: #2D1B2E;
            display: block;
        }
        .total-price {
            font-size: 24px;
            font-weight: bold;
            color: #2D1B2E;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
        }
        .qr-code {
            width: 80px;
            height: 80px;
            margin-bottom: 10px;
        }
        .footer-text {
            font-size: 10px;
            color: #aaa;
        }
    </style>
</head>
<body>
    <div class="ticket-wrapper">
        <div class="ticket-card">
            <!-- Header Tiket -->
            <div class="header">
                <h1>CINEJOY</h1>
                <p>Official Movie Ticket</p>
            </div>

            <div class="content">
                <!-- Info Ringkas -->
                <div class="invoice-info">
                    <table>
                        <tr>
                            <td>No. Invoice: <strong>#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            <td class="val">{{ $booking->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <td>Nama: <strong>{{ Auth::user()->name }}</strong></td>
                            <td class="val">Status: LUNAS</td>
                        </tr>
                    </table>
                </div>

                <!-- Judul Film -->
                <div class="movie-title">"{{ $booking->movie->title }}"</div>

                <!-- Tabel Detail 2 Kolom -->
                <table class="details-table">
                    <tr>
                        <td class="label">Genre</td>
                        <td>{{ $booking->movie->genre }}</td>
                    </tr>
                    <tr>
                        <td class="label">Nomor Kursi</td>
                        <td>{{ $booking->seats }}</td>
                    </tr>
                    <tr>
                        <td class="label">Studio</td>
                        <td>Studio 1 Gold Class</td>
                    </tr>
                    <tr>
                        <td class="label">Waktu Tayang</td>
                        <td>19:00 WIB</td>
                    </tr>
                </table>

                <!-- Total Harga -->
                <div class="total-section">
                    <span class="total-label">TOTAL PEMBAYARAN</span>
                    <span class="total-price">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>

                <!-- Footer & QR -->
                <div class="footer">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ $booking->id }}" class="qr-code">
                    <p class="footer-text">Harap tunjukkan QR Code ini kepada petugas bioskop.<br>Selamat menonton!</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>