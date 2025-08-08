<?php
include("dbconfig.php");
session_start();

if (isset($_POST['search_input'])) {
    $searchedUsername = $_POST['search_input'];
    $words = explode(" ", $searchedUsername);

    // Query the database to retrieve user information based on the searched username
    $searched = "SELECT * FROM user WHERE ";
    foreach ($words as $index => $word) {
        if ($index > 0) {
            $searched .= "OR ";
        }
        $searched .= "username LIKE '%$word%' ";
    }
    $result = mysqli_query($conn, $searched);

    // Output the search results
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<div class="profile-wrapper">';
            if ($row['user_photo'] != null) {
                echo '<img src="data:image/jpg;base64,' . base64_encode($row['user_photo']) . '" id="profile-img" alt="Profile Image">';
            } else {
                echo '<img src="./assets/user.png" id="profile-img" alt="Profile Image">';
            }
            echo '<div class="user-info">';
            if ($row['username'] == $_SESSION['user']) {
                echo '<a href="profile.php"><h2>' . $row['user'] . '</h2></a>';
                echo '<a href="profile.php"><h3>@' . $row['username'] . '</h3></a>';
            } else {
                echo '<a href="otherprofile.php?user=' . $row['username'] . '"><h2>' . $row['user'] . '</h2></a>';
                echo '<a href="otherprofile.php?user=' . $row['username'] . '"><h3>@' . $row['username'] . '</h3></a>';
            }
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo '<div class="user-info">';
        echo '<h2>NO USER FOUND</h2>';
        echo '</div>';
    }
}
?>
