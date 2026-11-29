<?php
require_once "../../config/conf.php";
?>
<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>پنل مدیریت هتل</title>
    <link href="<?= Assets("Admin/assets/bootstrap/icons/font/bootstrap-icons.min.css") ?>" rel="stylesheet">
    <link href="<?= Assets("Admin/assets/bootstrap/css/bootstrap.min.css") ?>" rel="stylesheet">
    <link href="<?= Assets("Admin/assets/css/styles.css") ?>" rel="stylesheet">
    <style>
        @font-face {
            font-family: vazir;
            src: url(../../../public/Admin/assets/vazir-font/vazir-font-v16.1.0/Vazir-Light.woff2);
        }
        * {
            font-family: vazir;
            font-size: 14.3px;
        }
        .admin-header {
            background: #003260;
            box-shadow: 0 3px 28px rgba(0, 50, 96, 0.3);
            padding: 0;
            border-bottom: 2px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            z-index: 1050;
        }
        .admin-header .navbar {
            padding: 0.6rem 0;
        }
        .admin-header .navbar-brand {
            font-size: 1.4rem;
            font-weight: 700;
            color: #ffffff !important;
            padding: 0.6rem 1.5rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .admin-header .navbar-brand i {
            color: #fff;
            margin-left: 8px;
            font-size: 1.5rem;
            filter: drop-shadow(0 2px 8px rgba(255, 255, 255, 0.15));
        }
        .admin-header .navbar-brand:hover {
            transform: scale(1.04) translateY(-1px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 7px 28px rgba(0, 50, 96, 0.3);
        }
        .admin-header .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            padding: 0.45rem 0.95rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            margin: 0 2px;
            font-weight: 500;
            position: relative;
        }
        .admin-header .nav-link i {
            margin-left: 5px;
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
        }
        .admin-header .nav-link:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 3px 18px rgba(0, 50, 96, 0.2);
        }
        .admin-header .nav-link:hover i {
            color: #ffffff;
            transform: scale(1.12) rotate(-2deg);
        }
        .admin-header .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff !important;
            box-shadow: 0 3px 22px rgba(0, 50, 96, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .admin-header .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 2px;
            right: 50%;
            transform: translateX(50%);
            width: 30%;
            height: 2px;
            background: #4a90d9;
            border-radius: 10px;
            box-shadow: 0 0 18px rgba(74, 144, 217, 0.5);
        }
        .admin-header .nav-link.active i {
            color: #ffffff;
        }
        .admin-header .navbar-toggler {
            border: 2px solid rgba(255, 255, 255, 0.2);
            padding: 0.35rem 0.65rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
        }
        .admin-header .navbar-toggler:focus {
            box-shadow: 0 0 0 2px rgba(0, 50, 96, 0.3);
        }
        .admin-header .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,255,255,0.9)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
            width: 1.2rem;
            height: 1.2rem;
        }
        .admin-header .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.25rem 1rem 0.25rem 0.8rem;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        .admin-header .user-box:hover {
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 3px 18px rgba(0, 50, 96, 0.2);
        }
        .admin-header .user-box .avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4a90d9, #003260);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 0.75rem;
            box-shadow: 0 3px 14px rgba(74, 144, 217, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }
        .admin-header .user-box .username {
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 600;
            text-shadow: 0 1px 10px rgba(0, 0, 0, 0.1);
        }
        .admin-header .logout-link {
            color: rgba(255, 255, 255, 0.8) !important;
            padding: 0.4rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.8rem;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .admin-header .logout-link:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
            box-shadow: 0 3px 18px rgba(0, 50, 96, 0.2);
            border-color: rgba(255, 255, 255, 0.2);
        }
        .admin-header .logout-link i {
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        .admin-header .logout-link:hover i {
            color: #ffffff;
            transform: rotate(-8deg) scale(1.08);
        }
        @media (max-width: 991.98px) {
            .admin-header .navbar-collapse {
                background: #003260;
                padding: 0.9rem;
                border-radius: 12px;
                margin-top: 6px;
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.08);
                box-shadow: 0 8px 35px rgba(0, 0, 0, 0.2);
            }
            .admin-header .nav-link {
                padding: 0.45rem 0.8rem;
                border-radius: 7px;
                font-size: 0.9rem;
            }
            .admin-header .nav-link.active::after {
                display: none;
            }
            .admin-header .user-box {
                margin: 6px 0;
                justify-content: center;
                width: 100%;
            }
            .admin-header .logout-link {
                text-align: center;
                display: block;
                width: 100%;
                font-size: 0.9rem;
            }
        }
        @media (max-width: 576px) {
            .admin-header .navbar-brand {
                font-size: 1.1rem;
                padding: 0.35rem 0.8rem;
            }
            .admin-header .navbar-brand i {
                font-size: 1.2rem;
            }
        }
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .admin-header .navbar-nav .nav-item {
            animation: fadeInDown 0.35s ease forwards;
            opacity: 0;
        }
        .admin-header .navbar-nav .nav-item:nth-child(1) { animation-delay: 0.02s; }
        .admin-header .navbar-nav .nav-item:nth-child(2) { animation-delay: 0.04s; }
        .admin-header .navbar-nav .nav-item:nth-child(3) { animation-delay: 0.06s; }
        .admin-header .navbar-nav .nav-item:nth-child(4) { animation-delay: 0.08s; }
        .admin-header .navbar-nav .nav-item:nth-child(5) { animation-delay: 0.10s; }
        .admin-header .navbar-nav .nav-item:nth-child(6) { animation-delay: 0.12s; }
        .admin-header .navbar-nav .nav-item:nth-child(7) { animation-delay: 0.14s; }
        .admin-header .navbar-nav .nav-item:nth-child(8) { animation-delay: 0.16s; }
        .admin-header .navbar-nav .nav-item:nth-child(9) { animation-delay: 0.18s; }
        .admin-header .navbar-nav .nav-item:nth-child(10) { animation-delay: 0.20s; }
        .admin-header .navbar-nav .nav-item:nth-child(11) { animation-delay: 0.22s; }
        .admin-header .navbar-nav .nav-item:nth-child(12) { animation-delay: 0.24s; }
        .admin-header .navbar-nav .nav-item:nth-child(13) { animation-delay: 0.26s; }
    </style>
