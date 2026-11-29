<?php
require_once "../../config/conf.php";
$title = $_POST['title'];
$imgName = $_FILES['image']['name'];
$imgtmp = $_FILES['image']['tmp_name'];
$description = $_POST['description'];
$price = (int)$_POST['price'];
$cat_id = (int)$_POST['cat_id'];
$status = $_POST['status'];
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (
        isset($title) && $title != ""
        && isset($description) && $description != ""
        && isset($price) && $price != ""
        && isset($cat_id) && $cat_id != ""
        && isset($status) && $status != ""
    ) {
        if (strlen($title) >= 2) {
            if (is_numeric($price)) {
                if (str_word_count($description) < 100) {
                    if ($status == 0 || $status == 1) {
                        if (!empty($imgName) && isset($imgName)) {
                            $imgName = time() . "_" . $_FILES['image']['name'];
                            move_uploaded_file($imgtmp, "../../public/cafe_images/" . $imgName);
                        }
                        $query = "INSERT INTO `cafe` (`title`,`image`,`description`,`price`,`cat_id`,`status`) VALUES (?,?,?,?,?,?)";
                        $stm = $conn->prepare($query);
                        $stm->execute([$title, $imgName, $description, $price, $cat_id, $status]);
                        $done = "با موفقیت اضافه شد";
                        $_SESSION['done'] = $done;
                        Redirect("Admin/cafe/index.php");
                    } else {
                        $error = "وضعیت فقط می تواند موجود یا غیر موجود باشد.";
                        $_SESSION['error'] = $error;
                        Redirect("Admin/cafe/index.php");
                    }
                } else {
                    $error = "توضیحات غذا باید بیشتر از 2 کلمه باشد";
                    $_SESSION['error'] = $error;
                    Redirect("Admin/cafe/index.php");
                }
            } else {
                $error = "قیمت غذا ها فقط می تواند شامل اعداد باشد";
                $_SESSION['error'] = $error;
                Redirect("Admin/cafe/index.php");
            }
        } else {
            $error = "تعداد حروف عنوان باید حداقل دو حرف باشد";
            $_SESSION['error'] = $error;
            Redirect("Admin/cafe/index.php");
        }
    } else {
        $error = "همه موارد اجباری می باشد";
        $_SESSION['error'] = $error;
        Redirect("Admin/cafe/index.php");
    }
} else {
    $error = "دسترسی غیر مجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/cafe/index.php");
}
