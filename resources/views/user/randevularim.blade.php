<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Randevularım</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon/Logo2.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/randevularim.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <style>
        .status-badge {
            margin-right: 50px;
        }
    </style>
</head>
<body>

<!-- Menü -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="{{ route('anasayfa') }}">
            <img src="{{ asset('images/Logo2.png') }}" alt="Logo" width="50" height="50" class="d-inline-block align-text-center shadow">
            <i><b>MERİ</b> Güzellik Merkezi</i>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Ana Sayfa</a>
                </li>
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger text-black px-3 mb-2">Çıkış Yap</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<form action="{{ route('appointments.filter') }}" method="GET"
      class="row g-3 mb-4 p-4 rounded "
      style="background-color: #e8f5e9; ">
    <div class="col-md-3">
        <label for="status" class="form-label" style="color: #2c6b3f;">Durum</label>
        <select name="status" id="status" class="form-select">
            <option value="">Hepsi</option>
            <option value="pending">Beklemede</option>
            <option value="confirmed">Onaylandı</option>
            <option value="cancelled">İptal Edildi</option>
            <option value="completed">Tamamlandı</option>
        </select>
    </div>
    <div class="col-md-3">
        <label for="date" class="form-label" style="color: #2c6b3f;">Tarih</label>
        <input type="date" name="date" id="date" class="form-control">
    </div>
    <div class="col-md-3">
        <label for="price" class="form-label" style="color: #2c6b3f;">Fiyat (₺)</label>
        <input type="number" name="price" id="price" class="form-control" placeholder="örn: 300">
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <button type="submit" class="btn btn-success w-100" style="background-color: #4caf50; border-color: #388e3c;">
            Filtrele
        </button>
    </div>
</form>


<!-- Sayfa İçeriği -->
<div class="container mt-4">
    <h2 class="text-center">Randevularım</h2>

    @if($appointments->isEmpty())
        <p class="text-center">Henüz bir randevunuz yok.</p>
    @else
        <table class="table table-bordered table-hover shadow">
            <thead class="table-dark">
            <tr>
                <th>Tarih</th>
                <th>Toplam Fiyat</th>
                <th>Ödenecek Tutar</th>
                <th>Durum</th>
            </tr>
            </thead>
            <tbody>
            @foreach($appointments as $appointment)
                <tr>
                    <td>{{ $appointment->appointment_date }}</td>
                    <td>₺{{ number_format($appointment->total_price, 2) }}</td>
                    <td>₺{{ number_format($appointment->final_price, 2) }}</td>

                    <td>
                        @switch($appointment->status)
                            @case('pending')
                                <span class="badge bg-warning status-badge">Beklemede</span>
                                @if($appointment->status == 'pending')
                                    <form action="{{ route('appointments.cancel', $appointment->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-danger btn-sm">İptal Et</button>
                                    </form>
                                @endif
                                @break
                            @case('confirmed')
                                <span class="badge bg-success status-badge">Onaylandı</span>
                                @if($appointment->status == 'confirmed')
                                    <form action="{{ route('appointments.cancel', $appointment->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-danger btn-sm">İptal Et</button>
                                    </form>
                                @endif
                                @break
                            @case('cancelled')
                                <span class="badge bg-danger status-badge">İptal Edildi</span>
                                @break
                            @case('completed')
                                <span class="badge bg-info status-badge">Tamamlandı</span>
                                @break
                            @default
                                <span class="badge bg-secondary status-badge">{{ $appointment->status }}</span>
                        @endswitch
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
