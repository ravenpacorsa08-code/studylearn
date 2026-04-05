<?php
include 'config.php';
session_start();

$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';

if ($user_role != 'admin') {
    header("Location: index.php");
    exit;
}

if (isset($_POST['change_role'])) {
    $user_id = intval($_POST['user_id']);
    $new_role = $_POST['role'];

    if (in_array($new_role, ['admin','instructor','student'])) {
        mysqli_query($conn, "UPDATE users SET role='$new_role' WHERE id='$user_id'");
        header("Location: index.php?msg=Role updated successfully");
        exit;
    } else {
        header("Location: index.php?msg=Invalid role selected");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>