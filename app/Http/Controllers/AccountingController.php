<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class AccountingController extends Controller
{
    public function index()
    {
        $payments = Payment::all();
        return view('admin.payments.accounting', compact('payments'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'paid_amount' => 'required|numeric|min:0.01|max:' . $payment->remaining_amount,
        ]);

        $payment->updatePayment($request->paid_amount);

        return back()->with('success', 'Ödeme başarıyla eklendi.');
    }

}
