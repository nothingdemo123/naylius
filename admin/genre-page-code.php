<?php 

include_once '../includes/db_connect.php';
include_once '../includes/functions.php';

if (isset($_POST["load_genres"])){

	$parent_id = 0;
	$id = 0;
	$category_id = 0;

	if (isset($_POST["parent_id"]) && !empty($_POST["parent_id"])){
		$parent_id = $_POST["parent_id"];
	}
	if (isset($_POST["id"]) && !empty($_POST["id"])){
		$id = $_POST["id"];
	}
	if (isset($_POST["category_id"]) && !empty($_POST["category_id"])){
		$category_id = $_POST["category_id"];
	}

	$data = "<option value=''>-- Please select --</option>";

	$data .= generate_genre_list($mysqli, $parent_id, $id, $category_id);


	//$data .= "parent:" . $parent_id . ". id:".$id.". category:".$category_id.".";


	die($data);
}

?>