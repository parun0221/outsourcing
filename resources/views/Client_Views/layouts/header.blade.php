{{-- navbar start --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
    

    @php
    use Illuminate\Support\Facades\Auth;
    use App\Models\LeaveRequest;
    use App\Models\WeeklyReport;

    $user = Auth::user();
    $pendingLeaves = collect();
    $unverifiedReports = collect();

if ($user->role === 'customer' && $user->customer) {
    $customerEmployees = $user->customer->customerEmployees;

    if ($customerEmployees && $customerEmployees->count() > 0) {
        $customeremployee_ids = $customerEmployees->pluck('id');

        $pendingLeaves = LeaveRequest::whereIn('customer_employee_id', $customeremployee_ids)
                            ->where('status', 'pending')
                            ->get();

        $unverifiedReports = WeeklyReport::whereIn('customer_employee_id', $customeremployee_ids)
                                ->where('is_verified', 0)
                                ->get();
    }
}


    $totalNotifications = $pendingLeaves->count() + $unverifiedReports->count();
@endphp
@can('isCustomer', Auth::user()) 
    <div  class="container" style="max-width: 1200px; margin: 0 auto;">
        <a href="/dashboard" class="navbar-brand fw-bold">TALMAS</a>
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
        </button>           
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">Talent</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('favorite-employee') ? 'active' : '' }}" href="/favorite-employee">Favorite</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('customer-request') ? 'active' : '' }}" href="/customer-request">Request</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('show-employee') ? 'active' : '' }}" href="/show-employee">Karyawan</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Untuk Perusahaan</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Layanan Perusahaan</a></li>
                    </ul>
                </li>
                

                <li class="nav-item dropdown position-relative">
                    <a class="nav-link dropdown-toggle" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-bell fs-5"></i>
                        @if($totalNotifications > 0)
                            <span class="notification-badge badge bg-danger rounded-pill">
                                {{ $totalNotifications }}
                            </span>
                        @endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="notificationDropdown" style="min-width: 270px;">
                        @forelse($pendingLeaves as $leave)
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="/config-employee/leave/{{ $leave->customeremployee->id }}">
                                    <i class="fa fa-calendar-alt text-warning"></i>
                                    <div>
                                        <div>Cuti: {{ $leave->customeremployee->employee->user->name ?? 'Karyawan' }}</div>
                                        <small class="text-muted">{{ $leave->created_at->diffForHumans() }}</small>
                                    </div>
                                </a>
                            </li>
                        @empty
                        @endforelse

                        @forelse($unverifiedReports as $report)
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="/config-employee/report/{{ $report->customeremployee->id }}">
                                    <i class="fa fa-file-alt text-info"></i>
                                    <div>
                                        <div>Laporan: {{ $report->customeremployee->employee->user->name ?? 'Karyawan' }}</div>
                                        <small class="text-muted">{{ $report->created_at->diffForHumans() }}</small>
                                    </div>
                                </a>
                            </li>
                        @empty
                        @endforelse

                        @if($totalNotifications == 0)
                            <li>
                                <span class="dropdown-item text-muted text-center">Tidak ada notifikasi</span>
                            </li>
                        @endif
                    </ul>
                </li>


            </ul>

    <div class="profile-bar" style="position: relative;">
            <a href="#" class="dropdown-bar-toggle" id="profile-bar-btn">
                <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : asset('/images/gambar.png') }}"
                    alt="Profile Image" class="profile-bar-img">
            </a>
            
            <div class="profile-bar-menu" id="profile-bar-menu">
                        <div class="contact-bar-card">
            <div class="card-bar-header">
                <!-- Replace with your actual profile image URL -->
                <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : asset('/images/gambar.png') }}"
                    alt="Profile Image" class="profile-bar-img">
                <div class="card-bar-info">
                    <h2>{{ Auth::user()->name }}</h2>
                    <p>{{ Auth::user()->role }}</p>
                </div>
            </div>

            <div class="card-bar-details">
                <p><i class="fa fa-phone"></i> {{ Auth::user()->phone_number ? Auth::user()->phone_number : 'Phone Number tidak tersedia' }}</</p>
                {{-- @can('isAdmin', Auth::user()) --}}
                <p><i class="fa fa-envelope"></i>
                    {{ Auth::user()->email ? Auth::user()->email : 'Email tidak tersedia' }}</p>


                {{-- @can('isCustomer', Auth::user()) --}}
                <p><i class="fa fa-envelope"></i>
                    {{ Auth::user()->address ? Auth::user()->address : 'Alamat tidak tersedia' }}</p>

            </div>

            <div class="card-bar-actions">
                <a href="/profile" class="btn-edit-profile"><i class="fa fa-user"></i> Edit Profil</a>
                <a href="" class="btn-change-password" data-bs-toggle="modal" data-bs-target="#passwordForm"><i
                        class="fa fa-key"></i> Ubah Password</a>
                <a href="/logout" class="btn-logout"><i class="fa fa-sign-out"></i> Logout</a>
            </div>

            </div>
                
        </div>
    </div>

    
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('profile-bar-btn');
        const profileMenu = document.getElementById('profile-bar-menu');

        toggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            profileMenu.classList.toggle('show'); // Tambahkan class show
        });

        // Optional: klik di luar dropdown untuk menutup
        document.addEventListener('click', function (e) {
            if (!toggleBtn.contains(e.target) && !profileMenu.contains(e.target)) {
                profileMenu.classList.remove('show');
            }
        });
    });
</script>


        </div>
        
    </div>
@endcan
    
</nav>
{{-- navbar end --}}

<div class="modal fade" id="passwordForm" tabindex="-1" aria-labelledby="passwordFormLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="passwordFormLabel">Ganti Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="passwordChangeForm" method="POST" action="/user/newpassword">
                    @csrf
                    <div class="mb-3">
                        <label for="currentPassword" class="form-label">Password Sekarang</label>
                        <input type="password" class="form-control" id="currentPassword" name="current_password"
                            required>
                        <div id="currentPasswordError" class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="newPassword" class="form-label">Password Baru</label>
                        <input type="password" class="form-control" id="newPassword" name="new_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="confirmPassword"
                            name="new_password_confirmation" required>
                        <div id="confirmPasswordError" class="invalid-feedback"></div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>
    
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#passwordChangeForm').on('submit', function(e) {
            e.preventDefault();

            console.log("Form submitted via AJAX"); // Debug log untuk cek preventDefault

            // Reset feedback
            $('#currentPasswordError').text('');
            $('#confirmPasswordError').text('');
            $('#currentPassword').removeClass('is-invalid');
            $('#confirmPassword').removeClass('is-invalid');

            $.ajax({
                url: "/user/newpassword",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    // Tampilkan pesan sukses, bisa disesuaikan dengan kebutuhan
                    alert("Password berhasil diperbarui");
                    $('#passwordForm').modal('hide');
                },
                error: function(xhr) {
                    // Tangani error validasi
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        if (errors.current_password) {
                            $('#currentPasswordError').text(errors.current_password[0]);
                            $('#currentPassword').addClass('is-invalid');
                        }
                        if (errors.new_password) {
                            $('#confirmPasswordError').text(errors.new_password[0]);
                            $('#confirmPassword').addClass('is-invalid');
                        }
                    }
                }
            });
        });
    });
</script>