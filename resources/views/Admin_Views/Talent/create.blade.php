@extends('Admin_Views.layouts.main')

@section('User', 'active')
@section('content')

<div class="container-dashboard mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Tambah Talent</h4>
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
    <div class="card p-4">
        <form action="/admin-employee" method="POST">
            @csrf
            <div class="row">
                <!-- Kolom 1 -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="firstName" class="form-label text-dark">Nama Lengkap</label>
                        <input type="text" class="form-control" id="firstName" name="name" required>
                    </div>

                    {{-- <div class="mb-3">
                        <label for="lastName" class="form-label text-dark">Nama Belakang</label>
                        <input type="text" class="form-control" id="lastName" name="lastName" required>
                    </div> --}}

                    <div class="mb-3">
                        <label for="email" class="form-label text-dark">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>

                <!-- Kolom 2 -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="password" class="form-label text-dark">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" required>
                            <button class="btn button-eye" type="button" id="togglePassword">
                                <i class="align-middle" style="margin-bottom: 2px" data-feather="eye" width="18" height="18"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3 position-relative">
                        <label for="password_confirmation" class="form-label text-dark">Konfirmasi Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            <button class="btn button-eye" type="button" id="toggleConfirmPassword">
                                <i class="align-middle" data-feather="eye" width="18" height="18"></i>
                            </button>
                        </div>
                    </div>                    

                    <div class="mb-3">
                        <label for="status" class="form-label text-dark">Status Kerja</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="freelancer">Freelancer</option>
                            <option value="contract">Contract</option>
                        </select>
                    </div>
                </div>

                <!-- Kolom 3 -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="startDate" class="form-label text-dark">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="startDate" name="startDate" required>
                    </div>

                    <div class="mb-3">
                        <label for="endDate" class="form-label text-dark">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="endDate" name="endDate">
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label text-dark">Nomor Telepon</label>
                        <input type="text" class="form-control" id="phone" name="phone" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="customer_id" class="form-label text-dark">Pilih Customer</label>
                        <select class="form-select" id="customer_id" name="customer_id">
                            <option value="" {{ old('customer_id') == '' ? 'selected' : '' }}>-- Pilih Customer --</option>
                            @foreach($customers as $customer)
                                <option value="{{ optional($customer->customer)->id }}" 
                                    {{ old('customer_id') == optional($customer->customer)->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="gender" class="form-label text-dark">Jenis Kelamin</label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="male">Laki-laki</option>
                            <option value="female">Perempuan</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn button-simpan">Simpan</button>
                <a class="btn button-batal" href="/admin-employee">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        let passwordInput = document.getElementById('password');
        let icon = this.querySelector('i');
        
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            icon.setAttribute("data-feather", "eye-off");
        } else {
            passwordInput.type = "password";
            icon.setAttribute("data-feather", "eye");
        }
        feather.replace(); // Refresh feather icons
    });
</script>
<script>
    document.getElementById('toggleConfirmPassword').addEventListener('click', function () {
    let passwordField = document.getElementById('password_confirmation');
    let icon = this.querySelector('i');

    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.setAttribute('data-feather', 'eye-off'); // Ubah ikon menjadi "eye-off"
    } else {
        passwordField.type = 'password';
        icon.setAttribute('data-feather', 'eye'); // Ubah ikon kembali ke "eye"
    }

    feather.replace(); // Refresh ikon Feather
});

</script>

@endsection
