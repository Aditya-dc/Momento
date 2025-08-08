<?php
// Check if a session is already active, otherwise start a new one
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

// Include the database configuration file
include("dbconfig.php");

// Get the current user from the session
$currentUser = $_SESSION['user'];
$sql="SELECT * FROM messages WHERE receiver='$currentUser' AND seen=0";
              $result=mysqli_query($conn,$sql);


$row = mysqli_num_rows($result);

$hasNewMessages = $row > 0 ? true : false;

echo json_encode(array("hasNewMessages" => $hasNewMessages));
?>
