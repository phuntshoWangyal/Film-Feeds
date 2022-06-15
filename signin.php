<?php
// We should always remember to use sessions. Te code statement belows start should always be used to start sessions.

session_start();

// A user not actively logged-in is redirected to the main login page...

if (!isset($_SESSION['loggedin'])) {

header('Location: afterlogin.html');

exit;

}
      
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="signin.css">
    <title>Sign in</title>
</head>

<body>
    <section class="login py-5">
        <div class="container">
            <div class="row g-0">
                <div class="col-lg-5">
                    <img src="prj.jpg" class="img-fluid" alt="" height="400">
                </div>
                <div class="col-lg-7 py-5">
                    <h1>Welcome</h1>
                    <?php if(isset($_SESSION['error'])){ echo $_SESSION['error']; }?>
                    <form action="login.php" method="post">
                        <!-- <div class="form-row px-4">
                            <div class="offset-1 col-lg-10">
                                <label for="email" class="form-label text-left">Email</label>
                                <input type="email" class="form-control" id="email" placeholder="ENTER EMAIL">
                                <span class="emailText"></span>
                            </div>
                            
                        </div> -->
                        <center>
                            <div class="mb-3" id="cnt-login" style="width: 500px;">
                                <label for="email" class="col-form-label" style="margin-right: 28.3rem;">Email</label>
                                <input type="email" class="form-control" name="email" id="email" placeholder="ENTER EMAIL" onkeydown="emailValidated()" required>
                                <span id="text"></span>
                            </div>
                        </center>
                        <!-- <div class="form-row px-4">
                            <div class="offset-1 col-lg-10 py-4">
                                <label for="password" class="form-label" >Password</label>
                                <input type="password" class="form-control" id="password" requried placeholder="ENTER PASSWORD">
                                <span class="passText"></span>
                            </div>
                        </div> -->
                        <center>
                            <div class="mb-3" id="cnt-login1" style="width: 500px;">
                                <label for="password" class="col-form-label" style="margin-right: 26.7rem;">Password</label>
                                <input type="password" class="form-control" name="password" id="password" placeholder="ENTER PASSWORD" required>
                                <span id="text2"></span>
                            </div>
                        </center>
                        <div class="form-row px-4 text-center">
                            <div class="offset-1 col-lg-10 py-2">
                                <!-- <a href="singin.html" class="paschange">Forgot password?</a> -->
                                <p class="paschange text-center"><a href="forgotpassword.html" class="paschange">Forgot password?</a></p>
                            </div>
                        </div>

                            <div class="form-row px-4 text-center">
                            <div class="offset-1 col-lg-10 py-2">

                                <a href="afterlogin.html">
                                <!-- <button class="btn1">Log in</button> -->
                                <!-- <button type="submit" name="submit" class="btn1">Log in</button> -->
                                <input type="submit" name="submit" class="btn1" value="Login">   
                            </a>
                               
                            </div>
                        </div> 

                        <div class="form-row">
                            <div class="offset-1 col-lg-10">
                                <p class="paschange text-center">Don't have an account?<a href="signup.html" class="paschange">Register now</a> </p>
                            </div>
                        </div>
                    </form>

                  
                </div>
            </div>
        </div>
    </section>
    <!-- <script>
        const email = document.getElementById("email");
        const password = document.getElementById("password")
        
        email.addEventListener('input',()=>{
            const emailBox = document.querySelector('.emailBox');
            const emailText = document.querySelector('.emailText');
            const emailPattern = /[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$/;

            if (email.value.match(emailPattern)){
                emailBox.classList.add('valid');
                emailBox.classList.remove('invalid');
                emailText.innerHTML = "Your Email address is valid";
            }
            else{
                emailBox.classList.add('invalid');
                emailBox.classList.remove('invalid');
                emailText.innerHTML = "Must be a valid email address";
            }
        })


    </script> -->
    <script src="javascript.js"></script>
</body>

</html>