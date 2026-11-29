<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$error = "";
if (isset($id)) {
    $current = $conn->query("SELECT image FROM room_gallery WHERE id = '$id'")->fetch();
    unlink("../../public/room_gallery/" . $current['image']);
    $query = "DELETE FROM `room_gallery` WHERE id = ?";
    $stm = $conn->prepare($query);
    $stm->execute([$id]);
    $done = "با موفقیت حذف شد";
    $_SESSION['done'] = $done;
    Redirect("Admin/room_gallery/index.php");
} else {
    $error = "دسترسی غیر مجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/room_gallery/index.php");
}
