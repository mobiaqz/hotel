<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
$title = $_POST['title'];
$imgName = $_FILES['image']['name'];
$imgtmp = $_FILES['image']['tmp_name'];
$description = $_POST['description'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (
        isset($title) && $title != ""
        && isset($description) && $description != ""
    ) {
        if (strlen($title) <= 30) {
            if (str_word_count($description) <= 30) {
                $query = "UPDATE `cafe_category` SET `title` = ? , `description` = ?";
                if (!empty($_FILES['image']['name'])) {
                    $current = $conn->query("SELECT image FROM `cafe_category` WHERE id = '$id'")->fetch();
                    $imgName = time() . "_" . $_FILES['image']['name'];
                    if (move_uploaded_file($imgtmp, "../../public/cafecategories_images/" . $imgName)) {
                        if (!empty($current['image']) && file_exists("../../public/cafecategories_images/" . $current['image'])) {
                            unlink("../../public/cafecategories_images/" . $current['image']);
                        }
                    }
                    $query .= " , `image` = ? WHERE id = ?";
                    $values = [$title, $description, $imgName, $id];
                } else {
                    $query .= " WHERE id = ?";
                    $values = [$title, $description, $id];
                }
                $stm = $conn->prepare($query);
                $stm->execute($values);
                $done = "ویرایش با موفقیت انجام شد";
                $_SESSION['done'] = $done;
                Redirect("Admin/cafe_categories/index.php");
            } else {
                $error = "توضیحات باید زیر 30 کلمه باشد";
                $_SESSION['error'] = $error;
                Redirect("Admin/cafe_categories/index.php");
            }
        } else {
            $error = "عنوان باید زیر 30 کلمه باشد";
            $_SESSION['error'] = $error;
            Redirect("Admin/cafe_categories/index.php");
        }
    } else {
        $error = "عنوان و توضیحات اجباری می باشند";
        $_SESSION['error'] = $error;
        Redirect("Admin/cafe_categories/index.php");
    }
} else {
    $error = "دسترسی غیرمجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/cafe_categories/index.php");
}
