<?php include 'includes/header.php';?>

<head>
        <title>Admin: User</title>
        <script type="text/JavaScript" src="/naylius/admin/javascript/sha512.js"></script>
        <script src="/naylius/admin/javascript/forms.js" type="text/javascript"></script>
        <style type="text/css">
        	.mce-label{
    			display: none !important;
			}
        </style>
</head>



<div class="page-content">
<?php 

$returnMessage = "";

if (isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id']) && $_SESSION['user_id'] > 0){

// query db

	echo "<h1>Admin: Account Settings</h1>";

	$id = $_SESSION['user_id'];

	$result = $mysqli->query('select * FROM users WHERE id = '. $id);

	$row = mysqli_fetch_array($result);

	if($row){
		$firstname = $row['first_name'];
		$lastname = $row['last_name'];
		$email = $row['email'];

		//renderForm($id, $title, $meta_title, $content)
	}
}
else{

	$id = 0;
	$username = "";
	$email = "";
}


//Update

if (isset($_POST['update'])){

	if (is_numeric($_POST['id'])){

		// get form data, making sure it is valid

		$id = $_POST['id'];

		$firstname = $_POST['firstname'];
		$lastname = $_POST['lastname'];
		$email = $_POST['email'];
		$password = "";

		if (isset($_POST['password']) &&  $_POST['password'] != ""){
		    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

		    $password = hash('sha512', $password);

		    if (strlen($password) != 128) {
		        // The hashed pwd should be 128 characters long.
		        // If it's not, something really odd has happened
		        $returnMessage .= '<td><p class="error">Invalid password configuration.</p></td>';
		    }

		    $password = password_hash($password, PASSWORD_BCRYPT);
		}

		//$meta_title = mysqli_real_escape_string(htmlspecialchars($_POST['meta_title']));


		// check that fields are filled in

		if ($firstname == '' || $lastname == '' || $email == ''){

			// generate error message

			$returnMessage .= '<td><p class="error">ERROR: Please fill in all required fields!</p></td>';

			//renderForm($id, $firstname, $lastname, $error);
		}
		else{

			if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		        // Not a valid email
		        $returnMessage .= '<td><p class="error">The email address you entered is not valid</p></td>';
    		}

			$extra = "";

			if ($id > 0){
				$extra = " AND id != ".$id;
			}

		 	$prep_stmt = "SELECT id FROM users WHERE email = ? ".$extra." LIMIT 1";
		    $stmt = $mysqli->prepare($prep_stmt);
		 
		   // check existing email  
		    if ($stmt) {
		        $stmt->bind_param('s', $email);
		        $stmt->execute();
		        $stmt->store_result();
		 
		        if ($stmt->num_rows == 1) {
		            // A user with this email address already exists
		            $returnMessage .= '<td><p class="error">A user with this email address already exists.</p></td>';
		                        $stmt->close();
		        }
		    } else {
		        $returnMessage .= '<td><p class="error">Database error Line 39</p></td>';
		                $stmt->close();
		    }
	 
		    // check existing username
		    $prep_stmt = "SELECT id FROM users WHERE first_name = ?  AND  last_name = ? ".$extra." LIMIT 1";
		    $stmt = $mysqli->prepare($prep_stmt);
		 
		    if ($stmt) {
		        $stmt->bind_param('ss', $firstname, $lastname);
		        $stmt->execute();
		        $stmt->store_result();
		 
		                if ($stmt->num_rows == 1) {
		                        // A user with this username already exists
		                        $returnMessage .= '<td><p class="error">A user with this username already exists</p></td>';
		                        $stmt->close();
		                }
	        }	 
        	else {
	                $returnMessage .= '<td><p class="error">Database error line 55</p></td>';
	                $stmt->close();
	        }
 
			if (empty($returnMessage)) {
				// save the data to the database
				$pass = "";
				if ($password != ""){
					$pass = ", password = '".$password."'";
				}

					$result = $mysqli->query("UPDATE users SET first_name='".$firstname."', last_name = '".$lastname."', email='".$email."'".$pass." WHERE id='".$id."'");

					
					if ($result == '1'){
						$returnMessage = '<td><p class="success">SUCCESS: User successfully updated.</p></td>';
					}
					else{
						$returnMessage = '<td><p class="error">ERROR: User unable to be updated.</p></td>';
					}
				
			}

		}
	}
}





?>


<form  action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>"  method="post">
	<input type="hidden" name="id" value="<?php echo $id; ?>"/>
	<table class="form-table">
		<tr>
			<td>
				<p><strong>First Name:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input maxlength="160" type="text" name="firstname" value="<?php echo $firstname; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Last Name:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input maxlength="160" type="text" name="lastname" value="<?php echo $lastname; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Email Address:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input maxlength="160" type="text" name="email" value="<?php echo $email; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Note:</strong> <i>To update password enter new password into both textboxes otherwise leave blank.</i></p>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Passwords:</strong> </p>
			</td>
		</tr>
		<tr>
			<td>
				<input type="password" name="password" id="password">
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Confirm password:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input type="password" name="confirmpwd" id="confirmpwd">
			</td>
		</tr>
		<?php //if ($returnMessage != '') { echo $returnMessage;} ?>
		<!--<tr>
			<td>
				<?php /*
					if ($id > 0){ echo '<input type="submit" name="update" class="button" value="Update" onclick="return validateaccountsettings(this.form, this.form.firstname, this.form.lastname, this.form.email, this.form.password, this.form.confirmpwd);">'; } */
				?>
			</td>
		</tr>-->
	</table>

	<?php 

        
            echo '
            
            <div class="form-submit-buttons">
            <table class="form-submit-buttons1"><tr>

            ';



            if ($returnMessage != '') { echo $returnMessage;} 
            //if ($returnSuccess != '') { echo $returnSuccess;} 


            if ($id > 0){ echo '
                    <td><input type="submit" name="update" class="button" value="Update"></td>
                '; }
                    /*else { echo '
                    <td><input type="submit" name="update" class="button" value="Save"></td>
                '; } */
        

        echo '</tr></table></div>
            ';

        ?>

</form>



</div>

    
<?php include 'includes/footer.php';?>
    
           






