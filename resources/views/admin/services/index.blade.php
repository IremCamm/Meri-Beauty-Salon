@extends('admin.layout')

@section('content')
    <h2>Hizmetler</h2>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary mb-3">Yeni Hizmet Ekle</a>

    {{-- Arama Kutusu --}}
    <form method="GET" action="{{ route('admin.services') }}" class="mb-3 d-flex" style="max-width: 400px;">
        <input type="text" name="q" class="form-control me-2" placeholder="Hizmet ara..." value="{{ request('q') }}">
        <button type="submit" class="btn btn-outline-primary">Ara</button>
    </form>

    {{-- Başarı Mesajı --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Hizmetler Tablosu --}}
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Hizmet Adı</th>
            <th>Açıklama</th>
            <th>Fiyat</th>
            <th>İşlem</th>
        </tr>
        </thead>
        <tbody id="service-table">
        @include('admin.services.service_table')
        </tbody>
    </table>

    @push('scripts')
        <script>
            document.querySelector('input[name="q"]').addEventListener('input', function() {
                let query = this.value;

                fetch(`{{ route('admin.services') }}?q=${query}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('service-table').innerHTML = html;
                    });
            });
        </script>
    @endpush


    {{-- Sayfalama --}}
    <div class="d-flex justify-content-center">
        {{ $services->links() }}
    </div>
@endsection
