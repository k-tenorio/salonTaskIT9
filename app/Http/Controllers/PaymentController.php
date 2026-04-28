<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Appointment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index() {
        $payments = Payment::with('appointment.service')->get();
        $appointments = Appointment::all();

        return view('payment.index', [
            'payments' => $payments,
            'appointments' => $appointments
        ]);
    }

    public function store(Request $request) {
        Payment::create([
            'appointment_id' => $request->appointment_id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'status' => $request->status
        ]);

        return redirect('/payment');
    }

    public function edit($id) {
        $payment = Payment::findOrFail($id);
        $appointments = Appointment::all();

        return view('payment.edit', [
            'payment' => $payment,
            'appointments' => $appointments
        ]);
    }

    public function update(Request $request, $id) {
        $payment = Payment::findOrFail($id);

        $payment->update([
            'appointment_id' => $request->appointment_id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'status' => $request->status
        ]);

        return redirect('/payment');
    }

    public function destroy($id) {
        $payment = Payment::findOrFail($id);
        $payment->delete();

        return redirect('/payment');
    }
}