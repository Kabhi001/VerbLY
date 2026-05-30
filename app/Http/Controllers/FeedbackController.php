<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Tutor;
use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        \Log::info('Feedback submission started', $request->all());

        $request->validate([
            'tutor_id' => 'required|exists:users,id',
            'feedback' => 'required|string|min:10'
        ]);

        try {
            // Create the review record without rating
            $review = Review::create([
                'tutor_id' => $request->tutor_id,
                'student_id' => Auth::id(),
                'booking_id' => null,
                'rating' => 0, // No rating, just feedback
                'comment' => $request->feedback
            ]);
            \Log::info('Review created', ['review' => $review->toArray()]);

            // Create the feedback record without rating
            $feedback = Feedback::create([
                'tutor_id' => $request->tutor_id,
                'student_id' => Auth::id(),
                'session_id' => null,
                'rating' => 0, // No rating, just feedback
                'comment' => $request->feedback
            ]);
            \Log::info('Feedback created', ['feedback' => $feedback->toArray()]);

            return redirect()->back()->with('success', 'Thank you for your feedback!');
        } catch (\Exception $e) {
            \Log::error('Error creating review', ['error' => $e->getMessage()]);
            return back()->withErrors(['error' => 'An error occurred while saving your feedback. Please try again.']);
        }
    }
} 