<?php
include "connect1.php";
$name=$_POST['name'];
$contact=$_POST['contact'];
$date=$_POST['date'];
 $time=$_POST['time'];
$guest=$_POST['guest'];
$purpose=$_POST['purpose'];






if(empty($name)||empty( $contact)||empty( $guest))
{
    $_SESSION['error']="please fill the blank fields ";
    header("location:".$siteurl."/index1.php");
}
else
{
    $sql="INSERT INTO booking (name,contact,guest,date,time,purpose) VALUES ('$name','$contact','$guest','$date','$time','$purpose')";
    if(mysqli_query($conn,$sql))
    {
        $_SESSION['success']=$name;
        header("location:".$siteurl."/index1.php");
    }
    else
    {
        echo "error: ".mysqli_error($conn);
    }

}

?>