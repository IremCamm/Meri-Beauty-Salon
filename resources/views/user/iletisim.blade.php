<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bize Ulaşın</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon/Logo2.png') }}">
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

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
                    <a class="nav-link active" href="#">Ana Sayfa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('contact.store') }}">İletişim</a>
                </li>
                <li class="nav-item dropdown">
                    <button class="btn dropdown-toggle magaza" data-bs-toggle="dropdown" aria-expanded="false">
                        Mağaza
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li><a class="dropdown-item" href="{{ route('packages') }}">Paketler</a></li>
                        <li><a class="dropdown-item" href="{{ route('hizmetler') }}">Hizmetler</a></li>
                        <li><a class="dropdown-item" href="#">Kadromuz</a></li>
                        <li><a class="dropdown-item" href="#">Galeri</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('services.packages') }}"><b>Randevu Al</b></a>
                </li>
                <!-- Kullanıcı Giriş/Kayıt ve Çıkış -->
                @guest
                    <li><a class="btn login-btn" href="{{ route('login') }}">Giriş Yap</a></li>
                    <li><a class="btn register-btn" href="{{ route('register') }}">Kayıt Ol</a></li>
                @else
                    @if(Auth::user()->role == 'admin')
                        <li><a class="btn admin-btn" href="{{ route('admin.dashboard') }}">Admin Paneli</a></li>
                    @elseif(Auth::user()->role == 'staff')
                        <li><a class="btn staff-btn" href="{{ route('staff.dashboard') }}">Staff Paneli</a></li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Hesabım ({{ Auth::user()->name }})
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                                <li><a class="dropdown-item" href="{{ route('randevularim') }}">Randevularım</a></li>
                                <li><a class="dropdown-item" href="{{ route('hesap.bilgileri') }}">Hesap Bilgilerim</a></li>
                                <li><a class="dropdown-item" href="{{ route('messages.index') }}">Mesajlarım</a></li>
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
<div class="container my-5">
    <div class="row justify-content-center">
        <!-- İletişim Formu Kısmı -->
        <div class="col-lg-8 col-md-10 col-sm-12">
            <div class="contact-form-container">
                <h2 class="text-center mb-4">Bizimle İletişime Geçin</h2>
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if (Auth::check())
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="name" class="form-label">Adınız</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Adınızı girin" required>
                    </div>
                    <div class="mb-4">
                        <label for="email" class="form-label">E-posta</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="E-posta adresinizi girin" required>
                    </div>
                    <div class="mb-4">
                        <label for="message" class="form-label">Mesajınız</label>
                        <textarea class="form-control" id="message" name="content" rows="6" placeholder="Mesajınızı buraya yazın" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Gönder</button>
                    @else
                        <p>Lütfen mesaj gönderebilmek için giriş yapın.</p>
                        <a href="{{ route('login') }}">Giriş Yap</a>
                    @endif
                </form>
            </div>
        </div>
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
