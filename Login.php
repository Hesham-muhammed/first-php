<?php
    session_start();  # ...........for start or continue the session 
    $err = $email= $password ="";
    if($_SERVER['REQUEST_METHOD']=="POST"){ #..........$_SERVER[REQUEST_METHOD]=="POST" 
        
        $email = $_POST['email'];
        $password = $_POST['pass'];
        
        if(empty($email) || empty($password) ){
            $err ="Plz Fill The Empty Fieldes " ; 
        }
        if(empty($err)){
            if($email=="hesham@gmail.com" && $password==12341234){

                $_SESSION['email_Login'] =$email ;
                $_SESSION['password_login'] =$password ;
                header("Location:profile.php")  ;
            }
        }else{
            $_SESSION = "Your account Not in DB" ;
        }
        
    }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <title>Document</title>
</head>

<body>
    <div class="div">
        <div class="container">
            <div class="row">
                <div class="col-md-8 m-auto">
                    <?php 
                    if(isset($_SESSION['message'])){
                        echo "<h4 class='text-center text-light bg-danger m-5 p-3' >".$_SESSION['message']."</h4>" ;
                        unset($_SESSION['message']);

                        }
                    ?>
                    <h2 class=" text-center mb-3 text-muted mt-4">Login Page </h2>
                    <form action="" method="post">
                        <input type="email" value="<?php echo $email?>" placeholder="Email" name='email'
                            class="form-control mb-4">
                        <input type="password" value="<?php echo $password?>" placeholder="Password" name='pass'
                            class="form-control mb-4">
                        <h5 class="text-warning"><?php echo $err ?></h5>
                        <input type="submit" value="Login" class="btn btn-primary btn-block"></input>
                    </form>
                </div>
            </div>
        </div>
    </div>





    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
        integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"
        integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous">
    </script>
</body>

</html>