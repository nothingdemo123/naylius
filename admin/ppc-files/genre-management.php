<?php include 'includes/header.php';?>

<head>
        <title>Admin: Genre Management</title>
</head>

<div class="page-content">
	<h1>Admin: Genre Management</h1>


<table class="list-table">
<?php 
	generate_genre_management($mysqli);
?>
<tr>
	<td colspan="3">
		<input class="button" onclick="window.location.href='/naylius/admin/genre-page.php'" type="submit" value="Add New">
	</td>
</tr>
</table>
</div>
    
<?php include 'includes/footer.php';?>
    
           






