<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('courses.index') }}" class="w-12 h-12 flex items-center justify-center rounded-xl bg-white hover:bg-indigo-600 text-gray-600 hover:text-white transition-all hover:scale-110 shadow-lg border border-gray-200 hover:border-indigo-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">
                        📚 Create New Course
                    </h2>
                    <p class="text-sm text-gray-500 font-semibold mt-0.5">Build an engaging course with modules and lessons</p>
                </div>
            </div>
            <div class="hidden md:flex items-center space-x-3">
                <span class="px-4 py-2 bg-gradient-to-r from-indigo-50 to-blue-50 text-indigo-700 rounded-xl text-xs font-black uppercase tracking-wider shadow-sm border border-indigo-100">✨ New Course</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                
                <!-- Course Information Card -->
                <div class="bg-white rounded-3xl shadow-2xl border-2 border-gray-100 overflow-hidden transform hover:scale-[1.01] transition-all duration-300">
                    <div class="bg-gradient-to-br from-indigo-600 via-indigo-700 to-purple-700 px-10 py-8 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-32 -mt-32"></div>
                        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full -ml-24 -mb-24"></div>
                        <div class="relative">
                            <div class="flex items-center space-x-3 mb-2">
                                <div class="w-10 h-10 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path></svg>
                                </div>
                                <h3 class="text-xl font-black text-white uppercase tracking-wider">
                                    Course Information
                                </h3>
                            </div>
                            <p class="text-indigo-100 text-sm font-medium">Essential details about your course</p>
                        </div>
                    </div>
                    <div class="p-10 bg-gradient-to-br from-gray-50 to-white space-y-8">
                        <!-- Thumbnail -->
                        <div>
                            <label for="thumbnail" class="block text-sm font-black text-gray-700 uppercase tracking-wider mb-3 flex items-center">
                                <span class="w-2 h-2 bg-indigo-600 rounded-full mr-2"></span>
                                Course Thumbnail
                            </label>
                            <div class="relative group">
                                <input type="file" name="thumbnail" id="thumbnail" accept="image/*" 
                                       class="block w-full text-sm text-gray-600 font-medium
                                       file:mr-4 file:py-4 file:px-6
                                       file:rounded-2xl file:border-2 file:border-indigo-200
                                       file:text-sm file:font-bold
                                       file:bg-indigo-50 file:text-indigo-700
                                       hover:file:bg-indigo-100 hover:file:border-indigo-300
                                       file:transition-all file:cursor-pointer
                                       cursor-pointer border-2 border-gray-200 rounded-2xl px-4 py-3 hover:border-indigo-300 transition-all
                                "/>
                            </div>
                            <div class="mt-3 flex items-start bg-indigo-50 px-4 py-3 rounded-xl border border-indigo-100">
                                <svg class="w-5 h-5 text-indigo-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                <p class="text-xs text-indigo-700 font-semibold leading-relaxed">Recommended size: 800x450 pixels (16:9 aspect ratio)</p>
                            </div>
                        </div>

                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-black text-gray-700 uppercase tracking-wider mb-3 flex items-center">
                                <span class="w-2 h-2 bg-indigo-600 rounded-full mr-2"></span>
                                Course Title <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="text" name="title" id="title" required
                                   class="block w-full px-6 py-5 bg-white border-2 border-gray-200 rounded-2xl shadow-sm focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-300 text-gray-900 font-bold placeholder-gray-400 hover:border-gray-300" 
                                   placeholder="e.g. Advanced Laravel Development Mastery">
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-black text-gray-700 uppercase tracking-wider mb-3 flex items-center">
                                <span class="w-2 h-2 bg-indigo-600 rounded-full mr-2"></span>
                                Course Description <span class="text-red-500 ml-1">*</span>
                            </label>
                            <textarea name="description" id="description" rows="5" required
                                      class="block w-full px-6 py-5 bg-white border-2 border-gray-200 rounded-2xl shadow-sm focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-300 text-gray-900 font-medium placeholder-gray-400 hover:border-gray-300 resize-none" 
                                      placeholder="Describe what students will learn in this course. Include key topics, skills, and benefits..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-between bg-white rounded-2xl shadow-lg border border-gray-100 px-8 py-6">
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-gray-200 transition-all hover:shadow-md">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-10 py-5 bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-700 text-white rounded-2xl font-black shadow-2xl hover:shadow-indigo-500/50 hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest text-xs hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        Create Course & Add Modules
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
