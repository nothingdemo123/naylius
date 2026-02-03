<?php include 'includes/header.php';?>

<head>
    <title>Super Admin: Config</title>
</head>

<div class="page-content">
<h1>Admin: Dashboard</h1>
<h2>Super Admin: Config</h2>
<?php 

$returnMessage = "";


$result = $mysqli->query('select * FROM site_config WHERE id = 1');

$row = mysqli_fetch_array($result);


$sales = $row['sales'];
$lettings = $row['lettings'];
$rightmove = $row['rightmove'];
$zoopla = $row['zoopla'];


//Update

if (isset($_POST['update'])){

	$sales = 0;
	$lettings = 0;
	$rightmove = 0;
	$zoopla = 0;


	if (isset($_POST['sales']) && $_POST['sales'] == "on"){
		$sales = 1;
	}

	if (isset($_POST['lettings']) && $_POST['lettings'] == "on"){
		$lettings = 1;
	}

	if (isset($_POST['rightmove']) && $_POST['rightmove'] == "on"){
		$rightmove = 1;
	}

	if (isset($_POST['zoopla']) && $_POST['zoopla'] == "on"){
		$zoopla = 1;
	}


	$result = $mysqli->query("UPDATE site_config SET sales = $sales, lettings = $lettings, rightmove = $rightmove, zoopla = $zoopla WHERE id = 1");

	
	if ($result == '1'){
		$returnMessage = '<td><p class="success">SUCCESS: Site Configuration successfully updated.</p></td>';
	}
	else{

		$returnMessage = '<td><p class="error">ERROR: Site Configuration unable to be updated.</p></td>';
	}

	
}





?>


<form  action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>"  method="post">
	<input type="hidden" name="id" value="<?php echo $id; ?>"/>
	<table class="form-table list-table">
<tr>
			<td>
				<table class="feature-table">
					<tbody><tr>
						<td colspan="2">
							<h3>Features</h3>
						</td>
					</tr>

								<tr>
							<td colspan="2">
								<strong>Property Extensions:</strong>
							</td>
							</tr>
					<tr>
						<td>

							<table>
								<tbody>


							<tr>
							<td>
								<p><strong>RightMove:</strong></p>
							</td>
							<td>
								<input type="checkbox" id="rightmove" name="rightmove" <?php if ($rightmove == 1) { echo "checked"; } ?> >
							</td>
							</tr>


							</tbody></table>
						</td>
						<td>
							<table>
								<tbody><tr>
							<td>
								<p><strong>Zoopla:</strong></p>
							</td>
							<td>
								<input type="checkbox" id="zoopla" name="zoopla" <?php if ($zoopla == 1) { echo "checked"; } ?> >
							</td>
							</tr>


							</tbody></table>
						</td>
					</tr>

					<tr>
							<td colspan="2">
								<strong>Property Types:</strong>
							</td>
							</tr>
					<tr>
						<td>

							<table>
								<tbody>


							<tr>
							<td>
								<p><strong>Sales:</strong></p>
							</td>
							<td>
								<input type="checkbox" id="sales" name="sales" <?php if ($sales == 1) { echo "checked"; } ?> >
							</td>
							</tr>


							</tbody></table>
						</td>
						<td>
							<table>
								<tbody><tr>
							<td>
								<p><strong>Lettings:</strong></p>
							</td>
							<td>
								<input type="checkbox" id="lettings" name="lettings" <?php if ($lettings == 1) { echo "checked"; } ?> >
							</td>
							</tr>


							</tbody></table>
						</td>
					</tr>
								
				</tbody>
				</table>
			</td>
		</tr>
	</table>

	<?php 

        
            echo '
            
            <div class="form-submit-buttons">
            <table class="form-submit-buttons1"><tr>

            ';



            if ($returnMessage != '') { echo $returnMessage;} 
            //if ($returnSuccess != '') { echo $returnSuccess;} 


             echo '
                    <td><input type="submit" name="update" class="button" value="Update"></td>
                '; 
                    /*else { echo '
                    <td><input type="submit" name="update" class="button" value="Save"></td>
                '; } */
        

        echo '</tr></table></div>
            ';

        ?>

</form>



</div>



<?php include 'includes/footer.php';?>

       






