<?php
session_start();
require_once "../../config/db.php";
require_once "../../config/helpers.php";
$username = $_POST['username'];
$password = $_POST['password'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (
        isset($username) && $username != ""
        && isset($password) && $password != ""
    ) {
        if (strlen($password) > 4) {
            $query = "SELECT * FROM users WHERE username = ?";
            $stm = $conn->prepare($query);
            $stm->execute([$username]);
            $user = $stm->fetch();
            if ($user) {
                if (password_verify($password, $user['password'])) {
                    $_SESSION['username'] = $username;
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = $user['role'];
                    if ($user['role'] == 'admin') {
                        Redirect("Admin/dashboard/index.php");
                    } else {
                        $error = "دسترسی به پنل ادمین فقط برای ادمین ها امکان پذیر است.";
                        $_SESSION['error'] = $error;
                        Redirect("Admin/auth/index.php");
                    }
                } else {
                    $error = "رمز عبور صحیح نمیباشد!";
                    $_SESSION['error'] = $error;
                    Redirect("Admin/auth/index.php");
                }
            } else {
                $error = "نام کاربری صحیح نیست!";
                $_SESSION['error'] = $error;
                Redirect("Admin/auth/index.php");
            }
        } else {
            $error = "رمز عبور حداقل 5 کارکتر باید باشد!";
            $_SESSION['error'] = $error;
            Redirect("Admin/auth/index.php");
        }
    } else {
        $error = "همه موارد اجباری میباشد!";
        $_SESSION['error'] = $error;
        Redirect("Admin/auth/index.php");
    }
} else {
    $error = "دسترسی غیر مجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/auth/index.php");
}
