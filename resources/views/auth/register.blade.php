<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Absensi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #dbeafe, #1e3a8a);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            width: 480px;
            max-width: 90%;
            border-radius: 20px;
            padding: 40px;
            border: none;
            background: rgba(255, 255, 255, 0.95);
        }

        .logo {
            width: 90px;
            display: block;
            margin: 0 auto 20px auto;
        }

        h4 {
            font-weight: 600;
            color: #1e3a8a;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
        }

        .btn-primary {
            background-color: #1e3a8a;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #172554;
        }

        a {
            text-decoration: none;
            color: #1e3a8a;
        }
    </style>
</head>

<body>

<div class="card shadow text-center">

    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="logo">

    <h4 class="mb-4">Register</h4>

    {{-- ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="/register">
        @csrf

        <input type="text" name="nama_lengkap" class="form-control mb-3"
               placeholder="Nama Lengkap" required>

        <input type="email" name="email" class="form-control mb-3"
               placeholder="Email" required>

        <input type="password" name="password" class="form-control mb-3"
               placeholder="Password" required>

        <input type="password" name="password_confirmation" class="form-control mb-4"
               placeholder="Konfirmasi Password" required>

        <button class="btn btn-primary w-100">Register</button>
    </form>

    <p class="mt-3 text-muted">
        Sudah punya akun?
        <a href="/login">Login</a>
    </p>

</div>

</body>
</html>