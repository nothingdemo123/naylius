<?php include 'includes/header.php';?>

<head>
        <title>Admin: Page Management</title>
</head>

<div class="page-content">
	<h1>Admin: Page Management</h1>


<table class="list-table page-mngmt-table">
<?php 
	generate_page_management($mysqli);
?>
<!--<tr>
	<td colspan="5">
		<input class="button" onclick="window.location.href='/naylius/admin/web-page.php'" type="submit" value="Add New">
	</td>
</tr>-->
</table>
</div>
    
<?php include 'includes/footer.php';?>
    
           






