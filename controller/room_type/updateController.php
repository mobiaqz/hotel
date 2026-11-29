<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (
        isset($title) && $title != ""
        && isset($description) && $description != ""
    ) {
        if (strlen($title) <= 40) {
            if (str_word_count($description) <= 30) {
                $query = "UPDATE `room_type` SET `title` = ? , `description` = ? WHERE id = ?";
                $stm = $conn->prepare($query);
                $stm->execute([$title,$description,$id]);
                $done = "ویرایش با موفقیت انجام شد";
                $_SESSION['done'] = $done;
                Redirect("Admin/room_type/index.php");
            } else {
                $error = "توضیحات باید زیر 30 کلمه باشد";
                $_SESSION['error'] = $error;
                Redirect("Admin/room_type/index.php");
            }
        } else {
            $error = "عنوان باید زیر 40 حرف باشد";
            $_SESSION['error'] = $error;
            Redirect("Admin/room_type/index.php");
        }
    } else {
        $error = "عنوان و توضیحات اجباری می باشند";
        $_SESSION['error'] = $error;
        Redirect("Admin/room_type/index.php");
    }
} else {
    $error = "دسترسی غیرمجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/room_type/index.php");
}
?>