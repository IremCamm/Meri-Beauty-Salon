<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index(Request $request)
    {

        if (Auth::user()->role !== 'staff') {
            return redirect('/');
        }


        $staff = Auth::user()->staff;

        if (!$staff) {
            return redirect('/')->with('error', 'Personel kaydı bulunamadı.');
        }


        $query = Appointment::where(function($query) use ($staff) {

            $query->whereHas('service', function($q) use ($staff) {
                $q->where('staff_id', $staff->id);
            });

            $query->orWhereHas('package', function($q) use ($staff) {
                $q->whereHas('services', function($sq) use ($staff) {
                    $sq->where('staff_id', $staff->id);
                });
            });
        })
            ->with(['customer', 'service', 'package', 'appointmentServices.service']);


        if ($request->has('customer') && $request->customer != '') {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer . '%');
            });
        }


        if ($request->has('service_package') && $request->service_package != '') {
            $query->whereHas('service', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->service_package . '%');
            })
                ->orWhereHas('package', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->service_package . '%');
                });
        }


        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }


        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('appointment_date', [$request->start_date, $request->end_date]);
        }


        $appointments = $query->get();


        \Log::info('Bulunan randevular:', [
            'total_count' => $appointments->count(),
            'appointments' => $appointments->map(function($apt) {
                return [
                    'id' => $apt->id,
                    'service_id' => $apt->service_id,
                    'package_id' => $apt->package_id,
                    'customer' => $apt->customer->name ?? 'No customer'
                ];
            })
        ]);

        return view('staff.dashboard', compact('appointments'));
    }

    public function index2(Request $request)
    {
        $query = Staff::query();


        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $staff = $query->get();

        if ($request->ajax()) {

            return view('admin.staff.staff_list', compact('staff'))->render();
        }


        return view('admin.staff.index', compact('staff'));
    }



    public function create()
    {
        return view('admin.staff.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'role' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'email' => 'required|email|unique:staff,email|unique:users,email',
            ]);

            \Log::info('Validation passed', $validated);


            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make('password123'), // Varsayılan şifre
                'role' => 'staff',
            ]);

            \Log::info('User created', ['user_id' => $user->id]);


            $staffData = [
                'name' => $request->name,
                'email' => $request->email,
                'user_id' => $user->id,
                'role' => $request->role,
                'phone' => $request->phone
            ];

            \Log::info('Attempting to create staff', $staffData);

            $staff = Staff::create($staffData);

            \Log::info('Staff creation result', ['staff' => $staff]);

            if (!$staff) {
                throw new \Exception('Staff kaydı oluşturulamadı');
            }

            return redirect()->route('admin.staff')->with('success', 'Çalışan başarıyla eklendi!');
        } catch (\Exception $e) {
            \Log::error('Staff creation error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);


            if (isset($user)) {
                $user->delete();
            }
            return back()->with('error', 'Hata: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();
        return redirect()->route('admin.staff')->with('success', 'Çalışan başarıyla silindi!');
    }
    public function edit(Staff $staff)
    {
        return view('admin.staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:staff,email,' . $staff->id, // güncelleme sırasında mevcut email'i kontrol et
        ]);

        $staff->update($request->all());

        return redirect()->route('admin.staff')->with('success', 'Çalışan başarıyla güncellendi!');
    }

    public function appointments(Request $request)
    {
        return $this->index($request);
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled'
        ]);

        $staff = Auth::user()->staff;

        if (!$staff) {
            return back()->with('error', 'Personel kaydı bulunamadı.');
        }


        $isAuthorized = false;

        if ($appointment->service_id) {

            $isAuthorized = $appointment->service->staff_id === $staff->id;
        } elseif ($appointment->package_id) {

            $isAuthorized = $appointment->appointmentServices()
                ->whereHas('service', function($query) use ($staff) {
                    $query->where('staff_id', $staff->id);
                })->exists();
        }

        if (!$isAuthorized) {
            return back()->with('error', 'Bu randevuyu değiştirme yetkiniz yok.');
        }


        $appointment->update(['status' => $request->status]);

        return back()->with('success', 'Randevu durumu güncellendi.');
    }

    public function completeForm(Appointment $appointment)
    {

        $staff = Auth::user()->staff;
        $services = \App\Models\Service::all();


        if (!$staff) {
            return back()->with('error', 'Personel kaydı bulunamadı.');
        }


        $isAuthorized = false;

        if ($appointment->service_id) {

            $isAuthorized = $appointment->service->staff_id === $staff->id;
        } elseif ($appointment->package_id) {

            $isAuthorized = $appointment->appointmentServices()
                ->whereHas('service', function($query) use ($staff) {
                    $query->where('staff_id', $staff->id);
                })->exists();
        }

        if (!$isAuthorized) {
            return back()->with('error', 'Bu randevuyu tamamlama yetkiniz yok.');
        }

        return view('staff.complete', compact('appointment','services'));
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

        return redirect()->route('staff.appointments')
            ->with('success', 'Randevu başarıyla güncellendi.');

    }
}


/*dd($request->all());*/
