<?php
require_once "../../config/conf.php";
$title = $_POST['title'];
$logoName = $_FILES['logo']['name'];
$logotmp = $_FILES['logo']['tmp_name'];
$description = $_POST['description'];
$address = $_POST['address'];
$phone = $_POST['phone'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (
        isset($title) && $title != ""
        && isset($description) && $description != ""
        && isset($address) && $address != ""
        && isset($phone) && $phone != ""
    ) {
        if (strlen($title) >= 2) {
            if (str_word_count($description) <= 30) {
                if (str_word_count($address) <= 20) {
                    if (is_numeric($phone)) {
                        $query = "UPDATE `settings` SET `title` = ? , `description` = ? , `address` = ? , `phone` = ?";
                        if (!empty($_FILES['logo']['name'])) {
                            $current = $conn->query("SELECT logo FROM settings LIMIT 1")->fetch();
                            $logoName = time() . "_" . $_FILES['logo']['name'];
                            if (move_uploaded_file($logotmp, "../../public/settings_images/" . $logoName)) {
                                if (!empty($current['logo']) && file_exists("../../public/settings_images/" . $current['logo'])) {
                                    unlink("../../public/settings_images/" . $current['logo']);
                                }
                            }
                            $query .= " , `logo` = ? LIMIT 1";
                            $values = [$title, $description, $address, $phone, $logoName];
                        } else {
                            $query .= " LIMIT 1";
                            $values = [$title, $description, $address, $phone];
                        }
                        $stm = $conn->prepare($query);
                        $stm->execute($values);
                        $done = "با موفقیت ویرایش شد";
                        $_SESSION['done'] = $done;
                        Redirect("Admin/settings/index.php");
                    } else {
                        $error = "تلفن فقط باید شامل اعداد باشد.";
                        $_SESSION['error'] = $error;
                        Redirect("Admin/settings/index.php");
                    }
                } else {
                    $error = "آدرس باید کمتر از 20 کلمه باشد";
                    $_SESSION['error'] = $error;
                    Redirect("Admin/settings/index.php");
                }
            } else {
                $error = "توضیحات باید کمتر از 30 کلمه باشد";
                $_SESSION['error'] = $error;
                Redirect("Admin/settings/index.php");
            }
        } else {
            $error = "تعداد حروف عنوان باید بیشتر از 2 حرف باشد";
            $_SESSION['error'] = $error;
            Redirect("Admin/settings/index.php");
        }
    } else {
        $error = "موارد اجباری را وارد کنید";
        $_SESSION['error'] = $error;
        Redirect("Admin/settings/index.php");
    }
} else {
    $error = "دسترسی غیرمجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/settings/index.php");
}
