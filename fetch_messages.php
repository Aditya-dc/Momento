<?php
session_start();
include("dbconfig.php");

if(isset($_SESSION['user']) && isset($_POST['otherperson'])) {
    $user = $_SESSION['user'];
    $otherperson = $_POST['otherperson'];

    $sql = "SELECT * FROM messages WHERE (sender='$user' AND receiver='$otherperson') OR (sender='$otherperson' AND receiver='$user')";
    $result = mysqli_query($conn, $sql);

    while ($rows = mysqli_fetch_assoc($result)) {
        if ($rows['sender'] == $user) {
            echo '<li class="chat outgoing">
                    <p>', htmlspecialchars($rows['message']), '</p>
                  </li>';
        } elseif ($rows['sender'] == $otherperson) {
            echo '<li class="chat incoming">
                    <p>', htmlspecialchars($rows['message']), '</p>
                  </li>';
        }
    }
}
?>
