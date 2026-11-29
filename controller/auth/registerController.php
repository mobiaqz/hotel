<?php
session_start();
require_once "../../config/db.php";
require_once "../../config/helpers.php";
$full_name = $_POST['full_name'];
$username = $_POST['username'];
$phone = $_POST['phone'];
$password = $_POST['password'];
$error = "";
if (true) {
    $error = "بخش ثبت نام غیرفعال می باشد.";
    $_SESSION['error'] = $error;
    Redirect("Admin/auth/index.php");
}
// if ($_SERVER['REQUEST_METHOD'] == "POST") {
//     if (
//         isset($full_name) && $full_name != ""
//         && isset($phone) && $phone != ""
//         && isset($username) && $username != ""
//         && isset($password) && $password != ""
//     ) {
//         if (ctype_digit($phone)) {
//             if (strlen($password) > 4) {
//                 $user = $conn->query("SELECT * FROM `users` WHERE `username`= '$username'")->fetch();
//                 if (!$user) {
//                     $password_hash = password_hash($password, PASSWORD_DEFAULT);
//                     $query = "INSERT INTO `users` (`full_name` ,`phone`, `username` , `password`) VALUES (? , ? , ? , ?)";
//                     $stm = $conn->prepare($query);
//                     $stm->execute([$full_name, $phone, $username, $password_hash]);
//                     $done = "با موفقیت ثبت نام انجام شد";
//                     $_SESSION['done'] = $done;
//                     Redirect("Admin/dashboard/index.php");
//                 } else {
//                     $error = "نام کاربری تکراری میباشد!";
//                     $_SESSION['error'] = $error;
//                     Redirect("Admin/auth/index.php");
//                 }
//             } else {
//                 $error = "کلمه عبور حداقل 5 کارکتر باید باشد!";
//                 $_SESSION['error'] = $error;
//                 Redirect("Admin/auth/index.php");
//             }
//         } else {
//             $error = "شماره تلفن فقط می تواند شامل اعداد باشد!";
//             $_SESSION['error'] = $error;
//             Redirect("Admin/auth/index.php");
//         }
//     } else {
//         $error = "همه موارد اجباری میباشد!";
//         $_SESSION['error'] = $error;
//         Redirect("Admin/auth/index.php");
//     }
// } else {
//     $error = "دسترسی غیر مجاز";
//     $_SESSION['error'] = $error;
//     Redirect("Admin/auth/index.php");
// }
