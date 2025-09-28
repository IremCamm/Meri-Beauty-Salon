@if($staff->count() > 0)
    <table class="table">
        <thead>
        <tr>
            <th>Adı</th>
            <th>Email</th>
        </tr>
        </thead>
        <tbody>
        @foreach($staff as $person)
            <tr>
                <td>{{ $person->name }}</td>
                <td>{{ $person->email }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@else
    <p>Çalışan bulunamadı.</p>
@endif
