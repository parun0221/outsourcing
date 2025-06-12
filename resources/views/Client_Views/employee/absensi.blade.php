@extends('Client_Views.layouts.main')

@section('Request', 'active')
@section('content')

<div class="container-dashboard mt-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0 text-dark">Daftar Employee</h4>z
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
                            <th class="text-dark">Tanggal</th>
                            <th class="text-dark">Status</th>
                            <th class="text-dark">Start</th>
                            <th class="text-dark">End</th>
                            <th class="text-dark">Work Type</th>
                            <th class="text-dark">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $customeremployee->employee->user->name ?? '-' }}</td>
                            <td>{{ $attendance->date ?? '-' }}</td>
                            <td>{{ $attendance->status ?? '-' }}</td>
                            <td>
                                {{ $attendance->check_in_time 
                                    ?? '-' }}
                            </td>
                            <td>
                                {{ $attendance->check_out_time 
                                    ?? '-' }}
                            </td>
                            <td>
                                {{ $attendance->work_type
                                    ?? '-' }}
                            </td>
                            <td class="text-center">
                                <!-- Tombol Trigger Modal -->
                                <<button class="btn btn-primary btn-sm rounded-pill me-1" title="Lihat Detail"
                                    onclick='showModalDetail(@json($attendance), @json($customeremployee->employee->user->name ?? "-"))'>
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

<!-- Modal Info Absensi -->
<!-- Modal Detail Absensi -->
<div class="modal fade" id="modalDetailAbsensi" tabindex="-1" aria-labelledby="modalDetailAbsensiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(45deg, #4e54c8, #8f94fb); color: white;">
                <h5 class="modal-title fw-bold" id="modalDetailAbsensiLabel">
                    Detail Absensi & Laporan Harian
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-semibold text-secondary">Nama</label>
                        <div id="modalNama">-</div>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-semibold text-secondary">Tanggal</label>
                        <div id="modalTanggal">-</div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="fw-semibold text-secondary">Check In</label>
                        <div id="modalCheckIn">-</div>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-semibold text-secondary">Check Out</label>
                        <div id="modalCheckOut">-</div>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-semibold text-secondary">Total Jam</label>
                        <div id="modalTotalJam">-</div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-semibold text-secondary">Status</label>
                        <div id="modalStatus">-</div>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-semibold text-secondary">Work Type</label>
                        <div id="modalWorkType">-</div>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="fw-semibold text-secondary">Aktivitas Harian</label>
                    <div id="modalAktivitasHarian" class="text-dark">-</div>
                </div>

                <div class="mb-3">
                    <label class="fw-semibold text-secondary">Kendala</label>
                    <div id="modalKendala" class="text-dark">-</div>
                </div>

                <div class="mb-3">
                    <label class="fw-semibold text-secondary">Rencana Besok</label>
                    <div id="modalRencanaBesok" class="text-dark">-</div>
                </div>

                <div class="mb-3">
                    <label class="fw-semibold text-secondary">Bukti Kerja</label>
                    <div id="modalBuktiKerja">-</div>
                </div>
            </div>

            <div class="modal-footer bg-light-subtle">
                <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function showModalDetail(data, nama) {
        $('#modalNama').text(nama);
        $('#modalTanggal').text(data.date || '-');
        $('#modalCheckIn').text(data.check_in_time || '-');
        $('#modalCheckOut').text(data.check_out_time || '-');
        $('#modalStatus').text(data.status || '-');
        $('#modalWorkType').text(data.work_type || '-');
        $('#modalAktivitasHarian').text(data.aktivitas_harian || '-');
        $('#modalKendala').text(data.kendala || '-');
        $('#modalRencanaBesok').text(data.rencana_besok || '-');

        if (data.bukti_kerja) {
            $('#modalBuktiKerja').html(`<a href="/storage/${data.bukti_kerja}" target="_blank" class="text-decoration-underline text-primary">Lihat Bukti</a>`);
        } else {
            $('#modalBuktiKerja').text('-');
        }

        // Hitung total jam kerja
        if (data.check_in_time && data.check_out_time) {
            const checkIn = new Date(`1970-01-01T${data.check_in_time}`);
            const checkOut = new Date(`1970-01-01T${data.check_out_time}`);
            const diffMs = checkOut - checkIn;
            const hours = Math.floor(diffMs / (1000 * 60 * 60));
            const minutes = Math.floor((diffMs / (1000 * 60)) % 60);
            $('#modalTotalJam').text(`${hours} jam ${minutes} menit`);
        } else {
            $('#modalTotalJam').text('-');
        }

        const modal = new bootstrap.Modal(document.getElementById('modalDetailAbsensi'));
        modal.show();
    }
</script>



@endsection
