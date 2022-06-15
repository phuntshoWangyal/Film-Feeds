<?php

    $conn = mysqli_connect("localhost", "root", "", "rating_data");
           


    // Check connection
    if($conn === false){
        die("ERROR: Could not connect. "
            . mysqli_connect_error());
    }
    
    // Taking all 5 values from the form data(input)
    $rating =  $_REQUEST['rate'];
    $name = $_REQUEST['name'];
    $review =  addslashes($_REQUEST['review']);
 
    
    // Performing insert query execution
    // here our table name is college
    $sql = "INSERT INTO thebatman_data1  VALUES ('', '$rating',
        '$name','$review')";
    
    if(mysqli_query($conn, $sql)){
        // echo "<h3>data stored in a database successfully."
        //     . " Please browse your localhost php my admin"
        //     . " to view the updated data</h3>";
        echo '<script>alert("Review submitted successfully")
        window.location = "thebatman_review.php";
    </script>';

      
    } if ($rating==null) {
        echo 'error';   
    }
    else{
        echo '<script>alert("Review submitted successfully")
        window.location = "thebatman_review.php";
    </script>';
    }
    
    // Close connection
    mysqli_close($conn);


?>