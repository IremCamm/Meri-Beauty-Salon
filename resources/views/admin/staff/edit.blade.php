@extends('admin.layout')

@section('content')
    <h2>Çalışan Düzenle</h2>

    <form action="{{ route('admin.staff.update', $staff->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">İsim</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $staff->name }}" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ $staff->email }}" required>
        </div>

        <div class="form-group">
            <label for="phone">Telefon</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ $staff->phone }}" required>
        </div>

        <div class="form-group">
            <label for="role">Görev</label>
            <input type="text" name="role" id="role" class="form-control" value="{{ $staff->role }}" required>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Güncelle</button>
    </form>
@endsection
