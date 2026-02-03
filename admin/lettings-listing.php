<?php include 'includes/header.php';?>

<head>
        <title>Admin: Lettings Listing</title>
        <script src="/naylius/admin/javascript/tinymce/tinymce.min.js" type="text/javascript"></script>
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


//	$itemname = "";
	$referencenumber = "";
//	$headline = "";
	$propertyname = "";
	$price = 0;
	$displayprice = "";
	$displaypricemonth = "";
	$roadname = "";
	$address = "";
	$area = "";
	$city = "";
	$postcode = "";
	$propertytype = "";
	$typeofoffer = "";
	$bedrooms = "";
	$bathrooms = "";
	$diningrooms = "";
	$garden = "";
	$garage = "";


	$intro_description = "";
	$full_description = "";
	$feature_1 = "";
	$feature_2 = "";
	$feature_3 = "";
	$feature_4 = "";
	$feature_5 = "";
	$feature_6 = "";
	$feature_7 = "";
	$feature_8 = "";
	$image_1 = "";
	$image_2 = "";
	$image_3 = "";
	$image_4 = "";
	$image_5 = "";
	$image_6 = "";
	$image_7 = "";
	$image_8 = "";
	$image_9 = "";
	$image_10 = "";
	$image_11 = "";
	$image_12 = "";
	$image_13 = "";
	$image_14 = "";
	$image_15 = "";
	$image_16 = "";
	$floor_plan = "";

	$sale_type = "";
	$lat = 0;
	$long = 0;
	$furnishing = "";



