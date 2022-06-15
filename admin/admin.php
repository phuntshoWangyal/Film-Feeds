<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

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
    $select = "select * from registration";
    $query = mysqli_query($con, $select);
     




    ?>
<table class="table">
  <thead>
    <tr>
      <th scope="col" id="uname">id</th>
      <th scope="col" id="uname">Username</th>
      <th scope="col" id="email">Email</th>
      <th scope="col" id="pword">Password</th>
      <th scope="col" >Opertions</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $sql = "SELECT * from registration";
    $result = mysqli_query($con,$sql);

        
    while($row=mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        $Username = $row['Username'];
        $email = $row['email'];
        $password = $row['password'];
        echo '<tr>
        <th scope="row">'.$id.'</th>
        <th>'.$Username.'</th>
        <td>'.$email.'</td>
        <td>'.$password.'</td>
        <td>
    <button class="btn btn-danger"><a href="delete.php?deleteid='.$id.'" class="text-light">Delete</a></button>
   </td>
      </tr>';
    }
        
    ?>
   
  </tbody>
</table>
</body>
</html>