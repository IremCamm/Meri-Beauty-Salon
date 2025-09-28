@extends('admin.layout')

@section('content')
    <h2>Müşteriler</h2>
    <a href="{{ route('admin.customers.create') }}" class="btn btn-primary mb-3">Yeni Müşteri Ekle</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Arama Kutusu -->
    <input type="text" id="name_filter" class="form-control mb-3" placeholder="Müşteri adına göre ara" onkeyup="applyFilters()">

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Ad</th>
            <th>Email</th>
            <th>Telefon</th>
            <th>İşlemler</th>
        </tr>
        </thead>
        <tbody id="customers_table">
        @foreach($customers as $customer)
            <tr>
                <td>{{ $customer->id }}</td>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->phone }}</td>
                <td>
                    <form action="{{ route('admin.customers.delete', $customer->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Silmek istediğinizden emin misiniz?')">Sil</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <script>
        function applyFilters() {
            const name = document.getElementById('name_filter').value;

            // URL parametrelerini güncelle
            const url = new URL(window.location.href);
            url.searchParams.set('name', name);

            // AJAX ile sayfa yenilenmeden veri çekme
            fetch(url)
                .then(response => response.text())
                .then(data => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(data, 'text/html');
                    const newTable = doc.querySelector('#customers_table').innerHTML;
                    document.getElementById('customers_table').innerHTML = newTable;
                });
        }
    </script>
@endsection
