<?php include 'includes/header.php';?>
<head>
    <title>Login: Reset Password</title>
    <script type="text/JavaScript" src="javascript/sha512.js"></script>
    <script type="text/JavaScript" src="javascript/forms.js"></script>
</head>

<div class="page-content">

          <div class="login-form">
          <h1>Reset Password</h1>
           <?php
            if (!isset($_GET['success'])) { 
            if (isset($_GET['token'])) { ?>
            <form action="includes/reset_password.php" method="post" name="reset_form">   
                <p>Password</p>
                <p><input type="password" name="password" id="password"/></p>
                <p>Confirm password</p>
                <p><input type="password" name="confirmpwd" id="confirmpwd" /></p>
                 <?php
                    if (isset($_GET['error'])) {
                        echo '<p class="error">An error occured, please try again.</p>';
                    }
                    if (isset($_GET['expired'])) {
                        echo '<p class="error">Token expired.<br>Please request password reset again to change password.<br><a href="/naylius/password-reset.php">Request Reset</a>.</p>';
                    }
                ?> 
                <?php
                    if (!empty($error_msg)) {
                        echo '<p class="error">' . $error_msg . '</p>';
                    }
                ?> 
                <p><input style="display: none;" type="text" name="token" value="<?php echo $_GET['token']; ?>" /></p>
                <p><input type="button" value="Submit" class="button" onclick="return passwordreset(this.form, this.form.password, this.form.confirmpwd, this.form.token);" /> </p>           
            </form>

            <?php  } else {
                    echo '<p><a href="/naylius/password-reset.php">Forgotten Password</a>?</p>';
                } }
                else {
                    echo '<p class="success">Password has successfully been updated, please <a href="/naylius/login.php">login</a>.</p>';
                }

                ?>
        </div>
</div>
    
<?php include 'includes/footer.php';?>