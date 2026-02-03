<?php 

		session_start();

      setcookie("user_id", $_SESSION['user_id']);
      setcookie("login_string", $_SESSION['login_string']);
      setcookie("username", $_SESSION['username']);
      setcookie("products", $_SESSION["products"]);

      $_SESSION['user_id'] = $_COOKIE["user_id"];
      $_SESSION['login_string'] = $_COOKIE["login_string"];
      $_SESSION['username'] = $_COOKIE["username"];
      $_SESSION['products'] = $_COOKIE["products"];

      echo $_COOKIE["user_id"];
      echo $_COOKIE["login_string"];
      echo $_COOKIE["login_string"];
      echo $_COOKIE["products"];

      ?>



<?php include 'includes/header.php';?>
    <head>
        <meta charset="UTF-8">
        <title>Secure Login: Registration Success</title>
        <link rel="stylesheet" href="styles/main.css" />
    </head>
    <div class="page-content">
        <h1>Registration successful!</h1>
        <p>You have been sent a confirmation email please confirm your email address.</p>
        <p>You can now go back to the <a href="login.php">login page</a> and log in</p>
    </div>
<?php include 'includes/footer.php';?>