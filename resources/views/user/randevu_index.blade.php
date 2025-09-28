<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Randevu Oluştur</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon/Logo2.png') }}">
    <link rel="stylesheet" href="{{ asset('css/randevu_index.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('anasayfa') }}">
            <img src="{{ asset('favicon/Logo2.png') }}" alt="Logo" width="40">
            <span class="ms-2">Meri Güzellik Merkezi</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('anasayfa') }}">Anasayfa</a>
                </li>
                @auth
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="logout-form m-0">
                            @csrf
                            <button type="submit" class="btn btn-danger">Çıkış Yap</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="btn btn-outline-primary" href="{{ route('login') }}">Giriş Yap</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary" href="{{ route('register') }}">Kayıt Ol</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>


<form action="{{ route('appointment.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="appointment_date" class="form-label">Randevu Tarihi:</label>
        <input type="date" id="appointment_date" name="appointment_date" class="form-control" required min="{{ date('Y-m-d') }}">
    </div>

    <div class="mb-3 ">
        <label for="appointment_time" class="form-label">Saat:</label>
        <select id="appointment_time" name="appointment_time" class="form-control" required>
            <option value="">Önce tarih seçin</option>
        </select>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        const dateInput = document.getElementById('appointment_date');
        const timeSelect = document.getElementById('appointment_time');

        // Bugünün tarihini al
        const today = new Date();
        const todayFormatted = today.toISOString().split('T')[0];

        // Bugünün saatini al
        const currentHour = today.getHours();
        const currentMinute = today.getMinutes();

        dateInput.addEventListener('change', function () {
            const selectedDate = this.value;
            const serviceId = "{{ $service?->id }}";
            const packageId = "{{ $package?->id }}";

            if (!selectedDate) return;

            timeSelect.innerHTML = '<option value="">Yükleniyor...</option>';

            axios.get("{{ route('appointment.availableTimes') }}", {
                params: {
                    date: selectedDate,
                    service_id: serviceId,
                    package_id: packageId
                }
            })
                .then(response => {
                    timeSelect.innerHTML = '';

                    const times = response.data;
                    if (times.length === 0) {
                        timeSelect.innerHTML = '<option value="">Uygun saat bulunamadı</option>';
                    } else {
                        times.forEach(time => {
                            // Eğer seçilen tarih bugünse ve saat geçmiş bir saatse, bu saati gösterme
                            if (selectedDate === todayFormatted) {
                                const [hours, minutes] = time.split(':').map(Number);
                                if (hours < currentHour || (hours === currentHour && minutes <= currentMinute)) {
                                    return; // Bu saati atla
                                }
                            }

                            const option = document.createElement('option');
                            option.value = time;
                            option.textContent = time;
                            timeSelect.appendChild(option);
                        });
                    }

                    // Eğer hiç uygun saat kalmadıysa
                    if (timeSelect.options.length === 0) {
                        timeSelect.innerHTML = '<option value="">Uygun saat bulunamadı</option>';
                    }
                })
                .catch(error => {
                    console.error(error);
                    timeSelect.innerHTML = '<option value="">Saatler yüklenemedi</option>';
                });
        });
    </script>




    <div class="mb-3">
        <label for="total_price" class="form-label">Fiyat:</label>
        <input type="text" name="total_price" value="{{
        isset($service)
        ? (optional($service->latestPrice)->price ?? $service->price)
        : (isset($package) ? (optional($package->latestPriceHistory)->discounted_price ?? $package->discounted_price) : '')
    }}" class="form-control" readonly>
    </div>

    <!-- Paket veya Hizmet Seçimi -->
    @if(isset($service))
        <input type="hidden" name="service_id" value="{{ $service->id }}">
        <p><strong>Hizmet:</strong> {{ $service->name }} - ₺{{ number_format(optional($service->latestPrice)->price ?? $service->price, 2) }}</p>
    @elseif(isset($package))
        <input type="hidden" name="package_id" value="{{ $package->id }}">
        <p><strong>Paket:</strong> {{ $package->name }} - ₺{{ number_format(optional($package->latestPriceHistory)->discounted_price ?? $package->discounted_price, 2) }}</p>
    @endif

    <button type="submit" class="btn btn-primary">Randevu Al</button>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

</form>

</body>
</html>
