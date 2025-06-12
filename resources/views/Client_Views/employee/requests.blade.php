@extends('Client_Views.layouts.main')

@section('Request', 'active')
@section('content')

<div class="container-dashboard mt-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0 text-dark">Daftar Employee</h4>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#inputTalentModal"> Tambah Data Talent </button>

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
                            <th class="text-dark">Nama</th>
                            <th class="text-dark">Status</th>
                            <th class="text-dark">Start</th>
                            <th class="text-dark">End</th>
                            <th class="text-dark">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaves as $leave)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $customeremployee->employee->user->name ?? '-' }}</td>
                            <td>{{ $leave->status ?? '-' }}</td>
                            <td>
                                {{ $leave->start_date 
                                    ? \Carbon\Carbon::parse($leave->start_date)->format('d-m-Y') 
                                    : '-' }}
                            </td>
                            <td>
                                {{ $leave->end_date 
                                    ? \Carbon\Carbon::parse($leave->end_date)->format('d-m-Y') 
                                    : '-' }}
                            </td>

                            <td class="text-center">
                                <!-- Tombol Trigger Modal -->
                                <button class="btn btn-primary btn-sm rounded-pill me-1" title="Lihat Detail"
                                    onclick='showModalCutiDetail(@json($leave), @json($customeremployee->employee->user->name ?? "-"))'>
                                    <i class="fa fa-file"></i>
                                </button>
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

<div class="modal fade" id="modalCutiDetail" tabindex="-1" aria-labelledby="modalCutiDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header text-white" style="background: linear-gradient(45deg, #6f42c1, #0d6efd);">
                <h5 class="modal-title fw-bold" id="modalCutiDetailLabel">Detail Izin Cuti</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body px-5 pt-4 pb-2">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-semibold">Nama Karyawan</label>
                        <div id="cutiNama" class="text-dark">-</div>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-semibold">Tipe Cuti</label>
                        <div id="cutiType" class="text-dark">-</div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-semibold">Tanggal Mulai</label>
                        <div id="cutiStartDate" class="text-dark">-</div>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-semibold">Tanggal Selesai</label>
                        <div id="cutiEndDate" class="text-dark">-</div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="fw-semibold">Alasan</label>
                    <div id="cutiReason" class="text-dark">-</div>
                </div>
                <div class="mb-3">
                    <label class="fw-semibold">File Cuti</label>
                    <div id="cutiFile" class="text-dark">-</div>
                </div>
                <div class="mb-3">
                    <label class="fw-semibold">Status</label>
                    <div id="cutiStatus">-</div>
                </div>
                <div class="mb-3">
                    <label class="fw-semibold">Tanggal Disetujui</label>
                    <div id="cutiApprovedAt" class="text-dark">-</div>
                </div>
            </div>

            <div class="modal-footer px-5 pb-4" id="cutiButtons" style="background-color: #f9f9f9;">
                <button class="btn btn-success rounded-pill me-2" id="btnApprove">Setujui</button>
                <button class="btn btn-danger rounded-pill" id="btnReject">Tolak</button>
                <button type="button" class="btn btn-outline-secondary rounded-pill ms-auto" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>



<script>
    function showModalCutiDetail(data, nama) {
    $('#cutiNama').text(nama);
    $('#cutiType').text(data.leave_type ?? '-');
    $('#cutiStartDate').text(data.start_date ?? '-');
    $('#cutiEndDate').text(data.end_date ?? '-');
    $('#cutiReason').text(data.reason ?? '-');
    $('#cutiApprovedAt').text(data.approved_at ?? '-');
    $('#cutiStatus').html(`<span class="badge ${getStatusClass(data.status)}">${data.status}</span>`);

    if (data.file_cuti) {
        $('#cutiFile').html(`<a href="/storage/${data.file_cuti}" target="_blank" class="text-decoration-underline">Lihat File</a>`);
    } else {
        $('#cutiFile').text('-');
    }

    // Tampilkan atau sembunyikan tombol hanya jika status masih pending
    if (data.status === 'pending') {
        $('#btnApprove').show().off('click').on('click', function () {
            handleVerification(data.id, 'approved');
        });
        $('#btnReject').show().off('click').on('click', function () {
            handleVerification(data.id, 'rejected');
        });
    } else {
        $('#btnApprove, #btnReject').hide();
    }

    const modal = new bootstrap.Modal(document.getElementById('modalCutiDetail'));
    modal.show();
}


    function getStatusClass(status) {
        switch (status) {
            case 'approved': return 'bg-success';
            case 'rejected': return 'bg-danger';
            default: return 'bg-warning text-dark';
        }
    }

    function handleVerification(id, status) {
        fetch(`/leave-requests/${id}/verify`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ status: status })
        })
        .then(res => {
            if (!res.ok) throw new Error('Gagal memproses');
            return res.json();
        })
        .then(data => {
            location.reload(); // Reload halaman setelah berhasil
        })
        .catch(err => {
            alert('Terjadi kesalahan: ' + err.message);
        });
    }
</script>



@endsection
