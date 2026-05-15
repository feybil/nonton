<?php

namespace App\Exports;
use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class BookingsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithEvents
{
    public function collection()
    {
        return Booking::with(['user', 'movie'])->latest()->get();
    }
    public function headings(): array
    {
        return [
            'ID Pesanan',
            'Nama Pelanggan',
            'Judul Film',
            'Nomor Kursi',
            'Total Harga',
            'Tanggal Transaksi'
        ];
    }
    public function map($booking): array
    {
        return [
            '#CJOY-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT), 
            $booking->user->name,
            $booking->movie->title,
            $booking->seats,
            'Rp ' . number_format($booking->total_price, 0, ',', '.'),
            $booking->created_at->format('d M Y, H:i') 
        ];
    }
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true, 
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2D1B2E']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->getProtection()->setSheet(true);
                $sheet->getProtection()->setPassword('cinejoy2026');
                $highestRow = $sheet->getHighestRow();
                $sheet->getStyle("A1:F$highestRow")->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            },
        ];
    }
}