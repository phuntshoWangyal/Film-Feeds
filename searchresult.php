<?php
    $servername='localhost';
    $username="root";
    $password="";
     
    try
    {
        $con=new PDO("mysql:host=$servername;dbname=movies",$username,$password);
        $con->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        //echo 'connected';
    }
    catch(PDOException $e)
    {
        echo '<br>'.$e->getMessage();
    }

        $searchErr = '';
        $movie_details='';
 
        if(isset($_POST['save']))
        {
            if(!empty($_POST['search']))
            {
                $search = $_POST['search'];
                $stmt = $con->prepare("select moviename, url from movies where moviename like '%$search%'");
                $stmt->execute();
                $movie_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
                
            }
            else
            {
                $searchErr = "Please enter the information";
            }
    
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;700;900&display=swap" rel="stylesheet">
    <!-- OWL CAROUSEL -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" />
    <!-- BOX ICONS -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <!-- APP CSS -->
    <link rel="stylesheet" href="grid.css">
    <link rel="stylesheet" href="index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body >
    <nav class="navbar navbar-expand-md navbar-dark fixed-top shadow-sm mynav pb-1 pt-2 bg-text-info " id="nav" >
        <div class="container-fluid">
          
          <a class="navbar-brand fs-5 mynav" href="index.html" id="title">
            Film Feeds
          <a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>   
          </button>
          <div class="collapse navbar-collapse " id="navbarNav">
            <ul class="navbar-nav ms-auto text-center ">
              <li class="nav-item">
                <a class="nav-link fs-5 mynav" href="afterlogin.php" id="nav-list">Home</a>
              </li>
              <!-- <li class="nav-item">
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle fs-5" id="dropdown" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Forums
                  </a>
                  <ul class="dropdown-menu" id="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="index.html#community">Community</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="chat.html">Chat room</a></li>
                  </ul>
                </li> -->
                
              </li>
              <li class="nav-item">
                <a class="nav-link fs-5 mynav" href="afterlogin-About.html" id="nav-list">About</a>
              </li>
    
              <li class="nav-item">
                <li class="nav-item dropdown" >
                    <a href="" class="nav-link dropdown-toggle fs-5" id="dropdown" id="navbarDropdown" role="button" data-bs-toggle="dropdown"  aria-expanded="false">
                        <img src="images/account.png" style="height: 25px; background-color:white; border-radius: 10px;" alt="">
                    </a>
                    <ul class="dropdown-menu" style="margin-left: -6rem; width: 20px;" id="dropdown-menu"aria-labelledby="navbarDropdown">
                        <li><a href="profile.html" class="dropdown-item" >View Profile</a></li>
                        <hr>
                        <li><a href="index.php" class="dropdown-item">Log out</a></li>
                    </ul>
                </li>
            </li>
            </ul>
          </div>
        </div> 
     </nav>

    
     

        <div >
         

<html>
<head>
<title>Search Results</title>
<link rel="stylesheet" href="bootstrap.css" crossorigin="anonymous">
<!-- Optional theme -->
<link rel="stylesheet" href="bootstrap-theme.css" crossorigin="anonymous">
<style>
.container{
    width:70%;
    height:30%;
    padding:20px;
}
</style>
</head>
 
<body style="background-color:black;">
    <div class="container" >
  
    <br/><br/>
    <form class="form-horizontal" action="#" method="post">
    <div class="row" >
        <div class="form-group" style="display:inline-flex; margin-top: 7rem; margin-right:4rem;">
            <label class="control-label col-sm-4" for="search" style="font-size:36px; color:white; text-align:start; width:fit-content; margin-top:2.5rem; margin-right:4rem; font-family: sans-serif;"><pre><b>Explore Our Community</b></pre></label>
            <div class="col-sm-4">
              <input type="text" class="form-control" style="margin-top:3rem; width:400px; height:40px;" id="search" name="search" placeholder="search here">
            </div>
            <div class="col-sm-2">
              <button type="submit" name="save"  class="btn btn-success btn-sm" style="background-color:crimson; margin-top:3rem; height:40px; margin-left:5rem;">Search</button>
            </div>
        </div>
        <div class="form-group">
            <span class="error" style="color:red;"> <?php echo $searchErr;?></span>
        </div>
         
    </div>
    </form>
    <br/><br/>
    <div   id="search-table" >

      <div class="table-responsive" >
        
                  <?php
                   if(!$movie_details)
                   {
                      
                   }
                   else{
                      foreach($movie_details as $key=>$value)
                      {
                          ?>
                      <tr>
                      <th ><?php echo "<h1 style= 'color:white; font-size:30px; border-left:7px solid crimson; line-height:15px; padding-top:0.5rem; padding-left:1rem; margin-bottom:4rem;'>" .'Search Results for ' .$search; ?></td>
                      <br>
                      <br>
                          <td><?php echo "<h1 style= 'color:white; font-size:20px; margin-right:1rem; '>" . $key+1. . ":";?></td>
                          
                        
      
                          <td><?php echo  $value['moviename']; ?></td>
                     
               
      
                         <?php $folder_path = $value['url']; ?>
                          <td><?php echo  '<a href="' . $folder_path . '" style="margin-left:4rem;">Visit</a>';  ?></td>
      
                      </tr>
      
                          <?php
                      }

                    
      
                   }
                  ?>
      
           </tbody>
        </table>
      </div>
    </div>
</div>
<script src="jquery-3.2.1.min.js"></script>
<script src="bootstrap.min.js"></script>
</body>
</html>
        </div>
            
        </div>
    </div>

    <!--footer start-->
    <footer class="foot" id="footer">
        <div class="icons">
            <h1>Film Feeds</h1>
            <ul>
                <li><a class="social_icon" href="https://www.facebook.com/">
                        <ion-icon name="logo-facebook" size="large"></ion-icon>
                    </a></li>
                <li><a class="social_icon" href="https://www.instagram.com/?hl=en">
                        <ion-icon name="logo-instagram" size="large"></ion-icon>
                    </a></li>
                <li><a class="social_icon" href="https://www.linkedin.com/">
                        <ion-icon name="logo-linkedin" size="large"></ion-icon>
                    </a></li>
                <li><a class="social_icon" href="https://twitter.com/?lang=en">
                        <ion-icon name="logo-twitter" size="large"></ion-icon>
                    </a></li>
            </ul>
        </div>

        <div class="footer_text">
          
        </div>
    </footer>
    <!--footer end-->
        
 

    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous"></script>

    <script src="app.js"></script>
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <script src="display.js"></script>
</body>

</html>