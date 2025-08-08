<?php
include("dbconfig.php");
session_start();
$user=$_SESSION['user'];
$sqldeleteacc="DELETE FROM user WHERE username='$user'";
mysqli_query($conn,$sqldeleteacc);

$sqldelcomm="DELETE FROM comments WHERE comment_user='$user'";
mysqli_query($conn,$sqldelcomm);

$sqldelpost="DELETE FROM posts WHERE username='$user'";
mysqli_query($conn,$sqldelpost);

$sqlfollow="DELETE FROM follow WHERE user='$user' OR otherperson='$user'";
mysqli_query($conn,$sqlfollow);

$sqlmsg="DELETE FROM messages WHERE sender='$user' OR receiver='$user'";
mysqli_query($conn,$sqlmsg);

unset($_SESSION['user']);
$_SESSION['deleted']="account deleted";

header("location:landing.php");
?>