<?php
error_reporting(0);
    require 'PHPMailer/Exception.php';
    require 'PHPMailer/PHPMailer.php';
    require 'PHPMailer/SMTP.php';

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require 'PHPMailer/installed/vendor/autoload.php';

    include_once 'psl-config.php';


    function send_smtp_mail111($to, $subject, $message, $plain_message){

        $mail = new PHPMailer(true);                              // Passing `true` enables exceptions

        try{
            //Server settings
            $mail->SMTPDebug = 0;                                 // Enable verbose debug output
            $mail->isSMTP();                                      // Set mailer to use SMTP
            $mail->Host = 'smtp.gmail.com';  // Specify main and backup SMTP servers
            $mail->SMTPAuth = true;                               // Enable SMTP authentication
            $mail->Username = SMTP_EMAIL;                 // SMTP username
            $mail->Password = SMTP_PASS;                           // SMTP password
            $mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
            $mail->Port = 587;                                    // TCP port to connect to
            //Recipients
            $mail->setFrom(SMTP_EMAIL, 'No Reply @ ' . SITE_NAME);
            $mail->addAddress($to);     // Add a recipient
            //$mail->addAddress('ellen@example.com');               // Name is optional
            $mail->addReplyTo($to, 'Contact');
            //$mail->addCC('elliott2@streeten.com');
            //$mail->addBCC('elliott3@streeten.com');

            //Attachments
            //$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
            //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name

            //Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject = $subject; 
            $mail->Body    = $message;
            $mail->AltBody = $plain_message;

            //$mail->send();

            //return 'Message has been sent';

            if($mail->send()){
                die(json_encode(['send'=>'success', 'msg'=>'Message has been sent.' ]));
            } else{
                die(json_encode(['send'=>'error', 'msg'=>'Message could not be sent.']));
            }


            
        }
        catch(Exception $e){
            die(json_encode(['send'=>'error', 'msg'=>'Message could not be sent. <br>Mailer Error: ' . $mail->ErrorInfo ]));
        }
        
    }

    function send_smtp_mail_fun111($to, $subject, $message, $plain_message){

        $mail = new PHPMailer(true);                              // Passing `true` enables exceptions

        try{
            //Server settings
            $mail->SMTPDebug = 0;                                 // Enable verbose debug output
            $mail->isSMTP();                                      // Set mailer to use SMTP
            $mail->Host = 'smtp.gmail.com';  // Specify main and backup SMTP servers
            $mail->SMTPAuth = true;                               // Enable SMTP authentication
            $mail->Username = SMTP_EMAIL;                 // SMTP username
            $mail->Password = SMTP_PASS;                           // SMTP password
            $mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
            $mail->Port = 587;                                    // TCP port to connect to
            //Recipients
            $mail->setFrom(SMTP_EMAIL, 'No Reply @ ' . SITE_NAME);
            $mail->addAddress($to);     // Add a recipient
            //$mail->addAddress('ellen@example.com');               // Name is optional
            $mail->addReplyTo($to, 'Contact');
            //$mail->addCC('elliott2@streeten.com');
            //$mail->addBCC('elliott3@streeten.com');

            //Attachments
            //$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
            //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name

            //Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject = $subject; 
            $mail->Body    = $message;
            $mail->AltBody = $plain_message;

            //$mail->send();

            //return 'Message has been sent';

            if($mail->send()){
                return 'Message has been sent.';
            } else{
                return 'Message could not be sent.';
            }


            
        }
        catch(Exception $e){
            return 'Message could not be sent. <br>Mailer Error: ' . $mail->ErrorInfo;
        }
        
    }



    function send_smtp_mail($to, $subject, $message, $plain_message){

    //$to = "elliott@streeten.com";

    $toOjb = [];

    $em = NULL;
    $em->email = $to;
    array_push($toOjb, $em);

    $emailObj->sender->name = "NOREPLY @ Naylius McKenzie";
    $emailObj->sender->email = "noreply@naylius-mckenzie.co.uk";
    $emailObj->to = $toOjb;
    $emailObj->subject = $subject;
    $emailObj->htmlContent = $message;

    $ch = curl_init();
    //curl_setopt($ch, CURLOPT_URL, "https://adfapi.rightmove.co.uk/v1/property/sendpropertydetails");
    curl_setopt($ch, CURLOPT_URL, "https://api.brevo.com/v3/smtp/email");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('content-type: application/json','api-key:REPLACED_FOR_SECURITY','accept: application/json')); 
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($emailObj));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    $chData = curl_exec($ch);
    $zMessage = "";

    if(!curl_errno($ch)){
      $info = curl_getinfo($ch);
      $zMessage = json_decode($chData, true);   
      curl_close($ch);
      die(json_encode(['send'=>'success', 'msg'=>'Message has been sent.' ]));
    } else {
    curl_close($ch);
      die(json_encode(['send'=>'error', 'msg'=>'Message could not be sent.']));
    }

}

?>