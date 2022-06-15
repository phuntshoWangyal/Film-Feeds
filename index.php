<?php
    session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Film Feeds</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;700;900&display=swap" rel="stylesheet">
 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" />
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

    <link rel="stylesheet" href="grid.css">
    <link rel="stylesheet" href="index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>


    <nav class="navbar navbar-expand-md navbar-dark fixed-top shadow-sm mynav pb-1 pt-2 bg-text-info " id="nav" >
        <div class="container-fluid">
          
          <a class="navbar-brand fs-5 mynav" href="#" id="title">
            Film Feeds
          <a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>   
          </button>
          <div class="collapse navbar-collapse " id="navbarNav">
            <ul class="navbar-nav ms-auto text-center ">
               
              <li class="nav-item">
                <a class="nav-link fs-5 mynav" href="#" id="nav-list">Home</a>
              </li>
            
              <li class="nav-item">
                <a class="nav-link fs-5 mynav" href="About.html" id="nav-list">About</a>
              </li>
              <li class="nav-item">
                <a class="nav-link fs-5 mynav" href="signin.html" id="nav-list">Sign in</a>
              </li>
           
            </ul>
          </div>
        </div> 
     </nav>

    <section id="start1">
        
        <!-- HERO SECTION -->
        <div class="hero-section">
            <!-- HERO SLIDE -->
            <div class="hero-slide">
                <div class="owl-carousel carousel-nav-center" id="hero-carousel">
                    <!-- SLIDE ITEM -->
                    <div class="body" id="pic">
                        <img  src="./images/Spider-Man-No-Way-Home-s-Reigning-Upon-The-Weekend-Domestic-Box-Office-Continues.jpeg" alt="" class="spiderman-pic">
                        <div class="overlay"></div>
                        <div class="body-content">
                            <div class="item-content-wraper">
                                <div class="item-content-title top-down" id="topic">
                                    Spider Man: No Way Home
                                </div>
                                <div class="movie-infos top-down delay-2">
                                    <div class="movie-info">
                                        <i class="bx bxs-star"></i>
                                        <span><?php
                                 $conn = mysqli_connect("localhost", "root", "", "rating_data");
                                     $average = "SELECT AVG(rating) FROM thebatman_data1"; 
                                    
                                     $result1 = mysqli_query($conn, $average); 
                                     $row= mysqli_fetch_array($result1);
                                     foreach ($row as $value) {
                                         echo round($value,1) . '';
                                         break;
                                     }
                                ?></span>
                                    </div>
                                    <div class="movie-info">
                                        <i class="bx bxs-time"></i>
                                        <span>2h 28mins</span>
                                    </div>
                                    <div class="movie-info">
                                        
                                    </div>
                                    <div class="movie-info">
                                        <span>13+</span>
                                    </div>
                                </div>
                                <div class="item-content-description top-down delay-4" id="synopsis">
                                    Peter Parker seeks Doctor Strange's help to make people forget about Spiderman's identity. However, when the spell he casts gets corrupted, several unwanted guests enter their universe.
                                </div>
                                <div class="discuss-btn" id="btn">
                                    <a href="signin.html" style="font-size: 25px;">Leave a rating </a>
                                </div>
                                <!-- <div class="item-action top-down delay-6">
                                    <a href="#" class="btn btn-hover">
        
                                        <span>JOIN THE DISCUSSION</span>
                                    </a>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <!-- END SLIDE ITEM -->
                    <!-- SLIDE ITEM -->
                    <div class="body">
                        <img  src="./images/lna.webp" alt="">
                        <div class="overlay"></div>
                        <div class="body-content">
                            <div class="item-content-wraper">
                                <div class="item-content-title top-down">
                                    Lunana: Yak in the Classroom
                                </div>
                                <div class="movie-infos top-down delay-2">
                                    <div class="movie-info">
                                        <i class="bx bxs-star"></i>
                                        <span><?php
                                 $conn = mysqli_connect("localhost", "root", "", "rating_data");
                                     $average = "SELECT AVG(rating) FROM lunana_data1"; 
                                    
                                     $result1 = mysqli_query($conn, $average); 
                                     $row= mysqli_fetch_array($result1);
                                     foreach ($row as $value) {
                                         echo round($value,1) . '';
                                         break;
                                     }
                                ?></span>
                                    </div>
                                    <div class="movie-info">
                                        <i class="bx bxs-time"></i>
                                        <span>1h 48mins</span>
                                    </div>
                                    <div class="movie-info">
                                        
                                    </div>
                                    <div class="movie-info">
                                        <span>N/A</span>
                                    </div>
                                </div>
                                <div class="item-content-description top-down delay-4" id="synopsis">
                                    An aspiring singer living with his grandmother in the capital of Bhutan dreams of getting a visa to relocate to Australia.
                                </div>
                                <div class="discuss-btn" id="btn">
                                    <a href="signin.html">Leave a rating</a>
                                </div>
                                <!-- <div class="item-action top-down delay-6">
                                    <a href="#" class="btn btn-hover">
        
                                        <span>JOIN THE DISCUSSION</span>
                                    </a>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <!-- END SLIDE ITEM -->
                    <!-- SLIDE ITEM -->
                    <div class="body" id="pic1">
                        <img class="img-fluid wanda" src="./images/wanda-banner.jpg " alt="">
                        <div class="overlay"></div>
                        <div class="body-content">
                            <div class="item-content-wraper">
                                <div class="item-content-title top-down">
                                    WandaVision
                                </div>
                                <div class="movie-infos top-down delay-2">
                                    <div class="movie-info">
                                        <i class="bx bxs-star"></i>
                                        <span><?php
                                 $conn = mysqli_connect("localhost", "root", "", "rating_data");
                                     $average = "SELECT AVG(rating) FROM wandavision_data1"; 
                                    
                                     $result1 = mysqli_query($conn, $average); 
                                     $row= mysqli_fetch_array($result1);
                                     foreach ($row as $value) {
                                         echo round($value,1) . '';
                                         break;
                                     }
                                ?></span>
                                    </div>
                                    <div class="movie-info">
                                        <i class="bx bxs-time"></i>
                                        <span>1 season</span>
                                    </div>
                                    
                                    <div class="movie-info">
                                        <span>TV-PG</span>
                                    </div>
                                </div>
                                <div class="item-content-description top-down delay-4" id="synopsis">
                                    Living idealized suburban lives, super-powered beings Wanda and Vision begin to suspect that everything is not as it seems.
                                </div>
                                <div class="discuss-btn" id="btn">
                                    <a href="signin.html">Leave a rating</a>
                                </div>
                                <!-- <div class="item-action top-down delay-6">
                                    <a href="#" class="btn btn-hover">
        
                                        <span>JOIN THE DISCUSSION</span>
                                    </a>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <!-- END SLIDE ITEM -->
                </div>
            </div>
            <!-- END HERO SLIDE -->
        </div>
        <!-- END HERO SECTION -->
    </section>


    <section id="community" style="border-bottom: 10rem solid black;">
        <div class="search">
            <h1 id="explore">Explore our community</h1>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
            <form class="search-btn" action="searchresult.php"  >
              <input type="text" class="text-btn" placeholder="Search.." name="search" id="search-input" required>
              <button type="submit"><i class="fa fa-search" id="icon-btn"></i></button>
            </form>
        </div>
        <!-- LATEST MOVIES SECTION -->
    <div class="section" id="latest-movies">
         <div class="container">
            <h1 class="section-header">Latest Movies</h1>
            <div class="movies-slide carousel-nav-center owl-carousel" >
                <!-- MOVIE ITEM -->
                <a href="signup.html"  class="movie-item">
                    <img src="./images/batman.webp" alt="" id="batman">
                    <div class="movie-item-content" id="movie-title">
                        <div class="movie-item-title">
                            The Batman
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span><?php
                                 $conn = mysqli_connect("localhost", "root", "", "rating_data");
                                     $average = "SELECT AVG(rating) FROM thebatman_data1"; 
                                    
                                     $result1 = mysqli_query($conn, $average); 
                                     $row= mysqli_fetch_array($result1);
                                     foreach ($row as $value) {
                                         echo round($value,1) . '';
                                         break;
                                     }
                                ?></span>
                            </div>
                            <div class="movie-info">
                                <i class="bx bxs-time"></i>
                                <span>2h 56mins</span>
                            </div>
                            <div class="movie-info">
                                
                            </div>
                            <div class="movie-info">
                                <span>13+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="signin.html" class="movie-item">
                    <img src="./images/lna-image.jpg" alt="" id="lunana">
                    <div class="movie-item-content" id="movie-title">
                        <div class="movie-item-title">
                            Lunana: A Yak in the Classroom
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span><?php
                                 $conn = mysqli_connect("localhost", "root", "", "rating_data");
                                     $average = "SELECT AVG(rating) FROM lunana_data1"; 
                                    
                                     $result1 = mysqli_query($conn, $average); 
                                     $row= mysqli_fetch_array($result1);
                                     foreach ($row as $value) {
                                         echo round($value,1) . '';
                                         break;
                                     }
                                ?></span>
                            </div>
                            <div class="movie-info">
                                <i class="bx bxs-time"></i>
                                <span>1h 48mins</span>
                            </div>
                            <div class="movie-info">
                                
                            </div>
                            <div class="movie-info">
                                <span>N/A</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="signin.html" class="movie-item">
                    <img src="./images/sonic.jpg" alt="">
                    <div class="movie-item-content" id="movie-title">
                        <div class="movie-item-title">
                            Sonic the Hedgehog 2
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span><?php
                                 $conn = mysqli_connect("localhost", "root", "", "rating_data");
                                     $average = "SELECT AVG(rating) FROM sonic2_data1"; 
                                    
                                     $result1 = mysqli_query($conn, $average); 
                                     $row= mysqli_fetch_array($result1);
                                     foreach ($row as $value) {
                                         echo round($value,1) . '';
                                         break;
                                     }
                                ?></span>
                            </div>
                            <div class="movie-info">
                                <i class="bx bxs-time"></i>
                                <span>2h 2mins</span>
                            </div>
                            <div class="movie-info">
                                
                            </div>
                            <div class="movie-info">
                                <span>10+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="signin.html" class="movie-item">
                    <img src="./images/strange.jpg" alt="">
                    <div class="movie-item-content" id="movie-title">
                        <div class="movie-item-title">
                            Dr. Strange in the Multiverse of Madness
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span><?php
                                 $conn = mysqli_connect("localhost", "root", "", "rating_data");
                                     $average = "SELECT AVG(rating) FROM drstrange_data1"; 
                                    
                                     $result1 = mysqli_query($conn, $average); 
                                     $row= mysqli_fetch_array($result1);
                                     foreach ($row as $value) {
                                         echo round($value,1) . '';
                                         break;
                                     }
                                ?></span>
                            </div>
                            <div class="movie-info">
                                <i class="bx bxs-time"></i>
                                <span>2h 6mins</span>
                            </div>
                            
                            <div class="movie-info">
                                <span>13+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
            
            </div>
        </div>
    </div>
    <!-- <div class="feedback-container p-5 ">
        <div class="text-light text-center p-3" style="margin-top: 3rem;"><h2>Suggest your Group</h2></div>
        <form action="" >
            <div class=" row mb-3 p-2 form-position ">
                <label for="formGroupExampleInput " class="form-label col-lg-8 col-sm-4 col-md-6 text-light " onsubmit="return myfunc()">First Name</label>
                <input type="string" class="form-control" id="name1" value="" placeholder="Enter First name" pattern="[a-zA-Z])" required>
                <span id="message"></span>
            </div>
            <div class=" row mb-3 p-2 form-position ">
                <label for="formGroupExampleInput2 " class="form-label col-lg-8 col-sm-4 col-md-6 text-light ">Last Name</label>
                <input type="string" class="form-control" id="name2" value="" placeholder="Enter Last name" pattern="[a-zA-Z])" required>
            </div>
            <div class=" row mb-3 p-2 form-position ">
                <label for="formGroupExampleInput3 " class="form-label col-lg-8 col-sm-4 col-md-6 text-light">Email</label>
                <input type="email" class="form-control" id="email" pattern=".+@globex\.com" size="30" required> -->
                <!-- <input type="email" class="form-control" id="formGroupExampleInput3" placeholder="Enter Email" " required>
            </div>
            <div class=" row mb-3 p-2 form-position ">
                <label for="formGroupExampleInput4" class="form-label col-lg-8 col-sm-4 col-md-6 text-light">Movies Title</label>
                <input  type="text" class="form-control" id="formGroupExampleInput4" placeholder="Enter the movies title" required>
            </div>
                <center>
                    <div class=" row mb-3 p-2 form-position " style="margin-right: 22rem;">
                    <button type="submit" class="btn btn-danger  justify-content-md-center col-lg-6 col-sm-4 " >Submit</button>
                                </div>
                </center>
        </form>
        </div> -->

    <!-- END LATEST MOVIES SECTION -->        
    </section>
    
    
    <footer class="foot p-5" id="footer" style="margin-top:10rem; background-image: linear-gradient(to right, #212529, black, black);">
        
        <div class="icons">
            <h1 id="footer-title">Film Feeds</h1>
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
</body>

</html>