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
                        @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif



        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle custom-table" id="tabledata">
                    <thead>
                        <tr>
                            <th class="text-dark">No</th>
                            <th class="text-dark">Nama</th>
                            <th class="text-dark">Position</th>
                            <th class="text-dark">Status</th>
                            <th class="text-dark">Start Date</th>
                            <th class="text-dark">End Date</th>
                            <th class="text-dark">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customerEmployees as $contract)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $contract->employee->user->name ?? '-' }}</td>
                            <td>{{ $contract->job_position ?? '-' }}</td>
                            <td>{{ $contract->status ?? '-' }}</td>
                            <td>
                                {{ $contract->start_date 
                                    ? \Carbon\Carbon::parse($contract->start_date)->format('d-m-Y') 
                                    : '-' }}
                            </td>
                            <td>
                                {{ $contract->end_date 
                                    ? \Carbon\Carbon::parse($contract->end_date)->format('d-m-Y') 
                                    : '-' }}
                            </td>
                            <td class="text-center">
                                <a href="/customer-employee/{{ $contract->employee->id }}" class="btn btn-success btn-sm rounded-pill me-1" title="Lihat Detail">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <a href="/config-employee/{{ $contract->id }}" class="btn btn-success btn-sm rounded-pill me-1" title="Config">
                                    <i class="fa fa-gears"></i>
                                </a>
                                <a href="javascript:void(0)" class="btn btn-danger btn-sm rounded-pill" onclick="deleteEmployee({{ $contract->id }})" title="Hapus">
                                    <i class="fa fa-trash"></i>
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

<!-- Modal Input Talent -->
<div class="modal fade" id="inputTalentModal" tabindex="-1" aria-labelledby="inputTalentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="{{ route('employee.recruit') }}" method="POST">
        @csrf
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="inputTalentModalLabel">Input Data Talent</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label for="serialNumber" class="form-label text-dark">Serial Number Talent</label>
            <input type="text" class="form-control" id="serialNumber" name="serial_number" required placeholder="Contoh: EMP-K9T5Z8">
          </div>

          <div class="mb-3">
            <label class="form-label text-dark">Posisi Yang Di-Isi</label>
            <select id="positions" name="jobposition" class="form-control" required>
              <option value="">-- Pilih Posisi --</option>
              @foreach($positions as $position)
                <option value="{{ $position->name }}">{{ $position->name }}</option>
              @endforeach
            </select>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    new Choices('#positions', {
                    removeItemButton: true,
                    placeholder: true,
                    placeholderValue: 'Cari posisi...',
                    searchEnabled: true,
                    shouldSort: false,
                    });
                });
            </script>

          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
                <label for="startDate" class="form-label text-dark">Tanggal Mulai</label>
                <input type="date" class="form-control" id="startDate" name="startDate" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="endDate" class="form-label text-dark">Tanggal Selesai</label>
                <input type="date" class="form-control" id="endDate" name="endDate">
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Data</button>
        </div>
      </form>
    </div>
  </div>
</div>


@endsection
