<x-app-layout>
    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Admin Overview 🚀</h1>
            <p class="text-slate-500 font-medium">System statistics and recent activities.</p>
        </div>
        <div class="flex items-center space-x-3">
            <span class="px-4 py-2 bg-white border border-slate-100 rounded-xl text-xs font-bold text-slate-600 shadow-sm">
                {{ date('l, F j, Y') }}
            </span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <!-- Total Users -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex items-center space-x-4">
            <div class="p-4 bg-indigo-50 text-indigo-600 rounded-2xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Users</p>
                <p class="text-3xl font-black text-slate-800">{{ $stats['users'] }}</p>
            </div>
        </div>

        <!-- Total Courses -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex items-center space-x-4">
            <div class="p-4 bg-purple-50 text-purple-600 rounded-2xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Courses</p>
                <p class="text-3xl font-black text-slate-800">{{ $stats['courses'] }}</p>
            </div>
        </div>

        <!-- Payments -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex items-center space-x-4">
            <div class="p-4 bg-amber-50 text-amber-600 rounded-2xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Payments</p>
                <p class="text-3xl font-black text-slate-800">{{ $stats['payments'] }}</p>
            </div>
        </div>

        <!-- Revenue -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex items-center space-x-4">
            <div class="p-4 bg-emerald-50 text-emerald-600 rounded-2xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Revenue</p>
                <p class="text-3xl font-black text-slate-800">${{ number_format($stats['revenue'], 2) }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Payments -->
        <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Recent Payments</h3>
                <a href="{{ route('admin.payments.index') }}" class="text-xs font-black text-indigo-600 uppercase tracking-widest hover:underline">View All</a>
            </div>
            
            <div class="space-y-4">
                @forelse($recentPayments as $payment)
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl hover:bg-slate-100 transition">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-slate-500 shadow-sm font-black">
                                {{ substr($payment->user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm">{{ $payment->user->name }}</p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ Str::limit($payment->course->title, 20) }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-black text-slate-800">${{ number_format($payment->amount, 2) }}</p>
                            <span class="inline-block px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-widest {{ $payment->payment_status === 'approved' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                                {{ $payment->payment_status }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">No recent payments found.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Quick Actions & System Info -->
        <div class="space-y-6">
            <!-- Action Card -->
            <div class="bg-indigo-600 rounded-3xl p-8 shadow-xl shadow-indigo-200 text-white relative overflow-hidden group">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white opacity-10 rounded-full transition-transform group-hover:scale-150 duration-700"></div>
                <div class="relative z-10">
                    <h3 class="text-2xl font-black mb-2 tracking-tight">System Manager</h3>
                    <p class="text-indigo-100 text-sm font-medium mb-8 max-w-xs">Create new courses, manage users, and oversee the entire platform from here.</p>
                    <div class="flex space-x-3">
                        <a href="{{ route('courses.index') }}" class="px-5 py-3 bg-white text-indigo-600 rounded-xl font-black uppercase tracking-widest text-[10px] hover:bg-indigo-50 transition shadow-lg">
                            Manage Courses
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="px-5 py-3 bg-indigo-500 text-white rounded-xl font-black uppercase tracking-widest text-[10px] hover:bg-indigo-400 transition shadow-lg border border-indigo-400">
                            Users
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Info -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100">
                <h3 class="text-lg font-black text-slate-800 mb-6 tracking-tight">System Status</h3>
                <ul class="space-y-4">
                    <li class="flex items-center text-sm text-slate-600">
                        <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full mr-3 shadow-[0_0_8px_rgba(16,185,129,0.4)]"></span>
                        <span class="font-bold">Laravel v{{ Illuminate\Foundation\Application::VERSION }}</span>
                        <span class="ml-auto text-[10px] font-black text-emerald-600 uppercase tracking-widest bg-emerald-50 px-2 py-0.5 rounded">Running</span>
                    </li>
                    <li class="flex items-center text-sm text-slate-600">
                        <span class="w-2.5 h-2.5 bg-blue-500 rounded-full mr-3 shadow-[0_0_8px_rgba(59,130,246,0.4)]"></span>
                        <span class="font-bold">Server Time</span>
                        <span class="ml-auto text-xs font-mono text-slate-400">{{ date('H:i') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
