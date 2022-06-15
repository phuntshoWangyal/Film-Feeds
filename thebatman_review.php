
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Rate
    </title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;700;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" />

    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

    <link rel="stylesheet" href="grid.css">
    <link rel="stylesheet" href="review.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>

    <!-- Nav start -->
    <nav class="navbar navbar-expand-md navbar-dark fixed-top shadow-sm mynav pb-1 pt-2 bg-text-info " id="nav" >
        <div class="container-fluid">
          
          <a class="navbar-brand fs-5 mynav" href="#" id="title">
            Film Feeds
          <a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>   
          </button>
          <div class="collapse navbar-collapse " id="navbarNav">
            <ul class="navbar-nav ms-auto text-center">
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
                    <li><a class="dropdown-item" href="#">Chat room</a></li>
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
              <!-- <li class="nav-item">
                <a class="nav-link fs-5 mynav" href="signin.html" id="nav-list">Sign in</a>
              </li> -->
            </ul>
          </div>
        </div> 
     </nav>
    <!-- END NAV -->

     
         

    <!-- LATEST MOVIES SECTION -->
    <section id="team" style="background: black;">
   
        <div class="section">
           
            <div class="container">
                
                <div class="review-container"  >
                    
                    <div style="display: flex; flex-direction:row;">
                        <img src="images/The-Batman-2022-Poster-Unmask-the-Truth-HQ-01.webp" style="width: 600px; height: 450px; margin-top: 6rem; border-radius: 10px;" alt="">
                        <div>
                            <h1>The Batman</h1>
                            <h2 style="margin-left: 2rem; font-size:20px; margin-top: 2rem; font-weight: 10;" >Batman ventures into Gotham City's underworld when a sadistic killer leaves behind a trail of cryptic clues. As the evidence begins to lead closer to home and the scale of the perpetrator's plans become clear, he must forge new relationships, unmask the culprit and bring justice to the abuse of power and corruption that has long plagued the metropolis.</h2>
                            <div class="movie-info" style="margin-left:3.4rem; margin-top: 1rem;">
                                <i class="bx bxs-star"></i>
                                <span style="font-size: 15px;"><?php
                                 $conn = mysqli_connect("localhost", "root", "", "rating_data");
                                     $average = "SELECT AVG(rating) FROM thebatman_data1"; 
                                    
                                     $result1 = mysqli_query($conn, $average); 
                                     $row= mysqli_fetch_array($result1);
                                     foreach ($row as $value) {
                                         echo round($value,1) . '';
                                         break;
                                     }
                                ?></span>
                                <div class="movie-info" style="margin-left:2rem;">
                                    <i class="bx bxs-time"></i>
                                    <span style="font-size: 15px;">2h 56mins</span>
                                </div>
                            </div>
                            <h3 style="margin-left: 2rem; margin-top: 2rem; margin-bottom: 1.4rem;">Recent Reviews</h3>
                            <div class="scrollable-reviews" id="scroll-review" style="background-color:black;">
                                   
                            <table>
                                
                                <thead>

                                    <tr>
                                   
                                    </tr>
                                </thead>
                                <!-- <tbody>
                                    
                                </tbody> -->

                                <?php
                                    $conn = mysqli_connect("localhost", "root", "", "rating_data");
                                    $sql = "SELECT name, review from thebatman_data1";
                                    $result = $conn->query($sql);
                                    if ($result->num_rows > 0) {
                                        while ($row = $result-> fetch_assoc()) {
                                      
                                            echo "<tr> <td>" ."<hr>" . $row["name"] ."<br>". $row["review"]   . "</td><td>"  . "</td> <tr>" ;
                                            
                                            
                                        }
                                    } else {
                                        echo "No results";
                                    }
                                    $conn->close();
                                
                                ?>
                                </table>
                                <hr>
                            </div>
                        </div>
                        
                    </div>
                    
                    
                    <center>
                        <form action="Thebatman.php" method="post">
                      
                        
                                <div id="user-review" style="margin-right:50rem; margin-top:4.5rem;">
                                    <label for="personal-review" style="font-size: 3rem; margin-top: 6rem; margin-bottom: 2rem; font-weight: 700;">Leave a Review</label>
                            
                                </div>
                                
                                
                                        <div class="rate" style="margin-left:5rem; ">
                                            <input type="radio" required id="star5" name="rate" value="5" />
                                            <label for="star5" title="text">5 stars</label>
                                            <input type="radio" required id="star4" name="rate" value="4" />
                                            <label for="star4" title="text">4 stars</label>
                                            <input type="radio" required id="star3" name="rate" value="3" />
                                            <label for="star3" title="text">3 stars</label>
                                            <input type="radio" id="star2" name="rate" value="2" />
                                            <label for="star2" title="text">2 stars</label>
                                            <input type="radio" id="star1" name="rate" value="1" />
                                            <label for="star1" title="text">1 star</label>
                                          </div>
                            
                                      <div>
                                          <div style="display: flex; flex-direction:column;">
                                              <label for="name1" style="font-size:2rem; font-weight:500; margin-right: 25rem; margin-top: -7rem;">Name</label>
                                              <center><input type="text" placeholder="Enter Name here" required style="width: 450px; margin-top: 1rem; height: 40px; border-radius: 10px; padding-left:10px;" name="name" id="name1"></center>
                                          </div>
                                            <div style="margin-top: 2rem; display: flex; flex-direction: column; margin-left:30rem;">
                                            <label for="review" style="font-size:2rem; font-weight:500; margin-right:30rem; margin-bottom: 1rem;">Review</label>
                                            <center><textarea  id="review" name="review" placeholder="Enter Review Here" cols="30" rows="10" required style="height: 10rem; width: 32rem; margin-left:-5rem; border-radius: 10px; padding-left:10px;"></textarea></center>
                                            <!-- <input type="text" style="height: 10rem; width: 38rem; border-radius: 10px; text-align: top;"> -->
                                        </div>
                                      </div>
                                

                                <input  type="submit" value="Submit" style="background-color: crimson; color: white; width: 10rem; height: 3rem; border-radius: 10px; margin-left:25rem; margin-top:1rem; font-size:20px;">
                                    
                                
                        </form>
                    </center>
                    
                    

                    
                    
                </div>

               
                <div class="section-header">
                   Cast
                </div>
                <div class="movies-slide carousel-nav-center owl-carousel">
                    <!-- MOVIE ITEM -->
                    <a href="#" class="movie-item">
                        <img src="./images/robert.jfif" alt="">
                        <div class="movie-item-content">
                            <div class="movie-item-title">
                                Batman
                            </div>
                            <div class="movie-infos">
                                <div class="movie-info">
                                    <span>Robert Pattinson</span>
                                </div>
                            
                            </div>
                        </div>
                    </a>
                    <!-- END MOVIE ITEM -->
                    <!-- MOVIE ITEM -->
                    <a href="#" class="movie-item">
                        <img src="./images/zoe.jfif" alt="">
                        <div class="movie-item-content">
                            <div class="movie-item-title">
                               Selina Kyle
                            </div>
                            <div class="movie-infos">
                                <div class="movie-info">
                                    <span>Zoe Kravitz</span>
                                </div>
                               
                            </div>
                        </div>
                    </a>
                    <!-- END MOVIE ITEM -->
                    <!-- MOVIE ITEM -->
                    <a href="#" class="movie-item">
                        <img src="./images/colin.jfif" alt="">
                        <div class="movie-item-content">
                            <div class="movie-item-title">
                               Penguin
                            </div>
                            <div class="movie-infos">
                                <div class="movie-info">
                                    <span> Colin Farrell</span>
                                </div>
                                
                            </div>
                        </div>
                    </a>
                    <!-- END MOVIE ITEM -->
                    <!-- MOVIE ITEM -->
                    <a href="#" class="movie-item">
                        <img src="./images/dano.jfif" alt="">
                        <div class="movie-item-content">
                            <div class="movie-item-title">
                                Riddler
                            </div>
                            <div class="movie-infos">
                                <div class="movie-info">
                                    <span>Paul Dano</span>
                                </div>
                              
                            </div>
                        </div>
                    </a>
                    <!-- END MOVIE ITEM -->
                    <!-- MOVIE ITEM -->
                    <a href="#" class="movie-item">
                        <img src="./images/andy.jfif" alt="">
                        <div class="movie-item-content">
                            <div class="movie-item-title">
                                Alfred Pennyworth
                            </div>
                            <div class="movie-infos">
                                <div class="movie-info">
                                    <span>Andy Serkis</span>
                                </div>
                               
                            </div>
                        </div>
                    </a>
                    <!-- END MOVIE ITEM -->
                    <!-- MOVIE ITEM -->
                    <a href="#" class="movie-item">
                        <img src="./images/jeff.jfif" alt="">
                        <div class="movie-item-content">
                            <div class="movie-item-title">
                                Jim Gordon
                            </div>
                            <div class="movie-infos">
                                <div class="movie-info">
                                    <span>Jeffrey Wright</span>
                                </div>
                       
                            </div>
                        </div>
                    </a>
                    <!-- END MOVIE ITEM -->
                    <!-- MOVIE ITEM -->
        
                    <!-- END MOVIE ITEM -->
                </div>
            </div>
        </div>
      <!--footer start-->
      <footer class="foot" id="footer">
        <hr>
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
    </section>
    <!-- END LATEST MOVIES SECTION -->
    <!-- <section id="filler" style="background-color: black;">
        <div class="filler" style="background-color: black;">
            <h1></h1>
        </div>
    
    </section> -->
   
 

<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous"></script>
    <script src="app.js"></script>
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>    
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>