<?php
$username = $_POST['username'];
$email = $_POST['email'];  
$password = $_POST['password']; 
$encrypted_password = password_hash($password, PASSWORD_DEFAULT); 


//Database connection 
    $conn = new mysqli('localhost', 'root', '', 'userdetails');
    if($conn->connect_error) {
        die('Connection Failed:' .$conn->connect_error);
    }else {
        $stmt = $conn->prepare("insert into registration(username, email, password)
        values(?, ?, ?)");
        $stmt->bind_param("sss",$username, $email, $encrypted_password);
        $stmt->execute();
        // echo '<a href=signin.html>Signin</a>';
        header('Location:signin.html');
        $stmt->close();
        $conn->close();
    }    

?>

