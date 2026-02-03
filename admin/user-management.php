<?php include 'includes/header.php';?>

<head>
        <title>Admin: User Management</title>
</head>

<div class="page-content">
	<h1>Admin: User Management</h1>


<table class="list-table usr-management-tbl">
<?php 
	generate_user_management($mysqli);
?>
<tr>
	<td colspan="5">
		<input class="button" onclick="window.location.href='/naylius/admin/user.php'" type="submit" value="Add New">
	</td>
</tr> 
</table>
</div>
    
<?php include 'includes/footer.php';?>
    
           






