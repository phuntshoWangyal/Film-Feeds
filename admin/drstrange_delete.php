<?php
     $DATABASE_HOST = 'localhost';
     $DATABASE_USER = 'root';
     $DATABASE_PASS = '';
     $DATABASE_NAME = 'rating_data';
 
 
     $con = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);
     if ( mysqli_connect_errno() ) {
         // If there is an error with the connection, stop the script and display the error.
         exit('Failed to connect to MySQL: ' . mysqli_connect_error());
     }

     if(isset($_GET['deleteid'])) {
        $id = $_GET['deleteid'];

        $sql="DELETE FROM drstrange_data1 where id =$id";
        $result = mysqli_query($con,$sql);
        if($result) {
            echo '<script>alert("Review Deleted Successfully")
            window.location = "drstrange_reviews_admin.php";
        </script>';
        } else {
            die("Error");
        }
     }

?>