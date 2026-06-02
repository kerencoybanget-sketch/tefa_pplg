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
        }

        .sidebar{
            width:250px;
            min-height:100vh;
            position:fixed;
            left:0;
            top:0;
            background:#0f172a;
            color:white;
            padding:20px;
        }

        .sidebar h3{
            margin-bottom:30px;
            text-align:center;
        }

        .sidebar a{
            display:block;
            color:#cbd5e1;
            text-decoration:none;
            padding:12px;
            border-radius:10px;
            margin-bottom:8px;
        }

        .sidebar a:hover{
            background:#1e293b;
            color:white;
        }

        .content{
            margin-left:270px;
            padding:25px;
        }

        .topbar{
            background:white;
            padding:20px;
            border-radius:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
            margin-bottom:20px;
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
                position:relative;
                min-height:auto;
            }

            .content{
                margin-left:0;
            }

        }
    </style>

</head>
<body>

<div class="sidebar">

    <h3>TEFA PPLG</h3>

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