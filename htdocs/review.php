<?php
include("connect1.php"); 

if(isset($_POST['name']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $referrer = $_POST['referrer'];
    $date = $_POST['date'];
    $type = $_POST['type'];
    $food = $_POST['food'];
    $service = $_POST['service'];
    $clean = $_POST['clean'];
    $accuracy = $_POST['accuracy'];
    $speed = $_POST['speed'];
    $price = $_POST['price'];
    $experience = $_POST['experience'];
    $query = $_POST['query'];

    $sql = "INSERT INTO review 
    (name, email, contact, referrer, date, type, food, service, clean, accuracy, speed, price, experience, query)
    
    VALUES 
    ('$name','$email','$contact','$referrer','$date','$type','$food','$service','$clean','$accuracy','$speed','$price','$experience','$query')";

    if($conn->query($sql)==TRUE){
        echo "Data saved successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>