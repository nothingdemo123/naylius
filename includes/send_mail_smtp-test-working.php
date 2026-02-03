<?php
error_reporting(0);
    require 'PHPMailer/Exception.php';
    require 'PHPMailer/PHPMailer.php';
    require 'PHPMailer/SMTP.php';

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require 'PHPMailer/installed/vendor/autoload.php';

        $mail = new PHPMailer(true);                              // Passing `true` enables exceptions

        try{
            //Server settings
            $mail->SMTPDebug = 0;                                 // Enable verbose debug output
            $mail->isSMTP();                                      // Set mailer to use SMTP
            $mail->Host = 'smtp.gmail.com';  // Specify main and backup SMTP servers
            $mail->SMTPAuth = true;                               // Enable SMTP authentication
            $mail->Username = 'elliott@streeten.com';                 // SMTP username
            $mail->Password = 'neteerts7';                           // SMTP password
            $mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
            $mail->Port = 587;                                    // TCP port to connect to
            //Recipients
            $mail->setFrom('elliott@streeten.com', 'No Reply');
            $mail->addAddress('elliott@streeten.com', 'Elliott');     // Add a recipient
            //$mail->addAddress('ellen@example.com');               // Name is optional
            $mail->addReplyTo('elliott@streeten.com', 'Information');
            //$mail->addCC('elliott2@streeten.com');
            //$mail->addBCC('elliott3@streeten.com');

            //Attachments
            //$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
            //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name

            //Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject = "Subject...";
            $mail->Body    = "This is the <b>Message</b>";
            $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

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
        


?>