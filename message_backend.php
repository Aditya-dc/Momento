<?php
session_start();
include("dbconfig.php");

if (isset($_SESSION['user']) && isset($_POST['otherperson']) && isset($_POST['message'])) {
    $sender = $_SESSION['user'];
    $receiver = $_POST['otherperson'];
    $message=mysqli_real_escape_string($conn,$_POST['message']);
    
    $sql4="UPDATE messages SET seen = 1 WHERE sender='$receiver' AND receiver='$sender'";
mysqli_query($conn,$sql4);
    $sql = "INSERT INTO messages (sender, message, receiver, seen) VALUES ('$sender', '$message', '$receiver', 0)";
    mysqli_query($conn, $sql);

}
?>
