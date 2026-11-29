<?php
require_once "./helpers.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    session_destroy();
    Redirect("Admin/auth/index.php");
} else {
    Redirect("Admin/auth/index.php");
}
?>