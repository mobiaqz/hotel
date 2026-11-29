<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$error = "";
if (isset($id)) {
    $query = "DELETE FROM `contact_us` WHERE id = ?";
    $stm = $conn->prepare($query);
    $stm->execute([$id]);
    Redirect("Admin/contact_us/index.php");
} else {
    Redirect("Admin/contact_us/index.php");
}
