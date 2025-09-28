<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesajlarım</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon/Logo2.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/randevularim.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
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

<!-- Sayfa İçeriği -->
<div class="container">
    <h2>Mesajlarım</h2>

    @if($messages->isEmpty())
        <p>Henüz bir mesajınız yok.</p>
    @else
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Mesaj</th>
                <th>Cevap</th>
                <th>Tarih</th>
            </tr>
            </thead>
            <tbody>
            @foreach($messages as $message)
                <tr>
                    <td>{{ $message->content }}</td>
                    <td>
                        @if($message->reply)
                            {{ $message->reply }}
                        @else
                            Henüz cevaplanmadı
                        @endif
                    </td>
                    <td>{{ $message->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

