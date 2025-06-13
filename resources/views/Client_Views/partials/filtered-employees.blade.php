{{-- filepath: d:\DEV\1.MAGANG\perfor-manage\resources\views\Client_Views\partials\filtered-employees.blade.php --}}
@foreach ($employees as $employee)
  <div class="talent-card">

        @if (Auth::user()->customer->favoriteEmployees->contains($employee->id))
            <form action="{{ route('favorite.remove', $employee->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button>Hapus dari Favorit</button>
            </form>
        @else
            <form action="{{ route('favorite.add', $employee->id) }}" method="POST">
                @csrf
                <button>Tambahkan ke Favorit</button>
            </form>
        @endif
    <!-- Content Wrapper -->
    <div class="talent-content">
      <!-- Kolom Kiri (Profile Picture) -->
      <div class="talent-avatar">
        <img src="{{ $employee->user->profile_photo ? asset('storage/' . $employee->user->profile_photo) : '/images/gambar2.png' }}" alt="User Avatar">
        <!-- Ikon LinkedIn -->
        <a href="{{ $employee->preference->linkedin_url ?? '#' }}" target="_blank" class="linkedin-icon">
          <img src="/images/linkedin.png" alt="LinkedIn">
        </a>
      </div>

      <!-- Kolom Tengah -->
      <div class="talent-main">
        <div class="talent-name-access">
          <h4>{{ $employee->user->name }}</h4>
          <p>{{ ucfirst($employee->status) }}</p>
        </div>

        <div class="talent-details">
          <p class="job-title">{{ $employee->preference->desired_position ?? 'N/A' }}</p>
          <div class="skills">
            @foreach ($employee->skills as $skill)
              <span>{{ $skill->name }}</span>
            @endforeach
          </div>
          <div class="talent-experience">
            <p>{{ $employee->employeeInfo->experience ?? 'No experience provided.' }}</p>
          </div>
        </div>
      </div>

      <!-- Kolom Kanan -->
      <div class="talent-info">
        <p class="available">
          {{ $employee->preference->availability_status ?? 'Status tidak tersedia' }} · 
          <span>{{ $employee->preference->availability_date ?? 'Siap untuk wawancara' }}</span>
        </p>
        <p>{{ $employee->employeeInfo->city ?? 'Lokasi tidak tersedia' }}</p>
        <p>{{ $employee->preference->work_preference ?? 'Preferensi kerja tidak tersedia' }}</p>
        <p>{{ $employee->employeeInfo->works_experience ?? 'Pengalaman tidak tersedia' }}</p>
        <p>{{ $employee->employeeInfo->university ?? 'Universitas tidak tersedia' }} · {{ $employee->employeeInfo->major ?? 'Jurusan tidak tersedia' }}</p>
      </div>
    </div>

    <!-- Footer -->
<!-- Footer -->
<div class="talent-footer">
  <!-- Tombol detail -->
  <a href="/customer-employee/{{ $employee->id }}" class="btn button-view me-1" title="Detail">
    <i class="align-middle" style="margin-bottom: 2px" data-feather="eye" width="18" height="18"></i>
  </a>

  <!-- Tombol WhatsApp -->
  @php
      $namaTalent = $employee->user->name;
      $idTalent = $employee->id;
      $namaClient = Auth::user()->name;
      $idClient = Auth::user()->customer->id;
      $pesan = urlencode("Halo Selamat Siang, saya  $namaClient (ID: $idClient), saya tertarik dengan profil $namaTalent (ID: $idTalent) di TALMAS. Boleh berdiskusi lebih lanjut?");
  @endphp

  
    <a href="https://wa.me/6281361948762?text={{ $pesan }}" class="btn button-wa" target="_blank" title="Hubungi via WhatsApp">
      <i class="align-middle" data-feather="message-circle" width="18" height="18"></i>
    </a>
  
</div>

  </div>
@endforeach

{{-- Tambahkan navigasi pagination --}}
<div class="pagination-wrapper">
  {{ $employees->links() }}
</div>