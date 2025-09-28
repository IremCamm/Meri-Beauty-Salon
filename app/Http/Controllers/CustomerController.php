<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();


        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }


        $customers = $query->get();

        return view('admin.customers.index', compact('customers'));
    }


    public function create()
    {
        return view('admin.customers.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        Customer::create($request->all()); // Yeni müşteri kaydet
        return redirect()->route('admin.customers')->with('success', 'Müşteri başarıyla eklendi!');
    }


    public function destroy(Customer $customer)
    {
        $customer->delete(); // Müşteri sil
        return redirect()->route('admin.customers')->with('success', 'Müşteri başarıyla silindi!');
    }
}
