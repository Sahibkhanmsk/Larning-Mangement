<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // Student: Show checkout page
    public function checkout(Request $request, Course $course)
    {
        $purchaseType = $request->input('purchase_type', 'full_course');
        $moduleIds = $request->input('module_ids', []);
        
        $selectedModules = collect();
        $totalPrice = $course->price;

        if ($purchaseType === 'modules' && !empty($moduleIds)) {
            $selectedModules = \App\Models\Module::whereIn('id', $moduleIds)->get();
            $totalPrice = $selectedModules->sum('price');
        } elseif ($purchaseType === 'full_course') {
            // Ensure no modules are selected if full course
            $selectedModules = collect();
            $totalPrice = $course->price;
        }

        return view('student.payments.checkout', compact('course', 'selectedModules', 'totalPrice', 'purchaseType'));
    }

    public function moduleCheckout(Course $course, \App\Models\Module $module)
    {
        return view('student.payments.checkout', compact('course', 'module'));
    }

    // Student: Process payment request
    public function process(Request $request, Course $course)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,online',
            'purchase_type' => 'required|in:full_course,modules',
            'module_ids' => 'required_if:purchase_type,modules|array',
            'module_ids.*' => 'exists:modules,id',
        ]);

        $status = ($request->payment_method === 'online') ? 'approved' : 'pending';
        $baseTrxId = ($request->payment_method === 'online') ? 'SIM-' . strtoupper(\Illuminate\Support\Str::random(10)) : null;

        DB::transaction(function () use ($request, $course, $status, $baseTrxId) {
            
            if ($request->purchase_type === 'full_course') {
                // Full Course Purchase
                $payment = auth()->user()->payments()->create([
                    'course_id' => $course->id,
                    'module_id' => null, // Represents Full Course
                    'amount' => $course->price,
                    'payment_method' => $request->payment_method,
                    'payment_status' => $status,
                    'transaction_id' => $baseTrxId,
                ]);

                if ($status === 'approved') {
                    auth()->user()->enrolledCourses()->syncWithoutDetaching([$course->id]);
                }

            } elseif ($request->purchase_type === 'modules' && $request->has('module_ids')) {
                // Individual Modules Purchase
                foreach ($request->module_ids as $index => $moduleId) {
                    $module = \App\Models\Module::find($moduleId);
                    if (!$module) continue;

                    // Support multiple items by appending index to Trx ID if needed to avoid unique constraint, 
                    // generally same Trx ID is fine for reporting usually, but let's keep it safe or simple.
                    // Actually, let's keep exact Trx ID to group them.
                    
                    auth()->user()->payments()->create([
                        'course_id' => $course->id,
                        'module_id' => $module->id,
                        'amount' => $module->price,
                        'payment_method' => $request->payment_method,
                        'payment_status' => $status,
                        'transaction_id' => $baseTrxId, 
                    ]);

                    if ($status === 'approved') {
                        auth()->user()->enrolledModules()->syncWithoutDetaching([$module->id => ['course_id' => $course->id]]);
                    }
                }
            }
        });

        if ($status === 'approved') {
            return redirect()->route('student.courses.show', $course->slug)->with('success', 'Payment successful! Access granted.');
        }

        return redirect()->route('student.courses.show', $course->slug)->with('success', 'Payment request submitted. Please wait for admin approval.');
    }

    // Admin: List all payments
    public function index()
    {
        $payments = Payment::with(['user', 'course', 'module'])->latest()->get();
        return view('admin.payments.index', compact('payments'));
    }

    // Admin: Approve manual payment
    public function approve(Payment $payment)
    {
        if ($payment->payment_status !== 'pending') {
            return back()->with('error', 'Payment is not in pending status.');
        }

        DB::transaction(function () use ($payment) {
            $payment->update(['payment_status' => 'approved']);
            if ($payment->module_id) {
                $payment->user->enrolledModules()->syncWithoutDetaching([$payment->module_id => ['course_id' => $payment->course_id]]);
            } else {
                $payment->user->enrolledCourses()->syncWithoutDetaching([$payment->course_id]);
            }
        });

        return back()->with('success', 'Payment approved and user enrolled.');
    }

    // Admin: Reject manual payment
    public function reject(Payment $payment)
    {
        $payment->update(['payment_status' => 'rejected']);
        return back()->with('success', 'Payment rejected.');
    }
}
