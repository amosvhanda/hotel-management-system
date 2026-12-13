<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Admins have their own dashboard.
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $base = Booking::with(['room.type', 'review'])->where('user_id', Auth::id());

        $total = (clone $base)->count();
        $upcoming = (clone $base)
            ->where('status', '!=', Booking::STATUS_CANCELLED)
            ->whereDate('check_out', '>=', today())
            ->count();
        $cancelled = (clone $base)->where('status', Booking::STATUS_CANCELLED)->count();
        $past = max(0, $total - $upcoming - $cancelled);

        $nextStay = (clone $base)
            ->where('status', '!=', Booking::STATUS_CANCELLED)
            ->whereDate('check_out', '>=', today())
            ->whereHas('room')
            ->orderBy('check_in')
            ->first();

        $recentBookings = (clone $base)->latest('id')->limit(5)->get();

        $summary = [
            'total' => $total,
            'upcoming' => $upcoming,
            'past' => $past,
            'cancelled' => $cancelled,
        ];

        return view('frontend.dashboard.user_dashboard', compact(
            'summary', 'nextStay', 'recentBookings'
        ));
    }
}
