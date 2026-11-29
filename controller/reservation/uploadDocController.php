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
$status = $_POST['status'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (
        isset($first_name) && $first_name != ""
        && isset($last_name) && $last_name != ""
        && isset($national_number) && $national_number != ""
        && isset($phone_number) && $phone_number != ""
        && isset($description) && $description != ""
        && isset($status) && $status != ""
    ) {
        $stm = $conn->prepare("SELECT status, count FROM `reservation` WHERE id = ?");
        $stm->execute([$reservation_id]);
        $reservation = $stm->fetch();
        if ($reservation['status'] != 3 && $reservation['status'] != 2) {
            $stm = $conn->prepare("SELECT COUNT(*) as total FROM `doc_reservation` WHERE reservation_id = ?");
            $stm->execute([$reservation_id]);
            $docCount = $stm->fetch();
            $totalDocs = $docCount['total'] ?? 0;
            $maxPeople = $reservation['count'];
            if ($totalDocs < $maxPeople) {
                if (mb_strlen($first_name) >= 3) {
                    if (mb_strlen($last_name) >= 3) {
                        $stm = $conn->prepare("SELECT id FROM `doc_reservation` WHERE reservation_id = ? AND (national_number = ? OR phone_number = ?)");
                        $stm->execute([$reservation_id, $national_number, $phone_number]);
                        $existNP = $stm->fetch();
                        if (preg_match('/^[0-9]{10}$/', $national_number) && !$existNP) {
                            if (preg_match('/^[0-9]{11}$/', $phone_number) && !$existNP) {
                                if (str_word_count($description) <= 30) {
                                    if ($status == 0 || $status == 1) {
                                        if (!empty($imgName) && isset($imgName)) {
                                            $imgName = time() . "_" . $_FILES['image']['name'];
                                            move_uploaded_file($imgtmp, "../../public/docreservation_images/" . $imgName);
                                        }
                                        $query = "INSERT INTO `doc_reservation`(`reservation_id`,`room_id`,`first_name`,`last_name`,`national_number`,`phone_number`,`image`,`description`,`status`) VALUES (?,?,?,?,?,?,?,?,?)";
                                        $values = [$reservation_id, $room_id, $first_name, $last_name, $national_number, $phone_number, $imgName, $description, $status];
                                        $stm = $conn->prepare($query);
                                        $stm->execute($values);
                                        $done = "با موفقیت آپلود شد";
                                        $_SESSION['done'] = $done;
                                        Redirect("Admin/doc_reservation/index.php");
                                    } else {
                                        $error = "وضعیت فقط می تواند تایید شده یا تایید نشده باشد.";
                                        $_SESSION['error'] = $error;
                                        Redirect("Admin/reservation/index.php");
                                    }
                                } else {
                                    $error = "توضیحات نباید بالای 30 کلمه باشد";
                                    $_SESSION['error'] = $error;
                                    Redirect("Admin/reservation/index.php");
                                }
                            } else {
                                $error = "شماره همراه باید 11 رقم عددی باشد و تکراری نباشد";
                                $_SESSION['error'] = $error;
                                Redirect("Admin/reservation/index.php");
                            }
                        } else {
                            $error = "کد ملی باید 10 رقم عددی باشد و تکراری نباشد";
                            $_SESSION['error'] = $error;
                            Redirect("Admin/reservation/index.php");
                        }
                    } else {
                        $error = "تعداد حروف نام خانوادگی باید حداقل سه حرف باشد";
                        $_SESSION['error'] = $error;
                        Redirect("Admin/reservation/index.php");
                    }
                } else {
                    $error = "تعداد حروف نام باید حداقل سه حرف باشد";
                    $_SESSION['error'] = $error;
                    Redirect("Admin/reservation/index.php");
                }
            } else {
                $_SESSION['error'] = "تعداد مدارک آپلود شده به حداکثر مجاز رسیده.";
                Redirect("Admin/reservation/index.php");
            }
        } else {
            $_SESSION['error'] = "امکان آپلود برای رزرو چک اوت شده و پرداخت شده وجود ندارد.";
            Redirect("Admin/reservation/index.php");
        }
    } else {
        $error = "همه موارد اجباری می باشد";
        $_SESSION['error'] = $error;
        Redirect("Admin/reservation/index.php");
    }
} else {
    $error = "دسترسی غیر مجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/reservation/index.php");
}
