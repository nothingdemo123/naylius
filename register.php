

<?php
include_once 'includes/register.inc.php';

$cust_form = "cust";

if (isset($_GET['customer'])) {

  $cust_form = "cust";
}
?>
<?php include 'includes/header.php';?>

        <head>
        <title><?php echo "Register | " . SITE_NAME; ?></title>
        <script type="text/JavaScript" src="javascript/forms.js"></script>
        <script type="text/JavaScript" src="javascript/sha512.js"></script>
    </head>

<div class="page-content">


<div class="sign-up-outer">


     <div class="sign-up-rules">

          <!-- Registration form to be output if the POST variables are not
        set or if the registration script caused an error. -->
        <h1>Register with us</h1>
        <ul>
            <li>First name and last name may contain only digits, upper and lowercase letters and underscores</li>
            <li>Emails must have a valid email format</li>
            <li>Passwords must be at least 6 characters long</li>
            <li>Passwords must contain
                <ul>
                    <li>At least one uppercase letter (A..Z)</li>
                    <li>At least one lowercase letter (a..z)</li>
                    <li>At least one number (0..9)</li>
                </ul>
            </li>
            <li>Your password and confirmation must match exactly</li>
        </ul>





    </div>

    <div class="sign-up-section">
    <div class="sign-up-select">
        
        <div id="sign-up-customer" class="sign-up-btn <?php echo ($cust_form == "cust") ? 'sign-up-btn-selected' : ''; ?>">Customer Sign-Up</div>
        <div id="sign-up-author" class="sign-up-btn <?php echo ($cust_form == "cust") ? '' : 'sign-up-btn-selected'; ?>">Author Sign-Up</div>
        <div class="end"></div>
    </div>
        <div class="login-form register-form author-section" <?php echo ($cust_form == "cust") ? 'style="display:none;"' : ''; ?>>
        
        <form action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>" 
                method="post" 
                name="author_registration">
                <h2>Author Sign-Up</h2>
            <p>First Name</p>
            <p><input type='text' name='firstname' id='username' value="<?php echo $firstname ?>" /></p>
            <p>Last Name</p>
            <p><input type='text' name='lastname' id='username' value="<?php echo $lastname ?>" /></p>
            <p>Email</p> 
            <p><input type="text" name="email" id="email" value="<?php echo $email ?>" /></p>
            <p>Password</p>
            <p><input type="password"
                             name="password" 
                             id="password"/></p>
            <p>Confirm password</p>
            <p><input type="password" 
                                     name="confirmpwd" 
                                     id="confirmpwd" /><br>
                                <input type="hidden" 
                                     name="form_name" 
                                     id="form_name" value="author_registration" /></p>
             <?php
                    if (!empty($error_msg)) {
                        echo '<p class="error">' . $error_msg . '</p>';
                    }
                ?> 
            <p><input type="button" 
                   value="Register"
                   class="button" 
                   id="author_registration"
                   name="author_registration"
                   onclick="return regformhash(this.form,
                                   this.form.firstname,
                                   this.form.lastname,
                                   this.form.email,
                                   this.form.password,
                                   this.form.confirmpwd,
                                   this.form.form_name);" /> </p>
           <p>Return to the <a href="login.php">login page</a>.</p>
        </form>
        

    </div>

    <div class="login-form register-form customer-section" <?php echo ($cust_form == "cust") ? '' : 'style="display:none;"'; ?>>
    
        <form action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>" 
                method="post" 
                name="customer_registration">
                <h2>Customer Sign-Up</h2>
            <p>First Name</p>
            <p><input type='text' name='firstname' id='username' value="<?php echo $firstname ?>" /></p>
            <p>Last Name</p>
            <p><input type='text' name='lastname' id='username' value="<?php echo $lastname ?>" /></p>
            <p>Email</p> 
            <p><input type="text" name="email" id="email" value="<?php echo $email ?>" /></p>
            <p>Password</p>
            <p><input type="password"
                             name="password" 
                             id="password"/></p>
            <p>Confirm password</p>
            <p><input type="password" 
                                     name="confirmpwd" 
                                     id="confirmpwd" /><br>
                                <input type="hidden" 
                                     name="form_name" 
                                     id="form_name" value="customer_registration" /></p>
             <?php
                    if (!empty($error_msg)) {
                        echo '<p class="error">' . $error_msg . '</p>';
                    }
                ?> 
            <p><input type="button" 
                   value="Register"
                   class="button" 
                   id="customer_registration_form"
                   name="customer_registration_form"
                   onclick="return regformhash(this.form,
                                   this.form.firstname,
                                   this.form.lastname,
                                   this.form.email,
                                   this.form.password,
                                   this.form.confirmpwd,
                                   this.form.form_name);" /> </p>
           <p>Return to the <a href="login.php">login page</a>.</p>
        </form>
        

    </div>
    </div>

    </div>

    <div class="end"></div>

</div>

    
</div>
    
<?php include 'includes/footer.php';?>