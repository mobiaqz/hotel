<?php
require_once "../../config/conf.php";
$user_id = (int)$_POST['user_id'];
$room_id = (int)$_POST['room_id'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$price = (int)$_POST['price'];
$count = (int)$_POST['count'];
$status = (int)$_POST['status'];
$description = $_POST['description'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (
        isset($user_id) && $user_id != ""
        && isset($room_id) && $room_id != ""
        && isset($start_date) && $start_date != ""
        && isset($end_date) && $end_date != ""
        && isset($start_time) && $start_time != ""
        && isset($end_time) && $end_time != ""
        && isset($price) && $price != ""
        && isset($count) && $count != ""
        && isset($status) && $status != ""
        && isset($description) && $description != ""
    ) {
        if (is_numeric($price)) {
            if (is_numeric($count) && $count > 0 && $count < 6) {
                if (str_word_count($description) < 50) {
                    if (in_array($status, [0, 1, 2, 3])) {
                        $stm = $conn->prepare("SELECT * FROM `reservation` WHERE room_id = ? ORDER BY id DESC LIMIT 1");
                        $stm->execute([$room_id]);
                        $lastReservation = $stm->fetch();
                        if (!$lastReservation || $lastReservation['status'] == 3) {
                            $query = "INSERT INTO `reservation` (`user_id`, `room_id`, `start_date`, `end_date`, `start_time`, `end_time`, `price`, `count`, `status`, `description`) 
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                            $stm = $conn->prepare($query);
                            $stm->execute([$user_id, $room_id, $start_date, $end_date, $start_time, $end_time, $price, $count, $status, $description]);
                            $_SESSION['done'] = "رزرو با موفقیت ثبت شد.";
                            Redirect("Admin/reservation/index.php");
                        } else {
                            $_SESSION['error'] = "این اتاق در حال حاضر رزرو شده است و تا زمان چک اوت امکان رزرو مجدد وجود ندارد.";
                            Redirect("Admin/reservation_register/index.php");
                        }
                    } else {
                        $_SESSION['error'] = "وضعیت وارد شده معتبر نیست.";
                        Redirect("Admin/reservation_register/index.php");
                    }
                } else {
                    $_SESSION['error'] = "توضیحات باید کمتر از 50 کلمه باشد.";
                    Redirect("Admin/reservation_register/index.php");
                }
            } else {
                $_SESSION['error'] = "تعداد نفرات باید بین 1 تا 5 باشد.";
                Redirect("Admin/reservation_register/index.php");
            }
        } else {
            $_SESSION['error'] = "قیمت باید عدد باشد.";
            Redirect("Admin/reservation_register/index.php");
        }
    } else {
        $_SESSION['error'] = "همه فیلدهای اجباری را تکمیل کنید.";
        Redirect("Admin/reservation_register/index.php");
    }
} else {
    $_SESSION['error'] = "دسترسی غیرمجاز";
    Redirect("Admin/reservation_register/index.php");
}
