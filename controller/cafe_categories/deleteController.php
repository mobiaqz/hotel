<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$error = "";
if (isset($id)) {
    $current = $conn->query("SELECT image FROM `cafe_category` WHERE id = '$id'")->fetch();
    unlink("../../public/cafecategories_images/" . $current['image']);
    $query = "DELETE FROM `cafe_category` WHERE id = ?";
    $stm = $conn->prepare($query);
    $stm->execute([$id]);
    $done = "با موفقیت حذف شد";
    $_SESSION['done'] = $done;
    Redirect("Admin/cafe_categories/index.php");
} else {
    $error = "دسترسی غیرمجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/cafe_categories/index.php");
}
