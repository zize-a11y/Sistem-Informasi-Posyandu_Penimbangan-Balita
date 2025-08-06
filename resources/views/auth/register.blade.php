<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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

        input[type="text"],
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
            font-size: 0.9em;
        }

        a {
            color: #000;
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

        h2,
        label,
        .form-footer,
        .form-footer a,
        .register-link,
        .register-link a {
            color: rgb(0, 0, 0);
        }

        .register-link a {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="login-box">
        <h2>REGISTER</h2>

        {{-- Tampilkan pesan error validasi --}}
        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form register --}}
        <form method="POST" action="{{ route('register') }}" onsubmit="return validateForm()">
            @csrf
            <input type="text" name="name" id="name" placeholder="Nama Lengkap" value="{{ old('name') }}"
                required>
            <input type="email" name="email" id="email" placeholder="Email" value="{{ old('email') }}"
                required>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <input type="password" name="password_confirmation" id="password_confirmation"
                placeholder="Konfirmasi Password" required>

            <button type="submit">Daftar</button>

            <div class="register-link" style="text-align: center; margin-top: 15px; font-size: 0.9em;">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </div>
        </form>
    </div>

    <script>
        function validateForm() {
            const name = document.getElementById("name").value.trim();
            const email = document.getElementById("email").value.trim();
            const pass = document.getElementById("password").value.trim();
            const confirm = document.getElementById("password_confirmation").value.trim();

            if (!name || !email || !pass || !confirm) {
                alert("Semua field wajib diisi.");
                return false;
            }

            if (pass !== confirm) {
                alert("Password dan konfirmasi password tidak cocok.");
                return false;
            }

            return true;
        }
    </script>
</body>

</html>
