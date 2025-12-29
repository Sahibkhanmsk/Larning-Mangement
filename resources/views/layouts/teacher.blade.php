<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Teacher Panel - {{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>body { font-family: 'Outfit', sans-serif; }</style>
    </head>
    <body class="bg-gray-50 antialiased overflow-hidden">
        <x-flash-messages />
        
        <div class="flex h-screen overflow-hidden">
            <!-- Sidebar -->
            <aside class="w-72 bg-white h-full flex flex-col border-r border-gray-100 z-30 shadow-sm">
                <div class="p-8 border-b border-gray-50">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                        <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center font-black text-white group-hover:scale-105 transition shadow-lg">T</div>
                        <span class="text-xl font-black text-gray-900 uppercase tracking-tighter">LMS Teacher</span>
                    </a>
                </div>

                <nav class="flex-grow p-6 space-y-2 overflow-y-auto">
                    <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-4 mb-4">Dashboard</div>
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 transition' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001-1m-6 0h6"></path></svg>
                        Teacher Home
                    </a>

                    <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-4 mt-8 mb-4">Content</div>
                    <a href="{{ route('courses.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('courses.*') ? 'bg-indigo-50 text-indigo-700 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 transition' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        Manage Courses
                    </a>
                </nav>

                <div class="p-6 border-t border-gray-50">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-4 py-3 rounded-xl text-sm font-bold text-gray-500 hover:bg-red-50 hover:text-red-600 transition">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Logout
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Content Area -->
            <main class="flex-grow h-full overflow-y-auto">
                @isset($header)
                    <header class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700 py-6 px-8">
                        {{ $header }}
                    </header>
                @endisset
                <div class="py-12">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
