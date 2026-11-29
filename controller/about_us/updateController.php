<?php
require_once "../../config/conf.php";
$title = $_POST['title'];
$image1Name = $_FILES['image_1']['name'];
$image1tmp = $_FILES['image_1']['tmp_name'];
$image2Name = $_FILES['image_2']['name'];
$image2tmp = $_FILES['image_2']['tmp_name'];
$image3Name = $_FILES['image_3']['name'];
$image3tmp = $_FILES['image_3']['tmp_name'];
$description = $_POST['description'];
$content = $_POST['content'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (
        isset($title) && $title != ""
        && isset($description) && $description != ""
        && isset($content) && $content != ""
    ) {
        if (strlen($title) >= 2) {
            if (str_word_count($description) <= 30) {
                if (str_word_count($content) <= 50) {
                    $query = "UPDATE `about_us` SET `title` = ? , `description` = ? , `content` = ?";
                    $values = [$title, $description, $content];
                    $current = $conn->query("SELECT `image_1` ,`image_2`,`image_3` FROM about_us LIMIT 1")->fetch();
                    if (!empty($_FILES['image_1']['name'])) {
                        $image1Name = time() . "_" . $_FILES['image_1']['name'];
                        if (move_uploaded_file($image1tmp, "../../public/aboutus_images/" . $image1Name)) {
                            if (
                                !empty($current['image_1']) && file_exists("../../public/aboutus_images/" . $current['image_1'])
                            ) {
                                unlink("../../public/aboutus_images/" . $current['image_1']);
                            }
                            $query .= " , image_1 = ?";
                            $values[] = $image1Name;
                        } else {
                            $_SESSION['error'] = "آپلود تصویر اول ناموفق بود";
                            Redirect("Admin/about_us/index.php");
                        }
                    }
                    if (!empty($_FILES['image_2']['name'])) {
                        $image2Name = time() . "_" . $_FILES['image_2']['name'];
                        if (move_uploaded_file($image2tmp, "../../public/aboutus_images/" . $image2Name)) {
                            if (
                                !empty($current['image_2']) &&
                                file_exists("../../public/aboutus_images/" . $current['image_2'])
                            ) {
                                unlink("../../public/aboutus_images/" . $current['image_2']);
                            }
                            $query .= " , image_2 = ?";
                            $values[] = $image2Name;
                        } else {
                            $_SESSION['error'] = "آپلود تصویر اول ناموفق بود";
                            Redirect("Admin/about_us/index.php");
                        }
                    }
                    if (!empty($_FILES['image_3']['name'])) {
                        $image3Name = time() . "_" . $_FILES['image_3']['name'];
                        if (move_uploaded_file($image3tmp, "../../public/aboutus_images/" . $image3Name)) {
                            if (
                                !empty($current['image_3']) &&
                                file_exists("../../public/aboutus_images/" . $current['image_3'])
                            ) {
                                unlink("../../public/aboutus_images/" . $current['image_3']);
                            }
                            $query .= " , image_3 = ?";
                            $values[] = $image3Name;
                        } else {
                            $_SESSION['error'] = "آپلود تصویر اول ناموفق بود";
                            Redirect("Admin/about_us/index.php");
                        }
                    }
                    $query .= " LIMIT 1";
                    $stm = $conn->prepare($query);
                    $stm->execute($values);
                    $done = "با موفقیت ویرایش شد";
                    $_SESSION['done'] = $done;
                    Redirect("Admin/about_us/index.php");
                } else {
                    $error = "محتوا باید کمتر از 50 کلمه باشد";
                    $_SESSION['error'] = $error;
                    Redirect("Admin/about_us/index.php");
                }
            } else {
                $error = "توضیحات باید کمتر از 30 کلمه باشد";
                $_SESSION['error'] = $error;
                Redirect("Admin/about_us/index.php");
            }
        } else {
            $error = "تعداد حروف عنوان باید بیشتر از 2 حرف باشد";
            $_SESSION['error'] = $error;
            Redirect("Admin/about_us/index.php");
        }
    } else {
        $error = "موارد اجباری را وارد کنید";
        $_SESSION['error'] = $error;
        Redirect("Admin/about_us/index.php");
    }
} else {
    $error = "دسترسی غیرمجاز";
    $_SESSION['error'] = $error;
    Redirect("Admin/about_us/index.php");
}
