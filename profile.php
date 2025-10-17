<?php 
    session_start();
    if(isset($_SESSION['email_Login']) && isset($_SESSION['password_login'])){
        echo $_SESSION['email_Login'] ."<br>" ;
        echo $_SESSION['password_login']  ;
        echo "<a href='Logout.php'>logout</a>";
    }else{
        $_SESSION['message'] = "Login First " ;
        header("Location: Login.php");
    }
    ?>