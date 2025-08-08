<?php
include("dbconfig.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = $_POST['post_id'];
    $comment_content = $_POST['comment_content'];
    $user = $_SESSION['user'];

    $sql6 = "INSERT INTO comments (`comment_id`, `post_id`, `comment_user`, `comment`) VALUES (NULL, '$post_id', '$user', '$comment_content')";
    if (mysqli_query($conn, $sql6)) {
        // Return the new comment in the response
        echo json_encode([
            'status' => 'success',
            'comment' => [
                'comment_user' => $user,
                'comment' => $comment_content
            ]
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add comment']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

?>
