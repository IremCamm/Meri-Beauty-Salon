@extends('admin.layout')

@section('content')
    <h2>Yeni Paket Ekle</h2>

    <form action="{{ route('admin.packages.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Paket Adı</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Açıklama</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Toplam Süre (Dakika)</label>
            <input type="number" name="duration" id="duration" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label for="original_price" class="form-label">Orijinal Fiyat</label>
            <input type="number" step="0.01" name="original_price" id="original_price" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label for="discounted_price" class="form-label">İndirimli Fiyat</label>
            <input type="number" step="0.01" name="discounted_price" id="discounted_price" class="form-control">
        </div>

        <div class="mb-3">
            <label for="services" class="form-label">Hizmetler</label>
            <select name="services[]" id="services" class="form-control" multiple required>
                @foreach($services as $service)
                    <option value="{{ $service->id }}"
                            data-duration="{{ $service->duration }}"
                            data-price="{{ $service->latestPrice ? $service->latestPrice->price : $service->price }}">
                        {{ $service->name }}
                        ({{ $service->duration }} dakika -
                        {{ $service->latestPrice ? $service->latestPrice->price : $service->price }} ₺)
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Kaydet</button>
        <a href="{{ route('admin.packages') }}" class="btn btn-secondary">Geri</a>
    </form>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const serviceSelect = document.getElementById('services');
            const durationInput = document.getElementById('duration');
            const originalPriceInput = document.getElementById('original_price');

            serviceSelect.addEventListener('change', function () {
                let totalDuration = 0;
                let totalPrice = 0;

                // Seçilen hizmetlerin sürelerini ve fiyatlarını topla
                Array.from(serviceSelect.selectedOptions).forEach(option => {
                    const duration = parseInt(option.dataset.duration) || 0;
                    const price = parseFloat(option.dataset.price) || 0;
                    totalDuration += duration;
                    totalPrice += price;
                });

                // Süre ve fiyat inputlarına yaz
                durationInput.value = totalDuration;
                originalPriceInput.value = totalPrice.toFixed(2);
            });
        });
    </script>
@endpush

