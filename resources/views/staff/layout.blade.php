<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personel Paneli</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon/Logo2.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .sidebar {
            min-height: 100vh;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .nav-link {
            color: #333;
            padding: 0.5rem 1rem;
            margin: 0.2rem 0;
            border-radius: 0.25rem;
        }
        .nav-link:hover {
            background-color: #f8f9fa;
        }
        .nav-link.active {
            background-color: #e9ecef;
        }
        .badge {
            font-size: 0.9em;
        }
        .table > :not(caption) > * > * {
            padding: 1rem 0.75rem;
        }
        .logo-container {
            padding: 1rem;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            margin-bottom: 1rem;
        }
        .logo-container img {
            max-width: 120px;
            height: auto;
        }
        .staff-info {
            text-align: center;
            padding: 1rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid #dee2e6;
        }
        .staff-name {
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }
        .staff-role {
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">

            <nav class="col-md-3 col-lg-2 bg-white sidebar py-3">
                <div class="logo-container">
                    <img src="{{ asset('images/Logo2.png') }}" alt="Meri Beauty Salon Logo" class="img-fluid">
                </div>

                <div class="staff-info">
                    <div class="staff-name">{{ Auth::user()->name }}</div>
                    <div class="staff-role">Personel</div>
                </div>

                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}"
                           href="{{ route('staff.dashboard') }}">
                            <i class="fas fa-calendar-alt me-2"></i>
                            Randevularım
                        </a>
                    </li>
                </ul>

                <div class="mt-auto p-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-sign-out-alt me-2"></i>
                            Çıkış Yap
                        </button>
                    </form>
                </div>
            </nav>


            <main class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
