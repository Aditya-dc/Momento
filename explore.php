<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: landing.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_input'])) {
    $_SESSION['searchedUsername'] = $_POST['search_input'];
}
include("dbconfig.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="explore69445.css">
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
    </script>
    <nav>
        <a href="index.php" id="logo-link"><h3 id="logo">Momento</h3></a>
        <ul id="navbar">
            <a href="index.php" class="nav-link"><li>Home</li></a>
            <a href="messages.php" class="nav-link">
            <li id="msg-link">Messages
            <img src="/social/assets/dot.png" id="dot-img" alt="" style="display: none;"></li></a>
            <a href="explore.php" class="nav-link active"><li>Explore</li></a>
            <!-- <a href="#" class="nav-link"><li>Felix AI</li></a> -->
            <a href="profile.php" class="nav-link"><li>Profile</li></a>
        </ul>
        <?php
        if (!isset($_SESSION['user'])) {
            echo '<li><a href="landing.php" class="login-btn">Login</a></li>';
        } else {
            echo '<li><a href="logout.php" class="login-btn">Logout</a></li>';
        }
        ?>
        <img src="./assets/Hamburger_icon.svg.png" alt="" id="hamburger">
        <img src="./assets/close.png" id="close" alt="">
    </nav>

    <!-- SEARCH CONTAINER -->
    <section class="search-container">
        <div class="searchbox">
            <input type="text" id="searchInput" name="search_input" placeholder="Search username" onkeyup="searchUsername()">
        </div>
        <div id="searchResults"></div>
    </section>

    <section class="grid" id="exploreGrid">
        <?php
        $user = $_SESSION['user'];
        $sql9 = "SELECT * FROM posts WHERE username != '$user' ORDER BY post_id DESC ";
        $posts_results = mysqli_query($conn, $sql9);
        while ($posts_row = mysqli_fetch_assoc($posts_results)) {
            $post_id = $posts_row['post_id'];
        ?>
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
                    <ul></ul>
                </div>
                <h3>Comments</h3>
                <div class="comments-section">
                    <ul></ul>
                </div>
                <div class="buttons-section">
                    <div class="like-btn-container"></div>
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
        const nav = document.getElementById('navbar');
        const cross = document.getElementById('close');

        if (bar) {
            bar.addEventListener('click', () => {
                bar.style.display = 'none';
                nav.classList.add('active');
                cross.style.display = 'block';
            });
        }
        if (cross) {
            cross.addEventListener('click', () => {
                nav.classList.remove('active');
                bar.style.display = 'flex';
                cross.style.display = 'none';
            });
        }

        function searchUsername() {
            var username = document.getElementById("searchInput").value;
            var searchResultsDiv = document.getElementById("searchResults");
            var exploreGrid = document.getElementById("exploreGrid");

            if (username.trim() === "") {
                searchResultsDiv.innerHTML = ""; // Clear search results
                exploreGrid.style.display = "grid"; // Show the explore grid
                return;
            }

            var xhr = new XMLHttpRequest();
            xhr.open("POST", "search.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    searchResultsDiv.innerHTML = xhr.responseText;
                    // exploreGrid.style.display = "none"; // Hide the explore grid
                }
            };
            xhr.send("search_input=" + username);
        }

        // Function to handle click events on post grids
        function handlePostClick(event) {
            const post = event.target.closest('.post-grid');
            if (post) {
                const imageSrc = post.querySelector('img').src;
                const postId = post.dataset.postId;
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
            const enlargedImg = document.getElementById("enlargedImg");
            enlargedImg.src = imageSrc;
            const imagePanel = document.getElementById("imagePanel");
            imagePanel.style.display = "flex";
            history.pushState(null, null, "?post_id=" + postId);
            fetchCaption(postId);
            fetchComments(postId);
        }

        // Function to fetch comments for a specific post ID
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

        // Function to fetch caption for a specific post ID
        function fetchCaption(postId) {
            const commentsContainer = document.querySelector('.details ul');
            commentsContainer.innerHTML = '';
            fetch('caption.php?post_id=' + postId)
                .then(response => response.text())
                .then(data => {
                    commentsContainer.innerHTML = data;
                })
                .catch(error => console.error('Error fetching caption:', error));
        }

        // Function to hide image panel and clear post_id from URL
        function hideImagePanel() {
            const imagePanel = document.getElementById('imagePanel');
            imagePanel.style.display = 'none';
            history.pushState(null, null, window.location.pathname);
        }

        // Add click event listener to close button
        document.getElementById('close-btn').addEventListener('click', hideImagePanel);
    </script>
</body>
</html>
