<?php



//Database connection 
    $conn = new mysqli('localhost', 'root', '', 'userdetails');
    if($conn->connect_error) {
        die('Connection Failed:' .$conn->connect_error);
    }else
if(isset($_POST['update']))
{	

    $id = mysqli_real_escape_string($conn, $_POST['id']);
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);	
if(empty($name) || empty($email) || empty($password)) {	
if(empty($name)) {
echo '<font color="red">Name field is empty.</font><br>';
}
if(empty($email)) {
echo '<font color="red">Email field is empty.</font><br>';
}
if(empty($password)) {
echo '<font color="red">Password field is empty.</font><br>';
}		
} else {	
$result = mysqli_query($conn, "UPDATE registration SET Username='.$name.',email='.$email.',password='.$password.' WHERE id='.$id.   '");
header("Location: dashboard.php");
}
}