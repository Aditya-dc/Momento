<?php 
// Include the database configuration file  
require_once 'dbconfig.php'; 
session_start();
$user = $_SESSION['user'];
// If file upload form is submitted 
$status = $statusMsg = ''; 

try {
    if (!empty($_FILES["profileimage"]["name"])) { 
        // Get file info 
        $fileName = basename($_FILES["profileimage"]["name"]); 
        $fileType = pathinfo($fileName, PATHINFO_EXTENSION); 
        
        // Allow certain file formats 
        $allowTypes = array('jpg','png','jpeg','gif'); 
        if (in_array($fileType, $allowTypes)) { 
            $image = $_FILES['profileimage']['tmp_name']; 
            $imgContent = addslashes(file_get_contents($image)); 
            
            // Insert image content into database 
            $insert = "UPDATE user SET  user_photo='$imgContent' WHERE username='$user'";
            if (mysqli_query($conn, $insert)) { 
                $status = 'success'; 
                $statusMsg = "File uploaded successfully."; 
                header("location:profile.php");
            } else { 
                $_SESSION['failed']="File upload failed, please try again.";
            }  
        } else { 
            $_SESSION['failed']="Sorry, only JPG, JPEG, PNG, & GIF files are allowed to upload.";
        } 
    } else { 
        $_SESSION['failed']="Please select an image file to upload.";
    }
} catch (Exception $e) {
    $_SESSION['failed'] = "Choose another photo";
    header("location:profile.php");
}

// Display status message 
echo $SESSION['error']; 
?>
