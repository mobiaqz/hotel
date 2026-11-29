<?php
require_once "../../config/conf.php";
$id = (int)$_GET['id'];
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
                        $query = "UPDATE `cafe` SET `title` = ? , `description` = ? , `price` = ? , `cat_id` = ? , `status` = ? ";
                        if (!empty($_FILES['image']['name'])) {
                            $current = $conn->query("SELECT image FROM cafe WHERE id = '$id'")->fetch();
                            $imgName = time() . "_" . $_FILES['image']['name'];
                            if (move_uploaded_file($imgtmp, "../../public/cafe_images/" . $imgName)) {
                                if (!empty($current['image']) && file_exists("../../public/cafe_images/" . $current['image'])) {
                                    unlink("../../public/cafe_images/" . $current['image']);
                                }
                            }
                            $query .= " , `image` = ? WHERE id = ?";
                            $values = [$title, $description, $price, $cat_id, $status, $imgName, $id];
                        } else {
                            $query .= " WHERE id = ?";
                            $values = [$title, $description, $price, $cat_id, $status, $id];
                        }
                        $stm = $conn->prepare($query);
                        $stm->execute($values);
                        $done = "با موفقیت ویرایش شد";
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
