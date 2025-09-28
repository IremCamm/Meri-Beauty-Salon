@extends('admin.layout')

@section('content')
    <form method="GET" action="{{ route('admin.appointments') }}" class="row g-3 mb-4" id="filter-form">
        <div class="col-md-3">
            <input type="text" name="customer" class="form-control" placeholder="Müşteri adı" value="{{ request('customer') }}" id="searchCustomer">
        </div>
        <div class="col-md-2">
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
        </div>
        <div class="col-md-2">
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Tüm Durumlar</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Bekliyor</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Onaylandı</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>İptal Edildi</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Tamamlandı</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filtrele</button>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function () {
                $('#searchCustomer').on('keyup', function () {
                    let query = $(this).val();

                    if (query.length > 0) {
                        $.ajax({
                            url: "{{ route('admin.customers.search') }}",
                            type: "GET",
                            data: { query: query },
                            success: function (data) {
                                let results = '<ul class="list-group position-absolute w-100" style="z-index: 1000;">';
                                data.forEach(function (item) {
                                    results += '<li class="list-group-item list-group-item-action customer-suggestion" style="cursor:pointer;">' + item.name + '</li>';
                                });
                                results += '</ul>';
                                $('#customerSuggestions').html(results).show();
                            }
                        });
                    } else {
                        $('#customerSuggestions').empty().hide();
                    }
                });

                // Listeye tıklanınca inputa yaz
                $(document).on('click', '.customer-suggestion', function () {
                    $('#searchCustomer').val($(this).text());
                    $('#customerSuggestions').empty().hide();
                });
            });
        </script>
        <div id="customerSuggestions" class="position-relative"></div>

    </form>

    <h2>Randevular</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif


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


    <script>

        document.getElementById('searchCustomer').addEventListener('keyup', function() {
            let query = this.value;


            let form = document.getElementById('filter-form');
            let url = form.action + "?customer=" + query;


            let date = document.querySelector('[name="date"]').value;
            let status = document.querySelector('[name="status"]').value;
            if (date) url += '&date=' + date;
            if (status) url += '&status=' + status;


            fetch(url)
                .then(response => response.text())
                .then(data => {

                    const parser = new DOMParser();
                    const doc = parser.parseFromString(data, 'text/html');
                    const newTable = doc.querySelector('#appointments-table').innerHTML;
                    document.getElementById('appointments-table').innerHTML = newTable;
                });
        });
    </script>
@endsection
