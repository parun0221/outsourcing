@extends('Admin_Views.layouts.main')

@section('User', 'active')
@section('content')

<div class="container-dashboard mt-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0 text-dark">Daftar Talent</h4>
            <a href="/admin-employee/create" class="btn button-tambah">
                <i data-feather="plus"></i> Tambah Talent
            </a>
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
                <table class="table table-hover align-middle" id="tabledata">
                    <thead>
                        <tr>
                            <th class="text-dark">No</th>
                            <th class="text-dark">Nama Lengkap</th>
                            <th class="text-dark">Email</th>
                            <th class="text-dark">Status</th>
                            <th class="text-dark text-center">Action</th>
                        </tr>
                    </thead>                                     
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="text-dark">{{ $users->firstItem() + $loop->index }}</td>
                            <td class="text-dark">{{ $user->name }} </td>
                            <td class="text-dark">{{ $user->email }}</td>
                            <td class="text-dark">
                                <span class="status {{ strtolower($user->status) }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/customer-employee/{{ $user->employee->id }}" class="btn button-view me-1" title="Detail">
                                    <i class="align-middle" style="margin-bottom: 2px" data-feather="eye" width="18" height="18"></i>
                                </a>

                                @if($user->status === 'active')
                                <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="blokir({{ $user->id }})" title="Blokir Akun">
                                    <i class="align-middle" style="margin-bottom: 2px" data-feather="lock" width="18" height="18"></i>
                                </a>

                                <script>
                                    function blokir(id) {
                                    if (confirm('Apakah Anda yakin ingin memblokir akun ini?')) {
                                        fetch(`/user/block/${id}`, {
                                            method: 'POST',
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',  // Pastikan CSRF token ada di halaman
                                                'Content-Type': 'application/json'
                                            },
                                            body: JSON.stringify({ status: 'banned' })
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success) {
                                                alert('Akun berhasil diblokir.');
                                                location.reload();  // Reload halaman untuk memperbarui status
                                            } else {
                                                alert('Terjadi kesalahan saat memblokir akun.');
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error:', error);
                                            alert('Gagal menghubungi server.');
                                        });
                                    }
                                }

                                </script>

                                @elseif($user->status === 'banned')

                                <a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="blokir({{ $user->id }})" title="Buka Blokir">
                                    <i class="align-middle" style="margin-bottom: 2px" data-feather="unlock" width="18" height="18"></i>
                                </a>

                                <script>

                                function openblokir(id) {
                                    if (confirm('Apakah Anda yakin ingin membuka blokir akun ini?')) {
                                        fetch(`/user/block/${id}`, {
                                            method: 'POST',
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',  // Pastikan CSRF token ada di halaman
                                                'Content-Type': 'application/json'
                                            },
                                            body: JSON.stringify({ status: 'active' })
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success) {
                                                alert('Akun berhasil dibuka blokirnya.');
                                                location.reload();  // Reload halaman untuk memperbarui status
                                            } else {
                                                alert('Terjadi kesalahan saat membuka blokir akun.');
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error:', error);
                                            alert('Gagal menghubungi server.');
                                        });
                                    }
                                }
                                </script>

                                @endif


                                <a href="javascript:void(0)" class="btn button-hapus me-1" onclick="deleteUser({{ $user->id }})" title="Hapus">
                                    <i class="align-middle" style="margin-bottom: 2px" data-feather="trash-2" width="18" height="18"></i>
                                </a>
        
                                <script>
                                    function deleteUser(id) {
                                        if (confirm('Apakah Anda yakin untuk menghapus user ini?')) {
                                            fetch(`/user/${id}`, {
                                                method: 'DELETE', // Gunakan metode DELETE sesuai dengan resource route
                                                headers: {
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}', // Pastikan CSRF token tersedia di halaman
                                                    'Content-Type': 'application/json'
                                                }
                                            })
                                            .then(response => response.json())
                                            .then(data => {
                                                if (data.success) {
                                                    alert('User berhasil dihapus.');
                                                    location.reload(); // Reload halaman setelah berhasil
                                                } else {
                                                    alert('Terjadi kesalahan saat menghapus user.');
                                                }
                                            })
                                            .catch(error => {
                                                console.error('Error:', error);
                                                alert('Gagal menghubungi server.');
                                            });
                                        }
                                    }
                                </script>

                                                                <!-- Tombol Lihat Serial Number -->
                                <button type="button" class="btn btn-secondary btn-serial" data-bs-toggle="modal" data-bs-target="#serialModal{{ $user->id }}">
                                <i class="align-middle" data-feather="key" width="18" height="18"></i>
                                </button>

                                <!-- Modal Serial Number -->
                                <div class="modal fade" id="serialModal{{ $user->id }}" tabindex="-1" aria-labelledby="serialModalLabel{{ $user->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="serialModalLabel{{ $user->id }}">Serial Number Talent</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <p id="serialText{{ $user->employee->id }}" class="mb-3 fw-bold">{{ $user->employee->serial_number ?? 'Serial tidak tersedia' }}</p>
                                        <button class="btn btn-outline-primary" onclick="copyToClipboard('{{ $user->employee->id }}')">Salin Serial</button>
                                    </div>
                                    </div>
                                </div>
                                </div>



                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>


<script>
  feather.replace();
</script>

<script>
  function copyToClipboard(id) {
    const text = document.getElementById('serialText' + id).innerText;
    navigator.clipboard.writeText(text).then(function() {
      alert('Serial number disalin!');
    }, function(err) {
      alert('Gagal menyalin: ', err);
    });
  }
</script>

@endsection
