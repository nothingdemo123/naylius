    <?php include 'includes/header.php';?>
    <head>
        <title>Login: Reset Password Request</title>
        <script type="text/JavaScript" src="javascript/forms.js"></script>
    </head>

<div class="page-content">

          <div class="login-form">
          <h1>Reset Request</h1>
           <?php
            if (!isset($_GET['success'])) { ?>
            <form action="includes/reset_request.php" method="post" name="reset_form">   
                <p>Email</p>    
                <p><input type="text" name="email" /></p>  
                <?php
                    if (isset($_GET['error'])) {
                        echo '<p class="error">Account email is incorrect.</p>';
                    }
                ?> 
                <p><input type="button" value="Submit" class="button"onclick="return passwordrequest(this.form, this.form.email);" /> </p>                 
            </form>

            <?php  } else {
                echo '<p class="success">Password reset request activated, please check your emails and follow the prodvided link to reset your password.</p>';

                } ?>
        </div>
</div>
    
<?php include 'includes/footer.php';?>