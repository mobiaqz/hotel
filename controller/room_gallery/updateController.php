<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$room_id = $_POST['room_id'];
$imgName = $_FILES['image']['name'];
$imgtmp = $_FILES['image']['tmp_name'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $query = "UPDATE `room_gallery` SET `room_id` = ?";
    if (!empty($_FILES['image']['name'])) {
        $current = $conn->query("SELECT image FROM `room_gallery` WHERE id = '$id'")->fetch();
        $imgName = time() . "_" . $_FILES['image']['name'];
        if (move_uploaded_file($imgtmp, "../../public/room_gallery/" . $imgName)) {
            if (!empty($current['image']) && file_exists("../../public/room_gallery/" . $current['image'])) {
                unlink("../../public/room_gallery/" . $current['image']);
            }
        }
        $query .= " , `image` = ? WHERE id = ?";
        $values = [$room_id, $imgName, $id];
    } else {
        $query .= " WHERE id = ?";
        $values = [$room_id, $id];
    }
    $stm = $conn->prepare($query);
    $stm->execute($values);
    $done = "ویرایش با موفقیت انجام شد";
    $_SESSION['done'] = $done;
    Redirect("Admin/room_gallery/index.php");
} else {
    $error = "دسترسی غیرمجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/room_gallery/index.php");
}
