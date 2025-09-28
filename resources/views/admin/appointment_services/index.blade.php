@extends('admin.layout')

@section('content')
    <h2>İşlem Geçmişi</h2>


    <form method="GET" class="row g-3 mb-4" id="filterForm">
        <div class="col-md-3">
            <input type="text" name="customer" class="form-control" value="{{ request('customer') }}" placeholder="Müşteri Adı" id="customerFilter" onkeyup="applyFilters()">
        </div>
        <div class="col-md-1">
            <input type="number" step="0.01" name="min_price" class="form-control" value="{{ request('min_price') }}" placeholder="Min. Fiyat">
        </div>
        <div class="col-md-1">
            <input type="number" step="0.01" name="max_price" class="form-control" value="{{ request('max_price') }}" placeholder="Maks. Fiyat">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-control">
                <option value="">Durum Seçin</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Uygulandı</option>
                <option value="skipped" {{ request('status') === 'skipped' ? 'selected' : '' }}>Atlandı</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" placeholder="Başlangıç Tarihi">
        </div>
        <div class="col-md-2">
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" placeholder="Bitiş Tarihi">
        </div>

        <div class="col-md-1">
            <button type="submit" class="btn btn-primary w-100">Filtrele</button>
        </div>
    </form>

    <div id="appointmentServicesTable">

        @php
            $grouped = $appointmentServices->groupBy('appointment_id');
            $total = 0;
        @endphp

        @forelse($grouped as $appointmentId => $services)
            <div class="mt-4">
                <h5>Randevu Tarihi: {{ $services->first()->appointment->appointment_date ?? 'Tarih Bilinmiyor' }}</h5>

                <table class="table table-striped table-bordered shadow-sm rounded-3 overflow-hidden mt-2">
                    <thead class="bg-light">
                    <tr class="text-dark fw-bold">
                        <th>ID</th>
                        <th>Müşteri Adı</th>
                        <th>Hizmet</th>
                        <th>Paket</th>
                        <th>Fiyat</th>
                        <th>Durum</th>
                        <th>Oluşturulma</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($services as $item)
                        @php
                            $price = $item->service_price ?? $item->package_price ?? 0;
                            if ($item->status === 'completed') {
                                $total += $price;
                            }
                        @endphp
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->appointment->customer->name ?? 'Bilinmiyor' }}</td>
                            <td>{{ $item->service->name ?? '-' }}</td>
                            <td>{{ $item->package->name ?? '-' }}</td>
                            <td>{{ number_format($price, 2) }} TL</td>
                            <td>
                                @if ($item->status === 'completed')
                                    <span class="badge bg-success">Uygulandı</span>
                                @elseif ($item->status === 'skipped')
                                    <span class="badge bg-danger">Atlandı</span>
                                @else
                                    <span class="badge bg-secondary">Belirsiz</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        @empty
            <p class="mt-4 text-muted">Hiç kayıt bulunamadı.</p>
        @endforelse


        <div class="mt-4">
            <h5>Toplam Gelir (Uygulananlar): <strong>{{ number_format($total, 2) }} TL</strong></h5>
        </div>
    </div>

    <script>
        function applyFilters() {
            const customer = document.getElementById('customerFilter').value;
            const url = new URL(window.location.href);
            const params = new URLSearchParams();
            if (customer) params.append('customer', customer);
            url.search = params.toString();

            fetch(url)
                .then(response => response.text())
                .then(data => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(data, 'text/html');
                    const newTable = doc.querySelector('#appointmentServicesTable').innerHTML;
                    document.getElementById('appointmentServicesTable').innerHTML = newTable;
                });
        }
    </script>

@endsection
