<x-app-layout>
    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">User Management 👥</h1>
            <p class="text-slate-500 font-medium">Manage students, teachers, and admins.</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white rounded-xl font-black shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 transition-all uppercase tracking-wider text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create User
            </a>
            <div class="flex items-center space-x-6">
                <a href="{{ route('admin.users.index') }}" class="text-xs font-black uppercase tracking-widest transition {{ !request('trashed') ? 'text-indigo-600 border-b-2 border-indigo-600 pb-1' : 'text-slate-400 hover:text-slate-600' }}">Active Users</a>
                <a href="{{ route('admin.users.index', ['trashed' => 'true']) }}" class="text-xs font-black uppercase tracking-widest transition {{ request('trashed') ? 'text-red-600 border-b-2 border-red-600 pb-1' : 'text-slate-400 hover:text-slate-600' }}">Recycle Bin</a>
            </div>
        </div>
    </div>

    @if(!request('trashed'))
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Users -->
        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl p-6 text-white shadow-lg shadow-indigo-500/30 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -mr-8 -mt-8"></div>
            <div class="relative">
                <p class="text-xs font-black uppercase opacity-80 tracking-widest mb-1">Total Users</p>
                <p class="text-4xl font-black">{{ $totalUsers }}</p>
            </div>
        </div>
        
        <!-- Students -->
        <div class="bg-white rounded-2xl p-6 border-2 border-emerald-100 shadow-sm hover:shadow-lg transition group">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-black uppercase text-emerald-600 tracking-widest">Students</p>
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center group-hover:scale-110 transition">
                    <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-black text-slate-800">{{ $studentCount }}</p>
        </div>
        
        <!-- Teachers -->
        <div class="bg-white rounded-2xl p-6 border-2 border-indigo-100 shadow-sm hover:shadow-lg transition group">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-black uppercase text-indigo-600 tracking-widest">Teachers</p>
                <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center group-hover:scale-110 transition">
                    <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-black text-slate-800">{{ $teacherCount }}</p>
        </div>
        
        <!-- Admins -->
        <div class="bg-white rounded-2xl p-6 border-2 border-red-100 shadow-sm hover:shadow-lg transition group">
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-black uppercase text-red-600 tracking-widest">Admins</p>
                <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center group-hover:scale-110 transition">
                    <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-black text-slate-800">{{ $adminCount }}</p>
        </div>
    </div>
    @endif

    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-8">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="pb-4 font-black uppercase tracking-widest text-[10px] text-slate-400">User</th>
                                <th class="pb-4 font-black uppercase tracking-widest text-[10px] text-slate-400">Role</th>
                                <th class="pb-4 font-black uppercase tracking-widest text-[10px] text-slate-400 text-center">Date</th>
                                <th class="pb-4 font-black uppercase tracking-widest text-[10px] text-slate-400 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($users as $user)
                                <tr class="group hover:bg-slate-50 transition duration-300">
                                    <td class="py-5">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center font-black text-indigo-600 text-sm shadow-sm group-hover:scale-110 transition">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 leading-tight {{ $user->trashed() ? 'line-through opacity-50' : '' }} group-hover:text-indigo-600 transition">{{ $user->name }}</p>
                                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-5 text-sm">
                                        @php
                                            $role = $user->getRoleNames()->first();
                                            $style = match($role) {
                                                'admin' => 'bg-red-50 text-red-600',
                                                'teacher' => 'bg-indigo-50 text-indigo-600',
                                                default => 'bg-emerald-50 text-emerald-600',
                                            };
                                        @endphp
                                        <span class="{{ $style }} px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest border border-transparent group-hover:border-slate-200 transition">
                                            {{ $role ?? 'Student' }}
                                        </span>
                                    </td>
                                    <td class="py-5 text-center text-sm text-slate-500">
                                        @if($user->trashed())
                                            <span class="text-red-400 text-[10px] uppercase font-bold block">Deleted</span>
                                            {{ $user->deleted_at->format('M d, Y') }}
                                        @else
                                            <span class="text-slate-300 text-[10px] uppercase font-bold block">Joined</span>
                                            {{ $user->created_at->format('M d, Y') }}
                                        @endif
                                    </td>
                                    <td class="py-5 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            @if($user->trashed())
                                                <!-- Restore Button (Soft) -->
                                                <form action="{{ route('admin.users.restore', $user->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1.5 bg-green-50 text-green-600 hover:bg-green-100 rounded-lg text-[10px] font-black uppercase tracking-widest transition flex items-center">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                                        Restore
                                                    </button>
                                                </form>
                                                
                                                <!-- Force Delete Button (Soft Red) -->
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg text-[10px] font-black uppercase tracking-widest transition flex items-center" onclick="return confirm('This will be permanent. Are you sure?')">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                        Perm Delete
                                                    </button>
                                                </form>
                                            @else
                                                <!-- Edit Button (Soft Indigo) -->
                                                <a href="{{ route('admin.users.edit', $user) }}" class="px-3 py-1.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-lg text-[10px] font-black uppercase tracking-widest transition flex items-center">
                                                    Edit
                                                </a>
                                                
                                                <!-- Soft Delete Button (Soft Red) -->
                                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg text-[10px] font-black uppercase tracking-widest transition flex items-center" onclick="return confirm('Move to Recycle Bin?')">
                                                        Trash
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-slate-400">
                                            <svg class="w-12 h-12 mb-3 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                            </svg>
                                            <p class="text-sm font-bold opacity-50 uppercase tracking-widest">No users found here</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-8">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
