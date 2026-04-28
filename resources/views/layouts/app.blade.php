<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi XI RPL 2</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #dbeafe, #1e3a8a);
            min-height: 100vh;
        }

        @auth
        body {
            display: flex;
        }

        .sidebar {
            width: 260px;
            background-color: #1e3a8a;
            color: white;
            height: 100vh;
            position: fixed;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .content {
            margin-left: 260px;
            padding: 30px;
            width: 100%;
        }
        @endauth

        @guest
        .login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            width: 100%;
        }
        @endguest

        .sidebar-title {
            font-weight: bold;
            margin-bottom: 30px;
            text-align: center;
        }

        .user-box {
            text-align: center;
            margin-bottom: 20px;
        }

        .user-box img {
            width: 70px;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .menu a:hover {
            background: rgba(255,255,255,0.2);
        }

        .active-menu {
            background: #3b82f6;
        }

        .btn-logout-link {
            margin-top: auto;
            padding: 10px;
            border-radius: 8px;
            border: none;
            background: #ef4444;
            color: white;
            width: 100%;
        }
    </style>
</head>

<body>

@auth
<div class="sidebar">

    <div class="sidebar-title">📊 Absensi RPL 2</div>

    <div class="user-box">
        @if(auth()->user()->role == 'guru')
            <img src="https://cdn-icons-png.flaticon.com/512/6997/6997662.png">
        @else
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
        @endif

        <div>{{ auth()->user()->nama_lengkap }}</div>
        <small>{{ auth()->user()->role }}</small>
    </div>

    <div class="menu">
        <a href="{{ route('dashboard') }}">🏠 Dashboard</a>

        @if(auth()->user()->role == 'guru')
            <a href="{{ route('siswa.index') }}">👨‍🎓 Data Siswa</a>
            <a href="{{ route('absensi.index') }}">📅 Absensi</a>
        @endif

        <!-- 🔥 LOGOUT FIX -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn-logout-link">🚪 Logout</button>
        </form>
    </div>
</div>

<div class="content">
    @yield('content')
</div>
@endauth

@guest
<div class="login-wrapper">
    @yield('content')
</div>
@endguest

</body>
</html>