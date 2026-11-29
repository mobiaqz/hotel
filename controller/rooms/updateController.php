<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$title = $_POST['title'];
$type_id = $_POST['type_id'];
$room_number = $_POST['room_number'];
$count = (int)$_POST['count'];
$description = $_POST['description'];
$status = $_POST['status'];
$imgName = $_FILES['image']['name'];
$imgtmp = $_FILES['image']['tmp_name'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (
        isset($title) && $title != ""
        && isset($type_id) && $type_id != ""
        && isset($room_number) && $room_number != ""
        && isset($count) && $count != ""
        && isset($description) && $description != ""
        && isset($status) && $status != ""
    ) {
        if (strlen($title) >= 2) {
            if (is_numeric($type_id)) {
                if (strlen($room_number) < 4) {
                    $stm = $conn->prepare("SELECT id FROM rooms WHERE room_number = ? AND id != ?");
                    $stm->execute([$room_number, $id]);
                    $room = $stm->fetch();
                    if (!$room) {
                        if ($count < 6) {
                            if (str_word_count($description) < 100) {
                                if ($status == 0 || $status == 1) {
                                    $query = "UPDATE `rooms` SET `title` = ? , `type_id` = ? , `room_number` = ? , `count` = ? , `description` = ? , `status` = ?";
                                    if (!empty($_FILES['image']['name'])) {
                                        $current = $conn->prepare("SELECT image FROM rooms WHERE id = ?");
                                        $current->execute([$id]);
                                        $current = $current->fetch();
                                        $imgName = time() . "_" . $_FILES['image']['name'];
                                        if (move_uploaded_file($imgtmp, "../../public/rooms_images/" . $imgName)) {
                                            if (!empty($current['image']) && file_exists("../../public/rooms_images/" . $current['image'])) {
                                                unlink("../../public/rooms_images/" . $current['image']);
                                            }
                                        }
                                        $query .= " , `image` = ? WHERE id = ?";
                                        $values = [$title, $type_id, $room_number, $count, $description, $status, $imgName, $id];
                                    } else {
                                        $query .= " WHERE id = ?";
                                        $values = [$title, $type_id, $room_number, $count, $description, $status, $id];
                                    }
                                    $stm = $conn->prepare($query);
                                    $stm->execute($values);
                                    $_SESSION['done'] = "اطلاعات اتاق با موفقیت ویرایش شد.";
                                    Redirect("Admin/rooms/index.php");
                                } else {
                                    $_SESSION['error'] = "وضعیت نامعتبر است.";
                                    Redirect("Admin/rooms/index.php");
                                }
                            } else {
                                $_SESSION['error'] = "توضیحات باید کمتر از 100 کلمه باشد.";
                                Redirect("Admin/rooms/index.php");
                            }
                        } else {
                            $_SESSION['error'] = "ظرفیت اتاق حداکثر 5 نفر است.";
                            Redirect("Admin/rooms/index.php");
                        }
                    } else {
                        $_SESSION['error'] = "شماره اتاق نباید تکراری باشد!";
                        Redirect("Admin/rooms/index.php");
                    }
                } else {
                    $_SESSION['error'] = "شماره اتاق باید کمتر از 4 رقم باشد.";
                    Redirect("Admin/rooms/index.php");
                }
            } else {
                $_SESSION['error'] = "شناسه نوع اتاق باید عدد باشد.";
                Redirect("Admin/rooms/index.php");
            }
        } else {
            $_SESSION['error'] = "عنوان باید حداقل 2 کاراکتر باشد.";
            Redirect("Admin/rooms/index.php");
        }
    } else {
        $_SESSION['error'] = "همه فیلدهای اجباری را تکمیل کنید.";
        Redirect("Admin/rooms/index.php");
    }
} else {
    $_SESSION['error'] = "دسترسی غیرمجاز";
    Redirect("Admin/rooms/index.php");
}
