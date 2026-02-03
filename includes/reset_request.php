<?php
include_once 'db_connect.php';
include_once 'functions.php';

if (isset($_POST['email'])) {

    $user = $mysqli->query("SELECT CONCAT(id, email, date_registered), id FROM users WHERE email='" .$_POST['email']. "'");

    if ($user->num_rows > 0){
		list($data, $id) = mysqli_fetch_array($user);

		//echo "user fnd";

	    $salt = bin2hex(openssl_random_pseudo_bytes(20));
		$token = hash_hmac('sha512', $data . $salt, '74625Qa7');


		$insToken = $mysqli->query("INSERT INTO password_tokens (token, user_id, expiration) VALUES ('".$token."', ".$id.", DATE_ADD(NOW(), INTERVAL 15 MINUTE))");
		


		$actual_link = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]/reset-pass.php?token=" . $token;
		//echo $actual_link;

		send_email($_POST['email'], "Reset Password", "<a href='".$actual_link."' target='_blank'>Click Here to Reset Password.</a>");

		header('Location: ../reset-request.php?success=1');//."?token=".$token);
		//header('Location: ../reset-request.php?success=1');
	}
	else {
	    header('Location: ../reset-request.php?error=1');
	}

} 
else{
	header('Location: ../reset-request.php?error=1');
}
?>