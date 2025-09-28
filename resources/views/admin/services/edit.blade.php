@extends('admin.layout')

@section('content')
    <h2>Hizmeti Düzenle</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Hizmet Adı</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $service->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Açıklama</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Fiyat (TL)</label>
            <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $service->price) }}" required>
        </div>

        <button type="submit" class="btn btn-success">Kaydet</button>
        <a href="{{ route('admin.services') }}" class="btn btn-secondary">Geri</a>
    </form>
@endsection
