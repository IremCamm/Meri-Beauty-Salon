<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['customer', 'appointment']);

        // Müşteri adına göre filtreleme
        if ($request->filled('search')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Randevu tarihine göre filtreleme (iki tarih arası)
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereHas('appointment', function ($q) use ($request) {
                $q->whereBetween('appointment_date', [$request->start_date, $request->end_date]);
            });
        } elseif ($request->filled('start_date')) {
            $query->whereHas('appointment', function ($q) use ($request) {
                $q->whereDate('appointment_date', '>=', $request->start_date);
            });
        } elseif ($request->filled('end_date')) {
            $query->whereHas('appointment', function ($q) use ($request) {
                $q->whereDate('appointment_date', '<=', $request->end_date);
            });
        }

        // Duruma göre filtreleme
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'paid':
                    $query->where('status', 'completed');
                    break;
                case 'unpaid':
                    $query->where('status', 'failed'); // ya da sistemde kullanılan 'not_paid' olabilir
                    break;
                case 'pending':
                    $query->where('status', 'pending');
                    break;
            }
        }

        // Ödemeleri al
        $payments = $query->get();

        // AJAX isteği ise sadece tabloyu döndür
        if ($request->ajax()) {
            return view('admin.payments.payment_table', compact('payments'))->render();
        }

        return view('admin.payments.accounting', compact('payments'));
    }

    // Ödeme eklemek için formu görüntüle
    public function create(Request $request)
    {
        $customers = Customer::all(); // Müşteriler
        $appointments = Appointment::with('payments')->get();
        $selectedAppointmentId = $request->get('appointment_id');
        return view('admin.payments.create', compact('customers', 'appointments', 'selectedAppointmentId'));
    }


    // Yeni ödeme kaydetme
    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'payment_method' => 'required|in:cash,credit_card,bank_transfer',
            'status' => 'required|in:pending,completed,failed',
        ]);

        $appointment = Appointment::findOrFail($request->appointment_id);

        // Randevudan müşteri ID'si çek
        $customerId = $appointment->customer_id;

        // Randevudaki mevcut ödemeleri al
        $payment = Payment::where('appointment_id', $appointment->id)->first();

        if ($payment) {
            // Mevcut ödeme varsa, güncelle
            $totalPaidBefore = $payment->paid_amount;
        } else {
            $totalPaidBefore = 0;
        }

        // Yeni ödeme miktarı
        $payingNow = $request->paying_amount;

        // Toplam ödenen miktarı hesapla
        $totalPaidAfter = $totalPaidBefore + $payingNow;
        $remaining = max($appointment->final_price - $totalPaidAfter, 0); // Kalan miktar

        if ($payment) {
            // Var olan kaydı güncelle
            $payment->update([
                'paid_amount' => $totalPaidAfter,
                'remaining_amount' => $remaining,
                'payment_method' => $request->payment_method,
                'status' => $request->status,
            ]);
        } else {
            // Yeni ödeme oluştur
            Payment::create([
                'customer_id' => $customerId,
                'appointment_id' => $appointment->id,
                'amount' => $appointment->final_price,
                'paid_amount' => $totalPaidAfter,
                'remaining_amount' => $remaining,
                'payment_method' => $request->payment_method,
                'status' => $request->status,
            ]);
        }

        return redirect()->route('accounting.payments.index')
            ->with('success', 'Ödeme başarıyla kaydedildi.');
    }



    public function getAppointmentInfo(Appointment $appointment)
    {
        // O randevuya ait ödeme var mı?
        $payment = Payment::where('appointment_id', $appointment->id)->first();

        if ($payment) {
            return response()->json([
                'success' => true,
                'final_price' => $appointment->final_price,
                'paid_amount' => $payment->paid_amount,
                'remaining_amount' => $payment->remaining_amount,
            ]);
        } else {
            // Henüz ödeme yapılmadıysa
            return response()->json([
                'success' => true,
                'final_price' => $appointment->final_price,
                'paid_amount' => 0,
                'remaining_amount' => $appointment->final_price,
            ]);
        }
    }


}
