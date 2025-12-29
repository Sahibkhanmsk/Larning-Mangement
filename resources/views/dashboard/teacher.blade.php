<x-app-layout>
    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Teacher Dashboard 🎓</h1>
            <p class="text-slate-500 font-medium">Manage your courses and track student progress.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('courses.create') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 rounded-xl font-black text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition transform hover:-translate-y-0.5">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Create New Course
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto">
        <!-- Teacher Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">My Courses</p>
                    <p class="text-4xl font-black text-slate-800">{{ $courses->count() }}</p>
                </div>
                <div class="p-4 bg-indigo-50 text-indigo-600 rounded-2xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Total Students</p>
                    <p class="text-4xl font-black text-slate-800">{{ $totalStudents }}</p>
                </div>
                <div class="p-4 bg-emerald-50 text-emerald-600 rounded-2xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <div class="bg-indigo-600 p-8 rounded-3xl shadow-xl shadow-indigo-200 text-white relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-white opacity-10 rounded-full"></div>
                <p class="text-[10px] font-black text-indigo-200 uppercase tracking-widest mb-2">Status</p>
                <div class="flex items-center">
                    <p class="text-2xl font-black italic tracking-wide">Certified Educator</p>
                    <svg class="w-6 h-6 ml-2 text-indigo-200" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-sm sm:rounded-3xl overflow-hidden p-8 md:p-12 border border-slate-100">
            <h3 class="text-2xl font-black mb-8 text-slate-800 uppercase tracking-tight">My Course Catalog</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($courses as $course)
                    <div class="group bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="h-48 bg-slate-100 relative overflow-hidden">
                            @if($course->getFirstMediaUrl('thumbnails'))
                                <img src="{{ $course->getFirstMediaUrl('thumbnails') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Thumbnail">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300 font-black text-xs uppercase">No Image</div>
                            @endif
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1.5 backdrop-blur-md bg-white/90 {{ $course->is_published ? 'text-emerald-600' : 'text-amber-600' }} rounded-xl text-[10px] font-black uppercase tracking-widest shadow-sm">
                                    {{ $course->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h4 class="text-lg font-bold text-slate-800 mb-4 line-clamp-1 group-hover:text-indigo-600 transition">{{ $course->title }}</h4>
                            
                            <div class="flex items-center text-xs font-bold text-slate-500 space-x-4 mb-6">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1.5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                                    {{ $course->students_count }} Students
                                </span>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1.5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20"><path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"></path></svg>
                                    {{ $course->modules()->count() }} Modules
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-50">
                                <a href="{{ route('courses.edit', $course) }}" class="flex items-center justify-center py-2.5 bg-slate-50 text-slate-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-slate-100 transition group/edit">
                                    Edit
                                </a>
                                <a href="{{ route('courses.modules', $course) }}" class="flex items-center justify-center py-2.5 bg-indigo-50 text-indigo-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-100 transition group/manage">
                                    Manage
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-24 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                        <p class="text-slate-400 font-black uppercase tracking-widest mb-4">You haven't created any courses yet.</p>
                        <a href="{{ route('courses.create') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg">Start Teaching Now</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
