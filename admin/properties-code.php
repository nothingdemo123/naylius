<?php 

include_once '../includes/db_connect.php';
include_once '../includes/functions.php';

if (isset($_POST["save_order"])){

	$data = "";
	$array = $_POST["prop_items"][0];
	$count = 1;
	foreach ($array as $id) {
	    $result_insert = $mysqli->query("UPDATE property_listings SET sort_order = ".$count." WHERE id = ". $id['id']);
	    //$data .=  $count . "(".$id['id']."), ";
	    $count++;
	}
	

	die($data);
}

?>