<?php
     $DATABASE_HOST = 'localhost';
     $DATABASE_USER = 'root';
     $DATABASE_PASS = '';
     $DATABASE_NAME = 'userdetails';
 
 
     $con = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);
     if ( mysqli_connect_errno() ) {
         // If there is an error with the connection, stop the script and display the error.
         exit('Failed to connect to MySQL: ' . mysqli_connect_error());
     }

     if(isset($_GET['deleteid'])) {
        $id = $_GET['deleteid'];

        $sql="DELETE FROM registration where id =$id";
        $result = mysqli_query($con,$sql);
        if($result) {
            echo '<script>alert("User Deleted Successfully")
            window.location = "dashboard.php";
        </script>';
        } else {
            die("Error");
        }
     }

?>