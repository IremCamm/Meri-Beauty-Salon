<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\Customer;
use App\Models\Message;
use App\Models\Package;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class AdminController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        $totalUsers = User::count();
        $totalCustomers = Customer::count();
        $totalAppointments = Appointment::count();
        $unansweredMessages = Message::whereNull('reply')->count();
        $services = Service::all();

        return view('admin.dashboard', compact('totalUsers', 'totalCustomers', 'totalAppointments', 'unansweredMessages','services'));
    }

    public function appointmentServices(Request $request)
    {
        $query = \App\Models\AppointmentService::with(['appointment.customer', 'service', 'package']);


        if ($request->filled('customer')) {
            $query->whereHas('appointment.customer', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer . '%');
            });
        }


        if ($request->filled('min_price')) {
            $query->where(function ($q) use ($request) {
                $q->where('service_price', '>=', $request->min_price)
                    ->orWhere('package_price', '>=', $request->min_price);
            });
        }


        if ($request->filled('max_price')) {
            $query->where(function ($q) use ($request) {
                $q->where('service_price', '<=', $request->max_price)
                    ->orWhere('package_price', '<=', $request->max_price);
            });
        }


        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }


        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }


        $appointmentServices = $query->orderBy('appointment_id')->get();


        $total = $appointmentServices
            ->where('status', 'completed')
            ->reduce(function ($carry, $item) {
                return $carry + ($item->service_price ?? $item->package_price ?? 0);
            }, 0);

        return view('admin.appointment_services.index', compact('appointmentServices', 'total'));
    }

    public function showDashboard()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalCustomers' => Customer::count(),
            'totalAppointments' => Appointment::count(),
            'unansweredMessages' => Message::whereNull('reply')->count(),
            'packages' => Package::all(),
            'customers' => Customer::all(),
            'monthlyPackageCount' => session('monthlyPackageCount'),
            'customerEarnings' => session('customerEarnings'),
            'staff' => User::where('role', 'staff')->get(),
            'services' => Service::all(),
        ]);
    }

    public function monthlyPackageAppointments(Request $request)
    {
        $date = Carbon::parse($request->month);

        $count = AppointmentService::where('package_id', $request->package_id)
            ->whereMonth('created_at', $date->month)
            ->whereYear('created_at', $date->year)
            ->count();

        return redirect()->route('admin.dashboard')->with('monthlyPackageCount', $count);

    }

    public function customerEarnings(Request $request)
    {
        $total = Appointment::where('customer_id', $request->customer_id)->sum('final_price');

        return redirect()->route('admin.dashboard')->with('customerEarnings', $total);
    }

    public function staffAppointments(Request $request)
    {
        $staffId = $request->input('staff_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Appointment::where('staff_id', $staffId);

        if ($startDate && $endDate) {
            $query->whereBetween('appointment_date', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('appointment_date', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('appointment_date', '<=', $endDate);
        }

        $staffAppointmentCount = $query->count();

        // Diğer dashboard verileri aynı kalır
        $staff = User::where('role', 'staff')->get();
        $totalUsers = User::count();
        $totalCustomers = Customer::count();
        $totalAppointments = Appointment::count();
        $unansweredMessages = Message::whereNull('reply')->count();
        $packages = Package::all();
        $customers = Customer::all();
        $services = Service::all();

        return view('admin.dashboard', [
            'staffAppointmentCount' => $staffAppointmentCount,
            'staff' => $staff,
            'totalUsers' => $totalUsers,
            'totalCustomers' => $totalCustomers,
            'totalAppointments' => $totalAppointments,
            'unansweredMessages' => $unansweredMessages,
            'packages' => $packages,
            'customers' => $customers,
            'monthlyPackageCount' => session('monthlyPackageCount'),
            'customerEarnings' => session('customerEarnings'),
            'services' => $services
        ]);
    }

}
