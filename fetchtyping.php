<?php
session_start();
include("config.php");

if(!isset($_SESSION['username'])) exit;

$subject_id   = $_GET['subject_id'];
$current_user = $_SESSION['username'];
$user_id      = $_SESSION['user_id'];

// Get users typing in last 4 seconds, excluding self
$sql = "SELECT users.username FROM typing
        JOIN users ON typing.user_id = users.id
        WHERE typing.subject_id = '$subject_id'
        AND typing.user_id != '$user_id'
        AND typing.updated_at >= NOW() - INTERVAL 4 SECOND";

$result = mysqli_query($conn, $sql);
$typers = [];

while($row = mysqli_fetch_assoc($result)){
    $typers[] = $row['username'];
}

if(count($typers) === 0){
    echo "";
} elseif(count($typers) === 1){
    echo $typers[0] . " is typing";
} elseif(count($typers) === 2){
    echo $typers[0] . " and " . $typers[1] . " are typing";
} else {
    echo "Several people are typing";
}
?>