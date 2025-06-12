<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Job Talent Pool</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/css/style.css">

    <!-- jQuery (Diletakkan di sini agar bisa digunakan di bawah) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body>
    {{-- navbar --}}
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <a class="navbar-brand" href="#">
                <span class="brand-blue">JOB</span> <span class="brand-purple">TALENT</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Learning</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Opportunity</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Promo
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="login.html" class="btn btn-custom-login" id="login" data-bs-toggle="modal"
                        data-bs-target="#loginModal">Login</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- background section --}}
    <div class="background-section">
        <div class="container my-1">
            <div class="row align-items-center justify-content-center">
                <div class="col-md-5 d-flex flex-column justify-content-center p-4">
                    <p class="display-5 fw-bold">
                        Upgrade Skill Mudah <br>
                        <span class="gradient-text display-6 fw-bold">Dapat Kerja Cepat!</span>
                    </p>
                    <p>
                        Siap Membantu kamu belajar, berkarya, dan dapetin pekerjaan impianmu!
                    </p>
                    <a href="#" class="btn btn-login" data-bs-toggle="modal" data-bs-target="#loginModal">Login Sekarang</a>
                </div>
                <div class="col-md-5 d-flex align-items-center justify-content-center p-4">
                    <img src="/images/gambar.png" alt="image" class="img-fluid w-160 mt-5">
                </div>
            </div>
        </div>
    </div>

    {{-- login form --}}
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header w-100 text-center d-block">
                    <h5 class="modal-title">Silahkan Login</h5>
                </div>
                <div class="modal-body text-center">
                    <form id="loginForm" method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email" required>
                        </div>
                        <div class="mb-3 position-relative">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password" required>
                            <img src="/images/hide.png" alt="Show Password" id="icon" class="toggle-password" onclick="togglePassword()">
                        </div>
    
                        {{-- CAPTCHA dengan operasi aritmatika --}}
                        <div class="d-flex align-items-center mb-3" style="max-width: 450px;">
                            <div class="flex-grow-1">
                                <input type="text" class="form-control" id="captcha-input" name="captcha" placeholder="Masukkan hasil" required>
                                <input type="hidden" id="captcha-answer" name="captcha_answer">
                            </div>
                            <div class="ms-3 text-center" style="border: 1px solid #007bff; padding: 10px 20px; border-radius: 8px; background-color: #f8f9fa; box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);">
                                <span id="captcha-question" class="d-block mb-2 font-weight-bold text-primary"></span>
                                <button type="button" class="btn btn-lg" onclick="generateCaptcha()">🔄</button>
                            </div>
                        </div>
                        
                        
                        <button type="submit" class="btn btn-form-login w-100">Login</button>
                        <button type="button" class="btn btn-tutup w-100 mt-2" data-bs-dismiss="modal">Close</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        $(document).ready(function() {
            $('#loginForm').on('submit', function(event) {
                event.preventDefault();
    
                let email = $('#email').val();
                let password = $('#password').val();
                let captcha = $('#captcha-input').val();
                let captcha_answer = $('#captcha-answer').val();
    
                if (captcha != captcha_answer) {
                    alert('Captcha salah, coba lagi!');
                    generateCaptcha();
                    return;
                }
    
                    $.ajax({
                    url: '{{ route('login') }}',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: { email, password, captcha, captcha_answer },
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            window.location.href = response.redirect;
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr) {
                        let message = xhr.responseJSON ? xhr.responseJSON.message : "Terjadi kesalahan pada server.";
                        alert(message);
                    }
                });
            });
        });
    
        function generateCaptcha() {
            let num1 = Math.floor(Math.random() * 10) + 1;
            let num2 = Math.floor(Math.random() * 10) + 1;
            let operators = ['+', '-', '*'];
            let operator = operators[Math.floor(Math.random() * operators.length)];
            let question = `${num1} ${operator} ${num2}`;
            let answer = eval(question); // Menghitung hasil operasi
    
            document.getElementById('captcha-question').innerText = `Hitung: ${question}`;
            document.getElementById('captcha-answer').value = answer;
        }
        
        window.onload = generateCaptcha;
    </script>
    

    {{-- Bootstrap script --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    {{-- Style js script --}}
    <script src="/js/style.js"></script>
    {{-- Feather icon --}}
    <script>
        feather.replace();
    </script>
</body>
</html>