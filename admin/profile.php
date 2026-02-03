<?php include 'includes/header.php';?>

<head>
        <title>Admin: Profile</title>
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

	echo "<h1>Profile: Edit</h1>";

	$id = $_GET['id'];

	$result = $mysqli->query('select * FROM users WHERE id = '. $id);

	$row = mysqli_fetch_array($result);

	if($row){
		$firstname = $row['firstname'];
		$secondname = $row['secondname'];
		$bio = $row['bio'];
	}
}
else{
	echo "<h1>User: Add</h1>";
	$id = 0;
	$firstname = "";
	$secondname = "";
	$bio = "";
}


//Update

if (isset($_POST['update'])){

	if (is_numeric($_POST['id'])){

		// get form data, making sure it is valid

		$id = $_POST['id'];

		$username = $_POST['username'];
		$email = $_POST['email'];
		$user_level = $_POST['user_level'];
		$disabled = $_POST['disabled'];

		//$meta_title = mysqli_real_escape_string(htmlspecialchars($_POST['meta_title']));


		// check that fields are filled in

		if ($username == '' || $email == '' || $user_level == ''){

			// generate error message

			$returnMessage = '<tr><td><p class="error">ERROR: Please fill in all required fields!</p></td></tr>';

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
		            $returnMessage .= '<tr><td><p class="error">A user with this email address already exists.</p></td></tr>';
		                        $stmt->close();
		        }
		    } else {
		        $returnMessage .= '<tr><td><p class="error">Database error Line 39</p></td></tr>';
		                $stmt->close();
		    }
	 
		    // check existing username
		    $prep_stmt = "SELECT id FROM users WHERE username = ? ".$extra." LIMIT 1";
		    $stmt = $mysqli->prepare($prep_stmt);
		 
		    if ($stmt) {
		        $stmt->bind_param('s', $username);
		        $stmt->execute();
		        $stmt->store_result();
		 
		                if ($stmt->num_rows == 1) {
		                        // A user with this username already exists
		                        $returnMessage .= '<tr><td><p class="error">A user with this username already exists</p></td></tr>';
		                        $stmt->close();
		                }
	        }	 
        	else {
	                $returnMessage .= '<tr><td><p class="error">Database error line 55</p></td></tr>';
	                $stmt->close();
	        }
 
			if (empty($returnMessage)) {
				// save the data to the database

				if ($id > 0){
					$result = $mysqli->query("UPDATE users SET username='".$username."', email='".$email."', user_level='".$user_level."', disabled='".$disabled."' WHERE id='".$id."'");

					
					if ($result == '1'){
						$returnMessage = '<tr><td><p class="success">SUCCESS: User successfully updated.</p></td></tr>';
					}
					else{
						$returnMessage = '<tr><td><p class="error">ERROR: User unable to be updated.</p></td></tr>';
					}
				}
				else{
					$result = $mysqli->query("UPDATE users SET username='".$username."', email='".$email."', user_level='".$user_level."', disabled='".$disabled."' WHERE id='".$id."'");
					$result = $mysqli->query("INSERT INTO users (username, email, user_level, disabled) VALUES ('".$username."', '".$email."', '".$user_level."', '".$disabled."')");
					
					if ($result == '1'){
						$returnMessage = '<tr><td><p class="success">SUCCESS: User successfully saved.</p></td></tr>';
					}
					else{
						$returnMessage = '<tr><td><p class="error">ERROR: User unable to be saved.</p></td></tr>';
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
				<input maxlength="160" type="text" name="firstname" value="<?php echo $username; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Second Name:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input maxlength="160" type="text" name="secondname" value="<?php echo $email; ?>"/>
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
                    <option <?php if ($user_level == 2) { echo "selected";} ?> value="2">Author</option>
                    <option <?php if ($user_level == 3) { echo "selected";} ?> value="3">Printer</option>
                    <option <?php if ($user_level == 4) { echo "selected";} ?> value="4">Customer</option>
                </select>
			</td>
		</tr>
		<?php if ($returnMessage != '') { echo $returnMessage;} ?>
		<tr>
			<td>
				<?php 
					if ($id > 0){ echo '<input type="submit" name="update" class="button" value="Update" onclick="return validateuser(this.form, this.form.username, this.form.email);">'; }
					else { echo '<input type="submit" name="update" class="button" value="Save" onclick="return validateuser(this.form, this.form.username, this.form.email);">'; }
				?>
			</td>
		</tr>
	</table>
</form>



</div>

    
<?php include 'includes/footer.php';?>
    
           






