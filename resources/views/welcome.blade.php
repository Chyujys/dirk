extends('dashboard.index')
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Library Management System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-50 dark:bg-gray-900">
        <div class="min-h-screen flex flex-col">
            <!-- Navigation -->
            <nav class="bg-white dark:bg-gray-800 shadow-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                                📚 Library Management System
                            </h1>
                        </div>
                        @if (Route::has('login'))
                            <div class="flex items-center gap-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}" 
                                       class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 px-3 py-2 rounded-md text-sm font-medium">
                                        Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" 
                                       class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 px-3 py-2 rounded-md text-sm font-medium">
                                        Log in
                                    </a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" 
                                           class="bg-indigo-600 text-white hover:bg-indigo-700 px-4 py-2 rounded-md text-sm font-medium">
                                            Register
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            </nav>

            <!-- Hero Section -->
            <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8">
                <div class="max-w-4xl w-full text-center">
                    <div class="mb-8">
                        <h2 class="text-4xl font-extrabold text-gray-900 dark:text-white sm:text-5xl md:text-6xl">
                            Welcome to Our
                            <span class="text-indigo-600 dark:text-indigo-400">Library</span>
                        </h2>
                        <p class="mt-3 max-w-md mx-auto text-base text-gray-500 dark:text-gray-400 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                            Access thousands of books, manage your reading list, and explore our vast collection. Join our community of readers today!
                        </p>
                    </div>

                    <!-- Features Grid -->
                    <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-3 mb-10">
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                            <div class="text-4xl mb-4">📖</div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Browse Books</h3>
                            <p class="text-gray-600 dark:text-gray-400">Explore our extensive collection of books across various genres</p>
                        </div>
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                            <div class="text-4xl mb-4">🔖</div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Manage Rentals</h3>
                            <p class="text-gray-600 dark:text-gray-400">Keep track of your borrowed books and due dates</p>
                        </div>
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                            <div class="text-4xl mb-4">⭐</div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Member Benefits</h3>
                            <p class="text-gray-600 dark:text-gray-400">Enjoy exclusive perks and extended borrowing periods</p>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    @guest
                        <div class="mt-10 flex justify-center gap-4">
                            <a href="{{ route('register') }}" 
                               class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Get Started
                                <svg class="ml-2 -mr-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </a>
                            <a href="{{ route('login') }}" 
                               class="inline-flex items-center px-6 py-3 border border-gray-300 dark:border-gray-600 text-base font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Sign In
                            </a>
                        </div>
                    @else
                        <div class="mt-10">
                            <a href="{{ url('/dashboard') }}" 
                               class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Go to Dashboard
                                <svg class="ml-2 -mr-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </a>
                        </div>
                    @endguest

                    <!-- Stats -->
                    <div class="mt-16 grid grid-cols-1 gap-5 sm:grid-cols-3">
                        <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-lg p-4">
                            <div class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                                {{ \App\Models\Book::count() }}+
                            </div>
                            <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Books Available</div>
                        </div>
                        <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-4">
                            <div class="text-3xl font-bold text-green-600 dark:text-green-400">
                                {{ \App\Models\Book::sum('available_copies') }}
                            </div>
                            <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Copies in Stock</div>
                        </div>
                        <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-4">
                            <div class="text-3xl font-bold text-purple-600 dark:text-purple-400">
                                {{ \App\Models\User::count() }}+
                            </div>
                            <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Active Members</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <p class="text-center text-gray-500 dark:text-gray-400 text-sm">
                        &copy; {{ date('Y') }} Library Management System. All rights reserved.
                    </p>
                </div>
            </footer>
        </div>
    </body>
</html>