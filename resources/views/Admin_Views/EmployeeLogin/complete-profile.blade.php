@extends('Admin_Views.layouts.main')

@section('User', 'active')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm p-4 text-center">
        <h4 class="fw-bold text-dark">Lengkapi Profil Anda</h4>
                 {{-- Session Alert --}}
            @foreach (['success', 'warning', 'error'] as $type)
                @if (session($type))
                    <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                        {{ session($type) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            @endforeach
        <!-- Step Indicator -->
        <div class="d-flex justify-content-center my-3">
            <div class="step rounded-circle me-2 active" id="step1" onclick="showStep(1)">1</div>
            <span class="mx-2">-------</span>
            <div class="step rounded-circle me-2 ms-2" id="step2" onclick="showStep(2)">2</div>
            <span class="mx-2">-------</span>
            <div class="step rounded-circle ms-2" id="step3" onclick="showStep(3)">3</div>
            <span class="mx-2">-------</span>
            <div class="step rounded-circle ms-2" id="step4" onclick="showStep(4)">4</div>
        </div>

        @if(session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="card shadow-sm p-4 mt-3">
        <form method="POST" enctype="multipart/form-data" action="{{ route('talent.complete-profile') }}">
            @csrf
            <div id="step1-content" class="step-content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-dark">Tanggal Lahir</label>
                            <input type="date" name="birthDate" class="form-control" value="{{ old('birthDate') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark">Status</label>
                            <select name="Statustalent" class="form-control">
                                <option value="fresh" {{ old('Statustalent') == 'fresh' ? 'selected' : '' }}>Fresh Fraduate</option>
                                <option value="freelancer" {{ old('Statustalent') == 'freelancer' ? 'selected' : '' }}>Freelancer</option>
                                <option value="contract" {{ old('Statustalent') == 'Contract' ? 'selected' : '' }}>Contract</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark">Phone/WhatsApp</label>
                            <input type="number" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>
                        
                    </div>
                    <div class="col-md-6">
                        
                        <div class="mb-3">
                            <label class="form-label text-dark">Provinsi</label>
                            <select id="province" name="province" class="form-control" required>
                                <option value="">Pilih Provinsi</option>
                            </select>
                            <!-- Input tersembunyi untuk nama provinsi -->
                            <input type="hidden" id="province_name" name="province_name">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-dark">City</label>
                            <select id="city" name="city" class="form-control" required>
                                <option value="">Pilih Kabupaten/Kota</option>
                            </select>
                            <!-- Input tersembunyi untuk nama kota -->
                            <input type="hidden" id="city_name" name="city_name">
                        </div>

                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <script>
                        $(document).ready(function () {
                        // Ambil data provinsi saat halaman dimuat
                        $.getJSON('/provinces', function (data) {
                            $.each(data, function (key, value) {
                                $('#province').append(`<option value="${value.id}">${value.name}</option>`);
                            });
                        });

                        // Ambil data kabupaten/kota berdasarkan provinsi yang dipilih
                        $('#province').on('change', function () {
                            let provinceId = $(this).val();
                            let provinceName = $('#province option:selected').text(); // Ambil nama provinsi yang dipilih
                            $('#province_name').val(provinceName); // Simpan nama provinsi ke input tersembunyi

                            $('#city').empty().append('<option value="">Pilih Kabupaten/Kota</option>');

                            if (provinceId) {
                                $.getJSON(`/regencies/${provinceId}`, function (data) {
                                    $.each(data, function (key, value) {
                                        $('#city').append(`<option value="${value.id}">${value.name}</option>`);
                                    });
                                });
                            }
                        });

                        // Simpan nama kota ke input tersembunyi saat kota dipilih
                        $('#city').on('change', function () {
                            let cityName = $('#city option:selected').text(); // Ambil nama kota yang dipilih
                            $('#city_name').val(cityName); // Simpan nama kota ke input tersembunyi
                        });
                    });
                        </script>
                        
                    </div>
                </div>
                <div class="text-end">
                    <button type="button" class="btn button-simpan" onclick="showStep(2)">Selanjutnya</button>
                </div>
            </div>

            <div id="step2-content" class="step-content d-none">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-dark">Pendidikan</label>
                            <select name="education" class="form-control" required>
                                <option value="1">D3</option>
                                <option value="2">S1</option>
                                <option value="3">S2</option>
                                <option value="4">S3</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark">Jurusan</label>
                            <input type="text" name="major" class="form-control" value="{{ old('major') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark">Universitas</label>
                            <div class="mb-3">
                                
                                <select id="university" name="university" class="form-control" required>
                                    <option value="">Loading...</option>
                                </select>
                            </div>
                        </div>
                        
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                fetch('http://universities.hipolabs.com/search?country=Indonesia')
                                    .then(response => response.json())
                                    .then(data => {
                                        let universitySelect = document.getElementById('university');
                                        universitySelect.innerHTML = '<option value="">Pilih Universitas...</option>';
                        
                                        data.forEach(university => {
                                            let option = document.createElement('option');
                                            option.value = university.name;
                                            option.textContent = university.name;
                                            universitySelect.appendChild(option);
                                        });
                        
                                        new Choices('#university', {
                                            removeItemButton: true,
                                            placeholder: true,
                                            placeholderValue: 'Cari university...',
                                            searchEnabled: true,
                                            shouldSort: false,
                                        });
                                    })
                                    .catch(error => console.error('Error fetching universities:', error));
                            });
                        </script>
                        
                        
                    </div>
    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-dark">Tahun Pengalaman</label>
                            <select name="works_experience" class="form-control" required>
                                <option value="1">Kurang dari 1 tahun</option>
                                <option value="3">1-3 tahun</option>
                                <option value="5">4-5 tahun</option>
                                <option value="7">Lebih dari 5 tahun</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark">CV (PDF)</label>
                            <input type="file" name="cv" class="form-control" accept="application/pdf" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark">Portofolio (opsional)</label>
                        
                            <!-- Input untuk file -->
                            <input type="file" id="portofolio_file" name="portofolio_file" class="form-control mb-2" accept="application/pdf">
                        
                            <!-- Input untuk link -->
                            <input type="url" id="portofolio_link" name="portofolio_link" class="form-control" placeholder="Atau masukkan link portofolio">

                            <script>
                                document.getElementById('portofolio_file').addEventListener('change', function () {
                                    document.getElementById('portofolio_link').disabled = this.files.length > 0;
                                });
                            
                                document.getElementById('portofolio_link').addEventListener('input', function () {
                                    document.getElementById('portofolio_file').disabled = this.value.trim().length > 0;
                                });
                            </script>
                        </div>
                        
                        
                        
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-dark">Pilih Skill</label>
                    <div class="mb-3">
                        
                        <select id="skills" name="skills[]" class="form-control" multiple required>
                            @foreach($skills as $skill)
                                <option value="{{ $skill->id }}">{{ $skill->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            new Choices('#skills', {
                                removeItemButton: true,
                                placeholder: true,
                                placeholderValue: 'Cari skill...',
                                searchEnabled: true,
                                shouldSort: false,
                            });
                        });
                    </script>
                    
                </div>
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn button-kembali" onclick="showStep(1)">Kembali</button>
                    <button type="button" class="btn button-simpan" onclick="showStep(3)">Selanjutnya</button>
                </div>
            </div>

            <div id="step3-content" class="step-content d-none">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-dark">Posisi Yang Diminati</label>
                            <div class="mb-3">
                                {{-- <label for="skills">Pilih Skill:</label> --}}
                                <select id="positions" name="desired_position" class="form-control" required>
                                    @foreach($positions as $position)
                                        <option value="{{ $position->name }}">{{ $position->name }}</option>
                                    @endforeach
                                </select>
                            </div>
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
                        <div class="mb-3">
                            <label class="form-label text-dark">Posisi Lain Yang Diminati (OPSIONAL)</label>
                            <div class="mb-3">
                                {{-- <label for="skills">Pilih Skill:</label> --}}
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
                            
                                    let anyPositionChoices = new Choices('#anyposition', {
                                        removeItemButton: true,
                                        placeholder: true,
                                        placeholderValue: 'Cari posisi...',
                                        searchEnabled: true,
                                        shouldSort: false,
                                    });
                            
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
                            
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark">Tanggal Ketersediaan</label>
                            <input type="date" name="availability_date" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-dark">Bersedia Relokasi?</label>
                            <select name="willing_to_relocate" class="form-control" required>
                                <option value="1">Ya</option>
                                <option value="0">Tidak</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark">Preferensi Metode Kerja</label>
                            <select name="work_preference" class="form-control" required>
                                <option value="Remote">Remote</option>
                                <option value="Onsite">Onsite</option>
                                <option value="Both">Keduanya</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark">Gaji yang diharapkan</label>
                            <select name="expected_salary" class="form-control" required>
                                <option value="4">4-7 juta</option>
                                <option value="8">8-12 juta</option>
                                <option value="13">13-16 juta</option>
                                <option value="17">17-20 juta</option>
                                <option value="20">Di atas 20 juta</option>
                            </select>
                        </div>
                        
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn button-kembali" onclick="showStep(2)">Kembali</button>
                    <button type="button" class="btn button-simpan" onclick="showStep(4)">Selanjutnya</button>
                </div>
            </div>

            <div id="step4-content" class="step-content d-none">
                <div class="text-center">
                    <h4 class="fw-bold text-dark">Review dan Simpan</h4>
                    <p>Pastikan semua data yang Anda masukkan sudah benar sebelum menyimpan.</p>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Tanggal Lahir:</strong> <span id="review-birthDate"></span></p>
                        <p><strong>Status:</strong> <span id="review-maritalStatus"></span></p>
                        <p><strong>Phone/WhatsApp:</strong> <span id="review-phone"></span></p>
                        <p><strong>Provinsi:</strong> <span id="review-province"></span></p>
                        <p><strong>Kota:</strong> <span id="review-city"></span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Pendidikan:</strong> <span id="review-education"></span></p>
                        <p><strong>Jurusan:</strong> <span id="review-major"></span></p>
                        <p><strong>Universitas:</strong> <span id="review-university"></span></p>
                        <p><strong>Tahun Pengalaman:</strong> <span id="review-works_experience"></span></p>
                        <p><strong>CV:</strong> <span id="review-cv"></span></p>
                        <p><strong>Portofolio:</strong> <span id="review-portofolio"></span></p>
                        <p><strong>Posisi yang Diinginkan:</strong> <span id="review-desired_position"></span></p>
                        <p><strong>Posisi Lain yang Diminati:</strong> <span id="review-other_interested_positions"></span></p>
                        <p><strong>Tanggal Ketersediaan:</strong> <span id="review-availability_date"></span></p>
                        <p><strong>Bersedia Relokasi:</strong> <span id="review-willing_to_relocate"></span></p>
                        <p><strong>Preferensi Metode Kerja:</strong> <span id="review-work_preference"></span></p>
                        <p><strong>Gaji yang Diharapkan:</strong> <span id="review-expected_salary"></span></p>
                        <p><strong>Skill:</strong> <span id="review-skills"></span></p>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn button-kembali" onclick="showStep(3)">Kembali</button>
                    <button type="submit" class="btn button-simpan">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function validateStep(step) {
        let isValid = true;
        const stepContent = document.getElementById(`step${step}-content`);
        const requiredFields = stepContent.querySelectorAll('[required]');

        // Validasi hanya untuk field yang memiliki atribut "required"
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('is-invalid'); // Tambahkan kelas untuk menandai input tidak valid
            } else {
                field.classList.remove('is-invalid'); // Hapus tanda jika input valid
            }
        });

        if (!isValid) {
            alert('Harap isi semua data yang diperlukan sebelum melanjutkan.');
        }

        return isValid;
    }

    function showStep(step) {
        // Validasi langkah sebelumnya sebelum melanjutkan
        if (step > 1 && !validateStep(step - 1)) {
            return;
        }

        // Sembunyikan semua langkah
        for (let i = 1; i <= 4; i++) {
            document.getElementById('step' + i).classList.remove('active');
            document.getElementById('step' + i + '-content').classList.add('d-none');
        }

        // Tampilkan langkah yang dipilih
        document.getElementById('step' + step).classList.add('active');
        document.getElementById('step' + step + '-content').classList.remove('d-none');

        // Jika langkah ke-4, tampilkan data untuk review
        if (step === 4) {
    document.getElementById('review-birthDate').innerText = document.querySelector('input[name="birthDate"]').value;
    document.getElementById('review-maritalStatus').innerText = document.querySelector('select[name="Statustalent"]').value;
    document.getElementById('review-phone').innerText = document.querySelector('input[name="phone"]').value;
    document.getElementById('review-province').innerText = document.querySelector('select[name="province"] option:checked').text;
    document.getElementById('review-city').innerText = document.querySelector('select[name="city"] option:checked').text;
    document.getElementById('review-education').innerText = document.querySelector('select[name="education"]').value;
    document.getElementById('review-major').innerText = document.querySelector('input[name="major"]').value;
    document.getElementById('review-university').innerText = document.querySelector('select[name="university"]').value;
    document.getElementById('review-works_experience').innerText = document.querySelector('select[name="works_experience"]').value;
    document.getElementById('review-cv').innerText = document.querySelector('input[name="cv"]').value.split('\\').pop();

    // Tambahkan logika untuk portofolio
    const portofolioFile = document.querySelector('input[name="portofolio_file"]').value.split('\\').pop();
    const portofolioLink = document.querySelector('input[name="portofolio_link"]').value;

    if (portofolioFile) {
        document.getElementById('review-portofolio').innerText = portofolioFile;
    } else if (portofolioLink) {
        document.getElementById('review-portofolio').innerText = portofolioLink;
    } else {
        document.getElementById('review-portofolio').innerText = 'Tidak ada portofolio';
    }

    document.getElementById('review-desired_position').innerText = document.querySelector('select[name="desired_position"]').value;
    document.getElementById('review-other_interested_positions').innerText = Array.from(document.querySelectorAll('select[name="other_interested_positions[]"] option:checked')).map(option => option.text).join(', ');
    document.getElementById('review-availability_date').innerText = document.querySelector('input[name="availability_date"]').value;
    document.getElementById('review-willing_to_relocate').innerText = document.querySelector('select[name="willing_to_relocate"]').value === '1' ? 'Ya' : 'Tidak';
    document.getElementById('review-work_preference').innerText = document.querySelector('select[name="work_preference"]').value;
    document.getElementById('review-expected_salary').innerText = document.querySelector('select[name="expected_salary"]').value;

    let skills = Array.from(document.querySelectorAll('select[name="skills[]"] option:checked')).map(option => option.text).join(', ');
    document.getElementById('review-skills').innerText = skills;
}
    }
</script>
@endsection