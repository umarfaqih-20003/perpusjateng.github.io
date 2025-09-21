<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dinas Kearsipan dan Perpustakaan Provinsi Jawa Tengah')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Tambahkan CSS dari jawaban sebelumnya (header, menu, hover, dropdown, dll) */
        .main-menu {
            background-color: #002147;
        }
        .main-menu ul {
            list-style: none; display: flex;
            justify-content: center;
            margin: 0; padding: 0;
        }
        .main-menu ul li {
            position: relative;
        }
        .main-menu ul li a {
            display: block; padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }
        .main-menu ul li a:hover {
            background-color: #1a3b6c;
        }
        .main-menu ul li .dropdown {
            display: none;
            position: absolute;
            top: 100%; left: 0;
            background-color: #1a3b6c;
            min-width: 200px;
            z-index: 1000;
        }
        .main-menu ul li:hover .dropdown {
            display: block;
        }
        .main-menu ul li .dropdown li a {
            padding: 12px 16px; border-bottom: 1px solid #003366; font-size: 0.9rem;
        }
        .main-menu ul li .dropdown li a:hover {
            background-color: #0f2b4d;
        }

    </style>
</head>
<body>
    @include('partials.navbar', ['menu' => $menu])

    <main>
        @yield('content')
    </main>
</body>
</html>
