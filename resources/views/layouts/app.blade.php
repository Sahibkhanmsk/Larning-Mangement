<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="bg-[#F8FAFC] text-slate-800 antialiased overflow-hidden">
        
        <div class="flex h-screen overflow-hidden">
            @if(auth()->check())
                <!-- Main Sidebar -->
                <aside class="w-20 md:w-72 bg-white h-full flex flex-col border-r border-slate-100 z-30 shadow-[4px_0_24px_rgba(0,0,0,0.02)] transition-all">
                    <!-- Logo Area -->
                    <div class="h-24 flex items-center justify-center border-b border-slate-50 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-50/50 to-blue-50/50"></div>
                        <a href="{{ route('dashboard') }}" class="relative z-10 flex flex-col items-center group">
                            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-xl shadow-indigo-200 transition-transform duration-300 group-hover:scale-110">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <span class="hidden md:block mt-2 text-[10px] font-black tracking-[0.2em] text-indigo-900 uppercase">Learning Hub</span>
                        </a>
                    </div>

                    <!-- Navigation -->
                    <nav class="flex-grow p-6 space-y-1 overflow-y-auto no-scrollbar">
                        
                        <!-- Section: Learning -->
                        <div class="px-3 mb-2 mt-2 hidden md:block">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">My Learning</p>
                        </div>
                        
                        @role('admin|teacher')
                        <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 font-bold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                            <svg class="w-5 h-5 md:mr-3 transition-colors {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                            <span class="hidden md:block text-sm">Dashboard</span>
                        </a>
                        @endrole

                        <a href="{{ route('student.courses.index') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('student.courses.index') ? 'bg-indigo-50 text-indigo-600 font-bold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                            <svg class="w-5 h-5 md:mr-3 transition-colors {{ request()->routeIs('student.courses.index') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <span class="hidden md:block text-sm">Browse Courses</span>
                        </a>

                        <a href="{{ route('student.courses.my') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('student.courses.my') ? 'bg-indigo-50 text-indigo-600 font-bold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                            <svg class="w-5 h-5 md:mr-3 transition-colors {{ request()->routeIs('student.courses.my') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            <span class="hidden md:block text-sm">My Courses</span>
                        </a>

                        @php
                            $cartCount = count(session()->get('cart', []));
                        @endphp
                        <a href="{{ route('student.cart.index') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group relative {{ request()->routeIs('student.cart.*') ? 'bg-indigo-50 text-indigo-600 font-bold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                            <svg class="w-5 h-5 md:mr-3 transition-colors {{ request()->routeIs('student.cart.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span class="hidden md:block text-sm">Cart</span>
                            @if($cartCount > 0)
                                <span class="absolute top-1 left-7 md:left-auto md:right-2 w-5 h-5 bg-red-500 text-white text-[10px] font-black rounded-full flex items-center justify-center animate-pulse">{{ $cartCount }}</span>
                            @endif
                        </a>

                        <!-- Section: Admin / Teacher -->
                        @role('admin|teacher')
                            <div class="px-3 mb-2 mt-8 hidden md:block">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Management</p>
                            </div>

                            @role('admin')
                                <a href="{{ route('admin.users.index') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-600 font-bold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <svg class="w-5 h-5 md:mr-3 transition-colors {{ request()->routeIs('admin.users.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    <span class="hidden md:block text-sm">Users</span>
                                </a>

                                <a href="{{ route('admin.roles.index') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.roles.*') ? 'bg-indigo-50 text-indigo-600 font-bold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <svg class="w-5 h-5 md:mr-3 transition-colors {{ request()->routeIs('admin.roles.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                    <span class="hidden md:block text-sm">Roles</span>
                                </a>
                                





                            @endrole

                            <a href="{{ route('courses.index') }}" class="flex items-center px-3 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('courses.*') ? 'bg-indigo-50 text-indigo-600 font-bold' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                <svg class="w-5 h-5 md:mr-3 transition-colors {{ request()->routeIs('courses.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                <span class="hidden md:block text-sm">Course Manager</span>
                            </a>
                        @endrole
                    </nav>

                    <!-- User Footer -->
                    <div class="p-4 border-t border-slate-50">
                        <div class="flex items-center space-x-3 mb-4 px-2">
                            <div class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center font-black text-sm">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0 hidden md:block">
                                <p class="text-xs font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] text-slate-400 truncate uppercase tracking-wider font-bold">{{ Auth::user()->roles->first()->name ?? 'Student' }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center md:justify-start px-3 py-2 rounded-lg text-red-500 hover:bg-red-50 transition-colors group">
                                <svg class="w-4 h-4 md:mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                <span class="hidden md:block text-xs font-black uppercase tracking-widest">Sign Out</span>
                            </button>
                        </form>
                    </div>
                </aside>
            @endif

            <!-- Main Content -->
            <div class="flex-grow h-full overflow-hidden flex flex-col bg-[#F8FAFC]">
                @if (isset($header))
                    <header class="bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-0 z-20">
                        <div class="py-6 px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <main class="flex-grow overflow-y-auto no-scrollbar p-6 md:p-8">
                    @if(session('success'))
                        <div class="max-w-7xl mx-auto mb-6 bg-emerald-50 border border-emerald-100 text-emerald-600 px-4 py-3 rounded-xl flex items-center shadow-sm" role="alert">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="block sm:inline font-bold text-sm">{{ session('success') }}</span>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="max-w-7xl mx-auto mb-6 bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-xl flex items-center shadow-sm" role="alert">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="block sm:inline font-bold text-sm">{{ session('error') }}</span>
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
