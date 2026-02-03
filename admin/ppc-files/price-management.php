<?php include 'includes/header.php';?>

<head>
        <title>Admin: Price Management</title>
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

	$ebook_price = 0;
	$chapter_price = 0;
	$text_printing = 0;
	$print_binding = 0;
	$order_handling = 0;
	$shipping_opt1 = 0;
	$shipping_opt1_desc = "";
	$shipping_opt2 = 0;
	$shipping_opt2_desc = "";
	$printer_paypal_email = "";
	$ppc_paypal_email = "";

	$sub_convert_price = 0;

	$month_1 = 0;
	$month_2 = 0;
	$month_6 = 0;
	$month_12 = 0;

	echo "<h1>Admin: Price Management</h1>";

	$id = $_SESSION['user_id'];

	$result = $mysqli->query('select * FROM prices WHERE id = 1');

	$row = mysqli_fetch_array($result);

	if($row){
		$ebook_price = $row['ebook_price'];
		$chapter_price = $row['chapter_price'];
		$text_printing = $row["text_printing"];
		$print_binding = $row["print_binding"];
		$order_handling = $row["order_handling"];
		$shipping_opt1 = $row["shipping_opt1"];
		$shipping_opt2 = $row["shipping_opt2"];
		$shipping_opt1_desc = $row["shipping_opt1_desc"];
		$shipping_opt2_desc = $row["shipping_opt2_desc"];

		$printer_paypal_email = $row["printer_paypal_email"];
		$ppc_paypal_email = $row["ppc_paypal_email"];

		$sub_convert_price = $row["sub_convert_price"];

		$month_1 = $row["month_1"];
		$month_2 = $row["month_2"];
		$month_6 = $row["month_6"];
		$month_12 = $row["month_12"];
	}




//Update

if (isset($_POST['update'])){

		
		$ebook_price = $_POST['ebook_price'];
		$chapter_price = $_POST['chapter_price'];
		$text_printing = $_POST["text_printing"];
		$print_binding = $_POST["print_binding"];
		$order_handling = $_POST["order_handling"];
		$shipping_opt1 = $_POST["shipping_opt1"];
		$shipping_opt2 = $_POST["shipping_opt2"];
		$shipping_opt1_desc = $_POST["shipping_opt1_desc"];
		$shipping_opt2_desc = $_POST["shipping_opt2_desc"];
		$printer_paypal_email = $_POST["printer_paypal_email"];
		$ppc_paypal_email = $_POST["ppc_paypal_email"];

		$sub_convert_price = $_POST["sub_convert_price"];

		$month_1 = $_POST["month_1"];
		$month_2 = $_POST["month_2"];
		$month_6 = $_POST["month_6"];
		$month_12 = $_POST["month_12"];

		if ($ebook_price == '' || $chapter_price == '' || $text_printing == '' || $print_binding == '' || $order_handling == '' || $shipping_opt1 == '' || $shipping_opt2 == '' || $shipping_opt1_desc == '' || $shipping_opt2_desc == '' || $printer_paypal_email == '' || $month_1 == '' || $month_2 == '' || $month_6 == '' || $month_12 == '' || $ppc_paypal_email == '' || $sub_convert_price == ''){

			// generate error message

			$returnMessage .= '<td><p class="error">ERROR: Please fill in all required fields!</p></td>';

			//renderForm($id, $firstname, $lastname, $error);
		}
		else{

					$result = $mysqli->query("UPDATE prices SET  ebook_price = ".$ebook_price.", chapter_price = ".$chapter_price.", text_printing = ".$text_printing.", print_binding = ".$print_binding.", order_handling = ".$order_handling.", shipping_opt1 = ".$shipping_opt1.", shipping_opt2 = ".$shipping_opt2.", shipping_opt1_desc = '".$shipping_opt1_desc."', shipping_opt2_desc = '".$shipping_opt2_desc."', printer_paypal_email = '".$printer_paypal_email."', month_1 = ".$month_1.", month_2 = ".$month_2.", month_6 = ".$month_6.", month_12 = ".$month_12.", ppc_paypal_email = '".$ppc_paypal_email."', sub_convert_price = ".$sub_convert_price." WHERE id = 1");

					
					if ($result == '1'){
						$returnMessage = '<td colspan="2"><p class="success">SUCCESS: Prices successfully updated.</p></td>';
					}
					else{
						$returnMessage = '<td colspan="2"><p class="error">ERROR: Prices unable to be updated.</p></td>';
					}
				
			}
	}





?>


