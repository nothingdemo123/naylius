<?php

include_once 'includes/db_connect.php';
include_once 'includes/functions.php';


if (isset($_POST["rating_func"])){
	if (isset($_POST["user_id"]) && isset($_POST["vote-value"]) && isset($_POST["pub_id"])){

		$userid = mysqli_real_escape_string($mysqli, $_POST["user_id"]);
		$rating = mysqli_real_escape_string($mysqli, $_POST["vote-value"]);
		$publication_id = mysqli_real_escape_string($mysqli, $_POST["pub_id"]);


		 $statement = $mysqli->query("INSERT INTO star_rating (user_id, rating, publication_id) VALUES ($userid, $rating, $publication_id)");


		 $result = $mysqli->query("select publications.*, (SELECT ROUND(AVG(rating) ,0) from star_rating where publication_id = publications.id) as rating, (SELECT Count(*) from star_rating where publication_id = publications.id) as rating_count, CONCAT(first_name, ' ', last_name) as username, users.id as author_id, bio FROM publications inner join users on users.id = publications.user_id WHERE publications.id = ".$publication_id."");

	$page = mysqli_fetch_array($result);

	if($page){
		
		$rating_count = "";
		$rating = "";

		if (is_null($page['rating_count'])){
			$rating_count = "0";
		}
		else{
			$rating_count = $page['rating_count'];
		}

		if (is_null($page['rating'])){
			$rating = "0";
		}
		else{
			$rating = $page['rating'];
		}
	

		$stars = "";

		if ($rating == "0"){
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
		}
		else if ($rating == "1"){
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
		}
		else if ($rating == "2"){
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
		}
		else if ($rating == "3"){
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
		}
		else if ($rating == "4"){
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
		}
		else if ($rating == "5"){
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
		}
	}


		 $all = array("<p>Your rating has been submitted.</p>", $rating_count, $stars);

		 die(json_encode($all));
	}
}


if (isset($_POST["crit_func"])){
	if (isset($_POST["user_id"]) && isset($_POST["crit-message"]) && isset($_POST["pub_id"])){

		$userid = mysqli_real_escape_string($mysqli, $_POST["user_id"]);
		$message = mysqli_real_escape_string($mysqli, $_POST["crit-message"]);
		$publication_id = mysqli_real_escape_string($mysqli, $_POST["pub_id"]);


		 $statement = $mysqli->query("INSERT INTO constructive_criticism (message, customer_id, publication_id) VALUES ('$message', $userid, $publication_id)");




	$result = $mysqli->query("select publications.*, CONCAT(first_name, ' ', last_name) as username, email FROM publications INNER JOIN users on users.id = publications.user_id WHERE publications.id = $publication_id");

	$page = mysqli_fetch_array($result);

	if($page){
		$id = $page['id'];
		$title = stripslashes($page['title']);
		$name = $page['username'];
		$to = $page['email'];
		$subject = "Constructive Criticism";


		$message1 = "<p>Dear $name, </p><p>Constructive criticism has been sent to you regarding your publication &apos;$title&apos;:</p><p>&quot;$message&quot;</p>";

		send_email($to, $subject, $message1);

		die(json_encode("<p>Your message has been sent.</p>"));

		//die(json_encode("<p>Dear $name, </p><p>Constructive criticism has been sent to you regarding your publication &apos;$title&apos;:</p><p>$message</p> .... $subject"));
	}




		 


		 

		 //die(json_encode("INSERT INTO constructive_criticism (message, customer_id, publication_id) VALUES ($message, $userid, $publication_id)"));
	}
}

/*if (isset($_POST["get_stars"]) && isset($_POST["p_id"])){

	$result = $mysqli->query("select publications.*, (SELECT ROUND(AVG(rating) ,0) from star_rating where publication_id = publications.id) as rating, (SELECT Count(*) from star_rating where publication_id = publications.id) as rating_count, CONCAT(first_name, ' ', last_name) as username, users.id as author_id, bio FROM publications inner join users on users.id = publications.user_id WHERE publications.id = ".$_POST["p_id"]."");

	$page = mysqli_fetch_array($result);

	if($page){
		
		$rating_count = "";
		$rating = "";

		if (is_null($page['rating_count'])){
			$rating_count = "0";
		}
		else{
			$rating_count = $page['rating_count'];
		}

		if (is_null($page['rating'])){
			$rating = "0";
		}
		else{
			$rating = $page['rating'];
		}
	

		$stars = "";

		if ($rating == "0"){
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
		}
		else if ($rating == "1"){
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
		}
		else if ($rating == "2"){
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
		}
		else if ($rating == "3"){
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
		}
		else if ($rating == "4"){
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px; />';
			$stars .= '<img src="/naylius/images/icons/star_grey.png" style="width:20px; height: 20px;" />';
		}
		else if ($rating == "5"){
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
			$stars .= '<img src="/naylius/images/icons/star.png" style="width:20px; height: 20px;" />';
		}

		$stars .= "^$rating_count"

		die(json_encode($stars));

	}
}*/

?>