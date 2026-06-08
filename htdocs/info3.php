<?php
include "connect1.php";
$name=$_POST['name'];
$email=$_POST['email'];

$comment=$_POST['comment'];







if(empty($name)||empty( $email)||empty( $comment))
{
    $_SESSION['error']="please fill the blank fields ";
    header("location:".$siteurl."/index2.php");
}
else
{
    $sql="INSERT INTO contact_us (name,email,comment) VALUES ('$name','$email','$comment')";
    if(mysqli_query($conn,$sql))
    {
        $_SESSION['success']=$name;
        header("location:".$siteurl."/index2.php");
    }
    else
    {
        echo "error: ".mysqli_error($conn);
    }

}

?>