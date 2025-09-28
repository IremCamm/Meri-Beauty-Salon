@extends('admin.layout')
@section('content')
    <h2>Paket Düzenle</h2>

    <form action="{{ route('admin.packages.update', $package->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Paket Adı</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $package->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Açıklama</label>
            <textarea name="description" class="form-control" required>{{ old('description', $package->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Orijinal Fiyat</label>
            <input type="number" name="original_price" id="original_price" class="form-control"
                   value="{{ old('original_price', $package->latestPriceHistory->original_price ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label>İndirimli Fiyat</label>
            <input type="number" name="discounted_price" class="form-control"
                   value="{{ old('discounted_price', $package->latestPriceHistory->discounted_price ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label>İçerdiği Hizmetler</label>
            @foreach($services as $service)
                <div class="form-check">
                    <input class="form-check-input service-checkbox" type="checkbox" name="services[]" value="{{ $service->id }}"
                           data-price="{{ $service->price }}"
                        {{ in_array($service->id, $selectedServices) ? 'checked' : '' }}>
                    <label class="form-check-label">{{ $service->name }} ({{ $service->price }} TL)</label>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-success">Güncelle</button>
        <a href="{{ route('admin.packages') }}" class="btn btn-secondary">İptal</a>
    </form>

    <script>
        function updateOriginalPrice() {
            let total = 0;
            document.querySelectorAll('.service-checkbox:checked').forEach(cb => {
                total += parseFloat(cb.dataset.price);
            });
            document.getElementById('original_price').value = total.toFixed(2);
        }

        document.querySelectorAll('.service-checkbox').forEach(cb => {
            cb.addEventListener('change', updateOriginalPrice);
        });

        // Sayfa yüklendiğinde bir kere çalıştır
        window.addEventListener('DOMContentLoaded', updateOriginalPrice);
    </script>
@endsection
