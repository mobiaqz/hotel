<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$status = (int)$_POST['status'];
$error = "";
if (isset($id)) {
    $stm = $conn->prepare("SELECT status FROM `reservation` WHERE id = ?");
    $stm->execute([$id]);
    $currentStatus = $stm->fetch();
    if ($currentStatus['status'] != 3) {
        $query = "UPDATE reservation SET status = ? WHERE id = ?";
        $stm = $conn->prepare($query);
        $stm->execute([$status, $id]);
        Redirect("Admin/reservation/index.php");
    } else {
        $_SESSION['error'] = "امکان ویرایش برای رزرو چک اوت شده وجود ندارد.";
        Redirect("Admin/reservation/index.php");
    }
} else {
    $_SESSION['error'] = "دسترسی غیرمجاز";
    Redirect("Admin/reservation/index.php");
}
