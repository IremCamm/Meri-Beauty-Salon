<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hizmetler</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon/Logo2.png') }}">
    <link rel="stylesheet" href="{{ asset('css/hizmetler.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js" crossorigin="anonymous"></script>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top shadow">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('anasayfa') }}">
            <img src="{{ asset('images/Logo2.png') }}" alt="Logo" width="50" height="50" class="d-inline-block align-text-center shadow">
            <i><b>MERİ</b> Güzellik Merkezi</i>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav ms-auto"> <!-- Menü öğelerini sağa yasla -->
                <li class="nav-item">
                    <a class="nav-link active mt-2" href="{{ route('anasayfa') }}">Ana Sayfa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active mt-2" href="{{ route('contact.store') }}">İletişim</a>
                </li>
                <li class="nav-item dropdown">
                    <button class="btn dropdown-toggle magaza mt-2" data-bs-toggle="dropdown" aria-expanded="false">
                        Mağaza
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li><a class="dropdown-item" href="{{ route('packages') }}">Paketler</a></li>
                        <li><a class="dropdown-item" href="{{ route('hizmetler') }}">Hizmetler</a></li>

                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link active mt-2" href="{{ route('services.packages') }}"><b>Randevu Al</b></a>
                </li>
                <!-- Kullanıcı Giriş/Kayıt ve Çıkış -->
                @guest
                    <li><a class="btn login-btn mt-2" href="{{ route('login') }}">Giriş Yap</a></li>
                    <li><a class="btn register-btn mt-2" href="{{ route('register') }}">Kayıt Ol</a></li>
                @else
                    @if(Auth::user()->role == 'admin')
                        <li><a class="btn admin-btn" href="{{ route('admin.dashboard') }}">Admin Paneli</a></li>
                    @elseif(Auth::user()->role == 'staff')
                        <li><a class="btn staff-btn" href="{{ route('staff.dashboard') }}">Staff Paneli</a></li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle mt-2" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Hesabım ({{ Auth::user()->name }})
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                                <li><a class="dropdown-item" href="{{ route('randevularim') }}">Randevularım</a></li>
                                <li><a class="dropdown-item" href="{{ route('hesap.bilgileri') }}">Hesap Bilgilerim</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Çıkış Yap</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endif
                @endguest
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
                        <h3>{{ $service->name }}</h3>
                        <p>{{ $service->description }}</p>
                        @if($service->latestPrice)
                            <p class="price">1 Seans <br> {{ number_format($service->latestPrice->price, 2) }} ₺</p>
                        @else
                            <p class="price">Fiyat Bilgisi Yok</p>
                        @endif
                        <a href="{{ route('appointment.store', ['service_id' => $service->id]) }}" class="btn">Randevu Alın</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>


<!--footer -->
<footer class="text-center text-lg-start text-muted shadow">
    <section class="footer">
        <div class="container text-center text-md-start pt-3">
            <div class="row mt-3">

                <div class="col-md-4 col-lg-4 col-xl-3 mx-auto mb-4">
                    <h6 class="text-uppercase fw-bold mb-4">
                        <b>MERİ Güzellik Merkezi</b>
                    </h6>
                    <p>
                        <i>Güzelliğiniz emin ellerde...</i>
                    </p>
                </div>

                <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
                    <h6 class="text-uppercase fw-bold mb-4"><b>Bize Ulaşın</b></h6>
                    <p><i class="fas fa-home me-2"></i> Zafer Mah, Madalyon Sok. No:4 Bahçelievler / İstanbul</p>
                    <p><i class="fas fa-envelope me-2"></i> bilgi@meriguzellik.com</p>
                    <p><i class="fas fa-phone me-2"></i> +90 212 503 64 59</p>
                </div>

                <div class="col-md-4 col-lg-2 col-xl-2 mx-auto text-center text-lg-start">
                    <h6 class="text-uppercase fw-bold mb-4"><b>Bizi Takip Edin</b></h6>
                    <div class="d-flex gap-2 justify-content-center justify-content-lg-start">
                        <a href="https://twitter.com" class="text-reset">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.instagram.com" class="text-reset">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.pinterest.com" class="text-reset">
                            <i class="fab fa-pinterest"></i>
                        </a>
                        <a href="https://www.youtube.com" class="text-reset">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="text-center p-3 bg-light text-black shadow">
        Copyright © 2025 MERİ Güzellik Merkezi Tüm Hakları Saklıdır.
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
