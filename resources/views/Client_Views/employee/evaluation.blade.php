@extends('Client_Views.layouts.main')

@section('Request', 'active')
@section('content')

<div class="container-dashboard mt-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0 text-dark">Daftar Employee</h4>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#inputTalentModal"> Tambah Data Talent </button>

        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle custom-table" id="tabledata">
                    <thead>
                        <tr>
                            <th class="text-dark">No</th>
                            <th class="text-dark">Nama</th>
                            <th class="text-dark">Poriode</th>
                            <th class="text-dark">Start</th>
                            <th class="text-dark">End</th>
                            <th class="text-dark">Status Evaluasi</th>
                            <th class="text-dark">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($evaluations as $evaluation)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $evaluation->customerEmployee->employee->user->name ?? '-' }}</td>
                            <td>{{ $evaluation->period ?? '-' }}</td>
                            <td>
                                {{ $evaluation->start_date 
                                    ? \Carbon\Carbon::parse($evaluation->start_date)->format('d-m-Y') 
                                    : '-' }}
                            </td>
                            <td>
                                {{ $evaluation->end_date 
                                    ? \Carbon\Carbon::parse($evaluation->end_date)->format('d-m-Y') 
                                    : '-' }}
                            </td>
                            <td>
                                @if ($evaluation->evaluation_date)
                                    {{ \Carbon\Carbon::parse($evaluation->evaluation_date)->format('d-m-Y') }}
                                @else
                                    <span class="text-danger fw-bold">Belum Dievaluasi</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="/evaluation-open/{{ $evaluation->id }}" class="btn btn-success btn-sm rounded-pill me-1" title="Lihat Detail">
                                    <i class="fa fa-eye"></i>
                                </a>   
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada kontrak talent yang terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

{{-- Script Hapus --}}
<script>
    function deleteEmployee(id) {
        if (confirm('Yakin ingin menghapus employee ini?')) {
            fetch(`/employee/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Employee berhasil dihapus.');
                    location.reload();
                } else {
                    alert('Gagal menghapus employee.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan pada server.');
            });
        }
    }
</script>

{{-- DataTables --}}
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
