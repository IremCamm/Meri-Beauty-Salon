<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\PackagePriceHistory;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PackageController extends Controller
{
    // Paketleri listeleme
    public function index()
    {
        $packages = Package::with('services')->get();
        return view('user.paketler', compact('packages'));
    }

    public function index2(Request $request)
    {
        $query = Package::with(['services', 'latestPriceHistory']);

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sayfalama işlemi
        $packages = $query->paginate(5);

        if ($request->ajax()) {
            // AJAX isteği olduğunda sadece tabloyu render et
            return view('admin.packages.package_table', compact('packages'))->render();
        }

        // Normalde sayfa render et
        return view('admin.packages.index', compact('packages'));
    }


    public function create()
    {
        $services = Service::with('latestPrice')->get();
        return view('admin.packages.create', compact('services'));
    }

    public function create2()
    {
        return view('packages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'original_price' => 'required|numeric|min:0',
            'discounted_price' => 'nullable|numeric|min:0',
            'services' => 'required|array',
            'services.*' => 'exists:services,id',
        ]);

        // Paket oluşturma
        $package = Package::create([
            'name' => $request->input('name'),
            'description' => $request->input('description') ?? 'Açıklama girilmedi',
            'original_price' => $request->input('original_price'),
            'discounted_price' => $request->input('discounted_price') ?? $request->input('original_price'),
        ]);

        // Hizmetleri ilişkilendir
        $package->services()->attach($request->services);
        $package->update(['duration' => $package->calculateDuration()]);

        // Fiyat geçmişi oluştur
        PackagePriceHistory::create([
            'package_id' => $package->id,
            'original_price' => $request->input('original_price'),
            'discounted_price' => $request->input('discounted_price') ?? $request->input('original_price'),
            'changed_at' => now(),
        ]);

        return redirect()->route('admin.packages')->with('success', 'Paket başarıyla eklendi!');
    }

    public function edit(Package $package)
    {
        $services = Service::all(); // tüm hizmetleri getiriyoruz
        $selectedServices = $package->services->pluck('id')->toArray();

        return view('admin.packages.edit', compact('package', 'services', 'selectedServices'));
    }


    public function update(Request $request, Package $package)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'original_price' => 'required|numeric|min:0',
            'discounted_price' => 'nullable|numeric|min:0',
            'services' => 'required|array',
            'services.*' => 'exists:services,id',
        ]);

        // Önceki fiyatları al
        $oldOriginal = $package->original_price;
        $oldDiscount = $package->discounted_price;

        $newOriginal = $request->input('original_price');
        $newDiscount = $request->input('discounted_price') ?? $newOriginal;

        // Paket bilgilerini güncelle
        $package->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'original_price' => $newOriginal,
            'discounted_price' => $newDiscount,
        ]);

        $package->services()->sync($request->services);
        $package->update(['duration' => $package->calculateDuration()]);

        // Fiyat değiştiyse, geçmişe kaydet
        if ($oldOriginal != $newOriginal || $oldDiscount != $newDiscount) {
            PackagePriceHistory::create([
                'package_id' => $package->id,
                'original_price' => $newOriginal,
                'discounted_price' => $newDiscount,
                'changed_at' => now(),
            ]);
        }

        return redirect()->route('admin.packages')->with('success', 'Paket başarıyla güncellendi!');
    }


    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('admin.packages')->with('success', 'Paket başarıyla silindi!');
    }
}
