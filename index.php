<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: ./tasks.php');
    exit;
} else {
    header('Location: ./auth/login.php');
    exit;
}
?>
