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
                            <th class="text-dark">Dari</th>
                            <th class="text-dark">Sampai</th>
                            <th class="text-dark">File</th>
                            <th class="text-dark">Status</th>
                            <th class="text-dark">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($weeklies as $weekly)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $customeremployee->employee->user->name ?? '-' }}</td>
                            <td>{{ $weekly->start_of_week ?? '-' }}</td>
                            <td>{{ $weekly->end_of_week ?? '-' }}</td>
                            <td>
                                {{-- Cek apakah ada file bukti kerja --}}
                                @if($weekly->bukti_file)
                                    <a href="{{ asset('storage/' . $weekly->bukti_file) }}" target="_blank" class="btn btn-sm btn-outline-info">Lihat</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($weekly->is_verified === 1)
                                    Sudah diverifikasi
                                @elseif ($weekly->is_verified === 0)
                                    Belum diverifikasi
                                @else
                                    -
                                @endif
                            </td>

                            <td class="text-center">
                                <!-- Tombol Trigger Modal -->
                                <<button class="btn btn-primary btn-sm rounded-pill me-1" title="Lihat Detail"
                                    onclick='showModalDetail(@json($weekly), @json($customeremployee->employee->user->name ?? "-"))'>
                                    <i class="fa fa-file"></i>
                                </button>
                                <!-- Tombol Trigger Modal -->



                                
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

<div class="modal fade" id="modalDetailAbsensi" tabindex="-1" aria-labelledby="modalDetailAbsensiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                <h5 class="modal-title fw-bold" id="modalDetailAbsensiLabel">
                    <i class="bi bi-person-lines-fill me-2"></i>Detail Laporan Mingguan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 bg-light">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <label class="text-muted fw-semibold"><i class="bi bi-person-fill me-1"></i>Nama Talent</label>
                            <div class="fs-6 fw-medium text-dark" id="modalNama">-</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <label class="text-muted fw-semibold"><i class="bi bi-calendar-week me-1"></i>Periode</label>
                            <div class="fs-6 fw-medium text-dark">
                                <span id="modalStartOfWeek">-</span> s.d. <span id="modalEndOfWeek">-</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <label class="text-muted fw-semibold"><i class="bi bi-journal-text me-1"></i>Ringkasan Aktivitas</label>
                            <div id="modalRingkasan">-</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <label class="text-muted fw-semibold"><i class="bi bi-star-fill me-1"></i>Pencapaian</label>
                            <div id="modalPencapaian">-</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <label class="text-muted fw-semibold"><i class="bi bi-exclamation-circle me-1"></i>Kendala</label>
                            <div id="modalKendala">-</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <label class="text-muted fw-semibold"><i class="bi bi-arrow-right-circle me-1"></i>Rencana Minggu Depan</label>
                            <div id="modalRencana">-</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <label class="text-muted fw-semibold"><i class="bi bi-paperclip me-1"></i>Bukti Kerja</label>
                            <div id="modalBuktiKerja">-</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <label class="text-muted fw-semibold"><i class="bi bi-patch-check me-1"></i>Status Verifikasi</label>
                            <div id="modalStatus" class="d-flex align-items-center justify-content-between">
                                <span id="statusBadge">-</span>
                                <button id="btnVerifikasi" class="btn btn-sm btn-success ms-2">
                                    <i class="bi bi-check-circle me-1"></i>Verifikasi
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>


<script>
    function formatTanggal(dateString) {
    const options = { day: '2-digit', month: 'short', year: 'numeric' };
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', options); // hasil: 08 Jun 2025
}

function showModalDetail(data, nama) {
    $('#modalNama').text(nama);

    $('#modalStartOfWeek').text(data.start_of_week ? formatTanggal(data.start_of_week) : '-');
    $('#modalEndOfWeek').text(data.end_of_week ? formatTanggal(data.end_of_week) : '-');
    $('#modalRingkasan').text(data.ringkasan_aktivitas || '-');
    $('#modalPencapaian').text(data.pencapaian || '-');
    $('#modalKendala').text(data.kendala || '-');
    $('#modalRencana').text(data.rencana_minggu_depan || '-');

    // STATUS + TOMBOL VERIFIKASI
    if (data.is_verified === 1) {
        $('#statusBadge').html(`<span class="badge bg-success">Sudah diverifikasi</span>`);
        $('#btnVerifikasi').hide();
    } else {
        $('#statusBadge').html(`<span class="badge bg-warning text-dark">Belum diverifikasi</span>`);
        $('#btnVerifikasi').show().off('click').on('click', function () {
            verifikasiLaporan(data.id);
        });
    }

    // BUKTI KERJA
    $('#modalBuktiKerja').html(
        data.bukti_file
            ? `<a href="/storage/${data.bukti_file}" target="_blank" class="text-decoration-underline text-primary">Lihat Bukti</a>`
            : '-'
    );

    const modal = new bootstrap.Modal(document.getElementById('modalDetailAbsensi'));
    modal.show();
}

function verifikasiLaporan(id) {
    console.log("ID yang dikirim:", id);
    if (!confirm('Yakin ingin memverifikasi laporan ini?')) return;

    fetch(`/weekly/${id}/verifikasi`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({})
    })
    .then(response => {
        if (!response.ok) throw new Error('Gagal memverifikasi');
        return response.json();
    })
    .then(data => {
        alert('Laporan berhasil diverifikasi.');
        $('#btnVerifikasi').hide();
        $('#statusBadge').html(`<span class="badge bg-success">Sudah diverifikasi</span>`);
        location.reload();

    })
    .catch(error => {
        console.error(error);
        alert('Terjadi kesalahan saat memverifikasi.');
    });
}


</script>


@endsection
