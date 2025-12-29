<x-app-layout>
    <div class="h-[calc(100vh-64px)] overflow-hidden flex flex-col md:flex-row bg-gray-50 dark:bg-gray-900">
        <!-- Sidebar Navigation -->
        <div class="w-full md:w-80 h-1/3 md:h-full bg-white dark:bg-gray-800 border-r border-gray-100 dark:border-gray-700 overflow-y-auto z-20">
            <div class="p-6 border-b border-gray-50 dark:border-gray-700">
                <a href="{{ route('student.courses.show', $course->slug) }}" class="inline-flex items-center text-gray-700 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white font-bold text-sm mb-4 transition group">
                    <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Course
                </a>
                <h2 class="font-black text-gray-900 dark:text-white uppercase tracking-tighter">{{ $course->title }}</h2>
                <div class="w-full bg-gray-100 rounded-full h-1.5 mt-4 dark:bg-gray-700">
                    <div class="bg-indigo-600 h-1.5 rounded-full" style="width: 25%"></div>
                </div>
            </div>

            <nav class="p-4 space-y-6">
                @foreach($course->modules as $module)
                    <div x-data="{ open: true }">
                        <button @click="open = !open" class="w-full flex justify-between items-center text-left mb-3">
                            <span class="text-xs font-black text-gray-400 uppercase tracking-widest">{{ $module->title }}</span>
                            <svg :class="{'rotate-180': open}" class="w-4 h-4 text-gray-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <div x-show="open" class="space-y-1">
                            @foreach($module->lessons as $l)
                                <a href="{{ route('student.courses.lesson', [$course->slug, $l->slug]) }}" 
                                   class="flex items-center p-3 rounded-xl text-sm font-bold transition {{ $lesson->id === $l->id ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-750' }}">
                                    <div class="w-6 h-6 rounded bg-gray-100 dark:bg-gray-700 flex items-center justify-center mr-3 text-[10px] {{ $lesson->id === $l->id ? 'bg-white text-indigo-600' : '' }}">
                                        @if($lesson->id === $l->id)
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                                        @else
                                            {{ $loop->iteration }}
                                        @endif
                                    </div>
                                    {{ $l->title }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>
        </div>

        <!-- Main Content Area -->
        <div class="flex-grow h-2/3 md:h-full overflow-y-auto">
            <div class="max-w-5xl mx-auto p-6 md:p-12">
                <!-- Video Player -->
                @if($lesson->video_url || $lesson->hasMedia('videos'))
                    <div class="aspect-video bg-black rounded-3xl overflow-hidden shadow-2xl mb-12 border-4 border-white dark:border-gray-800">
                        @if($lesson->video_url)
                            @php
                                // Simple YouTube URL parser
                                $videoId = '';
                                if (strpos($lesson->video_url, 'youtube.com') !== false) {
                                    parse_str(parse_url($lesson->video_url, PHP_URL_QUERY), $vars);
                                    $videoId = $vars['v'] ?? '';
                                } elseif (strpos($lesson->video_url, 'youtu.be') !== false) {
                                    $videoId = ltrim(parse_url($lesson->video_url, PHP_URL_PATH), '/');
                                }
                            @endphp
                            @if($videoId)
                                <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $videoId }}" frameborder="0" allowfullscreen></iframe>
                            @else
                                <div class="flex items-center justify-center h-full text-white">External Video: <a href="{{ $lesson->video_url }}" target="_blank" class="ml-2 underline">Watch here</a></div>
                            @endif
                        @elseif($lesson->hasMedia('videos'))
                            <video class="w-full h-full" controls>
                                <source src="{{ $lesson->getFirstMediaUrl('videos') }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @endif
                    </div>
                @endif

                <div class="bg-white dark:bg-gray-800 rounded-3xl p-8 md:p-12 shadow-xl border border-gray-100 dark:border-gray-700">
                    <div class="flex justify-between items-start mb-8">
                        <div>
                            <h1 class="text-3xl md:text-5xl font-black text-gray-900 dark:text-white mb-4">{{ $lesson->title }}</h1>
                            <span class="text-xs font-black text-indigo-500 uppercase tracking-widest">{{ $lesson->module->title }}</span>
                        </div>
                        @if($lesson->hasMedia('notes'))
                            <a href="{{ $lesson->getFirstMediaUrl('notes') }}" target="_blank" class="flex items-center px-4 py-2 bg-gray-50 dark:bg-gray-750 text-gray-700 dark:text-gray-300 rounded-xl font-bold text-sm hover:bg-gray-100 shadow-sm border border-gray-100 dark:border-gray-600 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Download Notes
                            </a>
                        @endif
                    </div>

                    <div class="prose dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 leading-relaxed text-lg">
                        {!! $lesson->description !!}
                    </div>
                </div>

                <!-- Navigation between lessons -->
                <div class="mt-12 flex justify-between items-center bg-white dark:bg-gray-800 p-8 rounded-3xl shadow-lg border border-gray-100 dark:border-gray-700">
                    <button class="flex items-center text-gray-400 hover:text-indigo-600 font-bold uppercase tracking-widest text-xs transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg> Previous Lesson
                    </button>
                    <button class="flex items-center text-indigo-600 hover:text-indigo-800 font-black uppercase tracking-widest text-xs transition">
                        Next Lesson <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
