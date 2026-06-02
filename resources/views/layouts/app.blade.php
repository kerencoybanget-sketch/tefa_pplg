<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TEFA PPLG')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
            font-family:'Segoe UI',sans-serif;
            margin:0;
        }

        .sidebar{
            width:250px;
            height:100vh;
            position:fixed;
            left:0;
            top:0;
            z-index:1000;
            background:#0f172a;
            color:white;
            padding:20px;
            display:flex;
            flex-direction:column;
        }

        .sidebar h3{
            text-align:center;
            margin-bottom:30px;
            font-weight:bold;
        }

        .sidebar-menu{
            flex:1;
        }

        .sidebar a{
            display:block;
            color:#cbd5e1;
            text-decoration:none;
            padding:12px 15px;
            border-radius:10px;
            margin-bottom:8px;
            transition:0.3s;
        }

        .sidebar a:hover{
            background:#1e293b;
            color:white;
        }

        .logout-section{
            margin-top:auto;
            border-top:1px solid #334155;
            padding-top:20px;
            padding-bottom:10px;
        }

        .content{
            margin-left:250px;
            padding:30px;
            width:calc(100% - 250px);
            min-height:100vh;
        }

        .topbar{
            background:white;
            padding:20px 25px;
            border-radius:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
            margin-bottom:25px;
        }

        .content-card{
            background:white;
            border-radius:15px;
            padding:20px;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }

        @media(max-width:768px){
            .sidebar{
                width:100%;
                height:auto;
                position:relative;
            }

            .content{
                margin-left:0;
                width:100%;
                padding:20px;
            }

            .logout-section{
                margin-top:20px;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>TEFA PPLG</h3>

    <div class="sidebar-menu">
        <a href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="{{ route('pengguna.index') }}">
            <i class="bi bi-people"></i>
            Pengguna
        </a>

        <a href="{{ route('peralatan.index') }}">
            <i class="bi bi-tools"></i>
            Peralatan
        </a>

        <a href="{{ route('peminjaman.index') }}">
            <i class="bi bi-journal-text"></i>
            Peminjaman
        </a>
    </div>

    <div class="logout-section">
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>
        @endauth
    </div>
</div>

<div class="content">
    <div class="topbar">
        <h3 class="mb-0">
            @yield('page_title')
        </h3>
    </div>

    @yield('content')
</div>

</body>
</html>