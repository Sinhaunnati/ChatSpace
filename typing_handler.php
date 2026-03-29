<?php
session_start();
include("config.php");

if(!isset($_SESSION['username'])) exit;

$user_id    = $_SESSION['user_id'];
$subject_id = $_POST['subject_id'];
$action     = $_POST['action']; // 'typing' or 'stop'

if($action === 'typing'){
    $sql = "INSERT INTO typing (user_id, subject_id, updated_at)
            VALUES ('$user_id', '$subject_id', NOW())
            ON DUPLICATE KEY UPDATE updated_at = NOW()";
} else {
    $sql = "DELETE FROM typing WHERE user_id='$user_id' AND subject_id='$subject_id'";
}

mysqli_query($conn, $sql);
exit;
?>