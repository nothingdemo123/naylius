<?php include 'includes/header.php';?>

<head>
        <title>Admin: User</title>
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

if (isset($_GET['id']) && is_numeric($_GET['id']) && $_GET['id'] > 0){

// query db

	echo "<h1>User: Edit</h1>";

	$id = $_GET['id'];

	$result = $mysqli->query('select * FROM users WHERE id = '. $id);

	$row = mysqli_fetch_array($result);

	if($row){
		$firstname = $row['first_name'];
		$lastname = $row['last_name'];
		$email = $row['email'];
		$user_level = $row['user_level'];
		$disabled = $row['disabled'];

		//renderForm($id, $title, $meta_title, $content)
	}
}
else{
	echo "<h1>User: Add</h1>";


	$id = 0;
	$firstname = "";
	$lastname = "";
	$email = "";
	$user_level = "";
	$disabled = "";
}


//Update

if (isset($_POST['update'])){

	if (is_numeric($_POST['id'])){

		// get form data, making sure it is valid

		$id = $_POST['id'];

		$firstname = $_POST['firstname'];
		$lastname = $_POST['lastname'];
		$email = $_POST['email'];
		$user_level = $_POST['user_level'];
		$disabled = $_POST['disabled'];

		//$meta_title = mysqli_real_escape_string(htmlspecialchars($_POST['meta_title']));


		// check that fields are filled in

		if ($firstname == '' || $lastname == '' || $email == '' || $user_level == ''){

			// generate error message

			$returnMessage = '<td><p class="error">ERROR: Please fill in all required fields!</p></td>';

			//renderForm($id, $firstname, $lastname, $error);
		}
		else{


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
		    $prep_stmt = "SELECT id FROM users WHERE first_name = ? AND last_name = ? ".$extra." LIMIT 1";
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

				if ($id > 0){
					$result = $mysqli->query("UPDATE users SET first_name='".$firstname."', last_name='".$lastname."', email='".$email."', user_level='".$user_level."', disabled='".$disabled."' WHERE id='".$id."'");

					
					if ($result == '1'){
						$returnMessage = '<td><p class="success">SUCCESS: User successfully updated.</p></td>';
					}
					else{
						$returnMessage = '<td><p class="error">ERROR: User unable to be updated.</p></td>';
					}
				}
				else{
					//$result = $mysqli->query("UPDATE users SET first_name='".$firstname."', last_name='".$lastname."', email='".$email."', user_level='".$user_level."', disabled='".$disabled."' WHERE id='".$id."'");
					$result = $mysqli->query("INSERT INTO users (first_name, last_name, email, user_level, disabled) VALUES ('".$firstname."', '".$lastname."', '".$email."', '".$user_level."', '".$disabled."')");

					$last_id = $mysqli->insert_id;
					
					if ($result == '1'){
						$returnMessage = '<td><p class="success">SUCCESS: User successfully saved.</p></td>';


						$user = $mysqli->query("SELECT CONCAT(id, email, date_registered), id FROM users WHERE id='" .$last_id. "'");

					    if ($user->num_rows > 0){
							list($data, $id) = mysqli_fetch_array($user);
							$salt = bin2hex(openssl_random_pseudo_bytes(20));
							$token = hash_hmac('sha512', $data . $salt, '74625Qa7');

							$insToken = $mysqli->query("INSERT INTO password_tokens (token, user_id, expiration) VALUES ('".$token."', ".$last_id.", DATE_ADD(NOW(), INTERVAL 1 MONTH))");
			
							$actual_link = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]/reset-pass.php?token=" . $token;

							send_email($email, "Set New Password", "<p>An account has been created for you.</p><p><a href='".$actual_link."' target='_blank'>Click Here to Set New Password.</a></p>");
						}
					}
					else{
						$returnMessage = '<td><p class="error">ERROR: User unable to be saved.</p></td>';
					}
				}
			}

		}
	}
}





?>


<form action="" method="post">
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
				<p><strong>Access:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<select name="disabled">
                    <option <?php if ($disabled == 0) { echo "selected";} ?> value="0">Enabled</option>
                    <option <?php if ($disabled == 1) { echo "selected";} ?> value="1">Disabled</option>
                </select>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>User Level:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<select name="user_level">
                    <option value="">-- Please select --</option>
                    <option <?php if ($user_level == 1) { echo "selected";} ?> value="1">Admin</option>
                   <!-- <option <?php if ($user_level == 2) { echo "selected";} ?> value="2">Author</option>
                    <option <?php if ($user_level == 3) { echo "selected";} ?> value="3">Printer</option>
                    <option <?php if ($user_level == 4) { echo "selected";} ?> value="4">Customer</option>-->
                </select>
			</td>
		</tr>
		<?php //if ($returnMessage != '') { echo $returnMessage;} ?>
		<!--<tr>
			<td>
				<?php /*
					if ($id > 0){ echo '<input type="submit" name="update" class="button" value="Update" onclick="return validateuser(this.form, this.form.firstname, this.form.lastname, this.form.email);">'; }
					else { echo '<input type="submit" name="update" class="button" value="Save" onclick="return validateuser(this.form, this.form.firstname, this.form.lastname, this.form.email);">'; }*/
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
                    <td><input type="submit" name="update" class="button" value="Update" onclick="return validateuser(this.form, this.form.firstname, this.form.lastname, this.form.email);"></td>
                '; }
                    else { echo '
                    <td><input type="submit" name="update" class="button" value="Save" onclick="return validateuser(this.form, this.form.firstname, this.form.lastname, this.form.email);"></td>
                '; }
        

        echo '</tr></table></div>
            ';

        ?>

</form>



</div>

    
<?php include 'includes/footer.php';?>
    
           






