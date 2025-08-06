<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-image: url("{{ asset('assets/img/gallery/bcrd.jpg') }}");
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }


        .login-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
            width: 320px;
            animation: fadeIn 0.8s ease-in;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }


        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input[type="email"],
        input[type="password"] {
            width: 90%;
            padding: 12px 16px;
            margin: 8px 0;
            border: 1px solid #007bff;
            border-radius: 10px;
            background: linear-gradient(to right, #007bff, rgba(20, 156, 240, 0.5));
            color: #fff;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            box-shadow: inset 0 0 5px #007bff;
            transition: all 0.3s ease;
        }


        input:focus {
            border-color: #dddd;
            outline: none;
            background: linear-gradient(to right, #4ba3f1, rgba(50, 70, 130, 0.6));
            box-shadow: 0 0 10px rgba(116, 235, 213, 0.6);
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.8);
        }

        button {
            width: 100%;
            padding: 12px;
            background: #0056b3;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #0000;
        }

        button:active {
            background: #000;
            transform: scale(0.98);
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
            margin-bottom: 16px;
            /* Tambahkan jarak ke bawah */
            font-size: 0.9em;
        }

        a {
            color: #000000;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .error-message {
            background-color: #ffdddd;
            padding: 10px;
            border-left: 5px solid red;
            margin-bottom: 12px;
            color: #a94442;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Warna putih untuk semua teks login */
        h2,
        label,
        .form-footer,
        .form-footer a,
        .register-link,
        .register-link a {
            color: rgb(0, 0, 0);
        }

        /* Tambahan untuk penekanan link */
        .register-link a {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="login-box">
        <h2>LOGIN</h2>

        {{-- Tampilkan pesan error validasi --}}
        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form login --}}
        <form method="POST" action="{{ route('login') }}" onsubmit="return validateForm()">
            @csrf
            <input type="email" name="email" id="email" placeholder="Email" value="{{ old('email') }}"
                required>
            <input type="password" name="password" id="password" placeholder="Password" required>

            {{-- Pindahkan ini ke atas tombol login --}}
            <div class="form-footer">
                <label>
                    <input type="checkbox" name="remember"> Remember Me
                </label>
                <a href="{{ url('/forgot-password') }}">Lupa Password?</a>
            </div>

            {{-- Tombol login sekarang di bawah --}}
            <button type="submit">Login</button>
        </form>


        {{-- Link ke halaman register --}}
        <div class="register-link" style="text-align: center; margin-top: 15px; font-size: 0.9em;">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>

    </div>

    <script>
        function validateForm() {
            const email = document.getElementById("email").value.trim();
            const pass = document.getElementById("password").value.trim();
            if (!email || !pass) {
                alert("Semua field wajib diisi.");
                return false;
            }
            return true;
        }
    </script>
</body>

</html>
