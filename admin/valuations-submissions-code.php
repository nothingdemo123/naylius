<?php 

include_once '../includes/db_connect.php';
include_once '../includes/functions.php';

if (isset($_POST["load_read"])){

	$data = generate_form_read_submissions_management_valuation($mysqli);

	die($data);
}


if (isset($_POST["mark_read"])){

	$read_id = 0;

	if (isset($_POST["mark_read"]) && !empty($_POST["mark_read"])){
		$read_id = $_POST["mark_read"];
	}

	$result = $mysqli->query("UPDATE valuation_form SET been_read = 1 WHERE id = ".$read_id);
	
	$data = generate_form_new_submissions_management_valuation($mysqli);


	die($data);
}

?>