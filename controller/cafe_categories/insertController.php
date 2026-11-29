<?php
require_once "../../config/conf.php";
$title = $_POST['title'];
$imgName = $_FILES['image']['name'];
$imgtmp = $_FILES['image']['tmp_name'];
$description = $_POST['description'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (
        isset($title) && $title != ""
        && isset($description) && $description != ""
    ) {
        if (strlen($title) <= 30) {
            if (str_word_count($description) <= 30) {
                if (!empty($imgName) && isset($imgName)) {
                    $imgName = time() . "_" . $_FILES['image']['name'];
                    move_uploaded_file($imgtmp, "../../public/cafecategories_images/" . $imgName);
                }
                $query = "INSERT INTO `cafe_category`(`title`,`image`,`description`) VALUES (?,?,?)";
                $stm = $conn->prepare($query);
                $stm->execute([$title, $imgName, $description]);
                $done = "با موفقیت اضافه شد";
                $_SESSION['done'] = $done;
                Redirect("Admin/cafe_categories/index.php");
            } else {
                $error = "توضیحات باید کمتر از 30 کلمه باشد";
                $_SESSION['error'] = $error;
                Redirect("Admin/cafe_categories/index.php");
            }
        } else {
            $error = "عنوان باید کمتر از 10 حرف باشد";
            $_SESSION['error'] = $error;
            Redirect("Admin/cafe_categories/index.php");
        }
    } else {
        $error = "همه موارد اجباری می باشد";
        $_SESSION['error'] = $error;
        Redirect("Admin/cafe_categories/index.php");
    }
} else {
    $error = "دسترسی غیر مجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/cafe_categories/index.php");
}
