<x-app-layout>
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">{{ __('Course Management') }}</h1>
            <p class="text-slate-500 font-medium">Manage your courses, modules, and lessons.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('courses.create') }}" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-xs font-black uppercase tracking-widest hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Create New Course
            </a>
        </div>
    </div>

    <!-- Tabs -->
    <div class="flex items-center space-x-8 border-b border-slate-200 mb-8">
        <a href="{{ route('courses.index') }}" class="pb-4 font-bold text-sm uppercase tracking-widest border-b-2 {{ !request('trashed') ? 'text-indigo-600 border-indigo-600' : 'text-slate-400 border-transparent hover:text-slate-600' }}">
            Active Courses
        </a>
        <a href="{{ route('courses.index', ['trashed' => 'true']) }}" class="pb-4 font-bold text-sm uppercase tracking-widest border-b-2 {{ request('trashed') ? 'text-red-500 border-red-500' : 'text-slate-400 border-transparent hover:text-slate-600' }}">
            Recycle Bin
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-6 py-4 font-black uppercase tracking-widest text-[10px] text-slate-400">Thumbnail</th>
                        <th class="px-6 py-4 font-black uppercase tracking-widest text-[10px] text-slate-400">Course Infos</th>
                        <th class="px-6 py-4 font-black uppercase tracking-widest text-[10px] text-slate-400">Price</th>
                        <th class="px-6 py-4 font-black uppercase tracking-widest text-[10px] text-slate-400">Students</th>
                        <th class="px-6 py-4 font-black uppercase tracking-widest text-[10px] text-slate-400">Status</th>
                        <th class="px-6 py-4 font-black uppercase tracking-widest text-[10px] text-slate-400 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($courses as $course)
                        <tr class="group hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4 w-24">
                                <div class="w-20 h-14 rounded-lg bg-slate-100 overflow-hidden border border-slate-200">
                                    @if($course->getFirstMediaUrl('thumbnails'))
                                        <img src="{{ $course->getFirstMediaUrl('thumbnails') }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-[10px] font-black uppercase text-slate-300">No Img</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800 text-sm {{ $course->trashed() ? 'line-through opacity-50' : '' }}">{{ $course->title }}</div>
                                <div class="text-[10px] font-mono text-slate-400 mt-1 line-clamp-1">/course/{{ $course->slug }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($course->display_price > 0)
                                    <span class="font-bold text-slate-800 text-sm">${{ number_format($course->display_price, 2) }}</span>
                                @else
                                    <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded text-[10px] font-black uppercase tracking-widest">Free</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2 py-1 bg-slate-100 text-slate-600 rounded text-[10px] font-black uppercase tracking-widest">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    {{ $course->students_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($course->trashed())
                                    <span class="px-2 py-1 bg-red-50 text-red-500 rounded text-[10px] font-black uppercase tracking-widest">Deleted</span>
                                @else
                                    <span class="px-2 py-1 {{ $course->is_published ? 'bg-indigo-50 text-indigo-600' : 'bg-amber-50 text-amber-600' }} rounded text-[10px] font-black uppercase tracking-widest">
                                        {{ $course->is_published ? 'Published' : 'Draft' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    @if($course->trashed())
                                        <!-- Restore Button -->
                                        <form action="{{ route('courses.restore', $course->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="p-2 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-100 transition" title="Restore">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                            </button>
                                        </form>

                                        <!-- Permanent Delete -->
                                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 transition" onclick="return confirm('This will permanently delete the course and all its modules. Are you sure?')" title="Permanently Delete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @else
                                        <!-- Edit -->
                                        <a href="{{ route('courses.edit', $course) }}" class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition" title="Edit Infos">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>

                                        <!-- Manage Modules -->
                                        <a href="{{ route('courses.modules', $course) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition" title="Manage Modules">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                        </a>

                                        <!-- Trash (Soft Delete) -->
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 transition" onclick="return confirm('Move to Recycle Bin?')" title="Move to Trash">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 mb-3 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"></path></svg>
                                    <p class="text-sm font-bold uppercase tracking-widest opacity-50">No courses found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
