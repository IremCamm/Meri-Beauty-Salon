@extends('admin.layout')

@section('content')
    <h2>Paketler</h2>

    <input type="text" id="searchInput" class="form-control me-2" placeholder="Paket adına göre ara" autocomplete="off">

    <a href="{{ route('admin.packages.create') }}" class="btn btn-primary mb-3">Yeni Paket Ekle</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div id="package-table">
        @include('admin.packages.package_table')
    </div>

    <script>
        // keyup olayını kullanarak yazma anında filtreleme
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let query = this.value;

            // AJAX isteği gönderiliyor
            fetch("{{ route('admin.packages') }}?search=" + query, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.text())
                .then(data => {
                    // Paketler tablosunu günceller
                    document.getElementById('package-table').innerHTML = data;
                });
        });
    </script>

@endsection
