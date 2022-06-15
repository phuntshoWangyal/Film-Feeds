<?php 
    // $email = $_POST['email'];
    // $password = $_POST['password'];

    // $con = new mysqli("localhost", "root", "", "userdetails");

    // if($con->connect_error) {
    //     die("Failed to connect : " .$con->connect_error);
    // } else {
    //     $stmt = $con->prepare("select * from registration where email = ?");
    //     $stmt->bind_param("s", $email); //binding email of datatype string 
    //     $stmt->execute(); //returns true/false
    //     $stmt_result = $stmt->get_result();
    //     if ($stmt_result->num_rows >0) {
    //         $data = $stmt_result->fetch_assoc();
    //         if($data['password'] == $password) {
    //             echo "<h2>Login Successfully</h2>";
    //         }
    //     } else {
    //         echo "<h2>Invalid email or password</h2>";
    //     }
    // }

    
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
	exit('Please fill both the username and password fields!');
}
if ($stmt = $con->prepare('SELECT username, password FROM registration WHERE email = ?')) {
	// Bind parameters (s = string, i = int, b = blob, etc), in our case the username is a string so we use "s"
	$stmt->bind_param('s', $_POST['email']);
	$stmt->execute();
	// Store the result so we can check if the account exists in the database.
	$stmt->store_result();



}
function function_alert($message) {
      
    // Display the alert box 
    echo "<script>alert('$message');</script>";
}
if ($stmt->num_rows > 0) {
	$stmt->bind_result($username, $password);
	$stmt->fetch();
    $error_mssg = "";
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

	// Account exists, now we verify the password.
	// Note: remember to use password_hash in your registration file to store the hashed passwords.
	if (password_verify($password, $hashed_password)) {
		// Verification success! User has logged-in!
		// Create sessions, so we know the user is logged in, they basically act like cookies but remember the data on the server.
		session_regenerate_id();
		$_SESSION['loggedin'] = TRUE;
		$_SESSION['name'] = $_POST['email'];    
	
		echo 'Welcome ' . $_SESSION['name'] . '!';
        header('Location:afterlogin.php');
	} else {
		// Incorrect password
		// echo 'Incorrect username and/or password!';
        // echo '<script>alert("Incorrect Email/Password")</script>';
        // function_alert("Incorrect Email/Password");
        echo '<script>alert("Incorrect Password")
            window.location = "signin.html";
        </script>';
        

	}
} else {
	// Incorrect username
	echo '<script>alert("Incorrect Email")
        window.location = "signin.html";
    </script>';

    
}


?>