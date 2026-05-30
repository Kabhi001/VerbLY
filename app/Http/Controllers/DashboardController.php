<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Redirect tutors to their specific dashboard
        if ($user->isTutor()) {
            return redirect()->route('tutors.dashboard', ['tutor' => $user->id]);
        }

        // Student dashboard
        if ($user->isStudent()) {
            $upcomingBookings = Booking::where('student_id', $user->id)
                ->where('start_time', '>', now())
                ->where('status', '!=', 'cancelled')
                ->orderBy('start_time')
                ->take(5)
                ->get();

            $availableTutors = User::where('role', 'tutor')
                ->where('id', '!=', $user->id)
                ->get();

            return view('dashboard', compact('upcomingBookings', 'availableTutors'));
        }

        return view('dashboard');
    }
} 