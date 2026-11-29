<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$reservation_id = (int)$_POST['reservation_id'];
$room_id = (int)$_POST['room_id'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$national_number = $_POST['national_number'];
$phone_number = $_POST['phone_number'];
$imgName = $_FILES['image']['name'];
$imgtmp = $_FILES['image']['tmp_name'];
$description = $_POST['description'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (
        isset($first_name) && $first_name != ""
        && isset($last_name) && $last_name != ""
        && isset($national_number) && $national_number != ""
        && isset($phone_number) && $phone_number != ""
        && isset($description) && $description != ""
    ) {
        if (strlen($first_name) >= 3) {
            if (strlen($last_name) >= 3) {
                $stm = $conn->prepare("SELECT id FROM `doc_reservation` WHERE id != ? AND reservation_id = ? AND (national_number = ? OR phone_number = ?)");
                $stm->execute([$id, $reservation_id, $national_number, $phone_number]);
                $existNP = $stm->fetch();
                if (preg_match('/^[0-9]{10}$/', $national_number) && !$existNP) {
                    if (preg_match('/^[0-9]{11}$/', $phone_number) && !$existNP) {
                        if (str_word_count($description) <= 30) {
                            $query = "UPDATE `doc_reservation` SET `reservation_id` = ? , `room_id` = ? , `first_name` = ? , `last_name` = ? , `national_number` = ? , `phone_number` = ? , `description` = ?";
                            if (!empty($_FILES['image']['name'])) {
                                $current = $conn->prepare("SELECT image FROM doc_reservation WHERE id = ?");
                                $current->execute([$id]);
                                $current = $current->fetch();
                                $imgName = time() . "_" . $_FILES['image']['name'];
                                if (move_uploaded_file($imgtmp, "../../public/docreservation_images/" . $imgName)) {
                                    if (!empty($current['image']) && file_exists("../../public/docreservation_images/" . $current['image'])) {
                                        unlink("../../public/docreservation_images/" . $current['image']);
                                    }
                                }
                                $query .= " , `image` = ? WHERE id = ?";
                                $values = [$reservation_id, $room_id, $first_name, $last_name, $national_number, $phone_number, $description, $imgName, $id];
                            } else {
                                $query .= " WHERE id = ?";
                                $values = [$reservation_id, $room_id, $first_name, $last_name, $national_number, $phone_number, $description, $id];
                            }
                            $stm = $conn->prepare($query);
                            $stm->execute($values);
                            $_SESSION['done'] = "با موفقیت ویرایش شد.";
                            Redirect("Admin/doc_reservation/index.php");
                        } else {
                            $_SESSION['error'] = "توضیحات نباید بالای 30 کلمه باشد";
                            Redirect("Admin/doc_reservation/index.php");
                        }
                    } else {
                        $_SESSION['error'] = "شماره همراه باید 11 رقم عددی باشد و تکراری نباشد";
                        Redirect("Admin/doc_reservation/index.php");
                    }
                } else {
                    $_SESSION['error'] = "کد ملی باید 10 رقم عددی باشد و تکراری نباشد";
                    Redirect("Admin/doc_reservation/index.php");
                }
            } else {
                $_SESSION['error'] = "تعداد حروف نام خانوادگی باید حداقل سه حرف باشد";
                Redirect("Admin/doc_reservation/index.php");
            }
        } else {
            $_SESSION['error'] = "تعداد حروف نام باید حداقل سه حرف باشد";
            Redirect("Admin/doc_reservation/index.php");
        }
    } else {
        $_SESSION['error'] = "همه فیلدهای اجباری را تکمیل کنید.";
        Redirect("Admin/doc_reservation/index.php");
    }
} else {
    $_SESSION['error'] = "دسترسی غیرمجاز";
    Redirect("Admin/doc_reservation/index.php");
}
