<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('courses.index') }}" class="w-12 h-12 flex items-center justify-center rounded-xl bg-white hover:bg-indigo-600 text-gray-600 hover:text-white transition-all hover:scale-110 shadow-lg border border-gray-200 hover:border-indigo-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">
                        ✏️ Edit Course
                    </h2>
                    <p class="text-sm text-gray-500 font-semibold mt-0.5">{{ $course->title }}</p>
                </div>
            </div>
            <div class="hidden md:flex items-center space-x-3">
                <span class="px-4 py-2 bg-gradient-to-r from-indigo-50 to-purple-50 text-indigo-700 rounded-xl text-xs font-black uppercase tracking-wider shadow-sm border border-indigo-100">📝 Update Details</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <!-- Main Form Card -->
            <div class="relative bg-gradient-to-br from-white via-indigo-50/30 to-purple-50/30 dark:from-gray-800 dark:via-indigo-900/10 dark:to-purple-900/10 rounded-3xl shadow-2xl overflow-hidden border-2 border-indigo-100/50 dark:border-indigo-900/30">
                <!-- Decorative Elements -->
                <div class="absolute -right-32 -top-32 w-96 h-96 bg-gradient-to-br from-indigo-400/10 to-purple-400/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-gradient-to-tr from-blue-400/10 to-pink-400/10 rounded-full blur-2xl pointer-events-none"></div>
                
                <form action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data" class="relative p-10">
                    @csrf
                    @method('PUT')
                    
                    <!-- Thumbnail Section -->
                    <div class="mb-10 p-8 bg-white/70 dark:bg-gray-800/70 backdrop-blur-sm rounded-2xl border-2 border-indigo-100 dark:border-indigo-900/30 shadow-lg">
                        <h3 class="text-lg font-black text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Course Thumbnail
                        </h3>
                        <div class="flex items-start gap-8">
                            <div class="w-1/3">
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">Current Thumbnail</label>
                                @if($course->getFirstMediaUrl('thumbnails'))
                                    <img src="{{ $course->getFirstMediaUrl('thumbnails') }}" class="w-full h-auto rounded-2xl shadow-xl border-2 border-indigo-200 dark:border-indigo-800" alt="Thumbnail">
                                @else
                                    <div class="w-full aspect-video bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center text-gray-400 rounded-2xl border-2 border-dashed border-gray-300 dark:border-gray-600">
                                        <div class="text-center">
                                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <p class="text-xs font-bold">No Thumbnail</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow">
                                <label for="thumbnail" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    Upload New Thumbnail
                                </label>
                                <input type="file" name="thumbnail" id="thumbnail" 
                                       class="block w-full text-sm text-gray-600 dark:text-gray-400 
                                              file:mr-4 file:py-3 file:px-6
                                              file:rounded-xl file:border-0
                                              file:text-sm file:font-bold
                                              file:bg-gradient-to-r file:from-indigo-50 file:to-purple-50 
                                              dark:file:from-indigo-900/30 dark:file:to-purple-900/30
                                              file:text-indigo-700 dark:file:text-indigo-300
                                              hover:file:from-indigo-100 hover:file:to-purple-100
                                              dark:hover:file:from-indigo-900/50 dark:hover:file:to-purple-900/50
                                              file:transition-all file:shadow-md hover:file:shadow-lg
                                              file:cursor-pointer"/>
                                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400 italic">Recommended: 1280x720px, JPG or PNG, max 2MB</p>
                            </div>
                        </div>
                    </div>

                    <!-- Course Details -->
                    <div class="space-y-8">
                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                                Course Title <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" id="title" value="{{ old('title', $course->title) }}" 
                                   class="block w-full px-5 py-4 border-2 border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 rounded-xl shadow-sm transition-all font-semibold text-lg" 
                                   placeholder="e.g. Complete Python Programming Masterclass"
                                   required>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                                Course Description <span class="text-red-500">*</span>
                            </label>
                            <textarea name="description" id="description" rows="6" 
                                      class="block w-full px-5 py-4 border-2 border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 rounded-xl shadow-sm transition-all font-medium resize-none" 
                                      placeholder="Provide a detailed description of your course..."
                                      required>{{ old('description', $course->description) }}</textarea>
                        </div>

                        <!-- Grid: Category, Price, Status -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Category -->
                            <div>
                                <label for="category_id" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                                    Category
                                </label>
                                <select name="category_id" id="category_id" 
                                        class="block w-full px-5 py-4 border-2 border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 rounded-xl shadow-sm transition-all font-semibold">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $course->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Price -->
                            <div>
                                <label for="price" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                                    Price <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400 font-bold text-lg">$</span>
                                    <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $course->price) }}" 
                                           class="block w-full pl-10 pr-5 py-4 border-2 border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 rounded-xl shadow-sm transition-all font-semibold" 
                                           placeholder="99.99"
                                           required>
                                </div>
                            </div>
                            
                            <!-- Visibility -->
                            <div>
                                <label for="is_published" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">
                                    Visibility
                                </label>
                                <select name="is_published" id="is_published" 
                                        class="block w-full px-5 py-4 border-2 border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 rounded-xl shadow-sm transition-all font-semibold">
                                    <option value="0" {{ $course->is_published ? '' : 'selected' }}>📝 Draft (Hidden)</option>
                                    <option value="1" {{ $course->is_published ? 'selected' : '' }}>✅ Published (Visible)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-10 mt-10 border-t-2 border-indigo-100 dark:border-indigo-900/30">
                        <a href="{{ route('courses.modules', $course) }}" 
                           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-900/30 dark:to-cyan-900/30 text-blue-700 dark:text-blue-300 rounded-xl font-bold text-sm hover:from-blue-100 hover:to-cyan-100 dark:hover:from-blue-900/50 dark:hover:to-cyan-900/50 transition-all shadow-md hover:shadow-lg border-2 border-blue-200 dark:border-blue-800">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            Manage Modules & Lessons
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white rounded-xl font-black shadow-2xl hover:shadow-3xl hover:scale-105 active:scale-95 transition-all uppercase tracking-wider text-sm border-2 border-indigo-500/50">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Update Course
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
