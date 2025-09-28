@extends('staff.layout')

@section('content')
    <h2>Randevularım</h2>


    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-2">
            <input type="text" name="customer" class="form-control" value="{{ request('customer') }}" placeholder="Müşteri Adı">
        </div>
        <div class="col-md-2">
            <input type="text" name="service_package" class="form-control" value="{{ request('service_package') }}" placeholder="Hizmet/Paket">
        </div>
        <div class="col-md-2">
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" placeholder="Başlangıç Tarihi">
        </div>
        <div class="col-md-2">
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" placeholder="Bitiş Tarihi">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-control">
                <option value="">Durum Seçin</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Bekliyor</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Onaylandı</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>İptal Edildi</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Tamamlandı</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filtrele</button>
        </div>
    </form>

    <div class="card">
        <div class="card-body">
            @if($appointments->isEmpty())
                <div class="text-center p-4">
                    <h5 class="text-muted">Henüz randevunuz bulunmamaktadır.</h5>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                        <tr>
                            <th>Müşteri</th>
                            <th>Hizmet/Paket</th>
                            <th>Tarih</th>
                            <th>Durum</th>
                            <th>İşlemler</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($appointments as $appointment)
                            <tr>
                                <td>{{ $appointment->customer->name }}</td>
                                <td>
                                    @if($appointment->service)
                                        {{ $appointment->service->name }}
                                    @elseif($appointment->package)
                                        {{ $appointment->package->name }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d.m.Y H:i') }}</td>
                                <td>
                                        <span class="badge bg-{{ $appointment->status == 'pending' ? 'warning' :
                                            ($appointment->status == 'confirmed' ? 'info' :
                                            ($appointment->status == 'completed' ? 'success' : 'danger')) }}">
                                            {{ $appointment->status == 'pending' ? 'Bekliyor' :
                                               ($appointment->status == 'confirmed' ? 'Onaylandı' :
                                               ($appointment->status == 'completed' ? 'Tamamlandı' : 'İptal Edildi')) }}
                                        </span>
                                </td>
                                <td>
                                    <form action="{{ route('staff.appointments.updateStatus', $appointment->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                            <option value="pending" {{ $appointment->status == 'pending' ? 'selected' : '' }}>Bekliyor</option>
                                            <option value="confirmed" {{ $appointment->status == 'confirmed' ? 'selected' : '' }}>Onaylandı</option>
                                            <option value="cancelled" {{ $appointment->status == 'cancelled' ? 'selected' : '' }}>İptal Edildi</option>
                                        </select>
                                    </form>

                                    @if($appointment->status == 'confirmed')
                                        <a href="{{ route('staff.appointments.completeForm', $appointment->id) }}" class="btn btn-sm btn-success ms-2">
                                            <i class="fas fa-check"></i> Randevuyu Tamamla
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
