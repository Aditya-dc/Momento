  
        
<?php
include("dbconfig.php");



$post_id = $_GET['post_id'];

// Fetch comments for the specified post ID
$sql = "SELECT * FROM comments WHERE post_id = '$post_id'";
$comment_result = mysqli_query($conn, $sql);
// Output comments
while ($comments_row = mysqli_fetch_assoc($comment_result)) {
    echo '<li>';
    echo '<a href="otherprofile.php?user='.$comments_row['comment_user'].'"><span id="username">' . $comments_row['comment_user'] . '</span></a>';
    echo '<p class="comment-content">' . $comments_row['comment'] . '</p>';
    echo '</li>';
}

?>
