<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= isset($title) ? $title : 'Puri Kelapa Guest House'; ?></title>

    <link href="<?= base_url('assets/css/nucleo-icons.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/nucleo-svg.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/argon-dashboard.css'); ?>" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: #fff;
            font-family: 'Poppins', sans-serif;
            color: #62564d;
        }

        h1, h2, h3, h4, h5,
        .navbar-brand {
            font-family: 'Playfair Display', serif;
        }

        .public-navbar {
            background: #fffdf9;
            padding: 13px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #8b6b52;
            font-size: 23px;
            font-weight: 600;
            text-decoration: none;
            letter-spacing: 0.3px;
        }

        .navbar-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .brand-subtitle {
            font-family: 'Poppins', sans-serif;
            font-size: 10px;
            display: block;
            letter-spacing: 2.5px;
            font-weight: 400;
            margin-top: 2px;
        }

        .navbar-links {
            display: flex;
            align-items: center;
            gap: 27px;
        }

        .navbar-links a {
            color: #6f6258;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 400;
            transition: 0.2s;
        }

        .navbar-links a:hover {
            color: #a77d5d;
        }

        .navbar-links .booking-btn {
            background: #a77d5d;
            color: white;
            padding: 11px 20px;
            border-radius: 25px;
            font-weight: 500;
        }

        .navbar-links .booking-btn:hover {
            background: #8b6b52;
            color: white;
        }

        .navbar-toggle {
            display: none;
            background: none;
            border: none;
            color: #8b6b52;
            font-size: 25px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .public-navbar {
                padding: 12px 5%;
                flex-wrap: wrap;
            }

            .navbar-brand {
                font-size: 20px;
            }

            .navbar-logo {
                width: 42px;
                height: 42px;
            }

            .navbar-toggle {
                display: block;
            }

            .navbar-links {
                display: none;
                flex-direction: column;
                align-items: stretch;
                width: 100%;
                gap: 0;
                padding-top: 15px;
            }

            .navbar-links.active {
                display: flex;
            }

            .navbar-links a {
                padding: 12px 5px;
            }

            .navbar-links .booking-btn {
                text-align: center;
                margin-top: 8px;
            }
        }
    </style>
</head>

<body>

<nav class="public-navbar">

    <a href="<?= base_url('index.php/home'); ?>" class="navbar-brand">

        <img
            src="<?= base_url('assets/img/guest_house_logo.png'); ?>"
            alt="Logo Puri Kelapa"
            class="navbar-logo"
        >

        <span>
            Puri Kelapa
            <span class="brand-subtitle">GUEST HOUSE</span>
        </span>

    </a>

    <button class="navbar-toggle" onclick="toggleNavbar()" aria-label="Buka menu">
        ☰
    </button>

    <div class="navbar-links" id="navbarLinks">

        <a href="<?= base_url('index.php/home'); ?>">Beranda</a>

        <a href="<?= base_url('index.php/home#tentang'); ?>">
            Tentang Kami
        </a>

        <a href="<?= base_url('index.php/home#kamar'); ?>">
            Kamar
        </a>

        <a href="<?= base_url('index.php/home#fasilitas'); ?>">
            Fasilitas
        </a>

        <a href="<?= base_url('index.php/home#kontak'); ?>">
            Kontak
        </a>

        <a href="<?= site_url('cek-reservasi'); ?>">
            Cek Reservasi
        </a>

        <a href="<?= base_url('index.php/home#booking'); ?>" class="booking-btn">
            Pesan Sekarang
        </a>

    </div>

</nav>

<script>
    function toggleNavbar() {
        document.getElementById('navbarLinks').classList.toggle('active');
    }
</script>
