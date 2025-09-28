<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Package;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::with('latestPrice')->get();
        $packages = Package::with(['services', 'latestPriceHistory'])->get();
        
        return view('layouts', compact('services', 'packages'));
    }
} 