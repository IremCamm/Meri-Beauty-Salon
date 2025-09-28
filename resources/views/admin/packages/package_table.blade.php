<table class="table table-bordered">
    <thead>
    <tr>
        <th>ID</th>
        <th>Paket Adı</th>
        <th>Açıklama</th>
        <th>Orijinal Fiyat</th>
        <th>İndirimli Fiyat</th>
        <th>İçerdiği Hizmetler</th>
        <th>İşlem</th>
    </tr>
    </thead>
    <tbody>
    @foreach($packages as $package)
        <tr>
            <td>{{ $package->id }}</td>
            <td>{{ $package->name }}</td>
            <td>{{ $package->description }}</td>
            <td>
                @if($package->latestPriceHistory)
                    {{ $package->latestPriceHistory->original_price }} TL
                @else
                    Fiyat bulunamadı
                @endif
            </td>
            <td>
                @if($package->latestPriceHistory)
                    {{ $package->latestPriceHistory->discounted_price }} TL
                @else
                    Fiyat bulunamadı
                @endif
            </td>
            <td>
                <ul>
                    @foreach($package->services as $service)
                        <li>{{ $service->name }}</li>
                    @endforeach
                </ul>
            </td>
            <td>
                <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-warning btn-sm mb-1">Düzenle</a>
                <form action="{{ route('admin.packages.delete', $package->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Silmek istediğinizden emin misiniz?')">Sil</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

{{ $packages->links() }}
