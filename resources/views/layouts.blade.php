<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MERİ Güzellik Merkezi</title>
    <link href="{{ asset('css/design.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon/Logo2.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Tanıtım broşürü Modal -->
<div id="promoModal">
    <div class="modal-content bg-white p-4">
        <button id="closeModal" class="btn btn-danger float-end">Kapat</button>
        <img src="{{ asset('images/2.png') }}" alt="Tanıtım Broşürü" class="img-fluid">
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Modalı kapatma işlemi
    $("#closeModal").click(function() {
        $("#promoModal").hide();
        $("#siteContent").show();
    });
</script>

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
                    <a class="nav-link active mb-2" href="{{ route('anasayfa') }}">Ana Sayfa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active mb-2" href="{{ route('contact.store') }}">İletişim</a>
                </li>
                <li class="nav-item dropdown">
                    <button class="btn dropdown-toggle magaza mb-2" data-bs-toggle="dropdown" aria-expanded="false">
                        Mağaza
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li><a class="dropdown-item" href="{{ route('packages') }}">Paketler</a></li>
                        <li><a class="dropdown-item" href="{{ route('hizmetler') }}">Hizmetler</a></li>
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


<!-- Scripts to toggle the navbar -->
<script>
    // Hamburger menü butonunu bul
    var toggler = document.getElementById('navbarToggle');
    var navbarCollapse = document.getElementById('navbarNav');

    // Menü açma/kapanma işlevi
    toggler.addEventListener('click', function () {
        navbarCollapse.classList.toggle('show'); // Menü açma/kapama
    });

    // Sayfa dışına tıklanarak menü kapatılmasını sağlamak
    document.addEventListener('click', function (e) {
        // Eğer menü ya da hamburger butonuna tıklanmadıysa menüyü kapat
        if (!navbarCollapse.contains(e.target) && !toggler.contains(e.target)) {
            navbarCollapse.classList.remove('show'); // Menü kapanacak
        }
    });
</script>

<div class="hero-section">
    <div class="video-container">
        <video autoplay loop muted playsinline class="hero-video shadow">
            <source src="{{ asset('videos/meri.mp4') }}" type="video/mp4">
        </video>
    </div>
    <div class="text-container">
        <h2><strong><i>YENİ BİR SEN İÇİN</i></strong></h2>
        <h2><strong><i> HAZIRIZ!</i></strong></h2>
        <h2><i>SEN HAZIR MISIN?</i></h2>
        <a href="{{ route('services.packages') }}" class="appointment-link">Randevu Al →</a>
    </div>
</div>

<div class="container about-section">
    <div class="row d-flex align-items-center">
        <!-- Sol Taraf: Yazı İçeriği -->
        <div class="col-lg-6">
            <div class="about-content mx-auto">
                <h2 class="about-title">Hakkımızda</h2>
                <div class="divider"></div>
                <p class="about-text">
                    Meri Güzellik Merkezi olarak, güzellik ve bakım alanında en kaliteli hizmeti sunmak için buradayız.
                    Uzman ekibimiz ve son teknoloji ekipmanlarımızla, kendinizi özel ve güzel hissetmenizi sağlıyoruz.
                </p>
                <p class="about-text">
                    Cilt bakımı, lazer epilasyon, saç ve vücut bakımı gibi geniş bir hizmet yelpazesi sunarak,
                    her müşterimizin ihtiyacına uygun çözümler üretiyoruz.
                    Müşteri memnuniyetini ön planda tutarak, hijyen ve profesyonellikten ödün vermeden
                    en iyi deneyimi yaşamanızı amaçlıyoruz.
                </p>
                <p class="about-text">
                    Meri Güzellik Merkezi'nde, güzelliğinize değer katmak için buradayız.
                    Kendinizi şımartmak ve yenilenmek için sizleri merkezimize bekliyoruz!
                </p>
            </div>
        </div>

        <div class="col-lg-6 text-center">
            <div class="video-box">
                <video width="80%" autoplay muted loop>
                    <source src="{{ asset('videos/style2.mp4') }}" type="video/mp4">
                </video>
            </div>
        </div>
    </div>
</div>



