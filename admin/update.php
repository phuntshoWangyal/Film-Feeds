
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
    <link rel="stylesheet" href="signup.css">
    <title>Sign up</title>
</head>

<body>
    <section class="login py-5">
        <div class="container">
            <div class="row g-0">
                <div class="col-lg-5">
                    <img src="img/prj.jpg" class="img-fluid" alt="" height="400">
                </div>
                <div class="col-lg-7 py-5">
                    <h1>Edit User Details</h1>
                    
                    <form action="" method="post" autocomplete="off">
                        <div class="form-row px-4 title">
                            <div class="offset-1 col-lg-10" id="cnt-singup">
                                <label for="name" class="form-label text-left" >Username</label>
                                <input type="text" class="form-control" id="name" name="username" placeholder="ENTER YOUR FULL NAME"  required>
                                <!-- <span id="text"></span> -->
                                <div id="name-err"></div>
                            </div>
                        </div>
                        
                       
                        <div class="form-row px-4">
                            <div class="offset-1 col-lg-10 py-2" id="cnt-signup1">
                                <label for="email" class="form-label text-left">Email</label>
                                
                                <input type="email" class="form-control" id="email" name="email" placeholder="ENTER EMAIL" required>
                                <span id="text1"></span>
                            </div>
                        </div>
                        <div class="form-row px-4">
                            <div class="offset-1 col-lg-10 py-2" id="cnt-signup2">
                                <label for="password" class="form-label">Create password</label>
                                
                                <input type="password" class="form-control" id="password" name="password" placeholder="ENTER PASSWORD" onkeydown="passwordValidated()" minlength="7" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*?[0-9])(?=.*?[!@#$%^&*+`~=?\|<>/]).{8,}"required>
                                <span id="text2"></span>
                            </div>
                        </div>
                        <div class="form-row px-4">
                            <div class="offset-1 col-lg-10 py-2" id="cnt-signup2">
                                <label for="password" class="form-label">Confirm password</label>
                                <input type="password" class="form-control" id="confirm-password" placeholder="RE-TYPE PASSWORD" required>
                                <span id="text3"></span>
                            </div>
                        </div>
                        <div class="form-row px-4 text-center">
                            <div class="offset-1 col-lg-10 py-2" id="button1" >
                                
                                   
                                    <a href="afterlogin.html">
                                <!-- <button class="btn1">Log in</button> -->
                                <button type="submit" class="btn1">Register</button>
                               </a>
                                    
                                
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="offset-1 col-lg-10">
                                <p class="paschange text-center">Already have an account?<a href="signin.html" class="paschange">Login here</a></p>
                            </div>
                        </div>
                    </form>
                    <?php




//Database connection 
    $conn = new mysqli('localhost', 'root', '', 'userdetails');
    if($conn->connect_error) {
        die('Connection Failed:' .$conn->connect_error);
    }
    $id = $_GET['updateid'];
if(count($_POST)>0){
    
    $sql = "UPDATE registration set Username='" . $_POST['username'] . "', email='" . $_POST['email'] . "' password='" . $_POST['password'] . "' WHERE id='" . $_POST['updateid'] . "'"; // update form data from the database
    $result=mysqli_query($conn,$sql);
    echo "Form Data has been updated Successfully in PHP";
    }else{
      echo "Form Data has not been updated in PHP";
    }

?>  
                </div>
            </div>
        </div>
    </section>
    <script>
        document.querySelector(".btn1").onclick=function(){
            var password = document.querySelector("#password").value,
                confirmpassword = document.querySelector("#confirm-password").value;
                if(password==""){
                    alert("Field cannot be empty");
                }
                else if(password != confirmpassword){
                    alert("password didn't match");
                    return false
                }
        }
    </script>
    <script src="script1.js"></script>

</body>

</html>