<?php
require_once "../../config/conf.php";
$room_id = (int)$_POST['room_id'];
$imgName = $_FILES['image']['name'];
$imgtmp = $_FILES['image']['tmp_name'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (
        isset($room_id) && $room_id != ""
        && isset($imgName) && $imgName != ""
    ) {
        if ($room_id > 0) {
            if (!empty($imgName) && isset($imgName)) {
                $imgName = time() . "_" . $_FILES['image']['name'];
                move_uploaded_file($imgtmp, "../../public/room_gallery/" . $imgName);
            }
            $query = "INSERT INTO `room_gallery`(`room_id`,`image`) VALUES (?,?)";
            $stm = $conn->prepare($query);
            $stm->execute([$room_id, $imgName]);
            $done = "با موفقیت اضافه شد";
            $_SESSION['done'] = $done;
            Redirect("Admin/room_gallery/index.php");
        } else {
            $error = "اتاق نامعتبر میباشد!";
            $_SESSION['error'] = $error;
            Redirect("Admin/room_gallery/index.php");
        }
    } else {
        $error = "همه موارد اجباری می باشد";
        $_SESSION['error'] = $error;
        Redirect("Admin/room_gallery/index.php");
    }
} else {
    $error = "دسترسی غیر مجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/room_gallery/index.php");
}
