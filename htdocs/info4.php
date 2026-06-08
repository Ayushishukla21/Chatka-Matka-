<?php
include "connect1.php";
$name=$_POST['name'];
$email=$_POST['email'];
$contact=$_POST['contact'];
$referrer=$_POST['referrer'];
$date=$_POST['date'];
$type=$_POST['type'];
$food=$_POST['food'];
$service=$_POST['service'];
$clean=$_POST['clean'];
$accuracy=$_POST['accuracy'];
$speed=$_POST['speed'];
$price=$_POST['price'];
$experience=$_POST['experience'];
$query=$_POST['query'];











if(empty($name)||empty( $email) ||empty( $contact) ||empty( $referrer)||empty( $date)||empty( $type)||empty( $food)||
 empty( $service) ||empty( $clean) ||empty( $accuracy)||empty( $speed)||empty( $price)||empty( $experience)||empty($query))
{
    $_SESSION['error']="please fill the blank fields ";
    header("location:".$siteurl."/survey.php");
}
else
{
    $sql="INSERT INTO review (name,email,contact,referrer,date,type,food,service,clean,accuracy,speed,price,experience,query)
     VALUES ('$name','$email', '$contact', '$referrer','$date','$type','$food','$service','$clean','$accuracy,'$speed','$price','$experience','$query')";
    if(mysqli_query($conn,$sql))
    {
        $_SESSION['success']=$name;
        header("location:".$siteurl."/survey.php");
    }
    else
    {
        echo "error: ".mysqli_error($conn);
    }

}

?>