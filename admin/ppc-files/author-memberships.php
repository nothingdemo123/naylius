<?php include 'includes/header.php';?>

<head>
        <title>Admin: Author Memberships</title>
</head>

<div class="page-content">
	<h1>Admin: Author Memberships</h1>


<?php 


	$paid = true;

	if ($paid){

	$location = "";

		echo '<table class="list-table">';
		generate_memberships_management($mysqli);
		/*echo '<tr>';
		echo '<td colspan="7">';
		echo '<input class="button" onclick="window.location.href=\'/admin/publication.php\'" type="submit" value="Add New">';
		echo '</td>';
		echo '</tr>';*/
		echo '</table>';
		echo '';

	}
	else{
		echo "not paid....";
	}

?>

</div>
    
<?php include 'includes/footer.php';?>
    
           






