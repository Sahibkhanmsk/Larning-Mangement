<x-app-layout>
    <div class="py-12 bg-[#F8FAFC]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex items-center space-x-4 mb-8">
                <a href="{{ route('student.cart.index') }}" class="p-2 rounded-xl bg-white text-slate-400 hover:text-slate-600 hover:shadow shadow-sm border border-slate-100 transition">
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
                        
                        <form action="{{ route('student.cart.process') }}" method="POST" id="payment-form">
                            @csrf

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                                <!-- Online Option -->
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="payment_method" value="online" class="peer sr-only" x-model="method" checked>
                                    <div class="p-6 rounded-2xl border-2 transition-all duration-300 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/50 hover:bg-slate-50 border-slate-100">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="p-2 bg-white rounded-lg shadow-sm text-indigo-600">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                            </div>
                                            <div class="w-5 h-5 rounded-full border-2 border-slate-200 peer-checked:border-indigo-600 peer-checked:bg-indigo-600 flex items-center justify-center transition-colors">
                                                <div class="w-2 h-2 bg-white rounded-full"></div>
                                            </div>
                                        </div>
                                        <h3 class="font-bold text-slate-800 mb-1">Online Payment</h3>
                                        <p class="text-xs text-slate-500">Instant access after payment</p>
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
                                        <h3 class="font-bold text-slate-800 mb-1">Cash Payment</h3>
                                        <p class="text-xs text-slate-500">Requires admin approval</p>
                                    </div>
                                </label>
                            </div>

                            <!-- Card Details Form -->
                            <div x-show="method === 'online'" x-cloak class="mb-6">
                                <div class="p-6 bg-gradient-to-br from-slate-50 to-slate-100 border-2 border-slate-200 rounded-2xl">
                                    <h3 class="text-sm font-black text-slate-800 mb-4 uppercase tracking-wider flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path><path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"></path></svg>
                                        Card Details
                                    </h3>
                                    
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Card Number</label>
                                            <input type="text" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" 
                                                   class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition text-sm font-semibold"
                                                   x-model="cardNumber"
                                                   @input="cardNumber = $event.target.value.replace(/\s/g, '').match(/.{1,4}/g)?.join(' ') || $event.target.value">
                                        </div>
                                        
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Expiry Date</label>
                                                <input type="text" name="card_expiry" placeholder="MM/YY" maxlength="5"
                                                       class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition text-sm font-semibold"
                                                       x-model="cardExpiry"
                                                       @input="cardExpiry = $event.target.value.replace(/\D/g, '').replace(/^(\d{2})/, '$1/').substr(0, 5)">
                                            </div>
                                            
                                            <div>
                                                <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">CVV</label>
                                                <input type="text" name="card_cvv" placeholder="123" maxlength="3"
                                                       class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition text-sm font-semibold"
                                                       x-model="cardCvv"
                                                       @input="cardCvv = $event.target.value.replace(/\D/g, '').substr(0, 3)">
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Cardholder Name</label>
                                            <input type="text" name="card_name" placeholder="John Doe"
                                                   class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition text-sm font-semibold uppercase">
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4 p-3 bg-indigo-50 border border-indigo-200 rounded-lg">
                                        <p class="text-xs text-indigo-700 flex items-center">
                                            <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                                            Your payment information is secure and encrypted.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div x-show="method === 'cash'" x-cloak class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                                <div class="flex">
                                    <svg class="w-5 h-5 text-amber-600 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                    <div>
                                        <p class="text-sm font-semibold text-amber-900 mb-1">Cash Payment Pending</p>
                                        <p class="text-xs text-amber-700">Your payment will be reviewed by an admin. Access will be granted once approved.</p>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition shadow-lg shadow-indigo-500/30 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                Complete Payment
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Order Summary -->
                <div class="lg:col-span-4">
                    <div class="bg-white shadow-lg sm:rounded-3xl p-8 border border-slate-100 sticky top-6">
                        <h2 class="text-xl font-bold text-slate-800 mb-6">Order Summary</h2>
                        
                        <div class="space-y-4 mb-6 pb-6 border-b border-slate-200">
                            @foreach($modulesByCourse as $courseId => $courseModules)
                                <div class="mb-4">
                                    <h3 class="font-semibold text-slate-700 text-sm mb-2">{{ $courseModules->first()->course->title }}</h3>
                                    @foreach($courseModules as $module)
                                        <div class="flex justify-between text-sm text-slate-600 mb-2 pl-3">
                                            <span class="flex-1">{{ Str::limit($module->title, 25) }}</span>
                                            <span class="font-semibold">₹{{ number_format($module->price, 2) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="space-y-2 mb-6 pb-6 border-b border-slate-200">
                            <div class="flex justify-between text-slate-600">
                                <span>Total Modules</span>
                                <span class="font-semibold">{{ $modules->count() }}</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Subtotal</span>
                                <span class="font-semibold">₹{{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                        
                        <div class="flex justify-between text-lg font-bold text-slate-800">
                            <span>Total Amount</span>
                            <span class="text-2xl text-indigo-600">₹{{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('checkoutForm', () => ({
                method: 'online',
                cardNumber: '',
                cardExpiry: '',
                cardCvv: ''
            }))
        })
    </script>
    @endpush
</x-app-layout>
