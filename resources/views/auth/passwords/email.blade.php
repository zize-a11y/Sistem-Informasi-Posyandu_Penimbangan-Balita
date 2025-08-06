<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password</title>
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
            color: black;
        }


        input[type="email"] {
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
            background: linear-gradient(to right, #007bff, #4ba3f1);
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 10px;
        }

        button:hover {
            opacity: 0.9;
        }

        button:active {
            transform: scale(0.98);
        }


        .error-message {
            background-color: #ffdddd;
            padding: 10px;
            border-left: 5px solid red;
            margin-bottom: 12px;
            color: #a94442;
        }

        .success-message {
            background-color: #ddffdd;
            padding: 10px;
            border-left: 5px solid green;
            margin-bottom: 12px;
            color: #155724;
        }

        a {
            color: rgb(0, 0, 0);
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 10px;
        }

        a:hover {
            text-decoration: underline;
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

        .button-group {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 10px;
        }

        .button-group button,
        .button-group a {
            flex: 1;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .button-group a {
            background: #0056b3;
            color: white;
            text-decoration: none;
        }

        .button-group a:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>
    <div class="login-box">
        <h2>Reset Password</h2>

        {{-- Tampilkan pesan sukses --}}
        @if (session('status'))
            <div class="success-message">
                {{ session('status') }}
            </div>
        @endif

        {{-- Tampilkan error validasi --}}
        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <input type="email" name="email" placeholder="Masukkan email Anda" value="{{ old('email') }}" required>
            <button type="submit">Kirim Link Reset</button>
        </form>

        <div class="button-group">
            <a href="{{ route('login') }}">Kembali</a>
        </div>
    </div>
</body>

</html>
