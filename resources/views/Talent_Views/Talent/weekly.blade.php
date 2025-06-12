@extends('Talent_Views.layouts.main')

@section('content')
<div class="container">
    <h3 class="mb-4">Laporan Mingguan</h3>
     {{-- Session Alert --}}
            @foreach (['success', 'warning', 'error'] as $type)
                @if (session($type))
                    <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                        {{ session($type) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            @endforeach
    <button class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#createModal">+ Tambah Laporan</button>

    <div class="table-responsive bg-white p-3 shadow rounded">
        <table class="table table-bordered table-hover align-middle mb-0" id="weeklyReportTable">
            <thead class="table-light">
                <tr class="text-center">
                    <th>No</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Ringkasan Aktivitas</th>
                    <th>Pencapaian</th>
                    <th>Kendala</th>
                    <th>Rencana Minggu Depan</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($weeklyReports as $i => $report)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $report->start_of_week }}</td>
                    <td>{{ $report->end_of_week }}</td>
                    <td>{{ Str::limit($report->ringkasan_aktivitas, 50) }}</td>
                    <td>{{ Str::limit($report->pencapaian, 50) }}</td>
                    <td>{{ Str::limit($report->kendala, 50) }}</td>
                    <td>{{ Str::limit($report->rencana_minggu_depan, 50) }}</td>
                    <td>
                        @if($report->bukti_file)
                            <a href="{{ asset('storage/' . $report->bukti_file) }}" target="_blank" class="btn btn-sm btn-outline-info">Lihat</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($report->is_verified)
                            <span class="badge bg-success">Terverifikasi</span>
                        @else
                            <span class="badge bg-secondary">Belum</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $report->id }}">Edit</button>
                        <form action="/weekly-reports/{{$report->id}}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="editModal{{ $report->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $report->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form action="/weekly-reports/{{$report->id}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Laporan Mingguan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body row g-3">
                                    <div class="col-md-6">
                                        <label for="start_of_week" class="form-label">Tanggal Mulai</label>
                                        <input type="date" name="start_of_week" class="form-control" value="{{ $report->start_of_week }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="end_of_week" class="form-label">Tanggal Selesai</label>
                                        <input type="date" name="end_of_week" class="form-control" value="{{ $report->end_of_week }}" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Ringkasan Aktivitas</label>
                                        <textarea name="ringkasan_aktivitas" class="form-control" rows="2" required>{{ $report->ringkasan_aktivitas }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Pencapaian</label>
                                        <textarea name="pencapaian" class="form-control" rows="2" required>{{ $report->pencapaian }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Kendala</label>
                                        <textarea name="kendala" class="form-control" rows="2" required>{{ $report->kendala }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Rencana Minggu Depan</label>
                                        <textarea name="rencana_minggu_depan" class="form-control" rows="2" required>{{ $report->rencana_minggu_depan }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Upload Bukti (Opsional)</label>
                                        <input type="file" name="bukti_file" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">Belum ada laporan mingguan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Create -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="/weekly-reports" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Laporan Mingguan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label for="start_of_week" class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_of_week" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="end_of_week" class="form-label">Tanggal Selesai</label>
                        <input type="date" name="end_of_week" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Ringkasan Aktivitas</label>
                        <textarea name="ringkasan_aktivitas" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Pencapaian</label>
                        <textarea name="pencapaian" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Kendala</label>
                        <textarea name="kendala" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Rencana Minggu Depan</label>
                        <textarea name="rencana_minggu_depan" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Upload Bukti (Opsional)</label>
                        <input type="file" name="bukti_file" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#weeklyReportTable').DataTable({
            responsive: true,
            scrollX: true
        });
    });
</script>
@endpush
