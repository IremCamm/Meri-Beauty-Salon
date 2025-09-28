<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hizmetler ve Paketler</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon/Logo2.png') }}">
    <link rel="stylesheet" href="{{ asset('css/randevu_hizmet_paket.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('anasayfa') }}">
            <img src="{{ asset('favicon/Logo2.png') }}" alt="Logo" width="50">
            Meri Güzellik Merkezi
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link mt-3" href="{{ route('anasayfa') }}">Anasayfa</a>
                </li>
                @auth
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger text-black px-3">Çıkış Yap</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-primary me-2" href="{{ route('login') }}">Giriş Yap</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-black" href="{{ route('register') }}">Kayıt Ol</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>


<div class="container py-5">
    <h1 class="text-center" style="font-size: 48px; font-family: cursive;">Hizmetlerimiz</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4 mt-4">
        @foreach($services as $service)
            <div class="col">
                <div class="card">
                    @if($service->image)
                        <img src="{{ asset($service->image) }}" class="card-img-top" alt="{{ $service->name }}">
                        <!-- Debug bilgisi -->
                        <div class="debug-info" style="display: none;">
                            Image Path: {{ $service->image }}<br>
                            Full URL: {{ asset($service->image) }}
                        </div>
                    @elseif($service->name == 'Protez Tırnak')
                        <img src="{{ asset('images/tirnak.jpg') }}" class="card-img-top" alt="{{ $service->name }}">
                    @elseif($service->name == 'Kalıcı Makyaj')
                        <img src="{{ asset('images/makyaj.jpg') }}" class="card-img-top" alt="{{ $service->name }}">
                    @elseif($service->name == 'Masaj')
                        <img src="{{ asset('images/masaj2.jpg') }}" class="card-img-top" alt="{{ $service->name }}">
                    @elseif($service->name == 'Lazer Epilasyon')
                        <img src="{{ asset('images/lazer.jpg') }}" class="card-img-top" alt="{{ $service->name }}">
                    @elseif($service->name == 'Cilt Bakımı')
                        <img src="{{ asset('images/cilt2.jpg') }}" class="card-img-top" alt="{{ $service->name }}">
                    @elseif($service->name == 'Saç Bakımı')
                        <img src="{{ asset('images/sac2.webp') }}" class="card-img-top" alt="{{ $service->name }}">
                    @else
                        <img src="{{ asset('images/default-service.jpg') }}" class="card-img-top" alt="{{ $service->name }}">
                    @endif
                    <div class="card-body">
                        <form action="{{ route('randevu.index') }}" method="GET">
                            @csrf
                            <h3>{{ $service->name }}</h3>
                            <p>{{ $service->description }}</p>
                            @if($service->latestPrice)
                                <p class="price">1 Seans <br> {{ number_format($service->latestPrice->price, 2) }} ₺</p>
                            @else
                                <p class="price">Fiyat Bilgisi Yok</p>
                            @endif
                            <input type="hidden" name="service_id" value="{{ $service->id }}">
                            <button type="submit" class="btn btn-success">Randevu Alın</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="container py-5">
    <h1 class="text-center" style="font-size: 48px; font-family: cursive;">Paketlerimiz</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4 mt-4">
        @foreach($packages as $package)
            <div class="col">
                <div class="card">
                    <img src="{{ asset('images/default-package.png') }}" class="card-img-top" alt="{{ $package->name }}">
                    <!-- Debug bilgisi -->
                    <div class="debug-info" style="display: none;">
                        Image Path: images/default-package.png<br>
                        Full URL: {{ asset('images/default-package.png') }}
                    </div>
                    <div class="card-body">
                        <form action="{{ route('randevu.index') }}" method="GET">
                            @csrf
                            <h3 class="text-center">{{ $package->name }}</h3>
                            <p class="text-center">{{ $package->description }}</p>
                            @if($package->latestPriceHistory)
                                <p class="price text-center">
                                    Orijinal Fiyat: {{ number_format($package->latestPriceHistory->original_price, 2) }} ₺<br>
                                    İndirimli Fiyat: {{ number_format($package->latestPriceHistory->discounted_price, 2) }} ₺
                                </p>
                            @else
                                <p class="price text-center">Fiyat Bilgisi Yok</p>
                            @endif
                            <input type="hidden" name="package_id" value="{{ $package->id }}">
                            <button type="submit" class="btn btn-success d-block mx-auto">Randevu Alın</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>
