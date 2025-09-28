<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paneli</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon/Logo2.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
<nav class="navbar navbar-dark bg-dark p-3">
    <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Paneli</a>
    <a class="btn btn-danger" href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        Çıkış Yap
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</nav>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 bg-light sidebar p-3">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Genel Bakış</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.staff') }}">Çalışanlar</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.services') }}">Hizmetler</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.packages') }}">Paketler</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.appointments') }}">Randevular</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.messages') }}">İletişim Mesajları</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.customers') }}">Müşteriler</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.payments') }}">Ödemeler</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.appointment_services') }}">İşlem Geçmişi</a></li>

            </ul>
        </nav>

        <main class="col-md-10 p-4">
            @yield('content')
        </main>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
@yield('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>
