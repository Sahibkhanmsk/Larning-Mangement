<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-black text-gray-900 dark:text-black tracking-tight mb-1">
                    🎓 Explore Courses
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Discover and enroll in amazing courses to boost your skills</p>
            </div>
            <div class="hidden md:flex items-center space-x-2">
                <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-xs font-black uppercase tracking-wider">{{ \App\Models\Course::where('is_published', true)->count() }} Courses</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search & Filter Bar -->
            <div class="bg-gradient-to-br from-gray to-indigo-50/30 rounded-3xl p-8 shadow-2xl mb-12 border border-indigo-100">
                <form action="{{ route('student.courses.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-grow relative group">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search courses by title or description..." 
                               class="w-full pl-14 pr-4 py-4 bg-white border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition font-medium text-gray-800 placeholder-gray-400 shadow-sm">
                        <svg class="w-6 h-6 text-indigo-400 group-focus-within:text-indigo-600 absolute left-4 top-4 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    
                    <select name="type" class="md:w-36 px-4 py-4 bg-white border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition font-bold text-xs tracking-wide text-gray-700 shadow-sm cursor-pointer hover:border-indigo-300">
                        <option value="">💰 All Prices</option>
                        <option value="free" {{ request('type') === 'free' ? 'selected' : '' }}>🆓 Free</option>
                        <option value="paid" {{ request('type') === 'paid' ? 'selected' : '' }}>💳 Paid</option>
                    </select>

                    <select name="category" class="md:w-52 px-4 py-4 bg-white border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition font-bold text-xs tracking-wide text-gray-700 shadow-sm cursor-pointer hover:border-indigo-300">
                        <option value="">📚 All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl font-black uppercase tracking-wider text-xs hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 hover:-translate-y-0.5">
                        🔍 Search
                    </button>
                    
                    @if(request()->anyFilled(['search', 'type', 'category']))
                        <a href="{{ route('student.courses.index') }}" class="px-6 py-4 bg-white border-2 border-gray-300 text-gray-700 rounded-2xl font-black uppercase tracking-wider text-xs flex items-center justify-center hover:bg-gray-50 hover:border-gray-400 transition shadow-sm hover:shadow-md">
                            ↺ Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($courses as $course)
                    @php
                        $user = auth()->user();
                        $isEnrolled = $user->enrolledCourses()->where('course_id', $course->id)->exists();
                        
                        // Check if all individual modules are purchased
                        if (!$isEnrolled && $course->modules->isNotEmpty()) {
                            $ownedModulesCount = $user->enrolledModules()->where('enrollments.course_id', $course->id)->count();
                            if ($ownedModulesCount >= $course->modules->count()) {
                                $isEnrolled = true;
                            }
                        }

                        // Smart Link: If enrolled -> Continue (First Lesson), Else -> Show Details
                        $courseLink = $isEnrolled ? route('student.courses.continue', $course->slug) : route('student.courses.show', $course->slug);
                    @endphp

                    <div class="bg-white dark:bg-gray-800 rounded-3xl overflow-hidden shadow-xl border border-gray-100 dark:border-gray-700 flex flex-col transition transform hover:-translate-y-2 hover:shadow-2xl group">
                        <!-- Clickable Image Area -->
                        <a href="{{ $courseLink }}" class="h-48 relative overflow-hidden bg-gray-100 dark:bg-gray-900 block">
                            @if($course->getFirstMediaUrl('thumbnails'))
                                <img src="{{ $course->getFirstMediaUrl('thumbnails') }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="{{ $course->title }}">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center p-6 text-white overflow-hidden relative">
                                    <span class="text-4xl font-black opacity-10 absolute -right-4 -bottom-4 rotate-12 leading-none break-all">{{ $course->title }}</span>
                                    <h3 class="text-xl font-black text-center relative z-10 leading-tight tracking-tighter uppercase">{{ $course->title }}</h3>
                                </div>
                            @endif
                            <!-- Category Badge -->
                            <div class="absolute top-4 left-4 z-20">
                                @if($course->category)
                                    <span class="bg-white/90 backdrop-blur text-indigo-700 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-sm">
                                        {{ $course->category->name }}
                                    </span>
                                @endif
                            </div>
                            <!-- Instructor Badge -->
                            <div class="absolute top-4 right-4 z-20">
                                <span class="bg-indigo-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-lg">
                                    {{ $course->instructor->name }}
                                </span>
                            </div>
                            <!-- Enrolled Overlay Hint -->
                            @if($isEnrolled)
                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                                    <span class="bg-white text-black px-4 py-2 rounded-xl font-black uppercase text-xs tracking-widest transform translate-y-4 group-hover:translate-y-0 transition">Resume Learning</span>
                                </div>
                            @endif
                        </a>

                        <div class="p-8 flex-grow">
                            <!-- Clickable Title -->
                            <a href="{{ $courseLink }}" class="block mb-2">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white group-hover:text-indigo-600 transition leading-tight">{{ $course->title }}</h3>
                            </a>
                            
                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-6 line-clamp-3 leading-relaxed">
                                {{ $course->description }}
                            </p>

                            @if($course->modules->count() > 0)
                                <div class="border-t border-gray-100 dark:border-gray-700 pt-4">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Course Modules ({{ $course->modules->count() }})</p>
                                    <div class="space-y-2">
                                        @foreach($course->modules->take(3) as $module)
                                            <div class="flex items-center text-xs text-gray-600 dark:text-gray-400">
                                                <svg class="w-3 h-3 mr-2 text-indigo-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="font-bold truncate">{{ $module->title }}</span>
                                            </div>
                                        @endforeach
                                        @if($course->modules->count() > 3)
                                            <p class="text-[10px] text-indigo-600 font-black uppercase tracking-widest pl-5">+ {{ $course->modules->count() - 3 }} more modules</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="p-8 pt-0 mt-auto flex justify-between items-center">
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Price</p>
                                @if($course->display_price > 0)
                                    @if($course->remainingPrice > 0)
                                        <span class="text-2xl font-black text-gray-900 dark:text-white">₹{{ number_format($course->remainingPrice, 2) }}</span>
                                    @else
                                        <span class="text-2xl font-black text-green-500">PAID</span>
                                    @endif
                                @else
                                    <span class="text-2xl font-black text-green-500">FREE</span>
                                @endif
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex items-center space-x-2">
                                @if($isEnrolled)
                                    <a href="{{ $courseLink }}" class="inline-flex items-center px-6 py-3 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-emerald-100 transition shadow-sm">
                                        Continue
                                    </a>
                                @elseif($course->display_price > 0)
                                    <a href="{{ route('student.payments.checkout', $course->slug) }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-xl font-black text-xs uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20">
                                        Buy Now
                                    </a>
                                @else
                                    <a href="{{ route('student.courses.show', $course->slug) }}" class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-500 border border-gray-200 rounded-xl font-black text-xs uppercase tracking-widest cursor-not-allowed">
                                        Not Available
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-24 text-center">
                        <div class="inline-block p-12 bg-white dark:bg-gray-800 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700">
                             <svg class="w-16 h-16 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                             <h3 class="text-xl font-black text-gray-900 dark:text-white uppercase tracking-tighter mb-2">No Courses Found</h3>
                             <p class="text-gray-500 font-medium">Try adjusting your search or filter settings.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $courses->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
