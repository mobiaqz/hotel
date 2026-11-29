<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$error = "";
if (isset($id)) {
    $current = $conn->query("SELECT status FROM contact_us WHERE id = '$id'")->fetch();
    $newStatus = ($current['status'] == 0) ? 1 : 0;
    $query = "UPDATE contact_us SET status = ? WHERE id = ?";
    $stm = $conn->prepare($query);
    $stm->execute([$newStatus, $id]);
    Redirect("Admin/contact_us/index.php");
} else {
    Redirect("Admin/contact_us/index.php");
}
