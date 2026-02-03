    <?php include 'includes/header.php';?>

    <?php 
        //sec_session_start();
         
        if (login_check($mysqli) == true) {
            $logged = 'in';
        } else {
            $logged = 'out';
        }
    ?>

        <head>
        <title><?php echo "Login | " . SITE_NAME; ?></title>
        <script type="text/JavaScript" src="javascript/forms.js"></script>
        <script type="text/JavaScript" src="javascript/sha512.js"></script>
    </head>

<div class="page-content">
        <div class="login-form">
        
            <form action="includes/process_login.php" method="post" name="login_form">   
                <p><strong>Email</strong></p>    
                <p><input type="text" name="email" value="<?php if(isset($_COOKIE["member_login"])) { echo $_COOKIE["member_login"]; } ?>" /></p>  
                <p><strong>Password</strong></p>  
                <p><input type="password" name="password" id="password" value="<?php if(isset($_COOKIE["member_password"])) { echo $_COOKIE["member_password"]; } ?>"/></p>
                <p><input type="checkbox" name="remember" id="remember" <?php if(isset($_COOKIE["member_login"])) { ?> checked <?php } ?> /> Remember me</p>
                <?php
                    if (isset($_GET['error'])) {
                        echo '<p class="error">Your account or password is incorrect.</p>';
                    }
                    if (isset($_GET['disabled'])) {
                        echo '<p class="error">Your account has been disabled.</p>';
                    }
                ?> 

                <?php if (isset($_GET['checkout'])) { echo "<input type='hidden' name='checkout' id='checkout' value='1'/>";}
                        else if (isset($_GET['publication'])) {echo "<input type='hidden' name='publication' id='publication' value='".$_GET['publication']."'/>";}
                      else{ echo "<input type='hidden' name='checkout' id='checkout' value='0'/>"; }
                ?>
                <p><input type="button" value="Login" class="button home-btn index-btn-middle" onclick="formhash(this.form, this.form.password);" /> </p>                 
            </form>

            <?php
                if (login_check($mysqli) == true) {
                    echo '<p>&nbsp;</p>';
                    echo '<p>Currently logged ' . $logged . ' as ' . htmlentities($_SESSION['username']) . '.</p>';
                    echo '<p>Do you want to change user? <a href="includes/logout.php">Log out</a>.</p>';
                } else {
                    echo '<p>&nbsp;</p>';
                    echo '<p><a href="/naylius/reset-request.php">Forgotton Password</a>?</p>';
                    echo "<p>If you don't have a login, please <a href='register.php'>register</a></p>";
                }
            ?>      
            
        </div>
 

</div>
    
<?php include 'includes/footer.php';?>