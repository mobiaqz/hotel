<?php
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    Redirect("Admin/auth/index.php");
}