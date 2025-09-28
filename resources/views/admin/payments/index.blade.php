@extends('admin.layout')

@section('content')
    <h1 class="mb-4">Ödemeler</h1>

    <table class="table">
        <thead>
        <tr>
            <th>Müşteri</th>
            <th>Randevu Tarihi</th>
            <th>Toplam Tutar</th>
            <th>Ödenen Tutar</th>
            <th>Kalan Tutar</th>
            <th>Durum</th>
        </tr>
        </thead>
        <tbody>
        @foreach($payments as $payment)
            <tr>
                <td>{{ $payment->customer->name }}</td>
                <td>{{ $payment->appointment->appointment_date }}</td>
                <td>{{ number_format($payment->amount, 2) }} ₺</td>
                <td>{{ number_format($payment->paid_amount, 2) }} ₺</td>
                <td>{{ number_format($payment->remaining_amount, 2) }} ₺</td>
                <td>
                    @if($payment->status == 'completed')
                        <span class="badge bg-success">Tamamlandı</span>
                    @else
                        <span class="badge bg-warning">Ödeme Bekleniyor</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
