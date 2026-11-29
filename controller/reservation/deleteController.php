<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$error = "";
if (isset($id)) {
    $query = "DELETE FROM `reservation` WHERE id = ?";
    $stm = $conn->prepare($query);
    $stm->execute([$id]);
    $done = "با موفقیت حذف شد";
    $_SESSION['done'] = $done;
    Redirect("Admin/reservation/index.php");
} else {
    $error = "دسترسی غیرمجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/reservation/index.php");
}
