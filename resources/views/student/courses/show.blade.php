<x-app-layout>
    <div class="py-12 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('student.courses.index') }}" class="inline-flex items-center text-gray-700 hover:text-gray-900 font-bold text-sm transition group">
                    <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Courses
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Course Info -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] sm:rounded-3xl p-8 mb-8 border border-slate-100">
                        <h1 class="text-4xl font-black text-slate-800 mb-6 tracking-tight">{{ $course->title }}</h1>
                        <div class="flex items-center space-x-4 mb-8">
                            <div class="w-12 h-12 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-700 font-bold shadow-sm">
                                {{ substr($course->instructor->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $course->instructor->name }}</p>
                                <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">Course Instructor</p>
                            </div>
                        </div>

                        <div class="prose prose-slate max-w-none text-slate-600">
                            <h2 class="text-2xl font-bold text-slate-800 mb-4">About this Course</h2>
                            <p class="leading-relaxed">{{ $course->description }}</p>
                        </div>
                    </div>

                    <!-- Curriculum -->
                    <div class="bg-white shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] sm:rounded-3xl p-8 border border-slate-100" x-data="{ 
                        selectedModules: [], 
                        fullCourse: false,
                        coursePrice: {{ $course->display_price }},
                        get totalPrice() {
                            if (this.fullCourse) return this.coursePrice;
                            let sum = 0;
                            for (let moduleId of this.selectedModules) {
                                const module = this.getModuleById(moduleId);
                                sum += module ? parseFloat(module.price) : 0;
                            }
                            return sum;
                        },
                        getModuleById(id) {
                            const modules = @json($course->modules->map(function($m) { return ['id' => $m->id, 'price' => $m->price]; }));
                            return modules.find(function(m) { return m.id === id; });
                        },
                        toggleModule(moduleId) {
                            if (this.selectedModules.includes(moduleId)) {
                                this.selectedModules = this.selectedModules.filter(function(id) { return id !== moduleId; });
                            } else {
                                this.selectedModules.push(moduleId);
                            }
                            this.fullCourse = false;
                        },
                        selectFullCourse() {
                            this.fullCourse = true;
                            this.selectedModules = [];
                        }
                    }">
                        <div class="flex items-center justify-between mb-8">
                            <h2 class="text-2xl font-bold text-slate-800">Course Curriculum</h2>
                            
                            @if(!$isEnrolled && $course->display_price > 0)
                                <!-- View Cart Button -->
                                <a href="{{ route('student.cart.index') }}" class="px-6 py-3 bg-indigo-600 text-white rounded-xl text-xs font-black uppercase tracking-widest hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5 transition shadow-md shadow-indigo-200 whitespace-nowrap flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    View Cart & Checkout
                                </a>
                            @endif
                        </div>

                        <div class="space-y-4">
                            @foreach($course->modules as $index => $module)
                                @php
                                    $hasModuleAccess = $isEnrolled || auth()->user()->enrolledModules()->where('module_id', $module->id)->exists();
                                    $cart = session()->get('cart', []);
                                    $isInCart = isset($cart[$module->id]);
                                @endphp
                                
                                <div class="group {{ $hasModuleAccess ? 'border-emerald-200 bg-emerald-50/50' : 'border-slate-100 bg-white' }} border-2 rounded-2xl p-6 transition-all duration-300 hover:shadow-lg relative overflow-hidden"
                                     @if(!$hasModuleAccess && !$isEnrolled && $module->price > 0)
                                         @click="toggleModule({{ $module->id }})"
                                         :class="{ 
                                            'ring-2 ring-indigo-500 border-indigo-500 bg-indigo-50': !fullCourse && selectedModules.includes({{ $module->id }}),
                                            'cursor-pointer hover:border-indigo-300': true 
                                         }"
                                     @endif
                                >
                                    <!-- Selection Indicator -->
                                    <div x-show="!fullCourse && selectedModules.includes({{ $module->id }})" class="absolute top-0 right-0 p-2 bg-indigo-600 rounded-bl-xl shadow-lg transition" x-transition>
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>

                                    <div class="flex items-start justify-between">
                                        <div class="flex items-start space-x-5 flex-grow">
                                            
                                            <div class="w-12 h-12 rounded-2xl {{ $hasModuleAccess ? 'bg-emerald-500 text-white shadow-emerald-200' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center font-black text-lg shadow-sm flex-shrink-0 transition-colors duration-300"
                                                :class="{ '!bg-indigo-600 !text-white !shadow-indigo-300': !fullCourse && selectedModules.includes({{ $module->id }}) }">
                                                {{ $index + 1 }}
                                            </div>

                                            <div class="flex-grow pt-1">
                                                <div class="flex items-center gap-3 mb-2 flex-wrap">
                                                    <h4 class="text-lg font-black text-slate-800 leading-tight">{{ $module->title }}</h4>
                                                    @if($hasModuleAccess)
                                                        <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-md text-[10px] font-black uppercase tracking-widest">Unlocked</span>
                                                    @elseif($module->price > 0)
                                                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-600 rounded-md text-[10px] font-black uppercase tracking-widest border border-indigo-100">₹{{ number_format($module->price, 2) }}</span>
                                                    @else
                                                        <span class="px-2.5 py-1 bg-amber-50 text-amber-600 rounded-md text-[10px] font-black uppercase tracking-widest border border-amber-100">₹0.00 - FREE</span>
                                                    @endif
                                                </div>

                                                @if($module->heading)
                                                    <p class="text-sm font-bold text-indigo-600 mb-2 italic">{{ $module->heading }}</p>
                                                @endif
                                                
                                                @if($module->description)
                                                    <p class="text-sm text-slate-500 mb-4 leading-relaxed">{{ $module->description }}</p>
                                                @endif

                                                <div class="flex items-center space-x-6 text-xs text-slate-400 font-bold uppercase tracking-wider mb-2">
                                                    <span class="flex items-center">
                                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                                        {{ $module->lessons->count() }} Lessons
                                                    </span>
                                                    @if($module->study_hours > 0)
                                                        <span class="flex items-center">
                                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                            {{ $module->study_hours }} Hours
                                                        </span>
                                                    @endif
                                                </div>

                                                @if(!$hasModuleAccess)
                                                    <div class="mt-4 flex items-center justify-between gap-3">
                                                        <div class="flex-1 p-3 bg-slate-50 rounded-xl border border-dashed border-slate-200 text-center">
                                                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest flex items-center justify-center">
                                                                <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                                                                Locked Module
                                                            </p>
                                                        </div>
                                                        @if($isInCart)
                                                            <div class="px-4 py-3 bg-emerald-100 text-emerald-700 rounded-xl text-xs font-black uppercase tracking-wider flex items-center whitespace-nowrap border-2 border-emerald-200">
                                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                                </svg>
                                                                In Cart
                                                            </div>
                                                        @else
                                                            <form action="{{ route('student.cart.add', $module) }}" method="POST" onclick="event.stopPropagation()">
                                                                @csrf
                                                                <button type="submit" class="px-4 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-black uppercase tracking-wider transition shadow-md flex items-center whitespace-nowrap">
                                                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                                    </svg>
                                                                    Add to Cart
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                @else
                                                    <div class="mt-4 space-y-3">
                                                        <!-- Module Unlocked Status -->
                                                        <!-- PDF Download Section -->
                                                        @if($module->getFirstMediaUrl('module_pdfs'))
                                                            <div class="p-4 bg-orange-50 rounded-xl border border-orange-100 flex items-center justify-between group-hover:bg-orange-100 transition-colors">
                                                                <div class="flex items-center space-x-3">
                                                                    <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center text-white shadow-sm">
                                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z" clip-rule="evenodd"></path></svg>
                                                                    </div>
                                                                    <div>
                                                                        <h5 class="text-xs font-black text-slate-800 uppercase tracking-wide">Study PDF</h5>
                                                                    </div>
                                                                </div>
                                                                <a href="{{ $module->getFirstMediaUrl('module_pdfs') }}" target="_blank" download class="px-4 py-2 bg-orange-600 text-white rounded-lg text-[10px] font-black uppercase tracking-widest hover:bg-orange-700 transition shadow-sm flex items-center">
                                                                    Download
                                                                </a>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Side Card (Now Simplified) -->
                <div class="lg:col-span-1">
                    <div class="bg-white shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] sm:rounded-3xl overflow-hidden sticky top-8 border border-slate-100">
                        <div class="h-48 bg-slate-100 relative group overflow-hidden">
                            @if($course->getFirstMediaUrl('thumbnails'))
                                <img src="{{ $course->getFirstMediaUrl('thumbnails') }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Thumbnail">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-8">
                            @if($isEnrolled)
                                <div class="bg-emerald-50 text-emerald-700 p-4 rounded-xl text-center mb-6 border border-emerald-100">
                                    <p class="font-black text-sm uppercase tracking-wide">Enrolled ✅</p>
                                </div>
                                <a href="{{ route('student.courses.continue', $course->slug) }}" class="w-full inline-flex items-center justify-center px-6 py-4 bg-indigo-600 text-white rounded-xl font-black text-sm uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                                    Resume Learning
                                </a>
                            @elseif($pendingPayment)
                                <div class="bg-yellow-50 text-yellow-700 p-6 rounded-2xl text-center mb-6 border border-yellow-100">
                                    <p class="font-black uppercase tracking-tighter text-sm">Payment Pending</p>
                                    <p class="text-[10px] mt-1 opacity-70">Admin approval required</p>
                                </div>
                            @else
                                <!-- Course Price Display -->
                                @if($remainingCoursePrice > 0)
                                    <div class="text-center p-6 bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl mb-6 border-2 border-indigo-100">
                                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mb-2">Full Course Access</p>
                                        @if($remainingCoursePrice < $course->display_price)
                                            <p class="text-sm text-slate-500 line-through mb-1">₹{{ number_format($course->display_price, 2) }}</p>
                                            <p class="text-3xl font-black text-indigo-600 mb-2">₹{{ number_format($remainingCoursePrice, 2) }}</p>
                                            <p class="text-[9px] text-emerald-600 font-bold uppercase tracking-wider">
                                                Saved ₹{{ number_format($course->display_price - $remainingCoursePrice, 2) }}
                                            </span>
                                        @else
                                            <p class="text-3xl font-black text-indigo-600">₹{{ number_format($course->display_price, 2) }}</p>
                                        @endif
                                    </div>
                                @endif
                                
                                <div class="text-center p-6 bg-slate-50 rounded-2xl mb-6 border border-slate-100">
                                    <p class="text-xs text-slate-500 font-bold uppercase tracking-wide leading-relaxed">Tap modules on the left to add them to your cart.</p>
                                </div>
                            @endif

                            <div class="mt-8 pt-8 border-t border-slate-100">
                                <h5 class="font-black text-slate-800 mb-4 text-center uppercase tracking-widest text-xs">Course Features</h5>
                                <ul class="space-y-3 text-xs font-bold text-slate-500">
                                    <li class="flex items-center"><svg class="w-4 h-4 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> {{ $course->modules->count() }} Modules</li>
                                    <li class="flex items-center"><svg class="w-4 h-4 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Lifetime Access</li>
                                    <li class="flex items-center"><svg class="w-4 h-4 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Certificate Included</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
