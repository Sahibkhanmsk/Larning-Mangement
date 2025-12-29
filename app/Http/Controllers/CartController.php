<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\Course;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $modules = Module::whereIn('id', array_keys($cart))->with('course')->get();
        $total = $modules->sum('price');
        
        return view('student.cart.index', compact('modules', 'total'));
    }

    public function add(Request $request, Module $module)
    {
        $cart = session()->get('cart', []);
        
        // Add module to cart
        $cart[$module->id] = [
            'module_id' => $module->id,
            'course_id' => $module->course_id,
            'title' => $module->title,
            'price' => $module->price,
        ];
        
        session()->put('cart', $cart);
        
        return back()->with('success', 'Module added to cart!');
    }

    public function remove(Module $module)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$module->id])) {
            unset($cart[$module->id]);
            session()->put('cart', $cart);
        }
        
        return back()->with('success', 'Module removed from cart!');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared!');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('student.cart.index')->with('error', 'Your cart is empty!');
        }
        
        $modules = Module::whereIn('id', array_keys($cart))->with('course')->get();
        $total = $modules->sum('price');
        
        // Group modules by course
        $modulesByCourse = $modules->groupBy('course_id');
        
        return view('student.cart.checkout', compact('modules', 'total', 'modulesByCourse'));
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,online',
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('student.cart.index')->with('error', 'Your cart is empty!');
        }

        $modules = Module::whereIn('id', array_keys($cart))->get();
        $status = ($request->payment_method === 'online') ? 'approved' : 'pending';
        $baseTrxId = ($request->payment_method === 'online') ? 'SIM-' . strtoupper(\Illuminate\Support\Str::random(10)) : 'CASH-' . strtoupper(\Illuminate\Support\Str::random(10));

        \Illuminate\Support\Facades\DB::transaction(function () use ($modules, $request, $status, $baseTrxId) {
            foreach ($modules as $module) {
                auth()->user()->payments()->create([
                    'course_id' => $module->course_id,
                    'module_id' => $module->id,
                    'amount' => $module->price,
                    'payment_method' => $request->payment_method,
                    'payment_status' => $status,
                    'transaction_id' => $baseTrxId,
                ]);

                // If online payment (auto-approved), grant access immediately
                if ($status === 'approved') {
                    auth()->user()->enrolledModules()->syncWithoutDetaching([
                        $module->id => ['course_id' => $module->course_id]
                    ]);
                }
            }
        });

        // Clear cart after successful payment
        session()->forget('cart');

        if ($status === 'approved') {
            return redirect()->route('student.courses.my')->with('success', 'Payment successful! You now have access to the purchased modules.');
        }

        return redirect()->route('student.courses.my')->with('success', 'Payment request submitted. Please wait for admin approval.');
    }
}
