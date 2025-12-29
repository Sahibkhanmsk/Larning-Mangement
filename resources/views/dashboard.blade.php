<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-black text-gray-900 dark:text-black tracking-tight mb-1">
                    📖 My Courses
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Track your progress and continue learning</p>
            </div>
            <div class="hidden md:flex items-center space-x-2">
                @php
                    $enrolledCount = auth()->user()->activeCourses()->count();
                @endphp
                <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-xs font-black uppercase tracking-wider">{{ $enrolledCount }} Enrolled</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-black text-slate-800 tracking-tight">Welcome back, {{ auth()->user()->name }}! 👋</h1>
                    <p class="text-slate-500 font-medium">Here's what's happening with your courses today.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="px-4 py-2 bg-white border border-slate-100 rounded-xl text-xs font-bold text-slate-600 shadow-sm">
                        {{ date('l, F j, Y') }}
                    </span>
                </div>
            </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content: Courses -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Quick Stats Row for Mobile -->
            <div class="grid grid-cols-2 gap-4 lg:hidden">
                <div class="bg-indigo-600 text-white p-6 rounded-2xl shadow-lg shadow-indigo-200">
                    <p class="text-[10px] font-black uppercase opacity-70 tracking-widest">In Progress</p>
                    <p class="text-3xl font-black mt-1">{{ $enrolledCourses->count() }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Completed</p>
                    <p class="text-3xl font-black text-slate-800 mt-1">0</p>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-slate-800">My Courses</h2>
                <a href="{{ route('student.courses.index') }}" class="text-indigo-600 text-xs font-black uppercase tracking-widest hover:underline">Explore More</a>
            </div>

            <div class="space-y-5">
                @forelse($enrolledCourses as $course)
                    <div class="group bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="flex flex-col sm:flex-row gap-6">
                            <!-- Course Image -->
                            <div class="w-full sm:w-48 h-32 rounded-xl bg-slate-100 overflow-hidden relative flex-shrink-0">
                                @if($course->getFirstMediaUrl('thumbnails'))
                                    <img src="{{ $course->getFirstMediaUrl('thumbnails') }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300 font-black text-xs uppercase">No Preview</div>
                                @endif
                                <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition"></div>
                            </div>
                            
                            <!-- Course Info -->
                            <div class="flex-grow flex flex-col justify-between py-1">
                                <div>
                                    <div class="flex justify-between items-start">
                                        <h3 class="text-lg font-bold text-slate-800 group-hover:text-indigo-600 transition">{{ $course->title }}</h3>
                                        <div class="flex flex-col items-end">
                                            @if($course->hasFullAccess)
                                                <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-black uppercase tracking-widest">Full Access</span>
                                            @else
                                                <span class="px-2 py-1 bg-amber-50 text-amber-600 rounded-lg text-[10px] font-black uppercase tracking-widest">Modular</span>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="text-xs text-slate-500 font-bold mt-1">Instructor: <span class="text-slate-700">{{ $course->instructor->name }}</span></p>
                                </div>

                                <div class="mt-4">
                                    <div class="flex justify-between text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">
                                        <span>Progress</span>
                                        <span>{{ $course->progress }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                        <div class="bg-indigo-500 h-full rounded-full transition-all duration-1000 ease-out relative" style="width: {{ $course->progress }}%">
                                            <div class="absolute inset-0 bg-white/20 animate-pulse"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Bar -->
                        <div class="mt-5 pt-5 border-t border-slate-50 flex items-center justify-end">
                            <a href="{{ route('student.courses.show', $course->slug) }}" class="inline-flex items-center px-5 py-2.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white rounded-xl text-xs font-black uppercase tracking-widest transition-all duration-300 group/btn">
                                <span>{{ $course->progress > 0 ? 'Continue' : 'Start' }} Learning</span>
                                <svg class="w-4 h-4 ml-2 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-3xl p-12 text-center border border-dashed border-slate-200">
                        <div class="w-20 h-20 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-2">Start Your Journey</h3>
                        <p class="text-slate-500 mb-8 max-w-sm mx-auto">You haven't enrolled in any courses yet. Browse our catalog to find your next skill.</p>
                        <a href="{{ route('student.courses.index') }}" class="inline-block px-8 py-3 bg-indigo-600 text-white rounded-xl font-black uppercase tracking-widest hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                            Browse Courses
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right Sidebar: Stats -->
        <div class="hidden lg:block space-y-6">
            <!-- Profile Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-150 duration-700"></div>
                
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center text-2xl font-black text-slate-700 mb-4 shadow-inner">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">{{ auth()->user()->name }}</h3>
                    <p class="text-sm text-slate-500">{{ auth()->user()->email }}</p>
                    
                    <div class="mt-6 pt-6 border-t border-slate-50 grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Enrolled</p>
                            <p class="text-2xl font-black text-indigo-600">{{ $enrolledCourses->count() }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Completed</p>
                            <p class="text-2xl font-black text-slate-800">0</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- News / Updates (Placeholder) -->
            <div class="bg-indigo-600 rounded-2xl p-6 text-white shadow-lg shadow-indigo-200 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500 to-purple-600"></div>
                <div class="relative z-10">
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="px-2 py-1 bg-white/20 rounded text-[10px] font-bold uppercase tracking-widest backdrop-blur-sm">New</span>
                    </div>
                    <h3 class="text-lg font-bold mb-2">Learning Tip</h3>
                    <p class="text-indigo-100 text-sm leading-relaxed">Consistency is key! Try to dedicate at least 30 minutes a day to your courses to see the best results.</p>
                </div>
            </div>
        </div>
        </div>
    </div>
</x-app-layout>
