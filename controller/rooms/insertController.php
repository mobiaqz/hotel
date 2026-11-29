<?php
require_once "../../config/conf.php";
$title = $_POST['title'];
$type_id = $_POST['type_id'];
$room_number = $_POST['room_number'];
$count = (int)$_POST['count'];
$imgName = $_FILES['image']['name'];
$imgtmp = $_FILES['image']['tmp_name'];
$description = $_POST['description'];
$status = $_POST['status'];
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (
        isset($title) && $title != ""
        && isset($type_id) && $type_id != ""
        && isset($room_number) && $room_number != ""
        && isset($imgName) && $imgName != ""
        && isset($count) && $count != ""
        && isset($description) && $description != ""
        && isset($status) && $status != ""
    ) {
        if (strlen($title) >= 2) {
            if (is_numeric($type_id)) {
                $room = $conn->query("SELECT room_number FROM rooms WHERE room_number = '$room_number'")->fetch();
                if (!$room) {
                    if (strlen($room_number) < 4) {
                        if ($count < 6) {
                            if (str_word_count($description) < 100) {
                                if ($status == 0 || $status == 1) {
                                    if (!empty($imgName) && isset($imgName)) {
                                        $imgName = time() . "_" . $_FILES['image']['name'];
                                        move_uploaded_file($imgtmp, "../../public/rooms_images/" . $imgName);
                                    }
                                    $query = "INSERT INTO `rooms` (`title`,`type_id`,`room_number`,`count`,`image`,`description`,`status`) VALUES (?,?,?,?,?,?,?)";
                                    $stm = $conn->prepare($query);
                                    $stm->execute([$title, $type_id, $room_number, $count, $imgName, $description, $status]);
                                    $done = "با موفقیت اضافه شد";
                                    $_SESSION['done'] = $done;
                                    Redirect("Admin/rooms/index.php");
                                } else {
                                    $error = "وضعیت فقط می تواند فعال یا غیرفعال باشد.";
                                    $_SESSION['error'] = $error;
                                    Redirect("Admin/rooms/index.php");
                                }
                            } else {
                                $error = "توضیخات باید زیر 100 کلمه باشد.";
                                $_SESSION['error'] = $error;
                                Redirect("Admin/rooms/index.php");
                            }
                        } else {
                            $error = "ظرفیت اتاق حداکثر 5 نفر است.";
                            $_SESSION['error'] = $error;
                            Redirect("Admin/rooms/index.php");
                        }
                    } else {
                        $error = "شماره اتاق باید کمتر از 4 حرف باشه.";
                        $_SESSION['error'] = $error;
                        Redirect("Admin/rooms/index.php");
                    }
                } else {
                    $error = "شماره اتاق تکراری می باشد!";
                    $_SESSION['error'] = $error;
                    Redirect("Admin/rooms/index.php");
                }
            } else {
                $error = "نوع اتاق باید شامل اعداد باشه.";
                $_SESSION['error'] = $error;
                Redirect("Admin/rooms/index.php");
            }
        } else {
            $error = "تعداد حروف عنوان باید حداقل دو حرف باشد";
            $_SESSION['error'] = $error;
            Redirect("Admin/rooms/index.php");
        }
    } else {
        $error = "همه موارد اجباری می باشد";
        $_SESSION['error'] = $error;
        Redirect("Admin/rooms/index.php");
    }
} else {
    $error = "دسترسی غیر مجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/rooms/index.php");
}
