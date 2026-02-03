<?php 

include_once 'includes/db_connect.php';
include_once 'includes/functions.php';

include_once 'includes/send_mail_smtp.php';


				$cname = "string";
				$cemail = "string";
				$cphone = "string";
				$cmessage = "string";
				$subject = "string";


				//contact form submission code
				$to = "elliott@streeten.com";
				
				$subject = 'New contact form submission - ' . SITE_NAME;

				if ($cpage == "Valuations"){
					$subject = 'New valuations form submission - ' . SITE_NAME;
				}

				if ($cpage == "Property"){
					$subject = 'New property form submission ['.$cproperty_static .'] - ' . SITE_NAME;
				}

				$htmlContent = "
					<h2>Contact request details</h2>".$cproperty."

					<p><b>Name: </b>".$cname."</p>
					<p><b>Email: </b>".$cemail."</p>
					<p><b>Phone: </b>".$cphone."</p>
				";

				$htmlContent .= "
					<p><b>Message: </b>".$cmessage."</p>
				";

				$plainContent = "
					Contact request details \r\n\r\n".$cproperty_plain."
					Name: ".$cname."\r\n\r\n
					Email: ".$cemail."\r\n\r\n
					Phone: ".$cphone."\r\n\r\n
					Message: ".$cmessage."
				";

				echo "insert into contact_form (name, email, phone, message, subject) values ('$cname', '$cemail', '$cphone', '$cmessage', '$subject')";

				//$mysqli->query("insert into contact_form (name, email, phone, message, subject) values ('$cname', '$cemail', '$cphone', '$cmessage', '$subject')");

				//echo "insert into contact_form (name, email, phone, message, subject) values ('$cname', '$cemail', '$cphone', '$cmessage', '$subject')";

				//SEND EMAIL
				send_smtp_mail($to, $subject, $htmlContent, $plainContent);
				
	    		$cname = '';
				$cemail = '';
				$cphone = '';
				$cmessage = '';
			

?>