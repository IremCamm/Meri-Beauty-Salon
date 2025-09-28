@extends('admin.layout')

@section('content')
    <h2>İletişim Mesajları</h2>

    <!-- Filtreleme Formu -->
    <div class="mb-3">
        <input type="text" id="name_filter" class="form-control mb-2" placeholder="Ad'a göre ara" onkeyup="applyFilters()" style="border-radius: 5px;">
        <input type="text" id="message_filter" class="form-control mb-2" placeholder="Mesaja göre ara" onkeyup="applyFilters()" style="border-radius: 5px;">
        <input type="text" id="reply_filter" class="form-control mb-2" placeholder="Cevaba göre ara" onkeyup="applyFilters()" style="border-radius: 5px;">
        <input type="text" id="status_filter" class="form-control mb-2" placeholder="İşleme göre ara" onkeyup="applyFilters()" style="border-radius: 5px;">
    </div>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Ad</th>
            <th>Email</th>
            <th>Telefon</th>
            <th>Mesaj</th>
            <th>Cevap</th>
            <th>İşlem</th>
        </tr>
        </thead>
        <tbody id="messages_table">
        @foreach ($messages as $message)
            <tr>
                <td>{{ $message->id }}</td>
                <td>{{ $message->user->name }}</td>
                <td>{{ $message->user->email }}</td>
                <td>{{ $message->user->phone ?? 'Belirtilmemiş' }}</td>
                <td>{{ $message->content }}</td>
                <td>{{ $message->reply ?? 'Henüz yanıtlanmadı' }}</td>
                <td>
                    <form action="{{ route('admin.messages.reply', $message->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="text" name="reply" placeholder="Cevap yaz" required>
                        <button type="submit">Gönder</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <script>
        function applyFilters() {
            const name = document.getElementById('name_filter').value;
            const message = document.getElementById('message_filter').value;
            const reply = document.getElementById('reply_filter').value;
            const status = document.getElementById('status_filter').value;

            const url = new URL(window.location.href);
            url.searchParams.set('name', name);
            url.searchParams.set('message', message);
            url.searchParams.set('reply', reply);
            url.searchParams.set('status', status);

            // AJAX ile sayfa yenilenmeden veri çekme
            fetch(url)
                .then(response => response.text())
                .then(data => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(data, 'text/html');
                    const newTable = doc.querySelector('#messages_table').innerHTML;
                    document.getElementById('messages_table').innerHTML = newTable;
                });
        }
    </script>
@endsection