</head>
<body>
    <header class="admin-header">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid px-3">
                <a class="navbar-brand" href="<?= Url("Admin/dashboard/index.php") ?>">
                    <i class="bi bi-building"></i>
                    مدیریت هتل
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topnav"
                    aria-controls="topnav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="topnav">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/dashboard/index.php") ?>">
                                <i class="bi bi-speedometer2"></i>داشبورد
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'rooms') !== false && strpos($_SERVER['REQUEST_URI'], 'room_type') === false && strpos($_SERVER['REQUEST_URI'], 'room_gallery') === false ? 'active' : '' ?>"
                                href="<?= Url("Admin/rooms/index.php") ?>">
                                <i class="bi bi-door-open"></i>اتاق‌ها
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'room_type') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/room_type/index.php") ?>">
                                <i class="bi bi-tags"></i>دسته‌بندی اتاق
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'room_gallery') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/room_gallery/index.php") ?>">
                                <i class="bi bi-images"></i>گالری اتاق
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'reservation_register') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/reservation_register/index.php") ?>">
                                <i class="bi bi-plus-circle"></i>ثبت رزرو
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], 'reservation') !== false && strpos($_SERVER['REQUEST_URI'], 'reservation_register') === false && strpos($_SERVER['REQUEST_URI'], 'doc_reservation') === false) ? 'active' : '' ?>"
                                href="<?= Url("Admin/reservation/index.php") ?>">
                                <i class="bi bi-calendar-check"></i>رزروها
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'doc_reservation') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/doc_reservation/index.php") ?>">
                                <i class="bi bi-file-earmark-text"></i>مدارک
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'cafe') !== false && strpos($_SERVER['REQUEST_URI'], 'cafe_categories') === false ? 'active' : '' ?>"
                                href="<?= Url("Admin/cafe/index.php") ?>">
                                <i class="bi bi-cup-hot"></i>کافه
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'cafe_categories') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/cafe_categories/index.php") ?>">
                                <i class="bi bi-grid"></i>دسته‌بندی کافه
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'about_us') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/about_us/index.php") ?>">
                                <i class="bi bi-info-circle"></i>درباره ما
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'contact_us') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/contact_us/index.php") ?>">
                                <i class="bi bi-envelope"></i>ارتباط با ما
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'users') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/users/index.php") ?>">
                                <i class="bi bi-person-badge"></i>کاربران
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'settings') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/settings/index.php") ?>">
                                <i class="bi bi-gear"></i>تنظیمات
                            </a>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center gap-2">
                        <div class="user-box">
                            <div class="avatar">mob</div>
                            <span class="username">mobiaqz</span>
                        </div>
                        <a class="logout-link" href="<?= Url("config/logout.php") ?>" style="text-decoration: none;">
                            <i class="bi bi-box-arrow-right"></i>
                            <span class="d-none d-lg-inline">خروج</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <div class="container-fluid mt-3">
        <div class="row">