<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $pendingTutors = User::where('role', 'tutor')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $approvedTutors = User::where('role', 'tutor')
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->get();

        $rejectedTutors = User::where('role', 'tutor')
            ->where('status', 'rejected')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalStudents = User::where('role', 'student')->count();
        $totalTutors = User::where('role', 'tutor')->count();
        $totalBookings = Booking::count();
        $totalReviews = Review::count();

        return view('admin.dashboard', compact(
            'pendingTutors',
            'approvedTutors',
            'rejectedTutors',
            'totalStudents',
            'totalTutors',
            'totalBookings',
            'totalReviews'
        ));
    }

    public function tutorApplications()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $pendingTutors = User::where('role', 'tutor')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.tutor-applications', compact('pendingTutors'));
    }

    public function approveTutor($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $tutor = User::findOrFail($id);
        
        if ($tutor->role !== 'tutor') {
            return back()->withErrors(['error' => 'This user is not a tutor.']);
        }

        $tutor->status = 'approved';
        $tutor->save();

        return back()->with('success', 'Tutor application approved successfully!');
    }

    public function rejectTutor($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $tutor = User::findOrFail($id);
        
        if ($tutor->role !== 'tutor') {
            return back()->withErrors(['error' => 'This user is not a tutor.']);
        }

        $tutor->status = 'rejected';
        $tutor->save();

        return back()->with('success', 'Tutor application rejected.');
    }

    public function allTutors()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $tutors = User::where('role', 'tutor')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.all-tutors', compact('tutors'));
    }

    public function allStudents()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $students = User::where('role', 'student')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.all-students', compact('students'));
    }

    public function allBookings()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $bookings = Booking::with(['student', 'tutor'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.all-bookings', compact('bookings'));
    }

    public function deleteTutor($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $tutor = User::findOrFail($id);
        
        if ($tutor->role !== 'tutor') {
            return back()->withErrors(['error' => 'This user is not a tutor.']);
        }

        // Delete related data
        $tutor->bookingsAsTutor()->delete();
        $tutor->reviewsAsTutor()->delete();
        $tutor->feedbackAsTutor()->delete();
        
        // Delete the tutor
        $tutor->delete();

        return back()->with('success', 'Tutor deleted successfully!');
    }

    public function deleteStudent($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access');
        }

        $student = User::findOrFail($id);
        
        if ($student->role !== 'student') {
            return back()->withErrors(['error' => 'This user is not a student.']);
        }

        // Delete related data
        $student->bookingsAsStudent()->delete();
        $student->reviewsAsStudent()->delete();
        $student->feedbackAsStudent()->delete();
        
        // Delete the student
        $student->delete();

        return back()->with('success', 'Student deleted successfully!');
    }
}
