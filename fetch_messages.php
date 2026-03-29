<?php
session_start();
include("config.php");

$subject_id   = $_GET['subject_id'];
$current_user = $_SESSION['username'];

$sql = "SELECT users.username, messages.message, messages.created_at
        FROM messages
        JOIN users ON messages.user_id = users.id
        WHERE subject_id = '$subject_id'
        ORDER BY messages.id ASC";

$result   = mysqli_query($conn, $sql);
$prev_date = "";

while($row = mysqli_fetch_assoc($result)){

  $is_self   = ($row['username'] === $current_user);
  $side      = $is_self ? "self" : "other";
  $initial   = strtoupper(substr($row['username'], 0, 1));
  $msg_date  = date("F j, Y", strtotime($row['created_at']));
  $msg_time  = date("h:i A",  strtotime($row['created_at']));
  $safe_msg  = htmlspecialchars($row['message']);
  $safe_name = htmlspecialchars($row['username']);

  if($msg_date !== $prev_date){
    echo "<div class='date-sep'>{$msg_date}</div>";
    $prev_date = $msg_date;
  }

  echo "
  <div class='msg-row {$side}'>
    <div class='msg-av'>{$initial}</div>
    <div class='bubble'>
      <div class='who'>{$safe_name}</div>
      <div>{$safe_msg}</div>
      <div class='ts'>{$msg_time}</div>
    </div>
  </div>";
}
?>