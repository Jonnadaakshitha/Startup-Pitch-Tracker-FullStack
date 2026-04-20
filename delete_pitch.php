<?php
session_start();
include 'includes/db.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Security: Only delete if the pitch belongs to the logged-in user
    $sql = "DELETE FROM pitches WHERE id = $id AND user_id = $user_id";
    mysqli_query($conn, $sql);
}

header("Location: dashboard.php");
exit();
?>