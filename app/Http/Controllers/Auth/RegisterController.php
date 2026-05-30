<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:student,tutor'],
        ], [
            'name.regex' => 'The name must only contain letters and spaces.',
        ]);

        // Determine status based on role
        $status = $request->role === 'tutor' ? 'pending' : 'approved';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $status,
            'phone' => $request->phone,
            'bio' => $request->bio,
            'subjects' => $request->subjects ? explode(',', $request->subjects) : null,
            'hourly_rate' => $request->hourly_rate,
            'education' => $request->education,
            'experience' => $request->experience,
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Redirect based on role
        if ($user->role === 'tutor') {
            return redirect()->route('tutors.dashboard', $user->id)
                ->with('info', 'Your application is pending admin approval.');
        }

        return redirect()->route('dashboard');
    }
} 