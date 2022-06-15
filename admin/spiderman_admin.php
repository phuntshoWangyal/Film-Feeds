<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="DashBoardStyle.css">
    <!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/a1e083d9d3.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .dropdown {
            position: relative;
            display: inline-block;
        }
        
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            padding: 12px 16px;
            z-index: 1;
        }
        
        .dropdown:hover .dropdown-content {
            display: block;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0, 0, 0);
            background-color: rgba(0, 0, 0, 0.4);
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>

</head>

<body>

    <!-- Start Of code -->

    <div id="mySidenav" class="sidenav">

        <p class="logo">
            <span>F</span>ilm <span>F</span>eeds
        </p>
        <a href="dashboard.php" class="icon-a">Dashboard</a>




        <a href="review.php" class="icon-a">Movie List</a>




        <a href="signin.html" class="icon-a">Sign Out</a>



    </div>

    <div id="main">

        <div class="head">
       
            <div class="col-div-6">
                <span style="font-size: 30px; cursor: pointer;color: black;" class="nav">&#9776;Dashboard</span>
                <span style="font-size: 30px; cursor: pointer;color: black;" class="nav2">&#9776;Dashboard</span>
            </div>
          
                   <table class="table">
                        <tr>
                            <th style="color:black;">Rating</th>
                            <th style="color:black;">name</th>
                            <th style="color:black;">Review</th>
                            <th>Action</th>
                        </tr>

                        <tbody style="background-color:#343B3E;">
                        <?php
                    $conn = mysqli_connect("localhost", "root", "", "rating_data");
                    $sql = "SELECT * from spiderman_nwh_data1";
                    $result = mysqli_query($conn,$sql);

                        
                    while($row=mysqli_fetch_assoc($result)) {
                        $id = $row['id'];
                        $rating = $row['rating'];
                        $name = $row['name'];
                        $review = $row['review'];
                    
                        
                        echo '<tr>
                        <th scope="row">'.$rating.'</th>
                        <th>'.$name.'</th>
                        <th>'.$review.'</th>
                        
                        <th>
                        <button class="btn btn-danger"><a href="spiderman_delete.php?deleteid='.$id.'" class="text-light">Delete</a></button>
                        
                </th>
                    </tr>';
                    }


                    ?>
                        </tbody>
                   </table>
                   
                   

                </div>
            </div>
            <div class="modal-content">
                <span class="close">&times;</span>
                
            </div>
        </div>

        <div class="clearfix">

        </div>


    </div>





    <!-- End of code -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- 
        jquery dont understand shet 
     -->

    <script>
        $(".nav").click(function() {
            $("#mySidenav").css('width', '70px');
            $("#main").css('margin-left', '70px');
            $(".logo").css('visibility', 'hidden');
            $(".logo span").css('visibility', 'visible');
            $(".logo span").css('margin-left', '-10px');
            $(".icon-a").css('visibility', 'hidden');
            $("icons").css('visibility', 'visible');
            $(".icons").css('margin-left', '-8px');
            $(".nav").css('display', 'none');
            $(".nav2").css('display', 'block');
        })

        $(".nav2").click(function() {
            $("#mySidenav").css('width', '300px');
            $("#main").css('margin-left', '300px');
            $(".logo").css('visibility', 'visible');
            $(".logo span").css('visibility', 'visible');
            $(".icon-a").css('visibility', 'visible');
            $("icons").css('visibility', 'visible');
            $(".nav").css('display', 'block');
            $(".nav2").css('display', 'none');

        });
        var modal = document.getElementById("myModal");


        var btn = document.getElementById("myBtn");


        var span = document.getElementsByClassName("close")[0];


        btn.onclick = function() {
            modal.style.display = "block";
        }


        span.onclick = function() {
            modal.style.display = "none";
        }


        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
        const button = document.getElementById("myBtn");
        const list = document.getElementById("list");
        list.style.display = "none";
        button.addEventListener("click", (event) => {
            if (list.style.display == "none") {
                list.style.display == "block"
            } else {
                list.style.display == "none"
            }

        });
    </script>


</body>

</html>