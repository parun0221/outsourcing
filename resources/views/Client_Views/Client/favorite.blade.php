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
            <a href="/favorite-employee" class="reset-link text-decoration-none d-flex align-items-center">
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

    fetch(`/favorites/filter?${params.toString()}`)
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
      
    
      

        {{-- Tempat tampil data --}}
        <div id="main-content">
            @include('Client_views.partials.filtered-employees', ['employees' => $employees])
        </div>
    </div>

</div>


@endsection

