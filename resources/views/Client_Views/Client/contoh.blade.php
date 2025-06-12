@extends('Client_views.layouts.main')

@section('User', 'active')

{{-- @section('sidebar')
  @include('Client_views.sidebar')
@endsection --}}


@section('content')
<div class="d-flex gap-4 px-3" style="min-height: 80vh;">

    {{-- Sisi 1 - Sidebar --}}
    <div class="sisi1 border p-3 rounded" style="width: 300px;">
        <div class="filter-header d-flex justify-content-between align-items-center">
            <span class="fw-bold">Filter</span>
            <a href="/dashboard" class="reset-link text-decoration-none d-flex align-items-center">
                <img src="/images/reset.png" alt="Reset" class="reset-icon me-1">
                <span>Reset</span>
            </a>
        </div>

        {{-- <div class="search-box mt-3 position-relative">
            <img src="/images/search.png" alt="Search" class="search-icon position-absolute" style="top: 10px; left: 10px;">
            <input type="text" placeholder="Cari berdasarkan Nama, Posisi..." id="search" class="form-control ps-5">
        </div> --}}

        <div class="filter-section mt-4">
            <p class="filter-title fw-semibold">Skill</p>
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

        <div class="filter-section mt-4">
            <p class="filter-title fw-semibold">Pengalaman</p>
            <select id="experience" class="form-control">
                <option value="">Pilih Rentang Pengalaman</option>
                <option value="1">Kurang dari 1 tahun</option>
                <option value="3">1-3 tahun</option>
                <option value="5">4-5 tahun</option>
                <option value="7">Lebih dari 5 tahun</option>
            </select>
        </div>

        <div class="filter-section mt-4">
          <p class="filter-title fw-semibold">Preferensi</p>
          <select id="work_preference" class="form-control">
              <option value="">Preferensi Kerja</option>
              <option value="Remote">Remote</option>
              <option value="Onsite">Onsite</option>
              <option value="Both">Keduanya</option>
          </select>
      </div>

      <div class="filter-section mt-4">
        <p class="filter-title fw-semibold">Pendidikan</p>
        <select id="education" class="form-control">
            <option value="">Pilih Pendidikan</option>
            <option value="1">D3</option>
            <option value="2">S1</option>
            <option value="3">S2</option>
            <option value="4">S3</option>
        </select>
      </div>


      <div class="filter-section mt-4">
        <p class="filter-title fw-semibold">Kab/Kota</p>
        <select id="cities" name="city" class="form-control">
          <option value="">Pilih Kab/Kota</option>
          @foreach($cities as $city)
              <option value="{{ $city }}">{{ $city }}</option>
          @endforeach
        </select>
      </div>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
          new Choices('#cities', {
              removeItemButton: true,
              placeholder: true,
              placeholderValue: 'Cari Kab/Kota...',
              searchEnabled: true,
              shouldSort: false,
          });
      });
    </script>

    </div>

    {{-- Script Choices dan Filter --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {
    // const searchInput = document.querySelector('input[placeholder="Cari berdasarkan Nama, Posisi..."]');
    const expSelect = document.getElementById('experience');
    const preferenceSelect = document.getElementById('work_preference');
    const educationSelect = document.getElementById('education');
    const skillsSelect = document.getElementById('skills');
    const citiesSelect = document.getElementById('cities'); // Tambahkan elemen Kab/Kota

    function fetchData(page = 1) {
    const selectedSkills = Array.from(skillsSelect.selectedOptions).map(opt => opt.value);
    const experience = expSelect.value;
    const preference = preferenceSelect.value;
    const education = educationSelect.value;
    const city = citiesSelect.value;

    const params = new URLSearchParams();
    if (experience) params.append('experience', experience);
    if (preference) params.append('preference', preference);
    if (education) params.append('education', education);
    if (city) params.append('city', city);
    selectedSkills.forEach(skill => params.append('skills[]', skill));
    params.append('page', page); // Tambahkan parameter halaman

    fetch(`/filter?${params.toString()}`)
        .then(response => response.text())
        .then(html => {
            document.querySelector('#main-content').innerHTML = html;

            // Tambahkan event listener untuk navigasi pagination
            document.querySelectorAll('.pagination a').forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const url = new URL(this.href);
                    const page = url.searchParams.get('page');
                    fetchData(page);
                });
            });
        });
}

      // Event listener untuk semua filter
      // searchInput.addEventListener('input', fetchData);
      expSelect.addEventListener('change', fetchData);
      preferenceSelect.addEventListener('change', fetchData);
      educationSelect.addEventListener('change', fetchData);
      skillsSelect.addEventListener('change', fetchData);
      citiesSelect.addEventListener('change', fetchData); 
    });
    </script>
    

    {{-- Sisi 2 - Konten Utama --}}
    <div class="sisi2 flex-grow-1">
      <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#customerRequestModal" id="openModalButton">
        + Buat Permintaan Baru
    </button>
  
    <script>
      let modalChoicesInstance = null;
      let modalCityChoicesInstance = null;
    
      document.addEventListener('DOMContentLoaded', function () {
        const openModalButton = document.getElementById('openModalButton');
        const modal = document.getElementById('customerRequestModal');
    
        openModalButton.addEventListener('click', function () {
          const sidebarSkills = document.getElementById('skills');
          const sidebarExperience = document.getElementById('experience').value;
          const sidebarPreference = document.getElementById('work_preference').value;
          const sidebarEducation = document.getElementById('education').value;
          const sidebarCity = document.getElementById('cities').value;
    
          const modalSkills = document.getElementById('modal-skills');
          const modalExperience = document.getElementById('modal-experience');
          const modalPreference = document.getElementById('modal-preference');
          const modalEducation = document.getElementById('modal-education');
          const modalCity = document.getElementById('modal-city');
    
          // Reset semua opsi di modal-skills
          Array.from(modalSkills.options).forEach(opt => opt.selected = false);
          Array.from(sidebarSkills.selectedOptions).forEach(sidebarOpt => {
            const modalOpt = Array.from(modalSkills.options).find(opt => opt.value === sidebarOpt.value);
            if (modalOpt) modalOpt.selected = true;
          });
    
          // Set value untuk select lainnya
          modalExperience.value = sidebarExperience;
          modalPreference.value = sidebarPreference;
          modalEducation.value = sidebarEducation;
          modalCity.value = sidebarCity;
    
          // Destroy & inisialisasi ulang Choices (skill)
          if (modalChoicesInstance) {
            modalChoicesInstance.destroy();
          }
          modalChoicesInstance = new Choices(modalSkills, {
            removeItemButton: true,
            placeholderValue: 'Pilih skill...',
            searchEnabled: true,
          });
          modalChoicesInstance.setChoiceByValue(
            Array.from(sidebarSkills.selectedOptions).map(opt => opt.value)
          );
    
          // Destroy & inisialisasi ulang Choices (city)
          if (modalCityChoicesInstance) {
            modalCityChoicesInstance.destroy();
          }
          modalCityChoicesInstance = new Choices(modalCity, {
            removeItemButton: true,
            placeholderValue: 'Pilih Kab/Kota...',
            searchEnabled: true,
          });
          modalCityChoicesInstance.setChoiceByValue([sidebarCity]);
        });
    
        // Event saat modal ditutup
        modal.addEventListener('hidden.bs.modal', function () {
          // Reset semua value
          const inputs = modal.querySelectorAll('input, select');
          inputs.forEach(input => {
            if (input.multiple || input.type === 'select-multiple' || input.type === 'select-one') {
              Array.from(input.options).forEach(opt => opt.selected = false);
            } else {
              input.value = '';
            }
          });
    
          // Destroy instance Choices.js
          if (modalChoicesInstance) {
            modalChoicesInstance.destroy();
            modalChoicesInstance = null;
          }
          if (modalCityChoicesInstance) {
            modalCityChoicesInstance.destroy();
            modalCityChoicesInstance = null;
          }
        });
      });
    </script>
    
      

        {{-- Tempat tampil data --}}
        <div id="main-content">
           {{-- Session Alert --}}
            @foreach (['success', 'warning', 'error'] as $type)
                @if (session($type))
                    <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                        {{ session($type) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            @endforeach
            
            @include('Client_views.partials.filtered-employees', ['employees' => $employees])
        </div>
    </div>

</div>


{{-- MODAL UNTUK REQUEST BARU --}}


<div class="modal fade" id="customerRequestModal" tabindex="-1" aria-labelledby="customerRequestModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="{{ route('customer-makerequest') }}" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="customerRequestModalLabel">Buat Permintaan Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">

           {{-- Posisi Diminati --}}
           <div class="row mb-3 align-items-center">
            <div class="col-md-6">
              <label class="form-label text-dark">Posisi yang Dibutuhkan</label>
              <select id="anyposition" name="interested_positions[]" class="form-control" multiple>
                @foreach($positions as $position)
                  <option value="{{ $position->name }}">{{ $position->name }}</option>
                @endforeach
              </select>
            </div>
            <script>
              document.addEventListener('DOMContentLoaded', function () {
                new Choices('#anyposition', {
                  removeItemButton: true,
                  placeholderValue: 'Pilih posisi...',
                  searchEnabled: true,
                });
              });
            </script>
              
            
              <div class="col-md-5">
                <label class="form-label text-dark">Kab/Kota</label>
                <select class="modal-city" id="modal-city" name="city" class="form-control" required>
                  @foreach($cities as $city)
                    <option value="{{ $city }}">{{ $city }}</option>
                  @endforeach
                </select>
                
              </div>
          </div>

           

          {{-- Skills --}}
          <div class="row mb-3 align-items-center">
            <div class="col-md-6">
              <label class="form-label text-dark">Skill</label>
              <select data-modal-skills id="modal-skills" name="skills[]" class="form-control" multiple required>
                @foreach($skills as $skill)
                  <option value="{{ $skill->id }}">{{ $skill->name }}</option>
                @endforeach
              </select>
              
            </div>
            <div class="col-md-3">
              <label class="form-label text-dark">Prioritas</label>
              <select name="priorities[skills]" class="form-control" required>
                <option value="1">Rendah</option>
                <option value="2">Sedang</option>
                <option value="3">Tinggi</option>
              </select>
            </div>
          </div>

          {{-- Pengalaman --}}
          <div class="row mb-3 align-items-center">
            <div class="col-md-6">
              <label class="form-label text-dark">Pengalaman</label>
              <select id="modal-experience" name="experience" class="form-control" required>
                <option value="">Pilih Rentang Pengalaman</option>
                <option value="1">Kurang dari 1 tahun</option>
                <option value="3">1-3 tahun</option>
                <option value="5">4-5 tahun</option>
                <option value="7">Lebih dari 5 tahun</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label text-dark">Prioritas</label>
              <select name="priorities[experience]" class="form-control" required>
                <option value="1">Rendah</option>
                <option value="2">Sedang</option>
                <option value="3">Tinggi</option>
              </select>
            </div>
          </div>

          {{-- Preferensi Kerja --}}
          <div class="row mb-3 align-items-center">
            <div class="col-md-6">
              <label class="form-label text-dark">Preferensi Kerja</label>
              <select id="modal-preference" name="work_preference" class="form-control" required>
                <option value="">Pilih Preferensi</option>
                <option value="Remote">Remote</option>
                <option value="Onsite">Onsite</option>
                <option value="Both">Keduanya</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label text-dark">Prioritas</label>
              <select name="priorities[preference]" class="form-control" required>
                <option value="1">Rendah</option>
                <option value="2">Sedang</option>
                <option value="3">Tinggi</option>
              </select>
            </div>
          </div>

          {{-- Pendidikan --}}
          <div class="row mb-3 align-items-center">
            <div class="col-md-6">
              <label class="form-label text-dark">Pendidikan</label>
              <select id="modal-education" name="education" class="form-control" required>
                <option value="">Pilih Pendidikan</option>
                <option value="1">D3</option>
                <option value="2">S1</option>
                <option value="3">S2</option>
                <option value="4">S3</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label text-dark">Prioritas</label>
              <select name="priorities[education]" class="form-control" required>
                <option value="1">Rendah</option>
                <option value="2">Sedang</option>
                <option value="3">Tinggi</option>
              </select>
            </div>
          </div>          
        </div>
        
        <div class="modal-footer">
          <button type="submit" name="action" value="preview" class="btn btn-secondary">Preview</button>
          <button type="submit" name="action" value="submit" class="btn btn-primary">Submit</button>
      
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>


@endsection

