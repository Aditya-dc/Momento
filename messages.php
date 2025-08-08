<?php 
session_start();
if(!isset($_SESSION['user'])){
    header("location:landing.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Momento</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="messages699.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <!-- NAVBAR -->
    <nav>
        <a href="index.php" id="logo-link"><h3 id="logo">Momento</h3></a>
        <ul id="navbar">
            <a href="index.php" class="nav-link">
                <li>Home</li>
            </a>
            <a href="messages.php" class="nav-link active">
                <li>Messages</li>
            </a>
            <a href="explore.php" class="nav-link">
                <li>Explore</li>
            </a>
            <!-- <a href="" class="nav-link">
                <li>Felix AI</li> -->
            <!-- </a> -->
            <a href="profile.php" class="nav-link">
                <li>Profile</li>
            </a>
        </ul>
        <?php
        if(!isset($_SESSION['user'])){
            echo'<li><a href="landing.php" class="login-btn">Login</a></li>';
        }
        if(isset($_SESSION['user'])){
            echo'<li ><a href="logout.php"  class="login-btn">Logout</a></li>';
        }
        ?>
         <img src="/social/assets/Hamburger_icon.svg.png" alt="" id="hamburger">
         <img src="/social/assets/close.png" id="close" alt="">
    </nav>

    <section class="wrapper">
        <div class="left-panel">
            <div class="user-container-wrapper" id="message-panel">
                <?php include("message_panel.php"); ?>
            </div>
        </div>

        <div class="right-panel">
            <?php
            if(isset($_GET['otherperson'])){
                if(isset($_SESSION['show'])){
                    if (session_status() == PHP_SESSION_NONE) {
                        session_start();
                    }
                    include("dbconfig.php");
                    $user = $_SESSION['user'];
                    $otherperson = $_GET['otherperson'];
                    
                    $check="SELECT* FROM user WHERE username='$otherperson'";
                    $check_result=mysqli_query($conn,$check);

                    if(mysqli_num_rows($check_result)!=0){
                        echo '<div class="user-detail">
                                <h3>', $otherperson, '</h3>
                                <a href="otherprofile.php?user='.$otherperson.'"><img src="/social/assets/info.png"></a>
                              </div>';

                        echo '<ul class="chatbox">';
                        echo '</ul>';
                        
                        echo '<div class="chat-input">
                                <form id="chat-form" class="chat-input" method="POST" >
                                    <input type="hidden" value="', $otherperson, '" name="otherperson">
                                    <textarea id="text-input" placeholder="Message..." name="message" required></textarea>
                                    <button id="chat-send" class="login-btn">Send</button>
                                </form>
                              </div>';
                    }
                }
            } else {
                echo '<div class="start-text"><h2>Click on a message to start chatting</h2></div>';
            }
            ?>
        </div>

        <script>
                       // JavaScript for mobile navigation bar
const bar = document.getElementById('hamburger');
const nav = document.getElementById('navbar');
const cross = document.getElementById('close');

if (bar) {
    bar.addEventListener('click', () => {
        nav.classList.add('active');
        cross.style.display = 'block';
        bar.style.display = 'none';
    });
}

if (cross) {
    cross.addEventListener('click', () => {
        nav.classList.remove('active');
        cross.style.display = 'none';
        bar.style.display = 'flex';
    });
}
document.querySelector('.chatbox').style.scrollBehavior = 'auto';
document.querySelector('.chatbox').scrollTop = document.querySelector('.chatbox').scrollHeight;
// document.querySelector('.chatbox').style.scrollBehavior = 'smooth';

$(document).ready(function() {
  // Function to fetch messages from the server
  function fetchMessages() {
    var otherperson = "<?php echo isset($_GET['otherperson']) ? $_GET['otherperson'] : ''; ?>";
    if (otherperson) {
      $.ajax({
        url: 'fetch_messages.php',
        method: 'POST',
        data: {otherperson: otherperson},
        success: function(data) {
          $('.chatbox').html(data);
          $(".chatbox").scrollTop($(".chatbox")[0].scrollHeight);
        },
        error: function(xhr, status, error) {
          console.error("Error fetching messages:", error);
        }
      });
    }
  }

  // Function to fetch chat panel from the server
  function fetchChatPanel() {
    $.ajax({
      url: 'message_panel.php',
      method: 'GET',
      success: function(data) {
        $('#message-panel').html(data);
      },
      error: function(xhr, status, error) {
        console.error("Error fetching chat panel:", error);
      }
    });
  }

  // Execute fetchMessages and fetchChatPanel on page load
  fetchMessages();
  fetchChatPanel();

  // Polling to fetch new messages and chat panel every 5 seconds
  setInterval(function() {
    fetchMessages();
    fetchChatPanel();
  }, 5000);

  // Submit the form when Enter key is pressed in the text input field
  $('#text-input').keypress(function(event) {
    if (event.which === 13 && !event.shiftKey) {
      event.preventDefault(); // Prevent Enter key from adding newline
      $('#chat-form').submit(); // Submit the form
    }
  });

  // Handle form submission via AJAX
  $('#chat-form').on('submit', function(e) {
    e.preventDefault(); // Prevent the form from submitting traditionally
    $.ajax({
      url: 'message_backend.php',
      method: 'POST',
      data: $(this).serialize(), // Serialize form data
      success: function(response) {
        // Log success message or handle response if needed
        console.log("Message sent successfully:", response);
        fetchMessages(); // Fetch new messages after sending
        fetchChatPanel(); // Fetch updated chat panel after sending
        $('#text-input').val(''); // Clear the input field
      },
      error: function(xhr, status, error) {
        // Log error message or handle error if needed
        console.error("Error sending message:", error);
      }
    });
  });
});

                  </script>
    </section>
    </body>
    </html>
    