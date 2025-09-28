@extends('admin.layout')

@section('content')
    <h2>Çalışanlar</h2>

    <!-- Arama ve Filtreleme Formu -->
    <form id="search-form" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <input type="text" id="search-input" name="search" class="form-control" placeholder="Çalışan Ara">
            </div>

            <div class="col-md-4">
                <button type="submit" class="btn btn-info">Ara</button>
            </div>
        </div>
    </form>

    <a href="{{ route('admin.staff.create') }}" class="btn btn-primary mb-3">Yeni Çalışan Ekle</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tablo -->
    <table id="staff-table" class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>İsim</th>
            <th>Email</th>
            <th>Telefon</th>
            <th>Görev</th>
            <th>İşlem</th>
        </tr>
        </thead>
        <tbody>
        @foreach($staff as $person)
            <tr>
                <td>{{ $person->id }}</td>
                <td>{{ $person->name }}</td>
                <td>{{ $person->email }}</td>
                <td>{{ $person->phone }}</td>
                <td>{{ $person->role }}</td>
                <td>
                    <a href="{{ route('admin.staff.edit', $person->id) }}" class="btn btn-warning">Düzenle</a>
                    <form action="{{ route('admin.staff.delete', $person->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Silmek istediğinizden emin misiniz?')">Sil</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Arama Filtresi -->
    <script>
        $(document).ready(function() {
            $("#search-input").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#staff-table tbody tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>

@endsection
