<?php
require_once "../../config/confApp.php";
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$message = $_POST['message'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (
        isset($name) && $name != ""
        && isset($email) && $email != ""
        && isset($phone) && $phone != ""
        && isset($message) && $message != ""
    ) {
        if (mb_strlen($name) < 30) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                if (is_numeric($phone)) {
                    if (str_word_count($message) < 100) {
                        $query = "INSERT INTO `contact_us`(`name`,`email`,`phone`,`message`) VALUES (?,?,?,?)";
                        $stm = $conn->prepare($query);
                        $stm->execute([$name, $email, $phone, $message]);
                        $done = "با موفقیت ارسال شد";
                        $_SESSION['done'] = $done;
                        Redirect("/");
                    } else {
                        $error = "پیام باید کمتر از 100 کلمه باشد.";
                        $_SESSION['error'] = $error;
                        Redirect("/");
                    }
                } else {
                    $error = "شماره تلفن باید عدد باشد.";
                    $_SESSION['error'] = $error;
                    Redirect("/");
                }
            } else {
                $error = "ایمیل وارد شده صحیح نمیباشد.";
                $_SESSION['error'] = $error;
                Redirect("/");
            }
        } else {
            $error = "نام باید کمتر از 15 حرف باشد.";
            $_SESSION['error'] = $error;
            Redirect("/");
        }
    } else {
        $error = "همه موارد اجباری می باشد.";
        $_SESSION['error'] = $error;
        Redirect("/");
    }
} else {
    $error = "دسترسی غیر مجاز.";
    $_SESSION['error'] = $error;
    Redirect("/");
}
