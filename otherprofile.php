<?php
session_start();
// unset($_SESSION['followed']);
// die;

?>
<?php
if(!isset($_SESSION['user'])){
    header("location:landing.php");}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="profile699.css">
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
                form.find('input[name="comment_content"]').val(''); // Clear the input field
                fetchComments(post_id); // Refresh the comments list
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("Error adding comment:", textStatus, errorThrown);
            }
        });
    });
});

// function fetchComments(postId) {
//     const commentsContainer = document.querySelector('.comments-section ul');
//     commentsContainer.innerHTML = ''; // Clear existing comments

//     // Fetch comments using AJAX
//     fetch('fetch_comments.php?post_id=' + postId)
//         .then(response => response.text())
//         .then(data => {
//             commentsContainer.innerHTML = data; // Update comments container with fetched comments
//         })
//         .catch(error => console.error('Error fetching comments:', error));
// }


    </script>
<nav>
    <a href="index.php" id="logo-link"><h3 id="logo">Momento</h3></a>
    <ul id="navbar">
        <a href="index.php" class="nav-link"><li>Home</li></a>
        <a href="messages.php" class="nav-link">
            <li id="msg-link">Messages
            <img src="/social/assets/dot.png" id="dot-img" alt="" style="display: none;"></li></a>
        <a href="explore.php" class="nav-link"><li>Explore</li></a>
        <a href="" class="nav-link"><li>Felix AI</li></a>
        <a href="profile.php" class="nav-link active"><li>Profile</li></a>
        <!-- <a href="" class="nav-link"><li>Settings</li></a> -->
    </ul>
    <?php if(!isset($_SESSION['user'])): ?>
        <li><a href="landing.php" class="login-btn">Login</a></li>
    <?php else: ?>
        <li><a href="logout.php" class="login-btn">Logout</a></li>
    <?php endif; ?>

    <img src="./assets/Hamburger_icon.svg.png" alt="" id="hamburger">
    <img src="./assets/close.png" id="close" alt="">
</nav>

<?php
// xsession_start(); // Start the session

include("dbconfig.php");

// Check if the 'user' parameter is set in the URL
if (isset($_GET['user'])) {
    // Sanitize the input to prevent any potential security issues
    $otheruser = htmlspecialchars($_GET['user']);
    
    // Store the 'user' parameter value in a session variable
    $_SESSION['profile_user'] = $otheruser;
} else {
    // If 'user' parameter is not set, check if it's stored in the session
    if (isset($_SESSION['profile_user'])) {
        // Retrieve the 'user' value from the session
        $otheruser = $_SESSION['profile_user'];
    } else {
        // Redirect the user or handle the situation where 'user' parameter is not set
        // For example:
        // header("Location: error_page.php");
        exit(); // Stop further execution of the script
    }
}

// Fetching the user's profile
$sql8 = "SELECT * FROM user WHERE username='$otheruser'";
$profile_result = mysqli_query($conn, $sql8);

// Fetching posts and setting $post_id
?>


<section class="container profile-container">
    <?php while($profile_row = mysqli_fetch_assoc($profile_result)): ?>
        <div class="profile-wrapper">
            <?php if($profile_row['user_photo'] != null): ?>
                <img src="data:image/jpg;base64,<?= base64_encode($profile_row['user_photo']) ?>"  alt="">
            <?php else: ?>
                <img src="./assets/user.png" id="profile-img" alt="Profile Image">
            <?php endif; ?>
            <div class="user-info">
                <div class="name-tags">
                    <h1 class="p-heading"><?= $profile_row['user'] ?></h1>
                    <h4>@<?= $profile_row['username'] ?></h4>
                </div>

                <?php
                $user=$_SESSION['user'];
                $sql14="SELECT *FROM follow WHERE user='$user' AND otherperson='$otheruser'";
                $following=mysqli_query($conn,$sql14);
                if($following_result=mysqli_fetch_assoc($following)){
                echo '<form action="unfollowed_backend.php" method="POST" class="follow-form">';
echo '<input type="hidden" name="otheruser" value="'.$otheruser.'">'; 
echo '<button type="submit" class="login-btn following-btn">Following</button>';
echo '</form>';
                }
                else{
                    echo '<form action="follow_backend.php" method="POST" class="follow-form">';
                    echo '<input type="hidden" name="otheruser" value="'.$otheruser.'">'; 
                    echo '<button type="submit" class="login-btn follow-btn">Follow</button>';
                    echo '</form>';

                }

                ?>

                <?php

