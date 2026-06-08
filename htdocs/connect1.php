<?php

session_start();
$siteurl = "https://chatka-matka.infinityfreeapp.com";

$servername = "sql208.infinityfree.com";
$username = "if0_41443619";
$password = "ChatkaMatka26";
$database = "if0_41443619_chatka_matka";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

?>