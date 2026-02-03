<?php
include_once 'db_connect.php';

if (isset($_POST['p']) && isset($_POST['token'])) {

    $password = filter_input(INPUT_POST, 'p', FILTER_SANITIZE_STRING);
    if (strlen($password) != 128) {
        // The hashed pwd should be 128 characters long.
        // If it's not, something really odd has happened
        $error_msg .= '<p class="error">Invalid password configuration.</p>';
    }

    $password = password_hash($password, PASSWORD_BCRYPT);

    $token = $mysqli->query("SELECT id, user_id FROM password_tokens WHERE token = '".$_POST['token']."' AND NOW() < expiration");

    if ($token->num_rows > 0){
		list($id, $user_id) = mysqli_fetch_array($token);

		$updPass = $mysqli->query("UPDATE users SET password = '".$password."' WHERE id = ".$user_id."");
		//if ($updPass->num_rows > 0){
			$deleteToken = $mysqli->query("DELETE FROM password_tokens WHERE user_id='".$user_id."'");

		//	if ($deleteToken->num_rows > 0){
				header('Location: ../reset-pass.php?success=1');
		//	}
		/*}
		else{
			header('Location: ../reset-pass.php?error=3&userid'.$user_id.'&password'.$_POST['p'].'');
		}		*/
	}
	else {
	    header('Location: ../reset-pass.php?expired=1&token='.$_POST['token'].'');

	    //$error_msg = '<p class="error">Token expired.<br>Please request password reset again to change password.<br><a href="/naylius/password-reset.php">Request Reset</a>.</p>';
	}

} 
else{
	header('Location: ../reset-pass.php?error=1');
}
?>