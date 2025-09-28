<table class="table table-bordered table-hover">
    <thead class="table-light">
    <tr>
        <th>Müşteri</th>
        <th>Randevu Tarihi</th>
        <th>Toplam Tutar</th>
        <th>Ödenen Tutar</th>
        <th>Kalan Tutar</th>
        <th>Durum</th>
        <th>İşlem</th>
    </tr>
    </thead>
    <tbody>
    @forelse($payments as $payment)
        <tr>
            <td>{{ $payment->customer->name }}</td>
            <td>{{ $payment->appointment->appointment_date }}</td>
            <td>{{ number_format($payment->amount, 2) }} ₺</td>
            <td>{{ number_format($payment->paid_amount, 2) }} ₺</td>
            <td>{{ number_format($payment->remaining_amount, 2) }} ₺</td>
            <td>
                @if($payment->status === 'completed')
                    <span class="badge bg-success">Tamamlandı</span>
                @elseif($payment->status === 'failed')
                    <span class="badge bg-danger">Başarısız</span>
                @else
                    <span class="badge bg-warning">Ödeme Bekleniyor</span>
                @endif
            </td>
            <td> {{-- İşlem kolonuna buton koyduk --}}
                <a href="{{ route('accounting.payments.create', ['appointment_id' => $payment->appointment->id]) }}" class="btn btn-sm btn-success">Ödeme Ekle</a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center">Kayıt bulunamadı.</td>
        </tr>
    @endforelse
    </tbody>
</table>
