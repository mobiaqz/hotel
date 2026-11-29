<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$error = "";
if (isset($id)) {
    $current = $conn->query("SELECT image FROM cafe WHERE id = '$id'")->fetch();
    unlink("../../public/cafe_images/" . $current['image']);
    $query = "DELETE FROM `cafe` WHERE id = ?";
    $stm = $conn->prepare($query);
    $stm->execute([$id]);
    $done = "با موفقیت حذف شد";
    $_SESSION['done'] = $done;
    Redirect("Admin/cafe/index.php");
} else {
    $error = "دسترسی غیر مجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/cafe/index.php");
}
