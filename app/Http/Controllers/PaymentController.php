<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return Payment::with('student')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,student_id',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'payment_method' => 'required',
            'reference_number' => 'nullable'
        ]);

        return Payment::create($validated);
    }

    public function show($id)
    {
        return Payment::with('student')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update($request->all());
        return $payment;
    }

    public function destroy($id)
    {
        Payment::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
    public function search($keyword)
{
    return Payment::where('reference_number', 'LIKE', "%$keyword%")
        ->orWhere('payment_method', 'LIKE', "%$keyword%")
        ->orWhere('amount', 'LIKE', "%$keyword%")
        ->with('student')
        ->get();
}

}
