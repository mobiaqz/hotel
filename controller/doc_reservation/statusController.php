<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$error = "";
if (isset($id)) {
    $current = $conn->query("SELECT status FROM doc_reservation WHERE id = '$id'")->fetch();
    $newStatus = ($current['status'] == 0) ? 1 : 0;
    $query = "UPDATE doc_reservation SET status = ? WHERE id = ?";
    $stm = $conn->prepare($query);
    $stm->execute([$newStatus, $id]);
    Redirect("Admin/doc_reservation/index.php");
} else {
    $error = "دسترسی غیرمجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/doc_reservation/index.php");
}
?>