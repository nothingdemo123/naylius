<?php include 'includes/header.php';?>

<head>
        <title>Admin: Publications Management</title>
</head>

<div class="page-content">
	<h1>Admin: Publications Management</h1>


<?php 


	$paid = true;

	if ($paid){

	$location = "";

		echo '<table class="list-table">';
		generate_publications_management($mysqli);
		echo '<tr>';
		echo '<td colspan="8">';
		echo '<input class="button" onclick="window.location.href=\'/admin/publication.php\'" type="submit" value="Add New">';
		echo '</td>';
		echo '</tr>';
		echo '</table>';
		echo '';

	}
	else{
		echo "not paid....";
	}

?>

</div>
    
<?php include 'includes/footer.php';?>
    
           






