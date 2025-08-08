<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

include("dbconfig.php");



$post_id = $_GET['post_id'];

// Fetch comments for the specified post ID
$sqlcaption = "SELECT * FROM posts WHERE post_id = '$post_id'";
$caption_result = mysqli_query($conn, $sqlcaption);
// Output comments
$caption_row = mysqli_fetch_assoc($caption_result);  
if ($caption_row['username'] == $_SESSION['user']) {
  // If $post_user is equal to $_SESSION['user'], display a different link
  echo '<h4>@<a href="profile.php">' . $caption_row['username'] . '</a></h4>';
} else {
  // If $post_user is not equal to $_SESSION['user'], display the original link
  echo '<h4>@<a href="otherprofile.php?user=' . $caption_row['username'] . '">' . $caption_row['username'] . '</a></h4>';
}
echo'
<p id="caption">'.$caption_row['caption'].'</p>
';
?>