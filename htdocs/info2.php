<?php
include "connect1.php";
$name=$_POST['name'];
$contact=$_POST['contact'];
$date=$_POST['date'];
 $time=$_POST['time'];
$members=$_POST['members'];
$purpose=$_POST['purpose'];






if(empty($name)||empty( $contact)||empty( $members))
{
    $_SESSION['error']="please fill the blank fields ";
    header("location:".$siteurl."/index3.php");
}
else
{
    $sql="INSERT INTO party (name,contact,members,date,time,purpose) VALUES ('$name','$contact','$members','$date','$time','$purpose')";
    if(mysqli_query($conn,$sql))
    {
        $_SESSION['success']=$name;
        header("location:".$siteurl."/index3.php");
    }
    else
    {
        echo "error: ".mysqli_error($conn);
    }

}

?>