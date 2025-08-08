<?php 
session_start();
//    if(isset($_SESSION['do'])){
//  unset($_SESSION['seen']);}
?>
<?php
if(!isset($_SESSION['user'])){
    header("location:landing.php");}
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Momento</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="index707.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500&family=Roboto&display=swap"
        rel="stylesheet">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
      $(document).ready(function() {

// Function to check for new messages
function checkNewMessages() {
  $.ajax({
    url: "check_new_messages.php", // Replace with your script to check new messages
    dataType: "json",
    success: function(data) {
      if (data.hasNewMessages) {
        $("#msg-link img").show(); // Show red dot if new messages
      } else {
        $("#msg-link img").hide(); // Hide red dot if no new messages
      }
    },
    error: function(jqXHR, textStatus) {
      console.error("Error fetching new messages:", textStatus);
      // Handle potential errors during AJAX request
    }
  });
}

// Call checkNewMessages on page load
checkNewMessages();

// Call checkNewMessages every 5 seconds using setInterval
setInterval(checkNewMessages, 1000); // Adjust the interval as needed (milliseconds)

});


$(document).ready(function() {
        // Function to handle comment submission via AJAX
        $('.send-comment-btn').click(function(e) {
            e.preventDefault(); // Prevent the default form submission
            var form = $(this).closest('.comment-form'); // Get the closest form element
            var post_id = form.find('input[name="post_id"]').val();
            var username = form.find('input[name="user"]').val();
            var comment_content = form.find('input[name="comment_content"]').val();
            var commentsList = form.closest('.comments-section').find('.comments-list');
            $.ajax({
                url: form.attr('action'),
                method: form.attr('method'),
                data: {
                    post_id: post_id,
                    comment_content: comment_content
                },
                success: function(response) {
                    // On success, append the new comment to the comments list
                    commentsList.append('<li><strong>' + username + ' </strong><span>' + comment_content + '</span></li>');
                    // commentsList.append('<li><span>' + comment_content + '</span></li>');
                    form.find('input[name="comment_content"]').val(''); // Clear the input field
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("Error adding comment:", textStatus, errorThrown);
                }
            });
        });
    });

    </script>
    <!-- NAVBAR -->
    <nav>
        <h3 id="logo">Momento</h3>
        <ul id="navbar">
            <a href="index.php" class="nav-link active"><li>Home</li></a>
            <a href="messages.php" class="nav-link">
            <li id="msg-link">Messages
            <img src="/social/assets/dot.png" id="dot-img" alt="" style="display: none;"></li></a>
            <a href="explore.php" class="nav-link"><li>Explore</li></a>
            <!-- <a href="http://localhost:3000/" class="nav-link"><li>Felix AI</li></a> -->
            <a href="profile.php" class="nav-link"><li>Profile</li></a>
            <!-- <a href="" class="nav-link"><li>Settings</li></a> -->
            
        </ul>
        <?php
         if(!isset($_SESSION['user'])){
            echo'<li><a href="landing.php" class="login-btn">Login</a></li>';
            }
            ?>
            <?php 
            if(isset($_SESSION['user'])){
            echo'<li ><a href="logout.php"  class="login-btn">Logout</a></li>';}?>
        <!-- <a href="landing.html" class="login-btn">Login</a> -->
        <img src="/social/assets/Hamburger_icon.svg.png" alt="" id="hamburger">
        <img src="/social/assets/close.png" id="close" alt="">

    </nav>

<section id="hero-main">
    <h4 class="p-heading">Let's Post Something!</h4>
    <form action="post_backend.php" id="upload-form" method="POST" enctype="multipart/form-data">
    <label for="input-file" id="upload-button">Upload Photo</label>
    <input type="file" accept="image/jpeg, image/png, image/jpg" id="input-file" name="postimage" onchange="handleFileSelect()">
    <div class="additional-option">
    <img src="/social/assets/close.png" alt="" id="close-icon" onclick="showUploadButton()">
        <textarea name="Caption" id="caption-input" placeholder="What's on your mind?" rows="3" ></textarea>
        <button id="post-btn" class="login-btn" name="submit">Post Now</button>
            </form>
    </div>
</section>

 <section class="post-container">
    <h2>Browse Posts</h2>
   <?php 
   include("view.php")?>
</section> 
<!-- ACCOUNTS SECTION  -->
    
<?php
include("account_suggestion.php");
?>
        <?php
    if(isset($_SESSION['success']))
    echo'<div class="toast-container">
         <h3>Login Successful</h3>
         </div>';
         unset($_SESSION['success']); 
    ?>
        <?php
    if(isset($_SESSION['success2']))
    echo'<div class="toast-container">
         <h3>Account Created</h3>
         </div>';
         unset($_SESSION['success2']); 
    ?>
    <?php
    if(isset($_SESSION['aspectration_error']))
    echo'<div class="toast-container">
         <h3>Choose a smaller photo</h3>
         </div>';
         unset($_SESSION['aspectration_error']); 
    ?>
    </section>
    <!-- <div class="toast-container">
     <h3>Account Created</h3>
     <div class="button-container">
         <button>Yes</button>
         <button>No</button>
     </div>
  </div> -->

<!-- FOOTER  -->
    <!-- <footer id="sec-main">
        <div class="col">
            <ul>
                <li>djfjj</li>
                <li>ivfsov</li>
                <li>ivfsov</li>
                <li>ivfsov</li>
            </ul>
            <ul>
                <li>djfjj</li>
                <li>ivfsov</li>
                <li>ivfsov</li>
                <li>ivfsov</li>
            </ul>

        </div>
        <h3>Copyright 2023 ~ aCube</h3>     </footer> -->
   
    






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

function handleFileSelect() {
        // Get the upload photo button (label)
        var uploadButton = document.getElementById('upload-button');

        // Hide the upload photo button
        uploadButton.style.display = 'none';
    }

    function showUploadButton() {
        // Get the upload photo button (label)
        var uploadButton = document.getElementById('upload-button');

        // Show the upload photo button
        uploadButton.style.display = 'block';
    }

// JavaScript for uploading photo box
const uploadBtn = document.getElementById('input-file');
const addOptions = document.querySelector('.additional-option');
const closeBtn = document.getElementById('close-icon');

const uploadEvent = () => {
    addOptions.style.display = 'block';
};

if (uploadBtn) {
    uploadBtn.addEventListener('change', uploadEvent);
}

if (closeBtn) {
    closeBtn.addEventListener('click', () => {
        addOptions.style.display = 'none';
    });
}

// JavaScript for toggling comments section
const commentBtns = document.querySelectorAll('.comment-btn-icon');
const postTiles = document.querySelectorAll('.post-tile');

commentBtns.forEach((commentBtn, index) => {
    commentBtn.addEventListener('click', () => {
        const commentsSection = postTiles[index].querySelector('.comments-section');
        if (commentsSection.style.display === 'none' || commentsSection.style.display === '') {
            commentsSection.style.display = 'block';
            if (window.innerWidth > 999) {
                postTiles[index].style.width = '32vw'; 
            }
            commentsSection.style.transform = 'translateX(0)';
        } else {
            commentsSection.style.display = 'none';
            if (window.innerWidth > 999) {
                postTiles[index].style.width = '31vw'; 
            }
            commentsSection.style.transform = 'translateY(100%)';
        }
    });
});
// TOAST 
const toastContainer = document.querySelector('.toast-container');

toastContainer.classList.add('show');

setTimeout(() => {
    toastContainer.classList.remove('show');
}, 3000); 

    


</script>
</body>

</html>
