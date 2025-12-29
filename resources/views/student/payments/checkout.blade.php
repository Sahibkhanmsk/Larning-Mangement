<x-app-layout>
    @php
        // Normalization for legacy or direct calls
        if(isset($module)) {
            $selectedModules = collect([$module]);
            $purchaseType = 'modules';
            $totalPrice = $module->price;
        }
        $purchaseType = $purchaseType ?? 'full_course';
        $selectedModules = $selectedModules ?? collect();
    @endphp

    <div class="py-12 bg-[#F8FAFC]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex items-center space-x-4 mb-8">
                <a href="{{ route('student.courses.show', $course->slug) }}" class="p-2 rounded-xl bg-white text-slate-400 hover:text-slate-600 hover:shadow shadow-sm border border-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Checkout</h1>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left Column: Payment Details -->
                <div class="lg:col-span-8 space-y-6">
                    <div class="bg-white shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] sm:rounded-3xl p-8 border border-slate-100" x-data="{ method: 'online' }">
                        <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
                            <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center mr-3 text-sm font-black">1</span>
                            Payment Method
                        </h2>
                        
                        <form action="{{ route('student.payments.process', $course->slug) }}" method="POST" id="payment-form">
                            @csrf
                            <input type="hidden" name="purchase_type" value="{{ $purchaseType }}">
                            @foreach($selectedModules as $mod)
                                <input type="hidden" name="module_ids[]" value="{{ $mod->id }}">
                            @endforeach

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                                <!-- Online Option -->
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="payment_method" value="online" class="peer sr-only" x-model="method">
                                    <div class="p-6 rounded-2xl border-2 transition-all duration-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/50 hover:bg-slate-50 border-slate-100">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="p-2 bg-white rounded-lg shadow-sm text-indigo-600">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                            </div>
                                            <div class="w-5 h-5 rounded-full border-2 border-slate-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-600 flex items-center justify-center transition-colors">
                                                <div class="w-2 h-2 bg-white rounded-full"></div>
                                            </div>
                                        </div>
                                        <h3 class="font-bold text-slate-800">Card Payment</h3>
                                        <p class="text-xs text-slate-500 mt-1">Instant access</p>
                                    </div>
                                </label>

                                <!-- Cash Option -->
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="payment_method" value="cash" class="peer sr-only" x-model="method">
                                    <div class="p-6 rounded-2xl border-2 transition-all duration-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/50 hover:bg-slate-50 border-slate-100">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="p-2 bg-white rounded-lg shadow-sm text-emerald-600">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            </div>
                                            <div class="w-5 h-5 rounded-full border-2 border-slate-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-600 flex items-center justify-center transition-colors">
                                                <div class="w-2 h-2 bg-white rounded-full"></div>
                                            </div>
                                        </div>
                                        <h3 class="font-bold text-slate-800">Cash / Manual</h3>
                                        <p class="text-xs text-slate-500 mt-1">Requires approval</p>
                                    </div>
                                </label>
                            </div>

                            <!-- Card Details Form -->
                            <div x-show="method === 'online'" x-transition:enter="transition ease-out duration-300 opacity-0 slide-in-from-top-4" class="space-y-5 bg-slate-50 p-6 rounded-2xl border border-slate-100">
                                <div class="flex justify-between items-center pb-4 border-b border-slate-200 mb-2">
                                    <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">Enter Card Details</h4>
                                    <div class="flex space-x-2 opacity-50">
                                        <div class="w-8 h-5 bg-slate-200 rounded"></div>
                                        <div class="w-8 h-5 bg-slate-200 rounded"></div>
                                    </div>
                                </div>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2 ml-1">Card Number</label>
                                        <div class="relative">
                                            <input type="text" placeholder="0000 0000 0000 0000" class="w-full pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition font-mono text-sm tracking-wider">
                                            <svg class="w-5 h-5 absolute left-4 top-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2 ml-1">Expiry Date</label>
                                            <input type="text" placeholder="MM/YY" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2 ml-1">CVC</label>
                                            <input type="text" placeholder="123" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition text-sm">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2 ml-1">Card Holder Name</label>
                                        <input type="text" placeholder="JOHN DOE" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition text-sm uppercase">
                                    </div>
                                </div>
                            </div>

                            <!-- Cash Message -->
                            <div x-show="method === 'cash'" x-transition class="p-6 bg-yellow-50 rounded-2xl border border-yellow-100 flex items-start space-x-4">
                                <div class="p-2 bg-yellow-100 rounded-lg text-yellow-600 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-yellow-800 text-sm">Manual Verification Required</h4>
                                    <p class="text-xs text-yellow-600 mt-1 leading-relaxed">Your access will be pending until an administrator verifies your payment. Please contact support after paying.</p>
                                </div>
                            </div>

                            <button type="submit" 
                                    class="w-full py-4 bg-indigo-600 text-white rounded-xl font-black text-sm uppercase tracking-widest hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5 transition duration-300 mt-8 shadow-md shadow-indigo-200 flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Confirm Payment</span>
                            </button>
                        </form>
                    </div>

                    <div class="flex items-center justify-center space-x-6 text-slate-300 grayscale opacity-60">
                        <div class="h-8 w-12 bg-slate-200 rounded"></div>
                        <div class="h-8 w-12 bg-slate-200 rounded"></div>
                        <div class="h-8 w-12 bg-slate-200 rounded"></div>
                        <span class="text-xs font-medium">Secured by SSL</span>
                    </div>
                </div>

                <!-- Right Column: Order Summary -->
                <div class="lg:col-span-4">
                    <div class="bg-white shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] sm:rounded-3xl p-8 border border-slate-100 sticky top-8">
                        <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
                            <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center mr-3 text-sm font-black">2</span>
                            Order Summary
                        </h2>

                        <div class="space-y-6">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Course</p>
                                <div class="flex items-start space-x-3">
                                    @if($course->getFirstMediaUrl('thumbnails'))
                                        <img src="{{ $course->getFirstMediaUrl('thumbnails') }}" class="w-16 h-16 rounded-lg object-cover shadow-sm bg-slate-100" alt="Thumb">
                                    @else
                                        <div class="w-16 h-16 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-300">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                    <div>
                                        <h3 class="font-bold text-slate-800 text-sm leading-tight">{{ $course->title }}</h3>
                                        @if($purchaseType === 'full_course')
                                            <span class="inline-block px-2 py-1 bg-green-50 text-green-700 text-[10px] font-black uppercase tracking-wide rounded mt-1">Full Access</span>
                                        @else
                                            <span class="inline-block px-2 py-1 bg-indigo-50 text-indigo-700 text-[10px] font-black uppercase tracking-wide rounded mt-1">{{ $selectedModules->count() }} Modules Selected</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($purchaseType === 'modules')
                                <div class="py-4 border-t border-dashed border-slate-200">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-3">Itemized List</p>
                                    <ul class="space-y-3 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                                        @foreach($selectedModules as $mod)
                                            <li class="flex justify-between text-sm group">
                                                <span class="text-slate-600 truncate mr-2 group-hover:text-indigo-600 transition">{{ $mod->title }}</span>
                                                <span class="font-bold text-slate-800">${{ $mod->price }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="py-4 border-t border-slate-100">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm text-slate-500">Subtotal</span>
                                    <span class="text-sm font-bold text-slate-800">${{ number_format($totalPrice ?? $course->price, 2) }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-slate-500">Tax</span>
                                    <span class="text-sm font-bold text-slate-800">$0.00</span>
                                </div>
                            </div>

                            <div class="pt-4 border-t-2 border-slate-100 flex justify-between items-center">
                                <span class="font-black text-slate-800">Total</span>
                                <span class="text-2xl font-black text-indigo-600">${{ number_format($totalPrice ?? $course->price, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
