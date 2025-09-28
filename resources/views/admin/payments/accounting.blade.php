@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Ödemeler</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif


        {{-- Arama ve Filtreleme Formu --}}
        <form method="GET" class="row g-3 mb-4" id="filterForm">
            <div class="col-md-3">
                <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-control"
                       placeholder="Müşteri adına göre ara" onkeyup="applyFilters()">
            </div>
            <div class="col-md-2">
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control" onchange="applyFilters()">
            </div>
            <div class="col-md-2">
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control" onchange="applyFilters()">
            </div>

            <div class="col-md-3">
                <select name="status" id="status" class="form-control" onchange="applyFilters()">
                    <option value="">Durum Seçin</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Ödendi</option>
                    <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Ödenmedi</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Beklemede</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filtrele</button>
            </div>
        </form>


        {{-- Ödemeler Tablosu --}}
        <div id="payment_table">
            @include('admin.payments.payment_table', ['payments' => $payments])
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function applyFilters() {
            const search = document.getElementById('search').value;
            const startDate = document.querySelector('input[name="start_date"]').value;
            const endDate = document.querySelector('input[name="end_date"]').value;
            const status = document.getElementById('status')?.value;

            // AJAX ile verileri çek
            const url = new URL("{{ route('accounting.payments.index') }}", window.location.origin);
            const params = new URLSearchParams();
            if (search) params.append('search', search);
            if (startDate) params.append('start_date', startDate);
            if (endDate) params.append('end_date', endDate);
            if (status) params.append('status', status);
            params.append('_token', "{{ csrf_token() }}");
            url.search = params.toString();

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.text())
                .then(data => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(data, 'text/html');
                    const newTable = doc.querySelector('#payment_table').innerHTML;
                    document.getElementById('payment_table').innerHTML = newTable;
                });
        }

        // Otomatik filtreleme tetikleyicileri
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('search').addEventListener('keyup', applyFilters);
            document.querySelector('input[name="start_date"]').addEventListener('change', applyFilters);
            document.querySelector('input[name="end_date"]').addEventListener('change', applyFilters);
            document.getElementById('status').addEventListener('change', applyFilters);
        });
    </script>
@endsection