<form  action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>"  method="post">
	<input type="hidden" name="id" value="<?php echo $id; ?>"/>
	<table class="form-table">
		<tr>
			<td colspan="2">
				<h3>Digital Files</h3>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Ebook Price:</strong></p>
			</td>

			<td>
				£ <input maxlength="160" type="text" style="width: 100px;" onkeypress="return isPriceKey(event)" name="ebook_price" value="<?php echo $ebook_price; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Chapter Price:</strong></p>
			</td>

			<td>
				£ <input maxlength="160" type="text" style="width: 100px;" onkeypress="return isPriceKey(event)" name="chapter_price" value="<?php echo $chapter_price; ?>"/>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<h3>Hardback</h3>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Hardback Price:</strong></p>
			</td>

			<td>
				£ <?php echo $ebook_price; ?>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<h3>Printer Prices</h3>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Text Printing </strong>(per page)<strong>:</strong></p>
			</td>

			<td>
				£ <input maxlength="160" type="text" style="width: 100px;" onkeypress="return isPriceKey(event)" name="text_printing" value="<?php echo $text_printing; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Paper Back Print & Binding </strong>(per book)<strong>:</strong></p>
			</td>

			<td>
				£ <input maxlength="160" type="text" style="width: 100px;" onkeypress="return isPriceKey(event)" name="print_binding" value="<?php echo $print_binding; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Order Handling, Including Packaging </strong>(per order)<strong>:</strong></p>
			</td>

			<td>
				£ <input maxlength="160" type="text" style="width: 100px;" onkeypress="return isPriceKey(event)" name="order_handling" value="<?php echo $order_handling; ?>"/>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<h3>Shipping Prices</h3>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Delivery Option 1:</strong></p>
			</td>

			<td>
				£ <input maxlength="160" type="text" style="width: 100px;" onkeypress="return isPriceKey(event)" name="shipping_opt1" value="<?php echo $shipping_opt1; ?>"/>
							&nbsp;&nbsp;&nbsp;Description:
			<input type="text" style="width: 200px;" maxlength="500" name="shipping_opt1_desc" value="<?php echo $shipping_opt1_desc; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Delivery Option 2:</strong></p>
			</td>

			<td>
				£ <input maxlength="160" type="text" style="width: 100px;" onkeypress="return isPriceKey(event)" name="shipping_opt2" value="<?php echo $shipping_opt2; ?>"/>
				&nbsp;&nbsp;&nbsp;Description:
			<input type="text" style="width: 200px;" maxlength="500" name="shipping_opt2_desc" value="<?php echo $shipping_opt2_desc; ?>"/>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<h3>Printer PayPal Account</h3>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Printer PayPal Email Address:</strong></p>
			</td>

			<td>
				<input type="text" style="width: 200px;" maxlength="500" name="printer_paypal_email" value="<?php echo $printer_paypal_email; ?>"/>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<h3>Membership Prices</h3>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Publication Conversion</strong> (Per Publication)<strong>:</strong></p>
			</td>

			<td>
				£ <input maxlength="160" type="text" style="width: 100px;" onkeypress="return isPriceKey(event)" name="sub_convert_price" value="<?php echo $sub_convert_price; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>1 Month</strong> Membership<strong>:</strong></p>
			</td>

			<td>
				£ <input maxlength="160" type="text" style="width: 100px;" onkeypress="return isPriceKey(event)" name="month_1" value="<?php echo $month_1; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>2 Months</strong> Membership<strong>:</strong></p>
			</td>

			<td>
				£ <input maxlength="160" type="text" style="width: 100px;" onkeypress="return isPriceKey(event)" name="month_2" value="<?php echo $month_2; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>6 Months</strong> Membership<strong>:</strong></p>
			</td>

			<td>
				£ <input maxlength="160" type="text" style="width: 100px;" onkeypress="return isPriceKey(event)" name="month_6" value="<?php echo $month_6; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>12 Months</strong> Membership<strong>:</strong></p>
			</td>

			<td>
				£ <input maxlength="160" type="text" style="width: 100px;" onkeypress="return isPriceKey(event)" name="month_12" value="<?php echo $month_12; ?>"/>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<h3>PPC PayPal Account</h3>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>PPC PayPal Email Address:</strong></p>
			</td>

			<td>
				<input type="text" style="width: 200px;" maxlength="500" name="ppc_paypal_email" value="<?php echo $ppc_paypal_email; ?>"/>
			</td>
		</tr>
		<?php //if ($returnMessage != '') { echo $returnMessage;} ?>
		<!--<tr>
			<td colspan="2">
				<?php 
					//if ($id > 0){ echo '<input type="submit" name="update" class="button" value="Update" onclick="return validateaccountsettings(this.form, this.form.username, this.form.email, this.form.password, this.form.confirmpwd);">'; }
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
                    else { echo '
                    <td><input type="submit" name="update" class="button" value="Save"></td>
                '; }
        

        echo '</tr></table></div>
            ';

        ?>
</form>



</div>

    
<?php include 'includes/footer.php';?>
    
           