<!-- Uzmanlar -->
<div class="experts-section">
    <div class="container text-center">
        <h2 class="mb-3 fw-bold" style="font-size:30px">Kadromuz</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="expert-box">
                    <img src="{{ asset('images/doğa.jpg') }}" alt="Uzman 1" class="expert-img">
                    <p class="expert-name">Dr. Doğa Arel</p>
                    <p class="expert-info">Dermatolog</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="expert-box">
                    <img src="{{ asset('images/sena.jpg') }}" alt="Uzman 2" class="expert-img">
                    <p class="expert-name">Sena Şener</p>
                    <p class="expert-info">Epilasyon Uzmanı</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="expert-box">
                    <img src="{{ asset('images/duru.jpg') }}" alt="Uzman 3" class="expert-img">
                    <p class="expert-name">Dr. Elif Kaya</p>
                    <p class="expert-info">Cilt Bakımı Uzmanı</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="expert-box">
                    <img src="{{ asset('images/mina.jpg') }}" alt="Uzman 4" class="expert-img">
                    <p class="expert-name">Uzm. Mina Çelik</p>
                    <p class="expert-info">Masaj Terapisti</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="expert-box">
                    <img src="{{ asset('images/zeynep.jpg') }}" alt="Uzman 5" class="expert-img">
                    <p class="expert-name">Zeynep Karaca</p>
                    <p class="expert-info"> Kalıcı Makyaj Uzmanı</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="expert-box">
                    <img src="{{ asset('images/uzman2.jpg') }}" alt="Uzman 6" class="expert-img">
                    <p class="expert-name">Bengisu Serin</p>
                    <p class="expert-info">Protez Tırnak Uzmanı</p>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Hizmetler -->
<div class="services-section">
    <div class="container text-center">
        <h2 class="mb-3 fw-bold" style="font-size:30px">Hizmetlerimiz</h2>
        <div class="row g-4">
            @foreach($services as $service)
                <div class="col-md-4">
                    <div class="service-box">
                        @if($service->image)
                            <img src="{{ asset($service->image) }}" class="service-img" alt="{{ $service->name }}">
                        @elseif($service->name == 'Protez Tırnak')
                            <img src="{{ asset('images/tirnak.jpg') }}" class="service-img" alt="{{ $service->name }}">
                        @elseif($service->name == 'Kalıcı Makyaj')
                            <img src="{{ asset('images/makyaj.jpg') }}" class="service-img" alt="{{ $service->name }}">
                        @elseif($service->name == 'Masaj')
                            <img src="{{ asset('images/masaj2.jpg') }}" class="service-img" alt="{{ $service->name }}">
                        @elseif($service->name == 'Lazer Epilasyon')
                            <img src="{{ asset('images/lazer.jpg') }}" class="service-img" alt="{{ $service->name }}">
                        @elseif($service->name == 'Cilt Bakımı')
                            <img src="{{ asset('images/cilt2.jpg') }}" class="service-img" alt="{{ $service->name }}">
                        @elseif($service->name == 'Saç Bakımı')
                            <img src="{{ asset('images/sac2.webp') }}" class="service-img" alt="{{ $service->name }}">
                        @else
                            <img src="{{ asset('images/default-service.jpg') }}" class="service-img" alt="{{ $service->name }}">
                        @endif
                        <p class="service-title">{{ $service->name }}</p>
                        <a href="{{ route('services.packages') }}" class="btn w-80 btn-success">Randevu Al</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Paketler -->
<div class="container mt-5 mb-5">
    <h2 class="text-center mb-3 fw-bold" style="font-size:30px">Paketlerimiz</h2>
    <div class="row">
        @foreach($packages as $package)
            <div class="col-md-4">
                <div class="card shadow mb-4">
                    <img src="{{ asset('images/default-package.png') }}" class="card-img-top" alt="{{ $package->name }}">
                    <div class="card-body">
                        <h5 class="card-title"><b>{{ $package->name }}</b></h5>
                        <p class="card-text">{{ $package->description }}</p>
                        <div class="services-list mb-3">
                            <h6>Paket İçeriği:</h6>
                            <ul class="list-unstyled">
                                @foreach($package->services as $service)
                                    <li>{{ $service->name }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @if($package->latestPriceHistory)
                            <p class="text-center">
                                <span style="text-decoration: line-through;">Orijinal Fiyat: {{ number_format($package->latestPriceHistory->original_price, 2) }} ₺</span><br>
                                <span style="color: #198754; font-weight: bold;">İndirimli Fiyat: {{ number_format($package->latestPriceHistory->discounted_price, 2) }} ₺</span>
                            </p>
                        @else
                            <p class="text-center">Fiyat Bilgisi Yok</p>
                        @endif
                        <a href="{{ route('services.packages') }}" class="btn w-80 btn-success">Randevu Al</a>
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
