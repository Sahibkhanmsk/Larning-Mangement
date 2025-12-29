<x-app-layout>
    <div class="py-12 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Shopping Cart</h1>
                @if(!empty($modules) && $modules->count() > 0)
                    <form action="{{ route('student.cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-700 font-semibold text-sm">
                            Clear Cart
                        </button>
                    </form>
                @endif
            </div>

            @if(empty($modules) || $modules->count() == 0)
                <div class="bg-white shadow-sm sm:rounded-3xl p-12 text-center border border-slate-100">
                    <div class="w-20 h-20 bg-slate-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-700 mb-2">Your cart is empty</h3>
                    <p class="text-slate-500 mb-6">Add some modules to get started!</p>
                    <a href="{{ route('student.courses.index') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition">
                        Browse Courses
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    
                    <!-- Cart Items -->
                    <div class="lg:col-span-8 space-y-4">
                        @foreach($modules as $module)
                            <div class="bg-white shadow-sm sm:rounded-2xl p-6 border border-slate-100 hover:shadow-md transition">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2 mb-2">
                                            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-bold rounded-lg">
                                                {{ $module->course->title }}
                                            </span>
                                        </div>
                                        <h3 class="text-lg font-bold text-slate-800 mb-1">{{ $module->title }}</h3>
                                        <p class="text-slate-600 text-sm mb-3">{{ Str::limit($module->description, 120) }}</p>
                                        
                                        @if($module->study_hours)
                                            <div class="flex items-center text-slate-500 text-sm">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                {{ $module->study_hours }} hours
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="text-right ml-6">
                                        <p class="text-2xl font-black text-indigo-600 mb-3">₹{{ number_format($module->price, 2) }}</p>
                                        <form action="{{ route('student.cart.remove', $module) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-700 font-semibold text-sm flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-4">
                        <div class="bg-white shadow-lg sm:rounded-3xl p-8 border border-slate-100 sticky top-6">
                            <h2 class="text-xl font-bold text-slate-800 mb-6">Order Summary</h2>
                            
                            <div class="space-y-3 mb-6 pb-6 border-b border-slate-200">
                                <div class="flex justify-between text-slate-600">
                                    <span>Items ({{ $modules->count() }})</span>
                                    <span>₹{{ number_format($total, 2) }}</span>
                                </div>
                            </div>
                            
                            <div class="flex justify-between text-lg font-bold text-slate-800 mb-8">
                                <span>Total</span>
                                <span class="text-2xl text-indigo-600">₹{{ number_format($total, 2) }}</span>
                            </div>
                            
                            <a href="{{ route('student.cart.checkout') }}" class="block w-full text-center px-6 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition shadow-lg shadow-indigo-500/30">
                                Proceed to Checkout
                            </a>
                            
                            <a href="{{ route('student.courses.index') }}" class="block w-full text-center px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition mt-3">
                                Continue Shopping
                            </a>
                        </div>
                    </div>

                </div>
            @endif

        </div>
    </div>
</x-app-layout>
