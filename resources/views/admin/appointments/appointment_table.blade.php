<table class="table table-bordered">
    <thead>
    <tr>
        <th>ID</th>
        <th>Müşteri</th>
        <th>Hizmet / Paket</th>
        <th>Tarih</th>
        <th>Orijinal Fiyat</th>
        <th>İndirimli Fiyat</th>
        <th>Durum</th>
        <th>İşlem</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($appointments as $appointment)
        <tr>
            <td>{{ $appointment->id }}</td>
            <td>{{ $appointment->customer->name }}</td>
            <td>
                @if ($appointment->service)
                    {{ $appointment->service->name }}
                @elseif ($appointment->package)
                    {{ $appointment->package->name }}
                @else
                    -
                @endif
            </td>
            <td>{{ $appointment->appointment_date }}</td>
            <td>{{ $appointment->total_price }} TL</td>
            <td>{{ $appointment->final_price }} TL</td>
            <td>
                @php
                    $statusText = [
                        'pending' => 'Bekliyor',
                        'confirmed' => 'Onaylandı',
                        'cancelled' => 'İptal Edildi',
                        'completed' => 'Tamamlandı'
                    ];
                @endphp
                {{ $statusText[$appointment->status] ?? ucfirst($appointment->status) }}
            </td>
            <td>
                @if($appointment->status === 'pending')
                    <form action="{{ route('admin.appointments.updateStatus', $appointment->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="confirmed">
                        <button type="submit" class="btn btn-success btn-sm mb-1">Onayla</button>
                    </form>

                    <form action="{{ route('admin.appointments.updateStatus', $appointment->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="btn btn-danger btn-sm">İptal Et</button>
                    </form>
                @elseif($appointment->status === 'confirmed')
                    <a href="{{ route('admin.appointments.completeForm', $appointment->id) }}" class="btn btn-primary btn-sm">İşlemi Tamamla</a>
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
