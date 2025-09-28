@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Yeni Ödeme Ekle</h1>

        <form action="{{ route('accounting.payments.store') }}" method="POST">
            @csrf
                <div class="col-md-6">
                    <label for="appointment_id" class="form-label">Randevu Seçin</label>
                    <select name="appointment_id" id="appointment_id" class="form-select" required>
                        <option value="">Randevu Seçin</option>
                        @foreach($appointments as $appointment)
                            <option value="{{ $appointment->id }}"
                                    data-amount="{{ $appointment->final_price }}"
                                    data-remaining="{{ $appointment->final_price - ($appointment->payment_total_paid ?? 0) }}"
                                    data-customer-id="{{ $appointment->customer_id }}"
                                {{ (isset($selectedAppointmentId) && $selectedAppointmentId == $appointment->id) ? 'selected' : '' }}>
                                {{ $appointment->customer->name }} - {{ $appointment->appointment_date }}
                            </option>
                        @endforeach
                    </select>

                    <div id="remaining_info" style="margin-top: 10px; font-weight: bold;">
                        <!-- Kalan miktar burada gösterilecek -->
                    </div>

                    <input type="hidden" id="customer_id" name="customer_id">


                    <div class="mt-3">
                        <label for="amount" class="form-label">Toplam Tutar</label>
                        <input type="text" id="amount" name="amount" class="form-control" readonly>
                    </div>

                    <div class="mt-3">
                        <label for="paid_amount" class="form-label">Ödenen Tutar</label>
                        <input type="text" id="paid_amount" name="paid_amount" class="form-control" readonly>
                    </div>

                    <div class="mt-3">
                        <label for="remaining_amount" class="form-label">Kalan Tutar</label>
                        <input type="text" id="remaining_amount" name="remaining_amount" class="form-control" readonly>
                    </div>

                    <div class="mt-3">
                        <label for="paying_amount" class="form-label">Ödenecek Tutar</label>
                        <input type="number" id="paying_amount" name="paying_amount" class="form-control" step="0.01" min="0">
                    </div>



                    <div class="row mb-3">
                <div class="col-md-6">
                    <label for="payment_method" class="form-label">Ödeme Yöntemi</label>
                    <select name="payment_method" id="payment_method" class="form-control">
                        <option value="cash">Nakit</option>
                        <option value="credit_card">Kredi Kartı</option>
                        <option value="bank_transfer">Banka Havalesi</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label">Ödeme Durumu</label>
                    <select name="status" id="status" class="form-control">
                        <option value="pending">Bekliyor</option>
                        <option value="completed">Tamamlandı</option>
                        <option value="failed">Başarısız</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Ödemeyi Kaydet</button>
            </div>
        </form>
    </div>

    @section('scripts')
        <script>
            const appointmentSelect = document.getElementById('appointment_id');
            const amountInput = document.getElementById('amount');
            const paidAmountInput = document.getElementById('paid_amount');
            const remainingAmountInput = document.getElementById('remaining_amount');
            const payingAmountInput = document.getElementById('paying_amount');

            function updatePaymentInfo() {
                const selectedOption = appointmentSelect.options[appointmentSelect.selectedIndex];
                const total = parseFloat(selectedOption.getAttribute('data-amount')) || 0;
                const remaining = parseFloat(selectedOption.getAttribute('data-remaining')) || total;
                const paid = total - remaining;
                const customerId = selectedOption.getAttribute('data-customer-id') || '';

                amountInput.value = total.toFixed(2);
                paidAmountInput.value = paid.toFixed(2);
                remainingAmountInput.value = remaining.toFixed(2);
                customerIdInput.value = customerId;
                payingAmountInput.value = ''; // Ödeme kısmı boş gelsin

                const remainingInfoDiv = document.getElementById('remaining_info');
                if (remainingInfoDiv) {
                    remainingInfoDiv.innerHTML = "Kalan Tutar: " + remaining.toFixed(2) + " ₺";
                }
            }


            appointmentSelect.addEventListener('change', updatePaymentInfo);

            payingAmountInput.addEventListener('input', function () {
                const total = parseFloat(amountInput.value) || 0;
                const paid = parseFloat(paidAmountInput.value) || 0;
                const payingNow = parseFloat(payingAmountInput.value) || 0;

                const newRemaining = (total - (paid + payingNow));
                remainingAmountInput.value = newRemaining.toFixed(2);
            });

            // Sayfa yüklenince seçili randevu varsa bilgileri doldur
            if (appointmentSelect.value) {
                updatePaymentInfo();
            }
        </script>
    @endsection

@endsection
