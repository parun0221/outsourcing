<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="TALMAS: Talent Management System - Manage your talent efficiently with our comprehensive platform.">
    <meta name="keywords" content="talent management, employee management, HR system, recruitment, performance evaluation">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/style3.css">

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
 

    <title>TALMAS: Talent Manajement System</title>

    
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

{{-- Tambahkan ini sebelum </body> --}}

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>


</head>
<body>
    <!-- Animasi Loading -->
    <div id="loading-screen">
        <div class="loader"></div>
    </div>
    @include('Client_views.layouts.header')

    <button class="filter-button" onclick="toggleSidebar()">
        <img src="/images/filter.png" alt="Filter" class="filter-icon">
        Filter
    </button>
    <div class="overlay" onclick="toggleSidebar()"></div>
    
    <div class="container">
        @if(View::hasSection('sidebar'))
             @yield('sidebar')
        @endif
    
        <main class="main-content">
            <section class="content-section" style="margin-top: 70px">
                @yield('content')
            </section>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        feather.replace();
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
        let sidebar = document.querySelector(".sidebar");
        let overlay = document.querySelector(".overlay");
        let filterButton = document.querySelector(".filter-button");

        function toggleSidebar() {
            let isOpen = sidebar.classList.contains("show");

            if (isOpen) {
                sidebar.classList.remove("show");
                overlay.classList.remove("show");
            } else {
                sidebar.classList.add("show");
                overlay.classList.add("show");
            }
        }

        // Tampilkan sidebar saat tombol filter diklik (hanya di mobile)
        filterButton.addEventListener("click", function () {
            if (window.innerWidth <= 768) {
                toggleSidebar();
            }
        });

        // Tutup sidebar jika klik di luar (hanya di mobile)
        overlay.addEventListener("click", function () {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove("show");
                overlay.classList.remove("show");
            }
        });

            // Pastikan sidebar tetap terbuka di desktop
            window.addEventListener("resize", function () {
                if (window.innerWidth > 768) {
                    sidebar.classList.remove("show");
                    overlay.classList.remove("show");
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function () {
            setTimeout(() => {
                document.getElementById("loading-screen").classList.add("hidden");
            }, 1000); // Delay 1 detik untuk efek smooth
        });

    </script>
</body>
</html>