// Output the message button
echo '<a href="messages.php?otherperson='.$otheruser.'"><button class="login-btn more-btn">Message</button></a>';
?>






            </div>
            <div class="user-stats">
            <?php
                $postsql="SELECT* FROM posts WHERE username='$otheruser'";
                
                $postsum=mysqli_num_rows( mysqli_query($conn,$postsql));
                echo'<p><span>',$postsum,'</span> Posts</p>';
                // echo'<p class="count">',$postsum,'</p>';
                ?>
                <?php
                $follwerssql="SELECT* FROM follow WHERE otherperson='$otheruser' AND follow=1";
                
                $follwerssum=mysqli_num_rows( mysqli_query($conn,$follwerssql));
                echo'<p><span>',$follwerssum,'</span> Followers</p>';
                // echo'<p class="count">',$postsum,'</p>';
                ?>
                <?php
                $followingsql="SELECT* FROM follow WHERE user='$otheruser' AND follow=1";
                
                $followingsum=mysqli_num_rows( mysqli_query($conn,$followingsql));
                echo'<p><span>',$followingsum,'</span> Following</p>';
                // echo'<p class="count">',$postsum,'</p>';
                ?>
            </div>
        </div>
    <?php endwhile; ?>
    <div class="container change-password-section">
        <form action="">
            <input type="text" placeholder="old password">
            <input type="text" placeholder="new password">
            <input type="text" placeholder="confirm password">
        </form>
        <button class="login-btn">Confirm</button>
    </div>
</section>

<section class="grid">
    <?php
    // Display posts
    $sql9 = "SELECT * FROM posts WHERE username='$otheruser' ORDER BY post_id DESC";
    $posts_results=mysqli_query($conn,$sql9);
    while ($posts_row = mysqli_fetch_assoc($posts_results)) {
      $post_id = $posts_row['post_id'];?>
    <div class="post-grid" data-post-id="<?php echo $post_id; ?>" onclick="showImage('data:image/jpg;base64,<?php echo base64_encode($posts_row['image']); ?>', '<?php echo $post_id; ?>')">
      <img src="data:image/jpg;base64,<?php echo base64_encode($posts_row['image']); ?>" alt="">
  </div>
  
  <?php
  }
  ?>
  
    </section>
  
    <div id="imagePanel" class="image-panel">
      <img src="./assets/close.png" id="close-btn" alt="">
  
      <div class="panel-content">
          <div class="image-section">
              <img id="enlargedImg" src="" alt="">
          </div>
          <div class="right">
          <div class="details">
          <ul>

</ul>
</div>
            <?php
            // include("caption.php");
            ?>
            <h3>Comments</h3>
            <div class="comments-section">
              <ul>
              <?php
            
            //    include("comment.php");
                     ?>
                  </ul>
  </div>
  <div class="buttons-section">
    <div class="like-btn-container">
  
    </div>
    <!-- <img src="./assets/love.png" id="like-btn-icon" alt=""> -->
    <div class="comments-input-container">
    <form id="commentForm"  action="comments_backend_profile.php" method="POST" class="comment-form">
    <input type="hidden" id="commentPostId"  name="post_id" >
    <input type="hidden" value="<?= $_SESSION['user'] ?>" name="user">
    <input type="text" class="comment-input" placeholder="Write a comment..." name="comment_content">
    <button class="send-comment-btn login-btn">Comment</button>
</form>

  </div>
            
            </div>
          </div>
      </div>
  </div>
  
  <script>
  
  // JS FOR MOBILE NAVBAR 
  const bar = document.getElementById('hamburger');
      const addOptions = document.querySelector('.additional-option');
              const nav = document.getElementById('navbar');
              const cross = document.getElementById('close');
              const login = document.querySelectorAll('.login-btn');
              const imgHero = document.getElementById('img-hero');
              const uploadBtn = document.getElementById('input-file');
              const closeBtn = document.getElementById('close-icon');
  
              if (bar) {
                  hamburger.addEventListener('click', () =>{
                      // console.log("clicked");
                  bar.style.display = 'none';
                  nav.classList.add('active');
                  cross.style.display = 'block';
                  // login.style.display = 'none';
              })
              }
              if(cross) {
                  cross.addEventListener('click', () =>{
                      nav.classList.remove('active');
                      bar.style.display = 'flex';
                      cross.style.display = 'none';
  
                  })
              }
    // Function to handle click events on post grids
    function handlePostClick(event) {
    const post = event.target.closest('.post-grid');
    if (post) {
        const imageSrc = post.querySelector('img').src;
        const postId = post.dataset.postId; // Assuming you have a dataset attribute to store post ID
        showImage(imageSrc, postId);
        document.getElementById('commentPostId').value = postId;
    }
}

