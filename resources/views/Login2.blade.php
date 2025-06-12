<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/yourfontawesomekit.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <title>TALMAS: Talent Manajement System</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .login-container {
            max-width: 900px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .login-left {
            /* background: linear-gradient(135deg, #c71fff, #4512ff); */
            background-color: #7f22f8;
            color: white;
            padding: 40px;
            text-align: center;
        }
        .login-left img {
            width: 200px;
        }
        .login-right {
            padding: 40px;
        }
        .form-control {
            border-radius: 8px;
        }
        .btn-primary {
            border-radius: 8px;
        }
        .social-icons a {
            margin: 0 10px;
            color: gray;
            font-size: 24px;
            text-decoration: none;
        }

        .text-login {
            font-weight: 600;
            color: #7f22f8;
        }

        .button-login {
            background-color: #7f22f8;
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 5px;
            font-size: 14px;
            margin-top: 15px;
            width: 100%;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .button-login:hover {
            background-color: #6b1ecf;
        }

        .button-kembali a {
            font-size: 14px;
        }

        @media (max-width: 576px) {
            .container {
                margin-top: 400px
            }
        }

    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

    <div class="container">
        <div class="row login-container mx-auto">
            <!-- Bagian Kiri -->
            <div class="col-md-6 login-left d-flex flex-column justify-content-center align-items-center">
                <h3 class="mb-3 fw-bold">Capai Karir Masa Depanmu</h3>
                <p>Manajement talent dan Talen pool</p>
                {{-- <h2 class="fw-bold">Learn From World's Best Instructors</h2> --}}
                <img src="/images/gambar1.png" alt="gambar" style="width: 440px; height: auto;">
            </div>

            <!-- Bagian Kanan -->
            <div class="col-md-6 login-right">
                <h3 class="text-login text-center mt-3 mb-1 fw-bold">Selamat Datang</h3>
                <p class="text-center mb-5" style="font-size: 0.8rem;">Silahkan login untuk masuk ke halaman selanjutnya!</p>
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 15px;">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 15px;">Password</label>
                        <div class="position-relative">
                            <input type="password" class="form-control pe-5" id="password" name="password" required>
                            <div class="position-absolute" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                <img src="/images/hide.png" alt="Show Password" id="icon" style="width: 20px; cursor: pointer; opacity: 0.5; mix-blend-mode: multiply;" onclick="togglePassword()">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 12px; font-weight:600; margin-top:20px; margin-bottom:10px;">Veryfy Code</label>
                        <div class="d-flex align-items-center mb-3">
                            <span id="captcha-img">{!! captcha_img() !!}</span>
                            <button type="button" class="btn btn-light ms-2 p-1" onclick="refreshCaptcha()">
                                <img src="/images/reset.png" alt="Refresh Captcha" width="20" height="20">
                            </button>
                        </div>                        
                        <input type="text" class="form-control mt-2" name="captcha" required placeholder="Verify Code" style="font-size: 14px;">
                        @error('captcha')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="button-login">Masuk</button>
                </form>

                <script>
                    function refreshCaptcha() {
                        fetch('/refresh-captcha').then(response => response.json()).then(data => {
                            document.querySelector('span').innerHTML = data.captcha;
                        });
                    }
                </script>
                
                <div class="button-kembali text-center my-3">
                    <a href="/" class="text-muted text-decoration-none">Kembali</a>
                </div>                
                <div class="d-flex justify-content-center social-icons">
                    <a href="#"><i class="fab fa-google"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            let input = document.getElementById("password");
            let icon = document.getElementById("icon");

            if (input.type === "password") {
                input.type = "text";
                icon.src = "/images/show.png"; // Ubah ikon ke mata terbuka
            } else {
                input.type = "password";
                icon.src = "/images/hide.png"; // Ubah ikon ke mata tertutup
            }
        }
    </script>
</body>
</html>
