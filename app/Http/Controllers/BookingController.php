<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use App\Models\Movie;
use App\Exports\BookingsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())->latest()->get();
        $movies = Movie::all(); 
        $allBookings = Booking::select('movie_id', 'showtime', 'seats')->get();
            $bookedData = [];
        foreach ($allBookings as $b) {
            $seatsArray = array_map('trim', explode(',', $b->seats));   
            if (!isset($bookedData[$b->movie_id])) {
                $bookedData[$b->movie_id] = [];
            }
            if (!isset($bookedData[$b->movie_id][$b->showtime])) {
                $bookedData[$b->movie_id][$b->showtime] = [];
            }   
            $bookedData[$b->movie_id][$b->showtime] = array_merge($bookedData[$b->movie_id][$b->showtime], $seatsArray);
        }
        return view('bookings', compact('bookings', 'movies', 'bookedData'));
    }
    public function history()
    {
        $bookings = Booking::where('user_id', Auth::id())->latest()->get();
        $movies = Movie::all(); 
        return view('history', compact('bookings', 'movies'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'seats' => 'required|string',
            'showtime' => 'required',
            'payment_method' => 'required',
        ]);
        $movie = Movie::findOrFail($request->movie_id);
        $requestedSeats = array_map('trim', explode(',', $request->seats));  
        $existingBookings = Booking::where('movie_id', $request->movie_id)
                                   ->where('showtime', $request->showtime)
                                   ->get();
        foreach ($existingBookings as $booking) {
            $takenSeats = array_map('trim', explode(',', $booking->seats));
            foreach ($requestedSeats as $seat) {
                if (in_array($seat, $takenSeats)) {
                    return back()->with('error', "Kursi $seat sudah dipesan.");
                }
            }
        }
        $totalPrice = count($requestedSeats) * $movie->price;
        Booking::create([
            'user_id' => Auth::id(),
            'movie_id' => $request->movie_id,
            'seats' => $request->seats,
            'showtime' => $request->showtime,
            'total_price' => $totalPrice,
            'payment_method' => $request->payment_method,
        ]);
        return redirect()->route('bookings.history')->with('success', 'Tiket berhasil dipesan!');
    }
    public function report(Request $request)
    {
        $query = Booking::with(['user', 'movie']);
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%$search%"))
                  ->orWhereHas('movie', fn($m) => $m->where('title', 'like', "%$search%"));
            });
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        $bookings = $query->latest()->get();
        $totalRevenue = $bookings->sum(fn($b) => (float) $b->total_price);
        $totalTickets = $bookings->sum(fn($b) => count(explode(',', $b->seats)));
        return view('admin_report', compact('bookings', 'totalRevenue', 'totalTickets'));
    }
    public function printAllReport(Request $request)
    {
        $query = Booking::with(['user', 'movie']);
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%$search%"))
                  ->orWhereHas('movie', fn($m) => $m->where('title', 'like', "%$search%"));
            });
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        $bookings = $query->latest()->get();
        $totalRevenue = $bookings->sum(fn($b) => (float) $b->total_price);
        $totalTickets = $bookings->sum(fn($b) => count(explode(',', $b->seats)));
        $pdf = Pdf::loadView('admin.report_pdf', [
            'bookings' => $bookings,
            'totalRevenue' => $totalRevenue,
            'totalTickets' => $totalTickets,
            'filters' => [
                'search' => $request->search,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]
        ]);     
        return $pdf->download('Laporan_CineJoy_'.now()->format('Ymd').'.pdf');
    }
    public function exportExcel()
    {
        return Excel::download(new BookingsExport, 'Laporan_CineJoy.xlsx');
    }
    public function printTicket($id)
    {
        $booking = Booking::with(['user', 'movie'])->findOrFail($id);
        $pdf = Pdf::loadView('ticket_pdf', compact('booking'));
        return $pdf->stream('Tiket_CineJoy_'.$id.'.pdf');
    }
}
