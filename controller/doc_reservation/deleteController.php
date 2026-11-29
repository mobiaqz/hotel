<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$error = "";
if (isset($id)) {
    $current = $conn->query("SELECT image FROM `doc_reservation` WHERE id = '$id'")->fetch();
    unlink("../../public/docreservation_images/" . $current['image']);
    $query = "DELETE FROM `doc_reservation` WHERE id = ?";
    $stm = $conn->prepare($query);
    $stm->execute([$id]);
    $done = "با موفقیت حذف شد";
    $_SESSION['done'] = $done;
    Redirect("Admin/doc_reservation/index.php");
} else {
    $error = "دسترسی غیرمجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/doc_reservation/index.php");
}