<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('courses.index') }}" class="w-12 h-12 flex items-center justify-center rounded-xl bg-white hover:bg-indigo-600 text-gray-600 hover:text-white transition-all hover:scale-110 shadow-lg border border-gray-200 hover:border-indigo-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">
                        🏛️ Course Structure
                    </h2>
                    <p class="text-sm text-gray-500 font-semibold mt-0.5">{{ $course->title }}</p>
                </div>
            </div>
            <div class="hidden md:flex items-center space-x-3">
                <span class="px-4 py-2 bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 rounded-xl text-xs font-black uppercase tracking-wider shadow-sm border border-blue-100">📚 Manage Modules</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Modules & Lessons List -->
                <div class="lg:col-span-2 space-y-8">
                    @forelse($course->modules as $mIndex => $module)
                        <div class="group bg-gradient-to-br from-white via-blue-50/30 to-indigo-50/30 dark:from-gray-800 dark:via-blue-900/10 dark:to-indigo-900/10 rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border-2 border-blue-100/50 dark:border-blue-900/30 hover:border-blue-300 dark:hover:border-blue-700 relative">
                            <!-- Decorative background elements -->
                            <div class="absolute -right-20 -top-20 w-64 h-64 bg-gradient-to-br from-blue-400/10 to-indigo-400/10 rounded-full blur-3xl pointer-events-none"></div>
                            <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-gradient-to-tr from-purple-400/10 to-pink-400/10 rounded-full blur-2xl pointer-events-none"></div>
                            
                            <!-- Module Header -->
                            <div class="relative bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 p-8">
                                <!-- Decorative Elements -->
                                <div class="absolute -right-8 -top-8 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                                <div class="absolute -left-4 -bottom-4 w-32 h-32 bg-purple-500/20 rounded-full blur-2xl"></div>
                                
                                <div class="relative">
                                    <!-- Module Number Badge -->
                                    <div class="flex items-center gap-3 mb-4">
                                        <span class="inline-flex items-center justify-center w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl text-white font-black text-xl border-2 border-white/30 shadow-lg">
                                            {{ $mIndex + 1 }}
                                        </span>
                                        <span class="text-xs font-black text-blue-100/80 uppercase tracking-widest">Module {{ $mIndex + 1 }}</span>
                                    </div>
                                    
                                    <!-- Module Title & Info -->
                                    <div class="flex justify-between items-start gap-6">
                                        <div class="flex-1 space-y-3">
                                            <div class="flex items-center flex-wrap gap-3">
                                                <h3 class="text-3xl font-black text-white tracking-tight leading-tight">
                                                    {{ $module->title }}
                                                </h3>
                                                @if($module->price > 0)
                                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-500/90 backdrop-blur-sm rounded-xl text-white text-sm font-bold border border-emerald-400/50 shadow-lg">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                                        </svg>
                                                        ${{ number_format($module->price, 2) }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-xl text-white text-xs font-bold border border-white/30">
                                                        Free with Course
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            @if($module->heading)
                                                <p class="text-blue-100 font-semibold text-lg">{{ $module->heading }}</p>
                                            @endif
                                            
                                            @if($module->description)
                                                <p class="text-blue-50/90 text-sm leading-relaxed">{{ $module->description }}</p>
                                            @endif
                                            
                                            <!-- Module Meta Info -->
                                            <div class="flex items-center flex-wrap gap-3 pt-2">
                                                @if($module->study_hours)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-2 bg-white/20 backdrop-blur-sm rounded-xl text-white text-xs font-bold border border-white/30">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        </svg>
                                                        {{ $module->study_hours }} Hours
                                                    </span>
                                                @endif
                                                <span class="inline-flex items-center gap-1.5 px-3 py-2 bg-white/20 backdrop-blur-sm rounded-xl text-white text-xs font-bold border border-white/30">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                    </svg>
                                                    {{ $module->lessons->count() }} {{ Str::plural('Lesson', $module->lessons->count()) }}
                                                </span>
                                                @if($module->getFirstMediaUrl('module_pdfs'))
                                                    <a href="{{ $module->getFirstMediaUrl('module_pdfs') }}" target="_blank"
                                                       class="inline-flex items-center gap-1.5 px-3 py-2 bg-white/20 backdrop-blur-sm rounded-xl text-white text-xs font-bold border border-white/30 hover:bg-white/30 transition-all shadow-lg hover:shadow-xl">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Module PDF
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <!-- Action Buttons -->
                                        <div class="flex flex-col gap-3">
                                            <button x-data="" @click="$dispatch('open-modal', 'add-lesson-{{ $module->id }}')" 
                                                    class="px-5 py-3 bg-white text-indigo-600 rounded-xl font-bold text-sm hover:bg-indigo-50 transition-all shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 flex items-center gap-2 border border-indigo-100 whitespace-nowrap">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                Add Lesson
                                            </button>
                                            <form action="{{ route('modules.destroy', $module) }}" method="POST" onsubmit="return confirm('Delete this module and all its lessons?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full px-4 py-3 bg-red-500/90 backdrop-blur-sm text-white rounded-xl font-bold text-sm hover:bg-red-600 transition-all shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 border border-red-400/50 flex items-center justify-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Lessons List -->
                            <div class="relative p-8 space-y-4">
                                @forelse($module->lessons as $lIndex => $lesson)
                                    <div class="group/lesson flex items-center gap-5 p-5 bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 border-2 border-blue-100/50 dark:border-gray-700 hover:border-blue-300 dark:hover:border-blue-800 hover:-translate-y-1 relative overflow-hidden">
                                        <!-- Hover gradient effect -->
                                        <div class="absolute inset-0 bg-gradient-to-r from-blue-500/5 to-indigo-500/5 opacity-0 group-hover/lesson:opacity-100 transition-opacity pointer-events-none"></div>
                                        
                                        <!-- Lesson Number -->
                                        <div class="relative flex items-center justify-center w-10 h-10 bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-900/50 dark:to-indigo-900/50 rounded-xl text-blue-700 dark:text-blue-300 font-black text-base border-2 border-blue-200 dark:border-blue-800 shadow-sm group-hover/lesson:scale-110 group-hover/lesson:rotate-3 transition-all">
                                            {{ $lIndex + 1 }}
                                        </div>
                                        
                                        <!-- Lesson Content -->
                                        <div class="flex-1 relative">
                                            <h5 class="font-black text-lg text-gray-900 dark:text-white group-hover/lesson:text-indigo-600 dark:group-hover/lesson:text-indigo-400 transition-colors leading-tight">
                                                {{ $lesson->title }}
                                            </h5>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1.5 leading-relaxed">
                                                {{ Str::limit($lesson->description, 120) }}
                                            </p>
                                            
                                            <!-- Lesson Meta -->
                                            <div class="flex items-center flex-wrap gap-2 mt-3">
                                                @if($lesson->video_url || $lesson->hasMedia('videos'))
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-gradient-to-r from-red-50 to-pink-50 dark:from-red-900/30 dark:to-pink-900/30 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-800 shadow-sm">
                                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/>
                                                        </svg>
                                                        Video Lesson
                                                    </span>
                                                @endif
                                                @if($lesson->hasMedia('notes'))
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-900/30 dark:to-cyan-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800 shadow-sm">
                                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                                        </svg>
                                                        PDF Notes
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <!-- Delete Button -->
                                        <form action="{{ route('lessons.destroy', $lesson) }}" method="POST" onsubmit="return confirm('Delete this lesson?');" class="relative">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2.5 text-red-500 hover:text-white hover:bg-red-500 rounded-xl transition-all font-bold text-xs opacity-0 group-hover/lesson:opacity-100 border-2 border-transparent hover:border-red-600 shadow-sm hover:shadow-md hover:scale-110 active:scale-95">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                @empty
                                    <div class="text-center py-16 relative">
                                        <!-- Empty state illustration -->
                                        <div class="w-24 h-24 bg-gradient-to-br from-blue-100 via-indigo-100 to-purple-100 dark:from-blue-900/30 dark:via-indigo-900/30 dark:to-purple-900/30 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-lg border-2 border-blue-200 dark:border-blue-800">
                                            <svg class="w-12 h-12 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                            </svg>
                                        </div>
                                        <h4 class="text-lg font-black text-gray-700 dark:text-gray-300 mb-2">No Lessons Yet</h4>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Click "Add Lesson" button above to create your first lesson!</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Add Lesson Modal -->
                        <x-modal name="add-lesson-{{ $module->id }}" :show="false" focusable>
                            <div class="relative bg-gradient-to-br from-white via-blue-50/30 to-indigo-50/30 dark:from-gray-900 dark:via-blue-950/30 dark:to-indigo-950/30 rounded-3xl overflow-hidden">
                                <!-- Decorative Elements -->
                                <div class="absolute -right-20 -top-20 w-64 h-64 bg-gradient-to-br from-blue-400/10 to-indigo-400/10 rounded-full blur-3xl pointer-events-none"></div>
                                <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-gradient-to-tr from-purple-400/10 to-pink-400/10 rounded-full blur-2xl pointer-events-none"></div>
                                
                                <form action="{{ route('lessons.store', $module) }}" method="POST" enctype="multipart/form-data" class="relative p-8">
                                    @csrf
                                    
                                    <!-- Modal Header -->
                                    <div class="mb-8">
                                        <div class="flex items-center gap-3 mb-3">
                                            <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="text-2xl font-black text-gray-900 dark:text-white">Add New Lesson</h3>
                                                <p class="text-sm text-gray-600 dark:text-gray-400 font-semibold">{{ $module->title }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="space-y-6">
                                        <!-- Lesson Title -->
                                        <div class="relative">
                                            <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2.5">
                                                Lesson Title <span class="text-red-500">*</span>
                                            </label>
                                            <input type="text" name="title" 
                                                   class="block w-full px-4 py-3.5 border-2 border-gray-200 dark:border-gray-700 dark:bg-gray-800 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all font-medium text-gray-900 dark:text-white placeholder-gray-400" 
                                                   placeholder="e.g. Introduction to Python Variables"
                                                   required>
                                        </div>

                                        <!-- Lesson Description -->
                                        <div class="relative">
                                            <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2.5">
                                                Description / Text Content <span class="text-red-500">*</span>
                                            </label>
                                            <textarea name="description" rows="4" 
                                                      class="block w-full px-4 py-3.5 border-2 border-gray-200 dark:border-gray-700 dark:bg-gray-800 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all font-medium text-gray-900 dark:text-white placeholder-gray-400 resize-none" 
                                                      placeholder="Provide a detailed explanation of what students will learn..."
                                                      required></textarea>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <!-- Video URL -->
                                            <div class="relative">
                                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2.5 flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/>
                                                    </svg>
                                                    Video URL (Optional)
                                                </label>
                                                <input type="url" name="video_url" 
                                                       class="block w-full px-4 py-3.5 border-2 border-gray-200 dark:border-gray-700 dark:bg-gray-800 rounded-xl shadow-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all font-medium text-gray-900 dark:text-white placeholder-gray-400"
                                                       placeholder="https://youtube.com/watch?v=...">
                                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 italic">YouTube or Vimeo video link</p>
                                            </div>
                                            
                                            <!-- PDF Notes -->
                                            <div class="relative">
                                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2.5 flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                                    </svg>
                                                    PDF Notes (Optional)
                                                </label>
                                                <input type="file" name="notes" accept="application/pdf" 
                                                       class="block w-full text-sm text-gray-600 dark:text-gray-400 file:mr-4 file:py-3 file:px-5 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-gradient-to-r file:from-blue-50 file:to-indigo-50 dark:file:from-blue-900/30 dark:file:to-indigo-900/30 file:text-blue-700 dark:file:text-blue-300 hover:file:from-blue-100 hover:file:to-indigo-100 dark:hover:file:from-blue-900/50 dark:hover:file:to-indigo-900/50 file:transition-all file:shadow-md hover:file:shadow-lg file:cursor-pointer">
                                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 italic">Max 5MB PDF file</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Actions -->
                                    <div class="mt-8 pt-6 border-t-2 border-gray-100 dark:border-gray-800 flex justify-end gap-3">
                                        <button type="button" x-on:click="$dispatch('close')" 
                                                class="px-6 py-3 text-gray-600 dark:text-gray-400 font-bold hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl transition-all">
                                            Cancel
                                        </button>
                                        <button type="submit" 
                                                class="px-8 py-3 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white rounded-xl font-black shadow-xl hover:shadow-2xl hover:scale-105 active:scale-95 transition-all uppercase tracking-wide text-sm flex items-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Save Lesson
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </x-modal>
                    @empty
                        <div class="relative bg-gradient-to-br from-white via-blue-50/50 to-indigo-50/50 dark:from-gray-800 dark:via-blue-900/10 dark:to-indigo-900/10 p-16 text-center rounded-3xl shadow-xl border-2 border-dashed border-blue-300 dark:border-blue-800 overflow-hidden">
                            <!-- Decorative elements -->
                            <div class="absolute -right-20 -top-20 w-64 h-64 bg-gradient-to-br from-blue-400/10 to-indigo-400/10 rounded-full blur-3xl pointer-events-none"></div>
                            <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-gradient-to-tr from-purple-400/10 to-pink-400/10 rounded-full blur-2xl pointer-events-none"></div>
                            
                            <div class="relative">
                                <!-- Icon -->
                                <div class="w-32 h-32 bg-gradient-to-br from-blue-100 via-indigo-100 to-purple-100 dark:from-blue-900/30 dark:via-indigo-900/30 dark:to-purple-900/30 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl border-2 border-blue-200 dark:border-blue-800">
                                    <svg class="w-16 h-16 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                
                                <!-- Text -->
                                <h3 class="text-2xl font-black text-gray-800 dark:text-black-200 mb-3">No Modules Yet</h3>
                                <p class="text-black-600 dark:text-gray-400 font-semibold text-base mb-2">Start building your course structure!</p>
                                <p class="text-gray-500 dark:text-gray-500 text-sm">Use the form on the right to create your first module →</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Add Module Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-3xl p-8 shadow-2xl sticky top-8 overflow-hidden relative border-2 border-blue-500/30">
                        <!-- Decorative Elements -->
                        <div class="absolute -right-12 -top-12 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
                        <div class="absolute -left-8 -bottom-8 w-32 h-32 bg-purple-500/20 rounded-full blur-2xl"></div>
                        
                        <div class="relative">
                            <!-- Header -->
                            <div class="mb-8">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-lg border border-white/30">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-2xl font-black text-white tracking-tight">Create Module</h3>
                                </div>
                                <p class="text-blue-100 text-sm font-semibold">Add a new module to structure your course content</p>
                            </div>
                            
                            <form action="{{ route('courses.modules.store', $course) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                                @csrf
                                
                                <!-- Module Title -->
                                <div>
                                    <label class="block text-xs font-black text-blue-100 uppercase tracking-wider mb-2.5">
                                        Module Title <span class="text-yellow-300">*</span>
                                    </label>
                                    <input type="text" name="title" 
                                           class="block w-full px-4 py-3.5 border-2 border-white/20 bg-white/10 backdrop-blur-sm text-white rounded-xl placeholder-blue-200 focus:ring-2 focus:ring-white focus:border-white transition-all font-semibold shadow-lg" 
                                           placeholder="e.g. Getting Started" 
                                           required>
                                </div>
                                
                                <!-- Module Heading -->
                                <div>
                                    <label class="block text-xs font-black text-blue-100 uppercase tracking-wider mb-2.5">Module Heading</label>
                                    <input type="text" name="heading" 
                                           class="block w-full px-4 py-3.5 border-2 border-white/20 bg-white/10 backdrop-blur-sm text-white rounded-xl placeholder-blue-200 focus:ring-2 focus:ring-white focus:border-white transition-all font-semibold shadow-lg" 
                                           placeholder="e.g. Master the Fundamentals">
                                </div>
                                
                                <!-- Description -->
                                <div>
                                    <label class="block text-xs font-black text-blue-100 uppercase tracking-wider mb-2.5">Description</label>
                                    <textarea name="description" rows="3" 
                                              class="block w-full px-4 py-3.5 border-2 border-white/20 bg-white/10 backdrop-blur-sm text-white rounded-xl placeholder-blue-200 focus:ring-2 focus:ring-white focus:border-white transition-all font-semibold shadow-lg resize-none" 
                                              placeholder="Explain what students will learn..."></textarea>
                                </div>
                                
                                <!-- Study Hours -->
                                <div>
                                    <label class="block text-xs font-black text-blue-100 uppercase tracking-wider mb-2.5">Study Hours</label>
                                    <input type="number" name="study_hours" 
                                           class="block w-full px-4 py-3.5 border-2 border-white/20 bg-white/10 backdrop-blur-sm text-white rounded-xl placeholder-blue-200 focus:ring-2 focus:ring-white focus:border-white transition-all font-semibold shadow-lg" 
                                           placeholder="e.g. 5" 
                                           min="0">
                                    <p class="mt-2 text-[10px] text-blue-200/80 italic">Estimated completion time</p>
                                </div>
                                
                                <!-- Module PDF -->
                                <div>
                                    <label class="block text-xs font-black text-blue-100 uppercase tracking-wider mb-2.5">Module PDF (Optional)</label>
                                    <input type="file" name="module_pdf" accept=".pdf" 
                                           class="block w-full text-sm text-blue-100 file:mr-4 file:py-3 file:px-5 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-white file:text-indigo-600 hover:file:bg-blue-50 file:cursor-pointer file:shadow-lg hover:file:shadow-xl file:transition-all">
                                    <p class="mt-2 text-[10px] text-blue-200/80 italic">Study material PDF (max 5MB)</p>
                                </div>
                                
                                <!-- Module Price -->
                                <div>
                                    <label class="block text-xs font-black text-blue-100 uppercase tracking-wider mb-2.5">Module Price (Optional)</label>
                                    <div class="relative">
                                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-blue-200 font-bold text-lg">$</span>
                                        <input type="number" step="0.01" name="price" 
                                               class="block w-full pl-8 pr-4 py-3.5 border-2 border-white/20 bg-white/10 backdrop-blur-sm text-white rounded-xl placeholder-blue-200 focus:ring-2 focus:ring-white focus:border-white transition-all font-semibold shadow-lg" 
                                               placeholder="0.00">
                                    </div>
                                    <p class="mt-2 text-[10px] text-blue-200/80 italic">Leave at 0.00 for course-only access</p>
                                </div>
                                
                                <!-- Submit Button -->
                                <button type="submit" 
                                        class="w-full py-4 bg-white text-indigo-600 rounded-xl font-black shadow-2xl hover:shadow-3xl hover:scale-105 active:scale-95 transition-all uppercase tracking-widest text-sm flex items-center justify-center gap-2 border-2 border-white/50">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Create Module
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
