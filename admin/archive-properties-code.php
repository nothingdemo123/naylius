<?php 

include_once '../includes/db_connect.php';
include_once '../includes/functions.php';


if (isset($_POST["remove_id"])){

	$data = "Done.";

    $result_insert = $mysqli->query("UPDATE property_listings_archive SET removed = 1 WHERE id = ". $_POST['remove_id']);

	die($data);
} else{
	die("No id.");
}

?>