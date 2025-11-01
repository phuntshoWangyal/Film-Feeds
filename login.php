<?php 
$DATABASE_HOST = 'localhost';
$DATABASE_USER = 'root';
$DATABASE_PASS = '';
$DATABASE_NAME = 'userdetails';

session_start();
$con = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);
if ( mysqli_connect_errno() ) {
    // If there is an error with the connection, stop the script and display the error.
    exit('Failed to connect to MySQL: ' . mysqli_connect_error());
}

if ( !isset($_POST['email'], $_POST['password']) ) {
    // Could not get the data that should have been sent.
    exit('Please fill both the email and password fields!');
}

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $con->prepare('SELECT password FROM registration WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($hashed_password);
    $stmt->fetch();

    // Verify the password
    if (password_verify($password, $hashed_password)) {
        // Password is correct, start the session
        session_regenerate_id();
        $_SESSION['loggedin'] = true;
        $_SESSION['email'] = $email;
        header('Location: afterlogin.php');
        exit;
    } else {
        // Incorrect password
        echo '<script>alert("Incorrect password"); window.location = "signin.html";</script>';
    }
} else {
    // No user found with that email
    echo '<script>alert("Email not found"); window.location = "signin.html";</script>';
}

$stmt->close();
$con->close();
?>
