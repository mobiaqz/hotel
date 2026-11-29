<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$title = $_POST['full_name'];
$error = "";
if (isset($id)) {
    $query = "DELETE FROM `users` WHERE id = ?";
    $stm = $conn->prepare($query);
    $stm->execute([$id]);
    $done = "با موفقیت حذف شد";
    $_SESSION['done'] = $done;
    Redirect("Admin/users/index.php");
} else {
    $error = "دسترسی غیر مجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/users/index.php");
}
