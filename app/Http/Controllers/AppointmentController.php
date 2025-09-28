<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\Customer;
use App\Models\Package;
use App\Models\PackagePriceHistory;
use App\Models\Service;
use App\Models\ServicePriceHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors('Giriş yapmanız gerekiyor.');
        }

        $service_id = $request->input('service_id');
        $package_id = $request->input('package_id');
        $service = Service::find($service_id);
        $package = $package_id ? Package::find($package_id) : null;

        return view('user.randevu_index', compact('service', 'package'));
    }

    public function index2(Request $request)
    {
        $query = Appointment::query()->with(['customer', 'service', 'package']);


        if ($request->filled('customer')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer . '%');
            });
        }


        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('appointment_date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->whereDate('appointment_date', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->whereDate('appointment_date', '<=', $request->end_date);
        }


        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }


        $appointments = $query->orderBy('appointment_date', 'desc')->get();


        if ($request->ajax()) {
            return view('admin.appointments.appointment_table', compact('appointments'))->render();
        }


        return view('admin.appointments.index', compact('appointments'));
    }



    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors('Giriş yapmanız gerekiyor.');
        }

        $request->validate([
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'service_id' => 'nullable|exists:services,id',
            'package_id' => 'nullable|exists:packages,id',
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);


        $appointmentDateTime = Carbon::parse($request->appointment_date . ' ' . $request->appointment_time);
        if ($appointmentDateTime->isToday() && $appointmentDateTime->isPast()) {
            return redirect()->back()->withErrors('Geçmiş saatlere randevu alamazsınız.');
        }

        $totalPrice = 0;
        $finalPrice = 0;
        $staffId = null;
        $duration = 0;


        if ($request->service_id) {
            $service = Service::find($request->service_id);
            if (!$service) {
                return redirect()->back()->withErrors('Seçilen hizmet bulunamadı');
            }

            $priceHistory = $service->latestPrice;
            $totalPrice = $priceHistory ? $priceHistory->price : $service->price;
            $finalPrice = $totalPrice;
            $staffId = $service->staff_id;
            $duration = $service->duration;

        } elseif ($request->package_id) {
            $package = Package::find($request->package_id);
            if (!$package) {
                return redirect()->back()->withErrors('Seçilen paket bulunamadı');
            }

            $priceHistory = $package->latestPriceHistory;
            $totalPrice = $priceHistory ? $priceHistory->original_price : $package->original_price;
            $finalPrice = $priceHistory ? $priceHistory->discounted_price : $package->discounted_price;

            $staffId = optional($package->staff()->first())->id;
            $duration = $package->calculateDuration();
        }


        if (Auth::check()) {
            $customer = Customer::firstOrCreate([
                'email' => Auth::user()->email
            ], [
                'name' => Auth::user()->name,
                'phone' => Auth::user()->phone ?? ''
            ]);

            if (!$request->package_id) {
                $hasPrevious = Appointment::where('customer_id', $customer->id)->exists();
                $finalPrice = $hasPrevious ? $totalPrice : $totalPrice * 0.9;
            }

        } else {
            $customer = Customer::firstOrCreate([
                'email' => $request->email
            ], [
                'name' => $request->name,
                'phone' => $request->phone
            ]);

            $finalPrice = $totalPrice;
        }

        $appointmentDate = Carbon::parse($request->appointment_date . ' ' . $request->appointment_time);

        $appointment = Appointment::create([
            'appointment_date' => $appointmentDate,
            'total_price' => $totalPrice,
            'final_price' => $finalPrice,
            'service_id' => $request->service_id,
            'package_id' => $request->package_id,
            'customer_id' => $customer->id,
            'user_id' => Auth::id(),
            'staff_id' => $staffId,
            'duration' => $duration,
        ]);


        if ($request->package_id) {
            $package = Package::with(['services', 'latestPriceHistory'])->find($request->package_id);

            if ($package->services->isEmpty()) {
                return redirect()->back()->withErrors('Seçilen pakette hizmet bulunamadı.');
            }

            // Paket indirim oranını hesapla
            $packageOriginalPrice = $package->latestPriceHistory ? $package->latestPriceHistory->original_price : $package->original_price;
            $packageDiscountedPrice = $package->latestPriceHistory ? $package->latestPriceHistory->discounted_price : $package->discounted_price;
            $discountRatio = $packageDiscountedPrice > 0 ? ($packageDiscountedPrice / $packageOriginalPrice) : 1;

            foreach ($package->services as $service) {

                $servicePrice = $service->latestPrice ? $service->latestPrice->price : $service->price;


                $packagePrice = $servicePrice * $discountRatio;

                AppointmentService::create([
                    'appointment_id' => $appointment->id,
                    'service_id' => $service->id,
                    'package_id' => $package->id,
                    'service_price' => $servicePrice,
                    'package_price' => $packagePrice,
                    'status' => 'pending',
                    'final_price' => $packagePrice
                ]);
            }
        }
        elseif ($request->service_id) {

            AppointmentService::create([
                'appointment_id' => $appointment->id,
                'service_id' => $request->service_id,
                'service_price' => $totalPrice,
                'status' => 'pending',
                'final_price' => $finalPrice
            ]);
        }

        return redirect()->route('randevu.index')->with('success', 'Randevunuz başarıyla oluşturuldu!');
    }

    public function showServicesAndPackages()
    {
        $services = Service::with('latestPrice')->get();
        $packages = Package::with('latestPriceHistory')->get();

        return view('user.randevu_hizmet_paket', compact('services', 'packages'));
    }

    public function myAppointments()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $appointments = Appointment::where('user_id', Auth::id())
            ->orderBy('appointment_date', 'desc')
            ->get();

        return view('user.randevularim', compact('appointments'));
    }

    public function getAvailableTimes(Request $request)
    {
        $date = $request->query('date');
        $serviceId = $request->query('service_id');
        $packageId = $request->query('package_id');

        if (!$date || (!$serviceId && !$packageId)) {
            \Log::error('Eksik parametreler:', compact('date', 'serviceId', 'packageId'));
            return response()->json([]);
        }


        $selectedDate = Carbon::parse($date);
        if ($selectedDate->isPast() && !$selectedDate->isToday()) {
            return response()->json([]);
        }

        $startTime = Carbon::parse($date . ' 09:00');
        $endTime = Carbon::parse($date . ' 18:00');
        $duration = 0;

        if ($serviceId) {
            $service = Service::find($serviceId);
            if (!$service) {
                \Log::error('Hizmet bulunamadı:', compact('serviceId'));
                return response()->json([]);
            }
            $duration = (int) $service->duration;

        } elseif ($packageId) {
            $package = Package::with('services')->find($packageId);
            if (!$package) {
                \Log::error('Paket bulunamadı:', compact('packageId'));
                return response()->json([]);
            }
            $duration = (int) $package->calculateDuration();
        }

        if ($duration === 0) {
            \Log::error('Süre hesaplanamadı');
            return response()->json([]);
        }

        $takenAppointments = Appointment::whereDate('appointment_date', $date)
            ->with(['service', 'package.services'])
            ->get()
            ->map(function ($appt) {
                $duration = $appt->service_id ? $appt->service->duration : $appt->package->calculateDuration();
                $start = Carbon::parse($appt->appointment_date);
                return [
                    'start' => $start,
                    'end' => $start->copy()->addMinutes($duration)
                ];
            });

        $availableTimes = [];
        $currentTime = $startTime->copy();


        $now = Carbon::now();
        $isToday = $selectedDate->isToday();

        while ($currentTime->copy()->addMinutes($duration)->lte($endTime)) {

            if ($isToday && $currentTime->lt($now)) {
                $currentTime->addMinutes($duration);
                continue;
            }

            $slotEnd = $currentTime->copy()->addMinutes($duration);
            $isAvailable = true;

            foreach ($takenAppointments as $appointment) {

                if (
                    $currentTime->lt($appointment['end']) &&
                    $slotEnd->gt($appointment['start'])
                ) {
                    $isAvailable = false;
                    break;
                }
            }

            if ($isAvailable) {
                $availableTimes[] = $currentTime->format('H:i');
            }


            $currentTime->addMinutes($duration);
        }

        return response()->json($availableTimes);
    }

    public function updateStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $status = $request->input('status');
        if (in_array($status, ['confirmed', 'cancelled'])) {
            $appointment->status = $status;
            $appointment->save();
            return redirect()->back()->with('success', 'Randevu durumu güncellendi.');
        }

        return redirect()->back()->with('error', 'Geçersiz durum.');
    }

    public function completeForm(Appointment $appointment)
    {
        $appointment->load('appointmentServices.service', 'appointmentServices.package');
        $services = \App\Models\Service::all();
        return view('admin.appointments.complete', compact('appointment', 'services'));
    }

    public function complete(Request $request, Appointment $appointment)
    {
        $request->validate([
            'service_status' => 'required|array',
            'service_status.*' => 'required|in:completed,skipped',
            'notes' => 'nullable|string',
            'extra_services' => 'nullable|string',
        ]);

        $finalPrice = 0;


        foreach ($request->service_status as $appointmentServiceId => $status) {
            $appointmentService = $appointment->appointmentServices()->findOrFail($appointmentServiceId);
            $appointmentService->update(['status' => $status]);

            if ($status === 'completed') {
                $finalPrice += $appointmentService->package_price ?? $appointmentService->service_price;
            }
        }


        if ($request->filled('extra_services')) {
            $extraServices = json_decode($request->extra_services, true);
            foreach ($extraServices as $extra) {
                $service = \App\Models\Service::findOrFail($extra['id']);

                $appointment->appointmentServices()->create([
                    'service_id' => $service->id,
                    'service_price' => $service->price,
                    'status' => 'completed',
                ]);

                $finalPrice += $service->price;
            }
        }

        $appointment->update([
            'final_price' => $finalPrice,
            'notes' => $request->notes,
            'status' => 'completed',
        ]);

        return redirect()->route('admin.appointments')
            ->with('success', 'Randevu başarıyla tamamlandı.');
    }

    public function transactionHistory()
    {
        $status = request('status');

        $query = AppointmentService::with(['appointment.customer', 'service', 'package']);

        if ($status) {
            $query->where('status', $status);
        }

        $appointmentServices = $query->orderBy('created_at', 'desc')->get();

        return view('admin.transaction-history', compact('appointmentServices'));
    }


    public function showCompleteForm($id)
    {
        $appointment = Appointment::with(['customer', 'service', 'package'])->findOrFail($id);

        $appointmentServices = AppointmentService::where('appointment_id', $id)->get();

        if ($appointment->status !== 'confirmed') {
            return redirect()->back()->with('error', 'Sadece onaylı randevular tamamlanabilir.');
        }

        return view('staff.complete', compact('appointment', 'appointmentServices'));
    }

    public function cancel($id)
    {

        $appointment = Appointment::findOrFail($id);


        if ($appointment->status == 'pending' || $appointment->status == 'confirmed') {
            $appointment->status = 'cancelled';
            $appointment->save();
        }

        return redirect()->route('appointments.myAppointments')->with('status', 'Randevunuz iptal edildi');
    }

    public function filter(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors('Giriş yapmanız gerekiyor.');
        }

        $query = Appointment::where('user_id', auth()->id());


        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }


        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }


        if ($request->filled('price')) {
            $query->where('final_price', '<=', $request->price);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')->get();

        return view('user.randevularim', compact('appointments'));
    }


    public function searchCustomers(Request $request)
    {
        $search = $request->input('query');

        $customers = Customer::where('name', 'like', '%' . $search . '%')
            ->limit(10)
            ->get(['id', 'name']); // sadece gerekli kolonları al

        return response()->json($customers);
    }


}
