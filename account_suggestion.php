<?php
include("dbconfig.php");
$user=$_SESSION['user'];
$sql20="SELECT *
FROM user u
LEFT JOIN follow f ON u.username = f.otherperson AND f.user = '$user'
WHERE f.otherperson IS NULL AND u.username != '$user'
ORDER BY RAND()
LIMIT 5";
$fetch_result=mysqli_query($conn,$sql20);
echo'<section class="post-container">';
if($fetch_num_row=mysqli_num_rows($fetch_result)>0){
echo'<h2>Accounts you should follow</h2>';}
while($fetch_row=mysqli_fetch_assoc($fetch_result)){


echo'
<div class="box-container">
    <a href="otherprofile.php?user='.$fetch_row['username'].'">
        <div class="box">';
        if($fetch_row['user_photo']==!null){
            echo '<img src="data:image/jpg;base64,' . base64_encode($fetch_row['user_photo']). '"  alt="">';
        }
        else {
            // Display default profile image or handle error
            echo '<img src="./assets/user.png" id="profile-img" alt="Profile Image">';
            // Uncomment the line below to display error message
            // echo 'Profile image not found for user: ' . $post_user;
        }
        echo'<h4>'.$fetch_row['username'].'</h4>
    
        </div>
    </a>';}
    
?>