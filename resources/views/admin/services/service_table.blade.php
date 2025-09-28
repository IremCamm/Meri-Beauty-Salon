@forelse($services as $service)
    <tr>
        <td>{{ $service->id }}</td>
        <td>{{ $service->name }}</td>
        <td>{{ $service->description }}</td>
        <td>{{ $service->price }} TL</td>
        <td class="d-flex gap-2">
            <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-warning">Düzenle</a>

            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $service->id }}">
                Sil
            </button>

            {{-- Modal --}}
            <div class="modal fade" id="deleteModal{{ $service->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $service->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('admin.services.delete', $service->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="modal-header">
                                <h5 class="modal-title" id="deleteModalLabel{{ $service->id }}">Hizmeti Sil</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>{{ $service->name }}</strong> adlı hizmeti silmek istediğinize emin misiniz?</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                                <button type="submit" class="btn btn-danger">Sil</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="text-center">Hizmet bulunamadı.</td>
    </tr>
@endforelse
