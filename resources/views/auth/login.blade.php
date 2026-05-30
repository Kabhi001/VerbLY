<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - {{ config('app.name', 'VerbLY') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-50">
        <!-- Navigation -->
        <nav class="bg-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center">
                            <a href="/" class="text-2xl font-bold text-blue-600">VerbLY</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Login Form -->
        <div class="py-12">
            <div class="max-w-md mx-auto sm:px-6 lg:px-8">
                <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                    <!-- Role Selection Tabs -->
                    <div class="mb-8">
                        <div class="text-center mb-4">
                            <h2 class="text-3xl font-bold text-gray-900">Welcome Back!</h2>
                            <p class="mt-2 text-sm text-gray-600">Select your role to login</p>
                        </div>
                        
                        <div class="flex border-b border-gray-200">
                            <button type="button" onclick="switchRole('student')" id="student-tab"
                                class="flex-1 py-3 px-4 text-center border-b-2 border-blue-600 font-medium text-sm text-blue-600 focus:outline-none">
                                <svg class="w-5 h-5 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Student
                            </button>
                            <button type="button" onclick="switchRole('tutor')" id="tutor-tab"
                                class="flex-1 py-3 px-4 text-center border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none">
                                <svg class="w-5 h-5 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                Tutor
                            </button>
                            <button type="button" onclick="switchRole('admin')" id="admin-tab"
                                class="flex-1 py-3 px-4 text-center border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none">
                                <svg class="w-5 h-5 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                                Admin
                            </button>
                        </div>
                    </div>

                    <!-- Dynamic Content Based on Role -->
                    <div id="role-content">
                        <div class="text-center mb-6">
                            <p class="text-sm text-gray-600">
                                New to VerbLY?
                                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">
                                    Create your account
                                </a>
                            </p>
                        </div>
                    </div>

                    <form class="space-y-6" action="{{ route('login') }}" method="POST" id="login-form">
                        @csrf
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                            <div class="mt-1">
                                <input id="email" name="email" type="email" autocomplete="email" required
                                    class="form-input @error('email') border-red-500 @enderror"
                                    value="{{ old('email') }}">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                            <div class="mt-1">
                                <input id="password" name="password" type="password" autocomplete="current-password" required
                                    class="form-input @error('password') border-red-500 @enderror">
                                @error('password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input id="remember-me" name="remember" type="checkbox"
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="remember-me" class="ml-2 block text-sm text-gray-900">
                                    Remember me
                                </label>
                            </div>

                            <div class="text-sm">
                                <a href="{{ route('password.request') }}" class="font-medium text-blue-600 hover:text-blue-500">
                                    Forgot your password?
                                </a>
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="btn-primary w-full" id="submit-btn">
                                Sign in as Student
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchRole(role) {
            // Update tab styles
            const tabs = ['student', 'tutor', 'admin'];
            tabs.forEach(tab => {
                const tabElement = document.getElementById(tab + '-tab');
                if (tab === role) {
                    tabElement.className = 'flex-1 py-3 px-4 text-center border-b-2 border-blue-600 font-medium text-sm text-blue-600 focus:outline-none';
                } else {
                    tabElement.className = 'flex-1 py-3 px-4 text-center border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none';
                }
            });

            // Update button text
            const submitBtn = document.getElementById('submit-btn');
            if (role === 'student') {
                submitBtn.textContent = 'Sign in as Student';
            } else if (role === 'tutor') {
                submitBtn.textContent = 'Sign in as Tutor';
            } else if (role === 'admin') {
                submitBtn.textContent = 'Sign in as Admin';
            }
        }
    </script>
</body>
</html> 