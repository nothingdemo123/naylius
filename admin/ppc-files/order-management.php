<?php include 'includes/header.php';?>

<head>
        <title>Admin: Order Management</title>
</head>

<div class="page-content">
	<h1>Admin: Order Management</h1>


<table class="list-table">
<?php 

	$user_id = $_SESSION['user_id'];

	if(login_check_admin($mysqli) == true) {
		$user_id = 0;
	} 

	generate_orders_management($mysqli, $user_id, "Admin");
?>
</table>
</div>
    
<?php include 'includes/footer.php';?>
    
           






