@extends('staff.layout')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Randevu Tamamlama</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('staff.appointments.complete', $appointment->id) }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label>Müşteri</label>
                                <input type="text" class="form-control" value="{{ $appointment->customer->name }}" readonly>
                            </div>

                            <div class="form-group mb-3">
                                <label>Randevu Tarihi</label>
                                <input type="text" class="form-control" value="{{ $appointment->appointment_date->format('d.m.Y H:i') }}" readonly>
                            </div>

                            @if($appointment->package)
                                <div class="form-group mb-3">
                                    <label>Paket</label>
                                    <input type="text" class="form-control" value="{{ $appointment->package->name }}" readonly>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Paket Hizmetleri</label>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                            <tr>
                                                <th>Hizmet</th>
                                                <th>Durum</th>
                                                <th>Fiyat</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($appointment->appointmentServices as $appointmentService)
                                                <tr>
                                                    <td>{{ $appointmentService->service->name }}</td>
                                                    <td>
                                                        <select name="service_status[{{ $appointmentService->id }}]" class="form-control service-status" data-price="{{ $appointmentService->package_price }}">
                                                            <option value="completed" {{ $appointmentService->status == 'completed' ? 'selected' : '' }}>Uygulandı</option>
                                                            <option value="skipped" {{ $appointmentService->status == 'skipped' ? 'selected' : '' }}>Uygulanmadı</option>
                                                        </select>
                                                    </td>
                                                    <td>{{ number_format($appointmentService->package_price, 2) }} TL</td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @else
                                <div class="form-group mb-3">
                                    <label>Hizmet</label>
                                    <input type="text" class="form-control" value="{{ $appointment->service->name }}" readonly>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Durum</label>
                                    <select name="service_status[{{ $appointment->appointmentServices->first()->id }}]" class="form-control service-status" data-price="{{ $appointment->appointmentServices->first()->service_price }}">
                                        <option value="completed" {{ $appointment->appointmentServices->first()->status == 'completed' ? 'selected' : '' }}>Uygulandı</option>
                                        <option value="skipped" {{ $appointment->appointmentServices->first()->status == 'skipped' ? 'selected' : '' }}>Uygulanmadı</option>
                                    </select>
                                </div>
                            @endif

                            <label>Ekstra Hizmet Ekle</label>
                            <div class="d-flex">
                                <select id="extra-service" class="form-control me-2">
                                    <option value="">-- Hizmet Seçin --</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" data-price="{{ $service->price }}">{{ $service->name }} - {{ number_format($service->price, 2) }} TL</option>
                                    @endforeach
                                </select>
                                <button type="button" id="add-extra-service" class="btn btn-success">Ekle</button>
                            </div>

                            <div class="form-group mt-3">
                                <label>Eklenen Ekstra Hizmetler</label>
                                <ul id="extra-services-list" class="list-group">
                                   
                                </ul>
                            </div>
                            <input type="hidden" name="extra_services" id="extra-services-input">

                            <div class="form-group mb-3">
                                <label>Toplam Fiyat</label>
                                <input type="text" id="total-price" class="form-control" value="{{ number_format($appointment->total_price, 2) }} TL" readonly>
                            </div>

                            <div class="form-group mb-3">
                                <label>Final Fiyat</label>
                                <input type="text" id="final-price" class="form-control" value="{{ number_format($appointment->final_price, 2) }} TL" readonly>
                            </div>

                            <div class="form-group mb-3">
                                <label>Notlar</label>
                                <textarea name="notes" class="form-control" rows="3">{{ $appointment->notes }}</textarea>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Randevuyu Tamamla</button>
                                <a href="{{ route('staff.appointments') }}" class="btn btn-secondary">Geri Dön</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                let extraServices = [];

                function updateFinalPrice() {
                    let finalPrice = 0;

                    $('.service-status').each(function () {
                        if ($(this).val() === 'completed') {
                            finalPrice += parseFloat($(this).data('price'));
                        }
                    });

                    extraServices.forEach(service => {
                        finalPrice += parseFloat(service.price);
                    });

                    $('#final-price').val(finalPrice.toFixed(2) + ' TL');
                    $('#extra-services-input').val(JSON.stringify(extraServices));
                }

                $('#add-extra-service').on('click', function () {
                    const selected = $('#extra-service option:selected');
                    const serviceId = selected.val();
                    const serviceName = selected.text();
                    const price = selected.data('price');

                    if (!serviceId || extraServices.find(s => s.id == serviceId)) return;

                    extraServices.push({ id: serviceId, name: serviceName, price: price });

                    $('#extra-services-list').append(`
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    ${serviceName}
                    <button type="button" class="btn btn-sm btn-danger remove-extra" data-id="${serviceId}">&times;</button>
                </li>
            `);

                    updateFinalPrice();
                });

                $('#extra-services-list').on('click', '.remove-extra', function () {
                    const id = $(this).data('id');
                    extraServices = extraServices.filter(s => s.id != id);
                    $(this).parent().remove();
                    updateFinalPrice();
                });

                $('.service-status').on('change', updateFinalPrice);
                updateFinalPrice();
            });
        </script>
    @endpush
@endsection
