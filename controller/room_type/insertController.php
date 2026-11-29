<?php
require_once "../../config/conf.php";
$title = $_POST['title'];
$description = $_POST['description'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (
        isset($title) && $title != ""
        && isset($description) && $description != ""
    ) {
        if (strlen($title) <= 30) {
            if (str_word_count($description) <= 30) {
                $query = "INSERT INTO `room_type`(`title`,`description`) VALUES (?,?)";
                $stm = $conn->prepare($query);
                $stm->execute([$title, $description]);
                $done = "با موفقیت اضافه شد";
                $_SESSION['done'] = $done;
                Redirect("Admin/room_type/index.php");
            } else {
                $error = "توضیحات باید کمتر از 30 کلمه باشد";
                $_SESSION['error'] = $error;
                Redirect("Admin/room_type/index.php");
            }
        } else {
            $error = "عنوان باید کمتر از 10 حرف باشد";
            $_SESSION['error'] = $error;
            Redirect("Admin/room_type/index.php");
        }
    } else {
        $error = "همه موارد اجباری می باشد";
        $_SESSION['error'] = $error;
        Redirect("Admin/room_type/index.php");
    }
} else {
    $error = "دسترسی غیر مجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/room_type/index.php");
}
