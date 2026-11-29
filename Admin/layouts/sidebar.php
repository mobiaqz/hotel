<div class="col-12 col-md-3 col-lg-2 p-0 border-end bg-light min-vh-100" id="sidebar">
                <div class="p-3">
                    <div class="d-flex align-items-center mb-3 pb-2" style="border-bottom: 2px solid rgba(0, 50, 96, 0.15);">
                        <i class="bi bi-grid-3x3-gap-fill fs-5" style="color: #003260; margin-left: 10px;"></i>
                        <span class="fw-semibold" style="color: #003260; font-size: 0.95rem;">منوی مدیریت</span>
                    </div>
                    <ul class="nav nav-pills flex-column gap-1">
                        <li class="nav-item">
                            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/dashboard/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-speedometer2" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>داشبورد</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'rooms') !== false && strpos($_SERVER['REQUEST_URI'], 'room_type') === false && strpos($_SERVER['REQUEST_URI'], 'room_gallery') === false ? 'active' : '' ?>"
                                href="<?= Url("Admin/rooms/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-door-open" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>اتاق‌ها</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'room_type') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/room_type/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-tags" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>دسته‌بندی اتاق‌ها</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'room_gallery') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/room_gallery/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-images" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>گالری اتاق‌ها</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'reservation_register') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/reservation_register/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-plus-circle" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>ثبت رزرو</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], 'reservation') !== false && strpos($_SERVER['REQUEST_URI'], 'reservation_register') === false && strpos($_SERVER['REQUEST_URI'], 'doc_reservation') === false) ? 'active' : '' ?>"
                                href="<?= Url("Admin/reservation/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-calendar-check" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>رزروها</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'doc_reservation') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/doc_reservation/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-file-earmark-text" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>مدارک</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'cafe') !== false && strpos($_SERVER['REQUEST_URI'], 'cafe_categories') === false ? 'active' : '' ?>"
                                href="<?= Url("Admin/cafe/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-cup-hot" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>کافه</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'cafe_categories') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/cafe_categories/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-grid" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>دسته‌بندی کافه</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'about_us') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/about_us/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-info-circle" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>درباره ما</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'contact_us') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/contact_us/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-envelope" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>ارتباط با ما</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'users') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/users/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-person-badge" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>کاربران</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'settings') !== false ? 'active' : '' ?>"
                                href="<?= Url("Admin/settings/index.php") ?>"
                                style="color: #555; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-gear" style="color: #003260; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>تنظیمات</span>
                            </a>
                        </li>
                        <li class="nav-item mt-2" style="border-top: 2px solid rgba(0, 50, 96, 0.15); padding-top: 8px;">
                            <a class="nav-link" href="<?= Url("config/logout.php") ?>"
                                style="color: #d63a5a; border-radius: 8px; padding: 0.5rem 0.9rem; transition: all 0.3s ease; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 0.85rem;">
                                <i class="bi bi-box-arrow-right" style="color: #d63a5a; font-size: 0.95rem; transition: all 0.3s ease;"></i>
                                <span>خروج</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <style>
                #sidebar .nav-link {
                    color: #555 !important;
                    transition: all 0.3s ease !important;
                    font-size: 0.85rem !important;
                    padding: 0.5rem 0.9rem !important;
                    border-radius: 8px !important;
                }
                #sidebar .nav-link i {
                    color: #003260 !important;
                    transition: all 0.3s ease !important;
                    font-size: 0.95rem !important;
                }
                #sidebar .nav-link:hover {
                    color: #003260 !important;
                    background: rgba(0, 50, 96, 0.08) !important;
                    transform: translateX(-4px) !important;
                }
                #sidebar .nav-link:hover i {
                    color: #003260 !important;
                    transform: scale(1.15) !important;
                }
                #sidebar .nav-link.active {
                    color: #003260 !important;
                    background: rgba(0, 50, 96, 0.12) !important;
                    border: 1px solid rgba(0, 50, 96, 0.2) !important;
                    box-shadow: 0 2px 15px rgba(0, 50, 96, 0.1) !important;
                }
                #sidebar .nav-link.active i {
                    color: #003260 !important;
                }
                #sidebar .fw-semibold {
                    color: #003260 !important;
                    font-size: 0.95rem !important;
                }
                #sidebar .bi-grid-3x3-gap-fill {
                    color: #003260 !important;
                    font-size: 1.1rem !important;
                }
                #sidebar .nav-item.mt-2 .nav-link {
                    color: #d63a5a !important;
                }
                #sidebar .nav-item.mt-2 .nav-link i {
                    color: #d63a5a !important;
                }
                #sidebar .nav-item.mt-2 .nav-link:hover {
                    color: #b32d4a !important;
                    background: rgba(214, 58, 90, 0.08) !important;
                }
                #sidebar .nav-item.mt-2 .nav-link:hover i {
                    color: #b32d4a !important;
                }
            </style>
