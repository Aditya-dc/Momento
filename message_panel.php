<?php
// Check if a session is already active, otherwise start a new one
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

// Include the database configuration file
include("dbconfig.php");

// Get the current user from the session
$currentUser = $_SESSION['user'];

// Query to retrieve usernames of recently messaged people
$sql = "SELECT IF(sender='$currentUser', receiver, sender) AS other_person
        FROM messages 
        WHERE sender='$currentUser' OR receiver='$currentUser'
        GROUP BY other_person
        ORDER BY MAX(message_id) DESC"; // Order by the maximum message_id in descending order

$result = mysqli_query($conn, $sql); // Execute the query

while ($row = mysqli_fetch_assoc($result)) {
  $otherPerson = $row['other_person']; // Get the username of the other person

  // Retrieve the last message exchanged between the current user and the other person
  $lastMessageSql = "SELECT * 
                     FROM messages 
                     WHERE (sender='$currentUser' AND receiver='$otherPerson') 
                           OR (sender='$otherPerson' AND receiver='$currentUser') 
                     ORDER BY message_id DESC 
                     LIMIT 1";

  $lastMessageResult = mysqli_query($conn, $lastMessageSql); // Execute the query
  $lastMessage = mysqli_fetch_assoc($lastMessageResult); // Get the last message details

  // Check if there's a last message and the user who received it
  if ($lastMessage) {
    $trimmedMessage = substr($lastMessage['message'], 0, 20); // Truncate the message to 20 characters

    // Check the 'seen' status of the message
    if ($lastMessage['seen'] == 0 && $lastMessage['receiver'] == $currentUser) {
      // Display unread message with a red dot
      echo '<div class="user-container unread">
              <a href="update_seen_status.php?message_id=' . $lastMessage['message_id'] . '">
                <img src="/social/assets/dot.png" alt="">
                <h4 class="user-id">' . $otherPerson . '</h4>
                <p>'. $lastMessage['sender'].' : '. $trimmedMessage . (strlen($lastMessage['message']) > 20 ? "..." : "") .'</p>
              </a>
            </div>';
    } else {
      // Display the message (trimmed)
      echo '<div class="user-container">
              <a href="messages.php?otherperson=' . $otherPerson.'">
                <h4 class="user-id">' . $otherPerson . '</h4>
                <p>'. $lastMessage['sender'].': ' . $trimmedMessage . (strlen($lastMessage['message']) > 20 ? "..." : "") .'</p>
              </a>
            </div>';
    }
  } else {
    // Handle the case where there's no last message (e.g., display "No messages yet")
    echo '<p>No messages yet with ' . $otherPerson . '.</p>';
  }
}

?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
<script>
function openChat(otherPerson, messageId) {
  // AJAX call to update the seen status (unchanged)
  console.log("openChat function called with otherPerson: ", otherPerson, " and messageId: ", messageId);
  var xhr = new XMLHttpRequest();
  xhr.onreadystatechange = function() {
    if (xhr.readyState === XMLHttpRequest.DONE) {
      if (xhr.status === 200) {
        console.log("Message seen status updated successfully");
      } else {
        console.error("Error updating message seen status:", xhr.statusText);
      }
    }
  };
  xhr.open('POST', 'update_seen_status.php');
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  xhr.send('message_id=' + messageId);

  // Redirect or perform other actions as needed
}


</script>
<script>
function openChat(otherPerson) {
  // Set session variable and redirect to messages page (unchanged)
  

    // <form action="message_display.php"
    <?php 
$_SESSION['show']="show"; ?>
    window.location.href = 'messages.php?otherperson=' + otherPerson;
 }
</script>



