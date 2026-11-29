<?php
session_start();
require_once "../../config/db.php";
require_once "../../config/helpers.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت نام | ورود</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= Assets("Admin/assets/style.css") ?>">
    <style>
        @font-face {
            font-family: Yekan;
            src: url(../../public/Admin/assets/YekanBakh/Yekan\ Bakh\ Family/Webfonts/fonts/woff2/YekanBakh-Bold.woff2);
        }
        * {
            font-family: Yekan;
        }
        .alert-container {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            width: 90%;
            max-width: 500px;
            direction: rtl;
        }

        .alert {
            border-radius: 10px;
            border: none;
            font-size: 0.95rem;
            padding: 0.8rem 1.2rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .alert-danger {
            background: linear-gradient(135deg, #667eea 0%, #003260 100%);
            color: white;
        }
        .alert i {
            font-size: 1.2rem;
        }
    </style>
</head>

<body>
    <div class="alert-container">
        <?php
        if (!empty($_SESSION['error']) && isset($_SESSION['error']) && $_SESSION['error'] != ""){
        ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
        <?php
            $_SESSION['error'] = "";
        }
        ?>
    </div>

    <div class="auth-wrapper" id="authWrapper">
        <div class="auth-form-box register-form-box">
            <form action="<?= Url("controller/auth/registerController.php") ?>" method="POST">
                <h1>ایجاد حساب کاربری</h1>
                <div class="social-links" style="margin-bottom: 6px;">
                    <a href="#" aria-label="Facebook" style="width: 32px !important; height: 32px !important; line-height: 32px !important; font-size: 0.8rem !important;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Google" style="width: 32px !important; height: 32px !important; line-height: 32px !important; font-size: 0.8rem !important;"><i class="fab fa-google"></i></a>
                    <a href="#" aria-label="LinkedIn" style="width: 32px !important; height: 32px !important; line-height: 32px !important; font-size: 0.8rem !important;"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <span style="display: block; margin-bottom: 12px; margin-top: 12px; font-size: 0.8rem; line-height: 1.4;">
                    با ایجاد حساب کاربری، از اقامتی لوکس و خدمات منحصر‌به‌فرد هتل بهره‌مند شوید
                </span>
                <input type="text" name="full_name" style="text-align: right; padding: 10px 14px; font-size: 0.88rem;" placeholder="نام کامل" />
                <input type="text" name="phone" style="text-align: right; padding: 10px 14px; font-size: 0.88rem;" placeholder="شماره تلفن" />
                <input type="text" name="username" style="text-align: right; padding: 10px 14px; font-size: 0.88rem;" placeholder="نام کاربری" />
                <input type="password" name="password" style="text-align: right; padding: 10px 14px; font-size: 0.88rem; margin-bottom: 15px;" placeholder="رمز عبور" />
                <button type="submit">ایجاد حساب کاربری</button>
                <div class="mobile-switch">
                    <p>قبلا ثبت نام کرده اید؟</p>
                    <button id="mobileLoginBtn">ورود به حساب</button>
                </div>
            </form>
        </div>
        <div class="auth-form-box login-form-box">
            <form action="<?= Url("controller/auth/loginController.php") ?>" method="POST">
                <h1>ورود به حساب کاربری</h1>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Google"><i class="fab fa-google"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <span>
                    به پنل کاربری خود خوش آمدید. رزروها و اطلاعات اقامت خود را مدیریت کنید
                </span>
                <input type="text" name="username" style="text-align: right;" placeholder="نام کاربری" />
                <input type="password" name="password" dir="rtl" style="text-align: right;" placeholder="رمز عبور" />
                <a href="#">رمز عبور خود را فراموش کرده اید؟</a>
                <button type="submit">ورود به حساب</button>
                <div class="mobile-switch">
                    <p>هنوز حساب کاربری ندارید؟</p>
                    <button id="mobileRegisterBtn">ثبت نام</button>
                </div>
            </form>
        </div>
        <div class="slide-panel-wrapper">
            <div class="slide-panel">
                <div class="panel-content panel-content-left">
                    <h1>👋 خوش برگشتید</h1>
                    <p>
                        از اینکه دوباره به هتل ما سر می‌زنید، خرسندیم.
                        برای مشاهده رزروهای گذشته، مدیریت اقامت‌های آینده و
                        بهره‌مندی از خدمات ویژه، وارد حساب خود شوید
                    </p>
                    <button class="transparent-btn" id="loginBtn"> ورود به حساب</button>
                </div>
                <div class="panel-content panel-content-right">
                    <h1>🏨 تجربه ی اقامتی رویایی</h1>
                    <p>
                        با ثبت‌نام در هتل، از مزایای ویژه‌ای مانند رزرو آنلاین،
                        مشاهده تاریخچه اقامت، دریافت تخفیف‌های اختصاصی و
                        دسترسی به خدمات منحصر‌به‌فرد بهره‌مند شوید
                    </p>
                    <button class="transparent-btn" id="registerBtn">ایجاد حساب</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.display = 'none';
            });
        }, 4000);

        const registerBtn = document.getElementById('registerBtn');
        const loginBtn = document.getElementById('loginBtn');
        const mobileRegisterBtn = document.getElementById('mobileRegisterBtn');
        const mobileLoginBtn = document.getElementById('mobileLoginBtn');
        const authWrapper = document.getElementById('authWrapper');

        if (registerBtn) {
            registerBtn.addEventListener('click', () => {
                authWrapper.classList.add("panel-active");
            });
        }

        if (loginBtn) {
            loginBtn.addEventListener('click', () => {
                authWrapper.classList.remove("panel-active");
            });
        }

        if (mobileRegisterBtn) {
            mobileRegisterBtn.addEventListener('click', () => {
                authWrapper.classList.add("panel-active");
            });
        }

        if (mobileLoginBtn) {
            mobileLoginBtn.addEventListener('click', () => {
                authWrapper.classList.remove("panel-active");
            });
        }
    </script>
</body>

</html>