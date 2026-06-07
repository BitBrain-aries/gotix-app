<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Go-Tix | Login</title>
    <!-- Tambah Font Awesome untuk icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(-45deg, #011C40, #023859, #26658C, #54ACBF);
            background-size: 400% 400%;
            animation: moveBackground 10s ease infinite;
            overflow: hidden;
            perspective: 1200px;
            position: relative;
        }

        @keyframes moveBackground {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* // PIN-POINT: FIX - Gunakan position FIXED agar mengisi layar dan z-index -1 agar di DEPAN aurora */
        #particles-js {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1; 
        }

        /* // PIN-POINT: FIX - Gunakan position FIXED dan z-index -2 agar jadi background paling dasar */
        .aurora-glow {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 800px;
            height: 600px;
            background: conic-gradient(from 0deg, #54ACBF, #8A2BE2, #FF00FF, #00D4FF, #54ACBF);
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            animation: spinAurora 15s linear infinite;
            z-index: -2; 
        }

        @keyframes spinAurora {
            from { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.1); }
            to { transform: rotate(360deg) scale(1); }
        }

        .auth-container {
            display: flex;
            width: 850px;
            height: 550px;
            background: rgba(1, 28, 64, 0.45);
            backdrop-filter: blur(20px);
            border-radius: 32px; 
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            transform-style: preserve-3d;
            transition: transform 0.2s ease-out;
            z-index: 1;
        }

        .left-side {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            background: linear-gradient(to right, rgba(2, 56, 89, 0.6), rgba(2, 56, 89, 0.2));
            border-right: 1px solid rgba(255,255,255,0.05);
            position: relative;
        }

        .brand-header i {
            color: #F2C94C;
            margin-right: 10px;
            font-size: 1.2em;
            filter: drop-shadow(0 0 8px rgba(242, 201, 76, 0.6));
            animation: heartbeat 2s infinite;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }

        .left-side h1 span { color: #F2C94C; }
        .left-side p { margin-top: 5px; color: #A7EBF2; font-size: 0.9em; }

        .cinematic-illustration {
            position: relative;
            flex-grow: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px 0;
            transform-style: preserve-3d;
        }

        .cinematic-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transform: translateZ(50px);
            animation: floatImgActive 3s ease-in-out infinite;
        }

        @keyframes floatImgActive {
            0%, 100% { transform: translateZ(50px) translateY(0); }
            50% { transform: translateZ(50px) translateY(-25px); }
        }

        .left-side .footer-text { font-size: 0.85em; color: #A7EBF2; line-height: 1.4; }
        .left-side .footer-text span { color: white; font-weight: bold; }

        .right-side {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(1, 28, 64, 0.6);
        }

        .right-side h2 { color: white; margin-bottom: 5px; font-weight: 600;}
        .right-side p { color: #54ACBF; font-size: 0.85em; margin-bottom: 30px; }

        .form-group { margin-bottom: 15px; position: relative; }
        
        .form-group i.input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #54ACBF;
        }

        .form-group i.toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #54ACBF;
            cursor: pointer;
            z-index: 10;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px 12px 40px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(84, 172, 191, 0.3);
            border-radius: 12px;
            color: white;
            outline: none;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #A7EBF2;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 15px rgba(167, 235, 242, 0.3);
        }
        .form-control::placeholder { color: rgba(167, 235, 242, 0.5); }

        .btn-primary {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #26658C, #54ACBF);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(38, 101, 140, 0.4);
            font-size: 1em;
            text-transform: capitalize;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(84, 172, 191, 0.5);
            background: linear-gradient(90deg, #54ACBF, #A7EBF2);
            color: #011C40;
        }

        .divider { display: flex; align-items: center; text-align: center; margin: 20px 0; color: #54ACBF; font-size: 0.8em; }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 1px solid rgba(84, 172, 191, 0.2); }

        .social-login { display: flex; gap: 15px; }
        .btn-social {
            flex: 1; padding: 10px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px; color: white; cursor: pointer; display: flex; justify-content: center;
            align-items: center; gap: 8px; transition: all 0.3s ease;
        }
        .btn-social:hover { background: rgba(255,255,255,0.15); transform: translateY(-2px); }

        .links { margin-top: 25px; text-align: center; font-size: 0.85em; color: #A7EBF2; }
        .links a { color: #54ACBF; text-decoration: none; font-weight: bold; }
        
        .checkbox-container {
            display: flex; justify-content: space-between; align-items: center; font-size: 0.8em; color: #A7EBF2; margin-bottom: 20px;
        }
        .checkbox-container label { display: flex; align-items: center; cursor: pointer; }
        .checkbox-container input[type="checkbox"] { margin-right: 8px; accent-color: #54ACBF; }
    </style>
</head>
<body>

    <!-- // PIN-POINT: Wadah Partikel & Aurora -->
    <div id="particles-js"></div>
    <div class="aurora-glow"></div>

    <div class="auth-container" id="card">
        <div class="left-side">
            <div class="brand-header">
                <h1><i class="fa-solid fa-ticket-simple"></i><span>Go</span>-Tix</h1>
                <p>Your Seat, One Click Away.</p>
            </div>
            
            <div class="cinematic-illustration">
                <!-- Pastikan gambar elemen-bioskop.png ada di public/images/ -->
                <img src="{{ asset('images/elemen-bioskop.png') }}" alt="Movie Elements" class="cinematic-img">
            </div>

            <div class="footer-text">
                Your movie experience,<br> <span>one click away.</span>
            </div>
        </div>

        <div class="right-side">
            <h2>Welcome Back</h2>
            <p>Sign in to continue to your account</p>

            <!-- // INI YANG DIEDIT: Action form menjadi route('login.post') -->
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                
                <!-- // INI TAMBAHANNYA: Kotak pesan error yang elegan -->
                @if($errors->any())
                    <div style="background: rgba(255, 77, 77, 0.15); border: 1px solid rgba(255, 77, 77, 0.5); color: #ff6b6b; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 0.85em; display: flex; align-items: center; gap: 10px; backdrop-filter: blur(5px);">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <div class="form-group">
                    <i class="fa-regular fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control" placeholder="Email address" value="{{ old('email') }}" required>
                </div>
                
                <div class="form-group">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                    <i class="fa-regular fa-eye toggle-password" id="togglePassword"></i>
                </div>

                <div class="checkbox-container">
                    <label><input type="checkbox" name="remember"> Remember me</label>
                    <a href="#" style="color:#54ACBF; text-decoration:none;">Forgot password?</a>
                </div>

                <button type="submit" class="btn-primary">Sign In</button>
            </form>

            <div class="divider">or continue with</div>

            <div class="social-login">
                <button class="btn-social google">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" width="16" alt="Google"> Google
                </button>
                <button class="btn-social apple">
                    <i class="fa-brands fa-apple" style="font-size: 1.2em;"></i> Apple
                </button>
            </div>

            <div class="links">
                Don't have an account? <a href="{{ route('register') }}">Sign up</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <script>
        // // PIN-POINT: FIX METEORITE (Gunakan speed 15 dan straight: true agar meluncur tajam)
        particlesJS("particles-js", {
            "particles": {
                "number": { "value": 60, "density": { "enable": true, "value_area": 800 } },
                "color": { "value": "#ffffff" },
                "shape": { "type": "circle" },
                "opacity": { "value": 0.7, "random": true },
                "size": { "value": 2, "random": true },
                "line_linked": { "enable": false },
                "move": {
                    "enable": true,
                    "speed": 15, 
                    "direction": "bottom-right", 
                    "random": false,
                    "straight": true,
                    "out_mode": "out"
                }
            },
            "retina_detect": true
        });

        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        const card = document.getElementById('card');
        document.addEventListener('mousemove', (e) => {
            let xAxis = (window.innerWidth / 2 - e.pageX) / 80;
            let yAxis = (window.innerHeight / 2 - e.pageY) / 80;
            card.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
        });
        
        document.addEventListener('mouseleave', () => { card.style.transform = `rotateY(0deg) rotateX(0deg)`; });
    </script>
</body>
</html>