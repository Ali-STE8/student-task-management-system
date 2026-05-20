<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $task_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $sql = "UPDATE tasks SET status='Completed' WHERE id='$task_id' AND user_id='$user_id'";
    mysqli_query($conn, $sql);
}

header("Location: dashboard.php");
exit();
?>