<?php
include_once 'db_connect.php';
include_once 'functions.php';
 
sec_session_start(); // Our custom secure way of starting a PHP session.
 
if (isset($_POST['email'], $_POST['p'])) {
    $email = $_POST['email'];
    $password = $_POST['p']; // The hashed password.
    $checkout = $_POST['checkout'];
    $publication = $_POST['publication'];

    $user_level = login($email, $password, $mysqli);

    header('Location: ../login.php?error='.$user_level);
 
    if ($user_level >= 1) {
          
        if(!empty($_POST["remember"])) {
            setcookie ("member_login",$_POST["email"],time()+ (10 * 365 * 24 * 60 * 60));
            setcookie ("member_password",$_POST["p"],time()+ (10 * 365 * 24 * 60 * 60));
           // header('Location: /about.php');
        } else {
            if(isset($_COOKIE["member_login"])) {
                setcookie ("member_login","");
            }
            if(isset($_COOKIE["member_password"])) {
                setcookie ("member_password","");
            }

           // header('Location: /contact.php');
        }
        // Login success 
        if ($user_level == 1) {
            // Admin
            if ($checkout == 1){
                header('Location: /checkout');
            }
            else if ($publication != ""){
                header('Location: /publication/'. $publication);
            }
            else{
                header('Location: /admin/index.php');
            }
        }
        else if ($user_level == 2) {
            // Author
            if ($checkout == 1){
                header('Location: /checkout');
            }
            else if ($publication != ""){
                header('Location: /publication/'. $publication);
            }
            else{
                header('Location: /author/index.php');
            }
        }
        else if ($user_level == 3) {
            // Printer
            if ($checkout == 1){
                header('Location: /checkout');
            }
            else if ($publication != ""){
                header('Location: /publication/'. $publication);
            }
            else{
            header('Location: /printer/index.php');
        }
        }
        else if ($user_level == 4) {
            // Customer
            if ($checkout == 1){
                header('Location: /checkout');
            }
            else if ($publication != ""){
                header('Location: /publication/'. $publication);
            }
            else{
                header('Location: /customer/index.php');
            }
        }
        else if ($user_level == 99) {
            header('Location: /config/index.php');
        }
        else{
            header('Location: ../login.php?error=1');
        }

        
        
    } else {

             header('Location: ../login.php?error=1');
    }
} else {
    // The correct POST variables were not sent to this page. 
    echo 'Invalid Request';
}

?>