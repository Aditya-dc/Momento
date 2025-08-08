<?php

include("dbconfig.php");

$check="SELECT* FROM follow WHERE otherperson='dc'AND user='kb_95'";
$checkresult=mysqli_query($conn,$check);

if($checkrow=mysqli_fetch_assoc($checkresult)){
    echo 'hi';
}
else{
    echo'bye';  
}

?>