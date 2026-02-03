<?php 

include_once '../includes/db_connect.php';
include_once '../includes/functions.php';

if (isset($_POST["load_genres"])){

	$parent_id = 0;
	$id = 0;
	$id1 = 0;
	$id2 = 0;
	$id3 = 0;
	$category_id = 0;

	if (isset($_POST["parent_id"]) && !empty($_POST["parent_id"])){
		$parent_id = $_POST["parent_id"];
	}
	if (isset($_POST["id"]) && !empty($_POST["id"])){
		$id = $_POST["id"];
	}
	if (isset($_POST["id1"]) && !empty($_POST["id1"])){
		$id1 = $_POST["id1"];
	}
	if (isset($_POST["id2"]) && !empty($_POST["id2"])){
		$id2 = $_POST["id2"];
	}
	if (isset($_POST["id3"]) && !empty($_POST["id3"])){
		$id3 = $_POST["id3"];
	}
	if (isset($_POST["category_id"]) && !empty($_POST["category_id"])){
		$category_id = $_POST["category_id"];
	}

	//$data = "<option value=''>-- Please select --</option>";

	$data = "";

	$data .= generate_genre_list_pub_admin_pub($mysqli, $parent_id, $id, $id1, $id2, $id3, $category_id);


	//$data .= "parent:" . $parent_id . ". id:".$id.". category:".$category_id.".";



	die($data);
}

?>