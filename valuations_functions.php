<?php 

include_once 'includes/db_connect.php';
include_once 'includes/functions.php';

include_once 'includes/send_mail_smtp.php';


    if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])){

		//your site secret key
        $secret = '6Ld2mGAUAAAAAD3QXb6GCG7yqQOfr7WzRampbLfq';
		//get verify response data
        $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret.'&response='.$_POST['g-recaptcha-response']);
        $responseData = json_decode($verifyResponse);
		
		$cname = !empty($_POST['cname'])?$_POST['cname']:'';
		$cemail = !empty($_POST['cemail'])?$_POST['cemail']:'';
		$cphone = !empty($_POST['cphone'])?$_POST['cphone']:'';
		$caddress = !empty($_POST['caddress'])?$_POST['caddress']:'';
		$cmessage = !empty($_POST['cmessage'])?$_POST['cmessage']:'';

		$cpage = !empty($_POST['page'])?$_POST['page']:'';

		$cproperty = !empty($_POST['propertyname'])?$_POST['propertyname']:'';

		$cproperty_static = $cproperty;
		$cproperty_plain = "";


		$cont = true;


		$arr = array();

		$rtnMsg = '';

		if($cname == ''){ $cont = false;   array_push($arr, "contact name"); }
		if($cemail == ''){ $cont = false;  array_push($arr, "email address"); }
		if($cphone == ''){ $cont = false;  array_push($arr, "phone number"); }
		//if($caddress == ''){ $cont = false;  array_push($arr, "full address"); }
		if($cmessage == ''){ $cont = false;  array_push($arr, "message"); }

		if (sizeof($arr) == "1") {
			$rtnMsg = "Please enter " . $arr[0] . "."; 
		} else if (sizeof($arr) == "2") {
			$rtnMsg = "Please enter " . $arr[0] . " and " . $arr[1] .  "."; 
		} else if (sizeof($arr) == "3") {
			$rtnMsg = "Please enter " . $arr[0] . ", " . $arr[1] .  " and " . $arr[2] . "."; 
		} else if (sizeof($arr) == "4") {
			$rtnMsg = "Please enter " . $arr[0] . ", " . $arr[1] .  ", " . $arr[2] . " and " . $arr[3] . "."; 
		} else if (sizeof($arr) == "5") {
			$rtnMsg = "Please enter " . $arr[0] . ", " . $arr[1] .  ", " . $arr[2] .  ", " . $arr[3] . " and " . $arr[4] . "."; 
		}

		if ($cont){
	        if($responseData->success){
				//contact form submission code
				$to = SITE_EMAIL;
				//$to = "elliott@streeten.com";
				
				$subject = 'New valuation form submission - ' . SITE_NAME;

				$htmlContent = "
					<h2>Free Valuation request details</h2>".$cproperty."

					<p><b>Name: </b>".$cname."</p>
					<p><b>Email: </b>".$cemail."</p>
					<p><b>Phone: </b>".$cphone."</p>
				";

				$htmlContent .= "
					<p><b>Address: </b>".$caddress."</p>
					<p><b>Message: </b>".$cmessage."</p>
				";

				$plainContent = "
					Contact request details \r\n\r\n".$cproperty_plain."
					Name: ".$cname."\r\n\r\n
					Email: ".$cemail."\r\n\r\n
					Phone: ".$cphone."\r\n\r\n
					Address: ".$caddress."\r\n\r\n
					Message: ".$cmessage."";

				$mysqli->query("insert into valuation_form (name, email, phone, address, message) values ('$cname', '$cemail', '$cphone', '$caddress', '$cmessage')");

				//SEND EMAIL
				send_smtp_mail($to, $subject, $htmlContent, $plainContent);
				
	    		$cname = '';
				$cemail = '';
				$cphone = '';
				$cpostcode = '';
			}
	        else{
	            $errMsg = 'Robot verification failed, please try again.';

	        	die(json_encode(['send'=>'error', 'msg'=>$errMsg]));
	        }
		}
		else{
			$errMsg = $rtnMsg;
			die(json_encode(['send'=>'error', 'msg'=>$errMsg]));
		}
	}
    else{
        $errMsg = 'Please click on the reCAPTCHA box.';
    	die(json_encode(['send'=>'error', 'msg'=>$errMsg]));
	} 



?>