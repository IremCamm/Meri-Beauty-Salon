@extends('admin.layout')

@section('content')
    <h2>Yeni Hizmet Ekle</h2>

    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Hizmet Adı</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Açıklama</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Hizmet Fotoğrafı</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <small class="text-muted">Önerilen boyut: 800x600 piksel</small>
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Süre (Dakika)</label>
            <input type="number" name="duration" class="form-control" required min="1">
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Fiyat (TL)</label>
            <input type="number" name="price" class="form-control" step="0.01" required>
        </div>

        <button type="submit" class="btn btn-success">Kaydet</button>
        <a href="{{ route('admin.services') }}" class="btn btn-secondary">Geri</a>
    </form>
@endsection
