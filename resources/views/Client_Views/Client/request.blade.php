@extends('Client_Views.layouts.main')

@section('Request', 'active')
@section('content')

<div class="container-dashboard mt-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0 text-dark">Daftar Request Anda</h4>zz
        </div>

         {{-- Session Alert --}}
            @foreach (['success', 'warning', 'error'] as $type)
                @if (session($type))
                    <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                        {{ session($type) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            @endforeach
            
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle custom-table" id="tabledata">
                    <thead>
                        <tr>
                            <th class="text-dark">No</th>
                            <th class="text-dark">Position</th>
                            <th class="text-dark">Waktu</th>
                            <th class="text-dark">Tanggal</th>
                            <th class="text-dark">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $request)
                        <tr>
                            <td class="text-dark">{{ $loop->iteration }}</td>
                            <td class="text-dark">
                                {{ implode(', ', $request->positions->pluck('position_name')->toArray()) }}
                            </td>
                            <td class="text-dark">{{ \Carbon\Carbon::parse($request->created_at)->format('H:i') }}</td> {{-- waktu --}}
                            <td class="text-dark">{{ \Carbon\Carbon::parse($request->created_at)->format('d-m-Y') }}</td> {{-- tanggal --}}
                            <td class="text-center">
                                <a href="{{ route('recomendation.show', $request->id) }}" class="btn btn-success btn-sm rounded-pill me-1" title="Lihat Detail">
                                    <i class="fa fa-eye"></i>
                                </a>

                                <a href="javascript:void(0)" class="btn btn-danger btn-sm rounded-pill" onclick="deleteRequest({{ $request->id }})" title="Hapus">
                                    <i class="align-middle" data-feather="trash-2" width="18" height="18"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada request yang dibuat.</td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

<script>
function deleteRequest(id) {
    if (confirm('Yakin ingin menghapus request ini?')) {
        fetch(`/customer-request/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Request berhasil dihapus.');
                location.reload();
            } else {
                alert('Gagal menghapus request.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal terhubung ke server.');
        });
    }
}
</script>
<script>
$(document).ready(function () {
    $('#tabledata').DataTable({
        "pageLength": 10,
        "lengthChange": false,
        "ordering": false,
        "language": {
            "search": "Cari:",
            "paginate": {
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            },
            "emptyTable": "Belum ada data",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "infoEmpty": "Tidak ada data tersedia"
        }
    });
});
</script>


@endsection
