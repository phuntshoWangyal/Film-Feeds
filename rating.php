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
    $sql = "INSERT INTO spiderman_nwh_data  VALUES ('$rating',
        '$name','$review')";
    
    if(mysqli_query($conn, $sql)){
        echo '<script>alert("Review submitted successfully")
        window.location = "spiderman_review.php";
    </script>';

      
    } if ($rating==null) {
        echo 'error';   
    }
    else{
        echo '<script>alert("Review submitted successfully")
        window.location = "spiderman_review.php";
    </script>';
    }
    
    // Close connection
    mysqli_close($conn);

?>