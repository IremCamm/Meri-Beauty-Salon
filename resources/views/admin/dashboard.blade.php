@extends('admin.layout')

@section('content')
    <h2>Admin Paneli</h2>

    <div class="row">

        <div class="col-md-3"><div class="card text-white bg-primary mb-3"><div class="card-body">
                    <h5 class="card-title">Toplam Kullanıcı</h5>
                    <p class="card-text">{{ $totalUsers }}</p>
                </div></div></div>

        <div class="col-md-3"><div class="card text-white bg-success mb-3"><div class="card-body">
                    <h5 class="card-title">Toplam Müşteri</h5>
                    <p class="card-text">{{ $totalCustomers }}</p>
                </div></div></div>

        <div class="col-md-3"><div class="card text-white bg-warning mb-3"><div class="card-body">
                    <h5 class="card-title">Toplam Randevu</h5>
                    <p class="card-text">{{ $totalAppointments }}</p>
                </div></div></div>

        <div class="col-md-3"><div class="card text-white bg-danger mb-3"><div class="card-body">
                    <h5 class="card-title">Bekleyen Mesajlar</h5>
                    <p class="card-text">{{ $unansweredMessages }}</p>
                </div></div></div>
    </div>

    <hr>


    <h4>Aylık Paket Randevuları</h4>
    <form method="GET" action="{{ route('admin.stats.package') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <label>Paket:</label>
            <select name="package_id" class="form-control" required>
                @foreach($packages as $package)
                    <option value="{{ $package->id }}">{{ $package->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label>Ay:</label>
            <input type="month" name="month" class="form-control" required>
        </div>
        <div class="col-md-4 align-self-end">
            <button type="submit" class="btn btn-primary">Sorgula</button>
        </div>
    </form>
    @if ($monthlyPackageCount !== null)
        <div class="alert alert-info">
            Seçilen ay ve pakette toplam <strong>{{ $monthlyPackageCount }}</strong> randevu alınmıştır.
        </div>
    @endif


    <h4>Müşteri Bazlı Kazanç</h4>
    <form method="GET" action="{{ route('admin.stats.customer') }}" class="row g-3 mb-4">
        <div class="col-md-6">
            <label>Müşteri:</label>
            <select name="customer_id" class="form-control" required>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 align-self-end">
            <button type="submit" class="btn btn-success">Kazancı Görüntüle</button>
        </div>
    </form>
    @if ($customerEarnings !== null)
        <div class="alert alert-success">
            Seçilen müşteriden toplam <strong>{{ number_format($customerEarnings, 2) }} TL</strong> kazanç elde edilmiştir.
        </div>
    @endif

    <h4>Çalışan Bazlı Randevular</h4>
    <form method="GET" action="{{ route('admin.stats.staff') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <label>Çalışan:</label>
            <select name="staff_id" class="form-control" required>
                @foreach($staff as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label>Başlangıç Tarihi:</label>
            <input type="date" name="start_date" class="form-control" required>
        </div>

        <div class="col-md-4">
            <label>Bitiş Tarihi:</label>
            <input type="date" name="end_date" class="form-control" required>
        </div>

        <div class="col-12 text-end">
            <button type="submit" class="btn btn-info">Filtrele</button>
        </div>
    </form>

    @if (isset($staffAppointmentCount))
        <div class="alert alert-info mt-3">
            Seçilen filtreye göre <strong>{{ $staffAppointmentCount }}</strong> randevu bulundu.
        </div>
    @endif


    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dateTypeSelect = document.querySelector('select[name="date_type"]');
            const dateInput = document.querySelector('input[name="date"]');

            function updateDateInput() {
                if (dateTypeSelect.value === 'monthly') {
                    dateInput.type = 'month';
                } else {
                    dateInput.type = 'date';
                }
            }

            dateTypeSelect.addEventListener('change', updateDateInput);
            updateDateInput();
        });
    </script>

    @endpush
@endsection
