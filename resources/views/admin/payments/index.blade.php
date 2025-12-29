<x-app-layout>
    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Payment Management 💳</h1>
            <p class="text-slate-500 font-medium">Review and approve student payments.</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="px-4 py-2 bg-white border border-slate-100 rounded-xl text-xs font-bold text-slate-600 shadow-sm">
                Total: {{ $payments->count() }}
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-8">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                <th class="px-6 py-4">Transaction ID</th>
                                <th class="px-6 py-4">User</th>
                                <th class="px-6 py-4">Course</th>
                                <th class="px-6 py-4">Amount</th>
                                <th class="px-6 py-4">Method</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($payments as $payment)
                                <tr class="hover:bg-slate-50 transition duration-300 group">
                                    <td class="px-6 py-5 text-sm font-bold text-slate-600 font-mono">
                                        {{ $payment->transaction_id ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="font-bold text-slate-800 group-hover:text-indigo-600 transition">{{ $payment->user->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $payment->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-5 font-bold text-slate-700">
                                        {{ $payment->course->title }}
                                        @if($payment->module)
                                            <div class="text-[10px] text-indigo-500 uppercase font-black tracking-widest mt-1 italic flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                                Module: {{ $payment->module->title }}
                                            </div>
                                        @else
                                            <div class="text-[10px] text-emerald-500 font-black tracking-widest mt-1 uppercase">
                                                Full Course Bundle
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 font-black text-slate-800 text-lg">
                                        LKR {{ number_format($payment->amount, 2) }}
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="px-3 py-1 bg-slate-100 rounded-lg text-[10px] font-black uppercase tracking-tighter text-slate-600">
                                            {{ $payment->payment_method }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5">
                                        @if($payment->payment_status === 'approved')
                                            <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded text-[10px] font-black uppercase tracking-widest">Approved</span>
                                        @elseif($payment->payment_status === 'pending')
                                            <span class="px-2 py-1 bg-amber-50 text-amber-600 rounded text-[10px] font-black uppercase tracking-widest animate-pulse">Pending</span>
                                        @else
                                            <span class="px-2 py-1 bg-red-50 text-red-600 rounded text-[10px] font-black uppercase tracking-widest">Rejected</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        @if($payment->payment_status === 'pending')
                                            <div class="flex justify-end space-x-2">
                                                <form action="{{ route('admin.payments.approve', $payment) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="p-2 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-100 transition shadow-sm" title="Approve">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.payments.reject', $payment) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition shadow-sm" title="Reject">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-slate-300 font-bold text-[10px] uppercase">Completed</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-slate-400 italic font-bold">No payments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
