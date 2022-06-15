<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'userdetails');
    if($conn->connect_error) {
        die('Connection Failed:' .$conn->connect_error);
    }
//destroy the session
session_unset();
//redirect to login page
header("location: signin.php");
?>