if (isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id']) && $_SESSION['user_id'] > 0){

// query db

	echo "<h1>Admin: Lettings Listing</h1>";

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
	$itemname = "";
	$referencenumber = "";
	$headline = "";
	$propertyname = "";
	$price = 0;
	$displayprice = "";
	$displaypricemonth = "";
	$roadname = "";
	$address = "";
	$area = "";
	$city = "";
	$postcode = "";
	$propertytype = "";
	$typeofoffer = "";
	$bedrooms = "";
	$bathrooms = "";
	$diningrooms = "";
	$garden = "";
	$garage = "";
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

		    //$password = hash('sha512', $password);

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
	<table class="form-table list-table">
		<tr>
			<td>
				<table>
					<tr>
						<td colspan="2">
							<h3>Property Details</h3>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Property Name:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="propertyname" value="<?php echo $propertyname; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Reference Number:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="referencenumber" value="<?php echo $referencenumber; ?>"/>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td>
				<table>
					<tr>
						<td colspan="2">
							<h3>Location</h3>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Road Name:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="roadname" value="<?php echo $roadname; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Address:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="address" value="<?php echo $address; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Area:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="area" value="<?php echo $area; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>City:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="city" value="<?php echo $city; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Postcode:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="postcode" value="<?php echo $postcode; ?>"/>
						</td>
					</tr>
				</table>
			</td>
		</tr>

		<tr>
			<td>
				<table>
					<tr>
						<td colspan="2">
							<h3>Property</h3>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Price:</strong></p>
						</td>
						<td>
							£&nbsp;<input maxlength="160" type="number" name="price" style="width: 140px !important;" value="<?php echo $price; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Display Price:</strong></p>
						</td>
						<td>
							£&nbsp;<input maxlength="160" type="text" name="displayprice" style="width: 140px !important;" value="<?php echo $displayprice; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Display Price (Per Month):</strong></p>
						</td>
						<td>
							£&nbsp;<input maxlength="160" type="text" name="displaypricemonth" style="width: 140px !important;" value="<?php echo $displaypricemonth; ?>"/>
						</td>
					</tr>
					
					<tr>
						<td>
							<p><strong>Property Type:</strong></p>
						</td>
						<td>
							<select name="propertytype">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($propertytype == "Garden Flat") { echo "selected";} ?> value="Garden Flat">Garden Flat</option>
			                    <option <?php if ($propertytype == "Flat") { echo "selected";} ?> value="Flat">Flat</option>
			                    <option <?php if ($propertytype == "Triplex") { echo "selected";} ?> value="Triplex">Triplex</option>
			                    <option <?php if ($propertytype == "Duplex") { echo "selected";} ?> value="Duplex">Duplex</option>
			                    <option <?php if ($propertytype == "Maisonette") { echo "selected";} ?> value="Maisonette">Maisonette</option>
			                    <option <?php if ($propertytype == "House") { echo "selected";} ?> value="House">House</option>
			                    <option <?php if ($propertytype == "Town House") { echo "selected";} ?> value="Town House">Town House</option>
			                    <option <?php if ($propertytype == "Mews House") { echo "selected";} ?> value="Mews House">Mews House</option>
			                    <option <?php if ($propertytype == "Canal House Boat") { echo "selected";} ?> value="Canal House Boat">Canal House Boat</option>
			                    <option <?php if ($propertytype == "Studio") { echo "selected";} ?> value="Studio">Studio</option>
			                </select>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Type of Offer:</strong></p>
						</td>
						<td>
							<select name="typeofoffer">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($typeofoffer == "To Let") { echo "selected";} ?> value="To Let">To Let</option>
			                    <option <?php if ($typeofoffer == "New") { echo "selected";} ?> value="New">New</option>
			                    <option <?php if ($typeofoffer == "Under Offer") { echo "selected";} ?> value="Under Offer">Under Offer</option>
			                    <option <?php if ($typeofoffer == "Let") { echo "selected";} ?> value="Let">Let</option>
			                </select>
						</td>
					</tr>

					<!-- -->
					<tr>
						<td>
							<p><strong>Bedroom:</strong></p>
						</td>
						<td>
							<select name="bedrooms">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($bedrooms == "Studio") { echo "selected";} ?> value="Studio">Studio</option>
			                    <option <?php if ($bedrooms == "1 Bedroom") { echo "selected";} ?> value="1 Bedroom">1 Bedroom</option>
			                    <option <?php if ($bedrooms == "2 Bedrooms") { echo "selected";} ?> value="2 Bedrooms">2 Bedrooms</option>
			                    <option <?php if ($bedrooms == "3 Bedrooms") { echo "selected";} ?> value="3 Bedrooms">3 Bedrooms</option>
			                    <option <?php if ($bedrooms == "4 Bedrooms") { echo "selected";} ?> value="4 Bedrooms">4 Bedrooms</option>
			                    <option <?php if ($bedrooms == "5 Bedrooms") { echo "selected";} ?> value="5 Bedrooms">5 Bedrooms</option>
			                    <option <?php if ($bedrooms == "6 Bedrooms") { echo "selected";} ?> value="6 Bedrooms">6 Bedrooms</option>
			                </select>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>Bathroom:</strong></p>
						</td>
						<td>
							<select name="bathrooms">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($bathrooms == "1 Bathroom") { echo "selected";} ?> value="1 Bathroom">1 Bathroom</option>
			                    <option <?php if ($bathrooms == "2 Bathrooms") { echo "selected";} ?> value="2 Bathrooms">2 Bathrooms</option>
			                    <option <?php if ($bathrooms == "3 Bathrooms") { echo "selected";} ?> value="3 Bathrooms">3 Bathrooms</option>
			                    <option <?php if ($bathrooms == "4 Bathrooms") { echo "selected";} ?> value="4 Bathrooms">4 Bathrooms</option>
			                    <option <?php if ($bathrooms == "5 Bathrooms") { echo "selected";} ?> value="5 Bathrooms">5 Bathrooms</option>
			                </select>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>Dining Room:</strong></p>
						</td>
						<td>
							<select name="diningrooms">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($diningrooms == "No") { echo "selected";} ?> value="No">No</option>
			                    <option <?php if ($diningrooms == "1 Dining Room") { echo "selected";} ?> value="1 Dining Room">1 Dining Room</option>
			                    <option <?php if ($diningrooms == "2 Dining Rooms") { echo "selected";} ?> value="2 Dining Rooms">2 Dining Rooms</option>
			                    <option <?php if ($diningrooms == "3 Dining Rooms") { echo "selected";} ?> value="3 Dining Rooms">3 Dining Rooms</option>
			                </select>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>Garden:</strong></p>
						</td>
						<td>
							<select name="garden">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($garden == "No") { echo "selected";} ?> value="No">No</option>
			                    <option <?php if ($garden == "Front Garden") { echo "selected";} ?> value="Front Garden">Front Garden</option>
			                    <option <?php if ($garden == "Rear Garden") { echo "selected";} ?> value="Rear Garden">Rear Garden</option>
			                    <option <?php if ($garden == "Front & Rear Garden") { echo "selected";} ?> value="Front & Rear Garden">Front & Rear Garden</option>
			                    <option <?php if ($garden == "Roof Terrace") { echo "selected";} ?> value="Roof Terrace">Roof Terrace</option>
			                    <option <?php if ($garden == "Private Garden") { echo "selected";} ?> value="Private Garden">Private Garden</option>
			                    <option <?php if ($garden == "Patio Garden") { echo "selected";} ?> value="Patio Garden">Patio Garden</option>
			                    <option <?php if ($garden == "Balcony") { echo "selected";} ?> value="Balcony">Balcony</option>
			                </select>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>Garage:</strong></p>
						</td>
						<td>
							<select name="garage">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($garage == "No") { echo "selected";} ?> value="No">No</option>
			                    <option <?php if ($garage == "OSP") { echo "selected";} ?> value="OSP">OSP</option>
			                    <option <?php if ($garage == "2") { echo "selected";} ?> value="2">2</option>
			                    <option <?php if ($garage == "Garage") { echo "selected";} ?> value="Garage">Garage</option>
			                    <option <?php if ($garage == "Sm Garage") { echo "selected";} ?> value="Sm Garage">Sm Garage</option>
			                  
			                </select>
						</td>
					</tr>
					<tr>
						<td style="vertical-align: top;">
							<p><strong>Intro Description:</strong></p>
						</td>
						<td>
							<textarea maxlength="500" type="text" rows="7" name="intro_description"><?php echo $intro_description; ?></textarea> 
						</td>
					</tr>
					<tr>
						<td style="vertical-align: top;">
							<p><strong>Description:</strong></p>
						</td>
						<td>
							<textarea maxlength="500" type="text" class="description" rows="7" name="full_description"><?php echo $full_description; ?></textarea> 
						</td>
					</tr>
					
				</table>
			</td>
		</tr>

		<tr>
			<td>
				<table>
					<tr>
						<td colspan="2">
							<h3>Files</h3>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Price:</strong></p>
						</td>
						<td>
							£&nbsp;<input maxlength="160" type="number" name="price" style="width: 140px !important;" value="<?php echo $price; ?>"/>
						</td>
					</tr>
				</table>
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

<script>
tinymce.init({
  selector: '.description',  // change this value according to your HTML
  resize: false,
  setup: function(editor) {
    editor.on('click', function(e) {
      console.log('Editor was clicked');
    });
  }
});

</script>

    
<?php include 'includes/footer.php';?>
    
           






