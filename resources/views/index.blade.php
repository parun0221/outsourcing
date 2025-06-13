<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
    <title>TALMAS: Talent Manajement System</title>
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container" style="max-width: 1200px; margin: 0 auto;">
            <span class="navbar-brand fw-bold">TALMAS</span>
            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>           
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Lowongan</a>
                    </li>                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Untuk Jobseeker</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Tips Karir</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Panduan Karir</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Artikel Karir</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Untuk Perusahaan</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Layanan Perusahaan</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Paket</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Paket Langganan</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="/login" class="tombol-login">Masuk</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-sm" style="margin-top: 120px">
        <div class="row align-items-center">
            <!-- Bagian Kiri (Teks dan Tombol) -->
            <div class="col-md-6">
                <div class="d-flex align-items-center">
                    <h4 class="text-brand fw-bold">Talent Management System</h4>
                </div>
                <h1 class="fw-bold">Talent Pool, Performance Management</h1>
                <p class="text-muted">Jaringan Profesional dan Pengelolaan Talenta dalam Satu Platform.</p>
                <p>TALMAS membantu Anda mengelola kinerja tim secara efektif dan membangun talent pool berkualitas. Temukan peluang kerja, optimalkan pengelolaan talenta, dan dorong pertumbuhan karier dalam satu ekosistem profesional.</p>
                <a href="/register" class="tombol">Daftarkan Dirimu</a>
                <a 
                href="https://wa.me/6281361948762?text=Saya%20berminat%20untuk%20bekerja%20sama%20dengan%20Anda" 
                class="tombol wa-button" 
                target="_blank" 
                rel="noopener noreferrer"
                >
                <img src="https://img.icons8.com/color/24/000000/whatsapp--v1.png" alt="WhatsApp" style="vertical-align:middle; margin-right:8px;">
                Daftar Sebagai Client
                </a>


            </div>
    
            <!-- Bagian Kanan (Gambar Ilustrasi) -->
            <div class="col-md-6 text-center">
                <img src="/images/gambar2.png" alt="Ilustrasi" class="img-responsive">
            </div>
        </div>
    </div>
    
    <div class="container-sm" style="margin-top: 120px">
        <div class="text-center section-title mb-4">
            <h2><span>Bangun Karier Impianmu</span></h2>
            <p>Jadilah talenta unggulan! Pilih program terbaik kami dan tingkatkan keterampilan untuk meraih sukses dalam kariermu!</p>
        </div>
        
        <div class="row g-3"> 
            <div class="col-md-6 d-flex">
                <div class="custom-card card-talen">
                    <div class="icon"><i data-feather="users" style="color: #7f22f8;"></i></div>
                    <div class="text-content">
                        <h4 style="margin-top: 20px">Talent Pool</h4>
                        <p>Kelola dan kembangkan talenta terbaik dengan sistem terintegrasi, dan Temukan kandidat potensial!</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 d-flex">
                <div class="custom-card card-peform">
                    <div class="icon"><i data-feather="bar-chart-2" style="color: #0b6ee7;"></i></div>
                    <div class="text-content">
                        <h4 style="margin-top: 20px">Performance Management</h4>
                        <p>Optimalkan kinerja tim dengan evaluasi berbasis data. Pantau, analisis, dan tingkatkan produktivitas!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="container-info py-5">
        <h2 class="text-center fw-bold" style="color: white">Susah Cari Kerja?</h2>
        <p class="text-center" style="color: white">Mau tahu kendala yang sering bikin orang kesulitan dapat kerja? Lihat checklist-nya di sini!</p>
    
        <div class="row justify-content-center">
            <div class="col-md-5 d-flex">
                <div class="info-card skill-matang">
                    <div class="info-header">
                        <h5>Skill yang Belum Matang</h5>
                    </div>
                    <ul>
                        <li>Keterampilan teknis kamu masih kurang oke untuk pekerjaan impianmu.</li>
                        <li>Soft skills, seperti komunikasi dan teamwork, masih perlu diupdate lagi!</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-5 d-flex">
                <div class="info-card pengalaman-minim">
                    <div class="info-header">
                        <h5>Pengalaman Kerja Minim</h5>
                    </div>
                    <ul>
                        <li>Belum punya pengalaman yang relevan atau cukup.</li>
                        <li>Gak sempat magang atau ikut proyek yang bisa diceritakan di portofolio.</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-5 d-flex">
                <div class="info-card pendidikan-trusted">
                    <div class="info-header">
                        <h5>Pendidikan Kurang Trusted!</h5>
                    </div>
                    <ul>
                        <li>Track record pendidikan kamu mungkin belum sesuai dengan requirement kerja.</li>
                        <li>Apa yang kamu pelajari gak nyambung sama yang dibutuhin industri.</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-5 d-flex">
                <div class="info-card network-terbatas">
                    <div class="info-header">
                        <h5>Network Profesional Terbatas</h5>
                    </div>
                    <ul>
                        <li>Belum punya banyak koneksi di industri yang diinginkan.</li>
                        <li>Gak punya mentor atau orang berpengalaman yang bisa membantu.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container-logo py-1">
        <div class="d-flex align-items-center justify-content-center my-2 mt-3">
            <div class="border-purple"></div>
            <h5 class="mx-3 text-purple">Clients & Hiring Partners</h5>
            <div class="border-purple"></div>
        </div>
        <div class="row justify-content-center mb-0">
            <div class="col-md-10">
                <div class="d-flex flex-wrap justify-content-center company-grid mt-0">
                    <a href="https://bkad.bandungkab.go.id/" target="_blank"><img src="/images/kab.png" class="company-logo kab"></a>
                    <a href="https://www.neuronworks.co.id/" target="_blank"><img src="/images/neuron.png" class="company-logo neuron"></a>
                    <a href="https://www.motiolabs.com/" target="_blank"><img src="/images/motio.png" class="company-logo motio"></a>
                    <a href="https://www.instagram.com/telkom.corpu/" target="_blank"><img src="/images/tc.png" class="company-logo tc"></a>
                    <a href="https://telkomschools.sch.id/" target="_blank"><img src="/images/school.png" class="company-logo school"></a>
                    <a href="https://kampusmerdeka.kemdikbud.go.id/" target="_blank"><img src="/images/merdeka.png" class="company-logo merdeka"></a>
                    <a href="https://www.telkom.co.id/sites" target="_blank"><img src="/images/ti.png" class="company-logo ti"></a>
                    <a href="https://www.pegadaian.co.id/" target="_blank"><img src="/images/pegadaian.png" class="company-logo pegadaian"></a>
                    <a href="https://peruridigit.co.id/" target="_blank"><img src="/images/peruri.png" class="company-logo peruri"></a>
                    <a href="https://www.telin.net/" target="_blank"><img src="/images/telin.png" class="company-logo telin"></a>
                </div>
            </div>
        </div>
    </div>


    <footer class="footer">
        <div class="container container-contact  mt-2">
            <div class="row">
                <!-- Kolom Website -->
                <div class="col-md-4">
                    <h5>Company</h5>
                    <ul>
                        <li><a href="https://jagooit.com/" target="_blank">PT Jago Talenta (JagooIT)</a></li>
                    </ul>
                </div>
    
                <!-- Kolom Sosial Media -->
                <div class="col-md-4">
                    <h5>Follow US</h5>
                    <div class="social-icons">
                        <a href="https://www.instagram.com/jagooit/" target="_blank">
                            <img src="/images/instagram.png" alt="Instagram">
                        </a>
                        <a href="https://www.linkedin.com/company/pt-jago-talenta-indonesia" target="_blank">
                            <img src="/images/linkedin.png" alt="LinkedIn">
                        </a>
                    </div>
                </div>
    
                <!-- Kolom Kontak -->
                <div class=" col-md-4">
                    <h5>Contact Us</h5>
                    <p>📍 Alamat: Komplek Buah Batu <br> Regency  A1-9 Bandung (40287) <br> Jawa Barat - Indonesia</p>
                    <p>📞 Telepon: <a href="tel:+62123456789">+62 813 2026 9540</a></p>
                    <p>📧 Email: <a href="mailto:info@jagooit.com">crm@jagooit.com</a></p>
                </div>
            </div>
    
            <!-- Copyright -->
            <div class="footer-bottom">
                <p>&copy; 2024 JagooIT. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        feather.replace();
    </script>
</body>
</html>