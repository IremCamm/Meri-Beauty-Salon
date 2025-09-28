<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServicePriceHistory;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('user.hizmetler', compact('services'));
    }

    public function index2(Request $request)
    {
        $query = Service::query();

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%')
                ->orWhere('description', 'like', '%' . $request->q . '%');
        }

        $services = $query->orderBy('id', 'desc')->paginate(10);

        if ($request->ajax()) {
            return view('admin.services.service_table', compact('services'))->render();
        }

        return view('admin.services.index', compact('services'));
    }


    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Fotoğraf yükleme işlemi
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();

            // Fotoğrafı public klasörüne kaydet
            $image->move(public_path('images/services'), $imageName);
            $imagePath = 'images/services/' . $imageName;

            // Debug log
            \Log::info('Fotoğraf yüklendi', [
                'imageName' => $imageName,
                'imagePath' => $imagePath,
                'full_path' => public_path('images/services/' . $imageName)
            ]);
        }

        // Yeni hizmeti oluştur
        $service = Service::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'duration' => $request->input('duration'),
            'price' => $request->input('price'),
            'image' => $imagePath,
        ]);

        // Fiyat geçmişine ilk fiyatı kaydet
        ServicePriceHistory::create([
            'service_id' => $service->id,
            'price' => $request->input('price'),
        ]);

        return redirect()->route('admin.services')->with('success', 'Hizmet başarıyla eklendi!');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        if ($request->input('price') != $service->price) {
            // Fiyat değiştiyse geçmişe kaydet
            ServicePriceHistory::create([
                'service_id' => $service->id,
                'price' => $request->input('price'),
            ]);

            // Güncel fiyatı services tablosuna yaz
            $service->price = $request->input('price');
        }

        // Diğer alanları da güncelle
        $service->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        return redirect()->route('admin.services')->with('success', 'Hizmet başarıyla güncellendi!');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services')->with('success', 'Hizmet başarıyla silindi!');
    }
}