// Add click event listener to all post grids
document.querySelectorAll('.post-grid').forEach(post => {
    post.addEventListener('click', handlePostClick);
});
  // Function to show enlarged image and update URL with post_id
  function showImage(imageSrc, postId) {
      // Display the enlarged image
      const enlargedImg = document.getElementById("enlargedImg");
      enlargedImg.src = imageSrc;
  
      // Show the image panel
      const imagePanel = document.getElementById("imagePanel");
      imagePanel.style.display = "flex";
  
      // Update the URL with the post_id
      history.pushState(null, null, "?post_id=" + postId);
  
      // Fetch comments for the specified post ID
      fetchCaption(postId);
      fetchComments(postId);
  }
  
  function fetchComments(postId) {
    const commentsContainer = document.querySelector('.comments-section ul');
    commentsContainer.innerHTML = ''; // Clear existing comments

    // Fetch comments using AJAX
    fetch('fetch_comments.php?post_id=' + postId)
        .then(response => response.text())
        .then(data => {
            commentsContainer.innerHTML = data; // Update comments container with fetched comments
        })
        .catch(error => console.error('Error fetching comments:', error));
}


  function fetchCaption(postId) {
    const commentsContainer = document.querySelector('.details ul');
    commentsContainer.innerHTML = ''; // Clear existing comments

    // Fetch comments using AJAX
    fetch('caption.php?post_id=' + postId)
        .then(response => response.text())
        .then(data => {
            commentsContainer.innerHTML = data; // Update comments container with fetched comments
        })
        .catch(error => console.error('Error fetching comments:', error));
}
  
  // Function to hide image panel and clear post_id from URL
  function hideImagePanel() {
      // Hide the image panel
      const imagePanel = document.getElementById('imagePanel');
      imagePanel.style.display = 'none';
  
      // Remove post_id from URL
      history.pushState(null, null, window.location.pathname);
  }
  
  // Add click event listener to close button
  document.getElementById('close-btn').addEventListener('click', hideImagePanel);
  
  // CLOSE PANEL 
  const closeButton = document.getElementById('close-btn');
  closeButton.addEventListener('click', () => {
      // Hide the image panel
      const imagePanel = document.getElementById('imagePanel');
      imagePanel.style.display = 'none';
  
      // Update the URL to remove the post ID
      history.pushState(null, null, window.location.pathname);
  });
  const postGrids = document.querySelectorAll('.post-grid');
  postGrids.forEach(post => {
      post.addEventListener('click', () => {
          const imageSrc = post.querySelector('img').src;
          const postId = post.dataset.postId; // Assuming you have a dataset attribute to store post ID
          showImage(imageSrc, postId);
      });
  });
  
  closeButton.addEventListener('click', () => {
      // Hide the image panel
      const imagePanel = document.getElementById('imagePanel');
      imagePanel.style.display = 'none';
  });
  
  
  
  
  
  // LIKE BTN 
  
  const likeIcon = document.getElementById('like-btn-icon');
  likeIcon.addEventListener("click", () => {
                  console.log(likeIcon.src);
                  if (likeIcon.classList.contains("liked")) {
                      likeIcon.src = "./assets/love.png";
                      likeIcon.classList.remove("liked");
                  } else {
                      likeIcon.src = "./assets/love-clicked.png";
                      likeIcon.classList.add("liked");
                  }
              });
  
  //  MORE OPTIONS 
  const optionList = document.querySelector('.more-options');
  const more = document.querySelector('.more-btn');
  more.addEventListener("click", () =>{
    if (optionList.style.display === 'none' || optionList.style.display === ''){
      optionList.style.display = 'block';
  }
  else{
      optionList.style.display = 'none';
  }
  
  })
  
  // CHANGE PASSWORD 
  const changePwdContainer = document.querySelector('.change-password-section');
  const changePwdToggle = document.getElementById('change-pwd-btn');
  
  changePwdToggle.addEventListener("click", (event) => {
    // Prevent the default form submission behavior
    event.preventDefault();
  
    if (changePwdContainer.style.display === 'none' || changePwdContainer.style.display === ''){
      changePwdContainer.style.display = 'block';
    } else {
      changePwdContainer.style.display = 'none';
    }
  });
  
  // MORE OPTIONS 
  
  const moreOptions = document.querySelectorAll('.more-options li');
  
  moreOptions.forEach(option => {
    option.addEventListener('click', () => {
      // Hide the More options panel
      optionList.style.display = 'none';
    });
  });
  
  // Close More options panel when clicking outside
  document.body.addEventListener('click', (event) => {
    const target = event.target;
    if (!target.closest('.more-btn') && !target.closest('.more-options')) {
      // Click occurred outside the More options panel and button, so hide the panel
      optionList.style.display = 'none';
    }
  });
  
  // JavaScript code for displaying toast message when user selects a photo
  
  // Function to show toast message
  function showToast() {
      const toastContainer = document.querySelector('.toast-container');
      toastContainer.classList.add('show');
  
      // Hide the toast message after 3 seconds
      setTimeout(() => {
          toastContainer.classList.remove('show');
      }, 6000);
  }
  
  // Event listener for file input change event
  document.getElementById('input-file').addEventListener('change', () => {
      // Check if a file is selected
      if (event.target.files.length > 0) {
          showToast(); // Call the showToast function to display the toast message
      }
  });
  const uploadForm = document.getElementById('uploadForm');
  const yesButton = document.getElementById('yesButton');
  const noButton = document.getElementById('noButton');
  const toastContainer = document.querySelector('.toast-container');
  
  // Event listener for "Yes" button click
  yesButton.addEventListener('click', function () {
      // Submit the form only if uploadForm exists
      if (uploadForm) {
          // Submit the form
          uploadForm.submit();
      }
      // Hide the toast message
      toastContainer.classList.remove('show');
  });
  
  // Event listener for "No" button click
  noButton.addEventListener('click', function () {
      // Hide the toast message
      toastContainer.classList.remove('show');
      // Perform the "No" action here if needed
  });
  
  
  </script>
  </body>
  </html>
   