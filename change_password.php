<?php
session_start();
include("dbconfig.php");

if (isset($_POST['oldpassword'], $_POST['newpassword'], $_POST['cpassword'])) {
    $username = $_SESSION['user'];
    $oldPassword = $_POST['oldpassword'];
    $newPassword = $_POST['newpassword'];
    $confirmPassword = $_POST['cpassword'];

    if ($newPassword !== $confirmPassword) {
        $_SESSION['notpwdchanged'] = true;
        header("Location: profile.php");
        exit();
    }

    $sql = "SELECT * FROM user WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if (password_verify($oldPassword, $user['password'])) {
        $newPasswordHashed = password_hash($newPassword, PASSWORD_BCRYPT);
        $sql2 = "UPDATE user SET password='$newPasswordHashed' WHERE username='$username'";
        mysqli_query($conn, $sql2);
        $_SESSION['pwchanged'] = true;
    } else {
        $_SESSION['notpwdchanged2'] = true;
    }
    header("Location: profile.php");
    exit();
}
?>
