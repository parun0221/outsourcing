@extends('Admin_Views.layouts.main')

@section('User', 'active')
@section('content')

<div class="container-dashboard mt-4">
    <h4 class="fw-bold text-dark mb-4">Detail Data Talent</h4>
         {{-- Session Alert --}}
            @foreach (['success', 'warning', 'error'] as $type)
                @if (session($type))
                    <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                        {{ session($type) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            @endforeach
    @can('isEmployee', Auth::user())
    
    @endcan

    @can('isCustomer', Auth::user())
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editCustomerModal">Edit Cus</button>
    @endcan

    <div class="card shadow-sm p-4">
        {{-- Data User --}}
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="fw-bold text-dark mb-0">Informasi Pengguna</h5>
            </div>
            <div class="card-body">
                <div class="row align-items-center gap-2">
                    <div class="col-auto">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto Profil" class="img-thumbnail" width="150">
                        @else
                            <div class="img-thumbnail d-flex align-items-center justify-content-center" style="width: 150px; height: 150px; background-color: #f0f0f0;">
                                <i class="fas fa-user fa-3x text-secondary"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col">
                        <p class="mb-1 text-dark"><strong>Nama:</strong> {{ Auth::user()->name ?? '-' }}</p>
                        <p class="mb-1 text-dark"><strong>Email:</strong> {{ Auth::user()->email ?? '-' }}</p>
                        <p class="mb-1 text-dark"><strong>Status:</strong> {{ ucfirst(Auth::user()->status ?? 'Tidak diketahui') }}</p>
                        <p class="mb-0 text-dark"><strong>Role:</strong> {{ ucfirst(Auth::user()->role ?? 'Tidak diketahui') }}</p>
                    </div>
                </div>
            </div>
        </div>


        {{-- Data Customer --}}

        @can('isCustomer', Auth::user()) 

        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="fw-bold text-dark mb-0">Informasi Customer</h5>
                <hr>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="text-dark"><strong>Digunakan Untuk:</strong> {{ ucfirst(Auth::user()->customer->usedFor ?? 'Tidak diketahui') }}</p>
                        <p class="text-dark"><strong>Nama Perusahaan:</strong> {{ Auth::user()->customer->companyName ?? '-' }}</p>
                        <p class="text-dark"><strong>Email Perusahaan:</strong> {{ Auth::user()->customer->companyEmail ?? '-' }}</p>
                        <p class="text-dark"><strong>Telepon Perusahaan:</strong> {{ Auth::user()->customer->companyPhone ?? '-' }}</p>
                        <p class="text-dark"><strong>Website Perusahaan:</strong> {{ Auth::user()->customer->companyWebsite ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-dark"><strong>Deskripsi Perusahaan:</strong> {{ Auth::user()->customer->companyDescription ?? '-' }}</p>
                        <p class="text-dark"><strong>Alamat 1:</strong> {{ Auth::user()->customer->companyAddress1 ?? '-' }}</p>
                        <p class="text-dark"><strong>Alamat 2:</strong> {{ Auth::user()->customer->companyAddress2 ?? '-' }}</p>
                        <p class="text-dark"><strong>Kota:</strong> {{ Auth::user()->customer->companyCity ?? '-' }}</p>
                        <p class="text-dark"><strong>Provinsi:</strong> {{ Auth::user()->customer->companyState ?? '-' }}</p>
                        <p class="text-dark"><strong>Negara:</strong> {{ Auth::user()->customer->companyCountry ?? '-' }}</p>
                        <p class="text-dark"><strong>Kode Pos:</strong> {{ Auth::user()->customer->companyPostalCode ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        @endcan
        @can('isEmployee', Auth::user()) 

        
        {{-- Data Employee --}}

        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="fw-bold text-dark mb-0">Informasi Karyawan</h5>
                <hr>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="text-dark"><strong>Status Pekerjaan:</strong> {{ ucfirst(Auth::user()->employee->status ?? 'Tidak diketahui') }}</p>
                        {{-- <p class="text-dark"><strong>Tanggal Mulai:</strong> {{ Auth::user()->employee->startDate ? date('d-m-Y', strtotime(Auth::user()->employee->startDate)) : '-' }}</p>
                        <p class="text-dark"><strong>Tanggal Akhir:</strong> {{ Auth::user()->employee->endDate ? date('d-m-Y', strtotime(Auth::user()->employee->endDate)) : '-' }}</p> --}}
                        <p class="text-dark"><strong>Telepon:</strong> {{ Auth::user()->employee->phone ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-dark"><strong>Tanggal Lahir:</strong> {{ Auth::user()->employee->birthDate ? date('d-m-Y', strtotime(Auth::user()->employee->birthDate)) : '-' }}</p>
                        <p class="text-dark"><strong>Jenis Kelamin:</strong> {{ ucfirst(Auth::user()->employee->gender ?? 'Tidak diketahui') }}</p>
                        {{-- <p class="text-dark"><strong>Status Pernikahan:</strong> {{ ucfirst(Auth::user()->employee->maritalStatus ?? 'Tidak diketahui') }}</p> --}}
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editEmployeeModal">
                Edit Data Employee
            </button>
            
        </div>

        {{-- Data EmployeeInfo --}}
        @if(Auth::user()->employee->employeeInfo)
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="fw-bold text-dark mb-0">Informasi Pendidikan</h5>
                    <hr>
                </div>
                <div class="card-body">
                    <p class="text-dark"><strong>Pendidikan:</strong> {{ Auth::user()->employee->employeeInfo->education ?? '-' }}</p>
                    <p class="text-dark"><strong>Jurusan:</strong> {{ Auth::user()->employee->employeeInfo->major ?? '-' }}</p>
                    <p class="text-dark"><strong>Universitas:</strong> {{ Auth::user()->employee->employeeInfo->university ?? '-' }}</p>
                    <p class="text-dark"><strong>Pengalaman Kerja:</strong> {{ Auth::user()->employee->employeeInfo->works_experience ?? '-' }}</p>
                    <p class="text-dark"><strong>Deskripsi Pengalaman:</strong> {{ Auth::user()->employee->employeeInfo->experience ?? '-' }}</p>
                    @if(Auth::user()->employee->employeeInfo->cv)
                        <p class="text-dark"><strong>CV:</strong> <a href="{{ asset('storage/' . Auth::user()->employee->employeeInfo->cv) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat CV</a></p>
                    @endif
                    @if(Auth::user()->employee->employeeInfo->portofolio)
                        @php
                            $portofolio = Auth::user()->employee->employeeInfo->portofolio;
                            $isLink = filter_var($portofolio, FILTER_VALIDATE_URL); // Cek apakah portofolio adalah URL
                        @endphp

                        <p class="text-dark"><strong>Portofolio:</strong> 
                            @if($isLink)
                                <!-- Jika portofolio berupa link -->
                                <a href="{{ $portofolio }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Portofolio</a>
                            @else
                                <!-- Jika portofolio berupa file -->
                                <a href="{{ asset('storage/' . $portofolio) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Portofolio</a>
                            @endif
                        </p>
                    @endif

                    
                    
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editInfoPreferenceModal">Edit Akademik</button>
        
            
            </div>
        @endif

        {{-- Data Preference --}}
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="fw-bold text-dark mb-0">Preferensi Kerja</h5>
                <hr>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="text-dark"><strong>Posisi yang Diinginkan:</strong> {{ Auth::user()->employee->preference->desired_position }}</p>
                        <p class="text-dark"><strong>Posisi Lain yang Diminati:</strong> {{ Auth::user()->employee->preference->other_interested_positions ?? '-' }}</p>
                        <p class="text-dark"><strong>Tanggal Ketersediaan:</strong> {{ Auth::user()->employee->preference->availability_date }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-dark"><strong>Bersedia Relokasi:</strong> {{ Auth::user()->employee->preference->willing_to_relocate ? 'Ya' : 'Tidak' }}</p>
                        <p class="text-dark"><strong>Preferensi Kerja:</strong> {{ ucfirst(Auth::user()->employee->preference->work_preference) }}</p>
                        <p class="text-dark"><strong>Gaji yang Diharapkan:</strong>{{ Auth::user()->employee->preference->expected_salary }}</p>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editPreferenceModal">
                Edit Preference Employee
            </button>
        </div>

        {{-- Data Skills --}}
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="fw-bold text-dark mb-0">Keahlian</h5>
                <hr>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse(Auth::user()->employee->skills as $skill)
                        <li class="list-group-item">{{ $skill->name }} - <small>{{ $skill->description }}</small></li>
                    @empty
                        <li class="list-group-item">Tidak ada keahlian</li>
                    @endforelse
                </ul>
            </div>
        </div>

        

        {{-- Alamat --}}
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="fw-bold text-dark mb-0">Alamat</h5>
                <hr>
            </div>
            <div class="card-body">
                <p class="text-dark">
                    {{ Auth::user()->employee->address1 ?? '-' }}{{ Auth::user()->employee->address2 ? ', ' . Auth::user()->employee->address2 : '' }},
                    {{ Auth::user()->employee->city ?? '-' }}, {{ Auth::user()->employee->state ?? '-' }} - {{ Auth::user()->employee->postalCode ?? '-' }}
                </p>
            </div>
        </div>

        @endcan


        <div class="d-flex mt-3">
            <a href="{{ route('dashboard') }}" class="btn button-simpan me-2">Kembali</a>
        </div>
    </div>
</div>

@endsection

@can('isEmployee', Auth::user()) 

<!-- Modal Edit Employee -->
<div class="modal fade" id="editEmployeeModal" tabindex="-1" aria-labelledby="editEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editEmployeeModalLabel">Edit Data Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profile.update', Auth::user()->employee->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label text-dark">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ Auth::user()->name ?? '' }}" required>

                            <label class="form-label text-dark mt-2">Status Pekerjaan</label>
                            <select name="status" class="form-control" required>
                                <option value="fresh" {{ Auth::user()->employee->status == 'fresh' ? 'selected' : '' }}>Fresh Graduate</option>
                                <option value="freelancer" {{ Auth::user()->employee->status == 'freelancer' ? 'selected' : '' }}>Freelancer</option>
                                <option value="contract" {{ Auth::user()->employee->status == 'contract' ? 'selected' : '' }}>Contract</option>
                            </select>

                            <label class="form-label text-dark mt-2">Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ Auth::user()->employee->phone ?? '' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-dark">Tanggal Lahir</label>
                            <input type="date" name="birthDate" class="form-control" value="{{ Auth::user()->employee->birthDate ?? '' }}" required>

                            <label class="form-label text-dark mt-2">Jenis Kelamin</label>
                            <select name="gender" class="form-control" required>
                                <option value="male" {{ Auth::user()->employee->gender == 'male' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="female" {{ Auth::user()->employee->gender == 'female' ? 'selected' : '' }}>Perempuan</option>
                            </select>

                            <label class="form-label text-dark mt-2">Foto Profil</label>
                            <input type="file" name="profile_photo" class="form-control" accept="image/*">
                            @if(Auth::user()->employee->profile_photo)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . Auth::user()->employee->profile_photo) }}" alt="Profile Photo" class="img-thumbnail" width="100">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Modal Edit Informasi Pendidikan-->
<div class="modal fade" id="editInfoPreferenceModal" tabindex="-1" aria-labelledby="editInfoPreferenceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-dark" id="editInfoPreferenceModalLabel">Edit Informasi Pendidikan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profile.updateInfo', Auth::user()->employee->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <h5 class="fw-bold text-dark">Informasi Pendidikan</h5>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label text-dark">Pendidikan</label>
                            <select name="education" class="form-control" required>
                                <option value="SMA" {{ Auth::user()->employee->employeeInfo->education == 'SMA' ? 'selected' : '' }}>SMA</option>
                                <option value="S1" {{ Auth::user()->employee->employeeInfo->education == 'S1' ? 'selected' : '' }}>S1</option>
                                <option value="S2" {{ Auth::user()->employee->employeeInfo->education == 'S2' ? 'selected' : '' }}>S2</option>
                                <option value="S3" {{ Auth::user()->employee->employeeInfo->education == 'S3' ? 'selected' : '' }}>S3</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-dark">Jurusan</label>
                            <input type="text" name="major" class="form-control" value="{{ Auth::user()->employee->employeeInfo->major ?? '' }}" required>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label class="form-label text-dark">Universitas</label>
                            <div class="mb-3">
                                <select id="university" name="university" class="form-control" required>
                                    <option value="">Loading...</option>
                                </select>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    let universitySelect = document.getElementById('university');
                    
                                    // Ambil data universitas dari Laravel blade ke JavaScript
                                    let selectedUniversity = "{{ Auth::user()->employee->employeeInfo->university ?? '' }}";
                    
                                    // Ambil data universitas dari API
                                    fetch('http://universities.hipolabs.com/search?country=Indonesia')
                                        .then(response => response.json())
                                        .then(data => {
                                            // Kosongkan dropdown dan tambahkan opsi default
                                            universitySelect.innerHTML = '<option value="">Pilih Universitas...</option>';
                    
                                            // Tambahkan opsi universitas ke dropdown
                                            data.forEach(university => {
                                                let option = document.createElement('option');
                                                option.value = university.name;
                                                option.textContent = university.name;
                    
                                                // Tandai universitas yang sudah dipilih sebelumnya
                                                if (university.name === selectedUniversity) {
                                                    option.selected = true;
                                                }
                    
                                                universitySelect.appendChild(option);
                                            });
                    
                                            // Inisialisasi Choices.js setelah opsi terisi
                                            let choices = new Choices(universitySelect, {
                                                removeItemButton: true,
                                                placeholder: true,
                                                placeholderValue: 'Cari universitas...',
                                                searchEnabled: true,
                                                shouldSort: false,
                                            });
                    
                                            // Atur ulang pilihan yang sesuai dengan nilai dari backend
                                            if (selectedUniversity) {
                                                choices.setChoiceByValue(selectedUniversity);
                                            }
                                        })
                                        .catch(error => console.error('Error fetching universities:', error));
                                });
                            </script>
                        </div>
                    
                        <div class="col-md-6">
                            <label class="form-label text-dark">Tahun Pengalaman</label>
                            <select name="works_experience" class="form-control" required>
                                <option value="Kurang dari 1 tahun" {{ Auth::user()->employee->employeeInfo->works_experience == 'Kurang dari 1 tahun' ? 'selected' : '' }}>Kurang dari 1 tahun</option>
                                <option value="1-3 tahun" {{ Auth::user()->employee->employeeInfo->works_experience == '1-3 tahun' ? 'selected' : '' }}>1-3 tahun</option>
                                <option value="4-5 tahun" {{ Auth::user()->employee->employeeInfo->works_experience == '4-5 tahun' ? 'selected' : '' }}>4-5 tahun</option>
                                <option value="Lebih dari 5 tahun" {{ Auth::user()->employee->employeeInfo->works_experience == 'Lebih dari 5 tahun' ? 'selected' : '' }}>Lebih dari 5 tahun</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <label class="form-label text-dark">Deskripsi Pengalaman</label>
                        <textarea name="experience" class="form-control" required>{{ Auth::user()->employee->employeeInfo->experience ?? '' }}</textarea>
                    </div>
                    <div class="mt-3">
                        <label class="form-label text-dark">CV (PDF)</label>
                        <input type="file" name="cv" class="form-control" accept="application/pdf">
                        @if(Auth::user()->employee->employeeInfo->cv)
                            <a href="{{ asset('storage/' . Auth::user()->employee->employeeInfo->cv) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">Lihat CV</a>
                        @endif
                    </div>
                    <div class="mt-3">
                        <label class="form-label text-dark">Portofolio (opsional)</label>
                        <input type="file" name="portofolio" class="form-control" accept="application/pdf">
                        @if(Auth::user()->employee->employeeInfo->portofolio)
                            <a href="{{ asset('storage/' . Auth::user()->employee->employeeInfo->portofolio) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">Lihat Portofolio</a>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Preferensi Kerja -->
<div class="modal fade" id="editPreferenceModal" tabindex="-1" aria-labelledby="editPreferenceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-dark" id="editPreferenceModalLabel">Edit Preferensi Kerja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profile.updatePreference', Auth::user()->employee->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-dark">Posisi yang Diinginkan</label>
                                <select name="desired_position" class="form-control" required>
                                    @foreach($positions as $position)
                                        <option value="{{ $position->name }}" {{ Auth::user()->employee->preference->desired_position == $position->name ? 'selected' : '' }}>
                                            {{ $position->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <select id="anyposition" name="other_interested_positions[]" class="form-control" multiple>
                                    @foreach($positions as $position)
                                        <option value="{{ $position->name }}">{{ $position->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    let positionSelect = document.getElementById('positions');
                                    let anyPositionSelect = document.getElementById('anyposition');
                            
                                    // Inisialisasi Choices.js
                                    let anyPositionChoices = new Choices('#anyposition', {
                                        removeItemButton: true,
                                        placeholder: true,
                                        placeholderValue: 'Cari posisi...',
                                        searchEnabled: true,
                                        shouldSort: false,
                                    });
                            
                                    // Set nilai yang sudah dipilih sebelumnya
                                    let preselectedValues = @json(explode(',', Auth::user()->employee->preference->other_interested_positions ?? ''));
                                    preselectedValues.forEach(value => {
                                        anyPositionChoices.setChoiceByValue(value);
                                    });
                            
                                    // Update opsi berdasarkan posisi yang dipilih
                                    function updateOtherPositions() {
                                        let selectedValue = positionSelect.value;
                            
                                        Array.from(anyPositionSelect.options).forEach(option => {
                                            if (option.value === selectedValue) {
                                                option.style.display = 'none';
                                            } else {
                                                option.style.display = 'block';
                                            }
                                        });
                            
                                        anyPositionChoices.setChoices(
                                            Array.from(anyPositionSelect.options)
                                                .filter(option => option.style.display !== 'none')
                                                .map(option => ({ value: option.value, label: option.text, selected: option.selected })),
                                            'value',
                                            'label',
                                            true
                                        );
                                    }
                            
                                    positionSelect.addEventListener('change', updateOtherPositions);
                                    updateOtherPositions();
                                });
                            </script>
                            <div class="mb-3">
                                <label class="form-label text-dark">Tanggal Ketersediaan</label>
                                <input type="date" name="availability_date" class="form-control" value="{{ Auth::user()->employee->preference->availability_date }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-dark">Bersedia Relokasi</label>
                                <select name="willing_to_relocate" class="form-control" required>
                                    <option value="1" {{ Auth::user()->employee->preference->willing_to_relocate ? 'selected' : '' }}>Ya</option>
                                    <option value="0" {{ !Auth::user()->employee->preference->willing_to_relocate ? 'selected' : '' }}>Tidak</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-dark">Preferensi Kerja</label>
                                <select name="work_preference" class="form-control" required>
                                    <option value="Remote" {{ Auth::user()->employee->preference->work_preference == 'Remote' ? 'selected' : '' }}>Remote</option>
                                    <option value="Onsite" {{ Auth::user()->employee->preference->work_preference == 'Onsite' ? 'selected' : '' }}>Onsite</option>
                                    <option value="Both" {{ Auth::user()->employee->preference->work_preference == 'Both' ? 'selected' : '' }}>Keduanya</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-dark">Gaji yang Diharapkan</label>
                                <select name="expected_salary" class="form-control" required>
                                    <option value="4-7 juta" {{ Auth::user()->employee->preference->expected_salary == '4-7 juta' ? 'selected' : '' }}>4-7 juta</option>
                                    <option value="8-12 juta" {{ Auth::user()->employee->preference->expected_salary == '8-12 juta' ? 'selected' : '' }}>8-12 juta</option>
                                    <option value="13-16 juta" {{ Auth::user()->employee->preference->expected_salary == '13-16 juta' ? 'selected' : '' }}>13-16 juta</option>
                                    <option value="17-20 juta" {{ Auth::user()->employee->preference->expected_salary == '17-20 juta' ? 'selected' : '' }}>17-20 juta</option>
                                    <option value="Di atas 20 juta" {{ Auth::user()->employee->preference->expected_salary == 'Di atas 20 juta' ? 'selected' : '' }}>Di atas 20 juta</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endcan

@can('isCustomer', Auth::user())
<!-- Modal Edit Informasi Customer -->
<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold" id="editCustomerModalLabel">Edit Informasi Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customer.update', Auth::user()->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <!-- Data User -->
                    <h6 class="fw-bold text-dark">Informasi Pengguna</h6>
                    <div class="row mb-3 align-items-center">
                        <div class="col-auto">
                            <label for="profile_photo" class="form-label">Foto Profil</label>
                            <input type="file" class="form-control" name="profile_photo" id="profile_photo">
                        </div>
                        <div class="col-md-5">
                            <label for="firstName" class="form-label">Nama </label>
                            <input type="text" class="form-control" name="Name" id="firstName" value="{{ Auth::user()->Name }}">
                        </div>
                        
                    </div>
                    <hr>
                    <!-- Data Customer -->
                    <h6 class="fw-bold text-dark">Informasi Customer</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="companyName" class="form-label">Nama Perusahaan</label>
                            <input type="text" class="form-control" name="companyName" id="companyName" value="{{ Auth::user()->customer->companyName }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="companyEmail" class="form-label">Email Perusahaan</label>
                            <input type="email" class="form-control" name="companyEmail" id="companyEmail" value="{{ Auth::user()->customer->companyEmail }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="companyPhone" class="form-label">Telepon Perusahaan</label>
                            <input type="text" class="form-control" name="companyPhone" id="companyPhone" value="{{ Auth::user()->customer->companyPhone }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="companyWebsite" class="form-label">Website Perusahaan</label>
                            <input type="text" class="form-control" name="companyWebsite" id="companyWebsite" value="{{ Auth::user()->customer->companyWebsite }}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="companyDescription" class="form-label">Deskripsi Perusahaan</label>
                            <textarea class="form-control" name="companyDescription" id="companyDescription" rows="3">{{ Auth::user()->customer->companyDescription }}</textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="companyAddress1" class="form-label">Alamat 1</label>
                            <input type="text" class="form-control" name="companyAddress1" id="companyAddress1" value="{{ Auth::user()->customer->companyAddress1 }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="companyAddress2" class="form-label">Alamat 2</label>
                            <input type="text" class="form-control" name="companyAddress2" id="companyAddress2" value="{{ Auth::user()->customer->companyAddress2 }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="companyCity" class="form-label">Kota</label>
                            <input type="text" class="form-control" name="companyCity" id="companyCity" value="{{ Auth::user()->customer->companyCity }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="companyState" class="form-label">Provinsi</label>
                            <input type="text" class="form-control" name="companyState" id="companyState" value="{{ Auth::user()->customer->companyState }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="companyCountry" class="form-label">Negara</label>
                            <input type="text" class="form-control" name="companyCountry" id="companyCountry" value="{{ Auth::user()->customer->companyCountry }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="companyPostalCode" class="form-label">Kode Pos</label>
                            <input type="text" class="form-control" name="companyPostalCode" id="companyPostalCode" value="{{ Auth::user()->customer->companyPostalCode }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan