<?php include 'includes/header.php'; ?>



<script src='https://www.google.com/recaptcha/api.js'></script>

<?php

	$cname = "";
	$cemail = "";
	$cphone = "";
	$cmessage = "";


	$page_name = "/" . basename($_SERVER['PHP_SELF']);
	$result = $mysqli->query("select * FROM web_pages WHERE link = '" . $page_name . "'");
	$page = mysqli_fetch_array($result);

	if($page){
		$title = $page['title'];
		$meta_description = $page['meta_description'];
		$content = $page['content'];
	}
?>

<head>
        <title><?php echo $title . " | " . SITE_NAME; ?></title>
        <meta name="description" content="<?php echo $meta_description; ?>">
        <style>
			.errMsg {
				color:red;
				width:100%;
				padding:2%;
				border:1px solid red;
				margin-bottom: 20px;
			}
			.succMsg {
				color:green;
				width:100%;
				padding:2%;
				border:1px solid green;
				margin-bottom: 20px;
			}
		</style>
</head>

<div class="page-content">
	<div class="page-header">
		<h1><?php echo $title; ?></h1>
	</div>



<?php echo $content; ?> 



<div class="home-contact-form" style="width: 100%; max-width: 680px;">
<form method="POST" action="" class="contact-form">
<h2>Valuation Enquiry Form</h2>
    <div id="name_row" class="form-row">
        <div class="form-label"><label for="cname">Your name *</label></div>
        <div class="form-field"><input id="cname" name="cname" type="text" placeholder="Name *" value="<?php echo $cname ?>" data-required="1">
        <i class="fm fm-user"><img src="/naylius/images/icons/contact.png"></i></div>
        <div id="name_state" class="form-state"></div>
    </div>
    <div id="email_row" class="form-row">
        <div class="form-label"><label for="cemail">Email *</label></div>
        <div class="form-field"><input id="cemail" name="cemail" type="email" placeholder="Email *" value="<?php echo $cemail ?>" data-required="1">
        <i class="fm fm-envelope"><img src="/naylius/images/icons/email.png"></i></div>
        <div id="email_state" class="form-state"></div>
    </div>
	<div id="email_row" class="form-row">
            <div class="form-label"><label for="cphone">Phone</label></div>
            <div class="form-field">
                <input type="text" name="cphone" id="cphone" maxlength="255" placeholder="Phone Number *"  value="<?php echo $cphone ?>">
                <i class="fm fm-user"><img src="/naylius/images/icons/phone-contact.png"></i></div>
    </div>
	<div id="email_row" class="form-row">
            <div class="form-label"><label for="caddress">Full Address *</label></div>
            <div class="form-field">
                <input type="text" name="caddress" id="caddress" maxlength="255" placeholder="Full Address *"  value="<?php echo $caddress ?>">
                <i class="fm fm-user"><img src="/naylius/images/icons/location.png"></i></div>
    </div>
    <div id="message_row" class="form-row">
        <div class="form-label"><label for="cmessage">Message *</label></div>
        <div class="form-field"><textarea id="cmessage" style="margin-top: 0px; margin-bottom: 0px; height: 258px !important;" cols="30" name="cmessage" rows="10" placeholder="Message *" data-required="1"><?php echo $cmessage ?></textarea>
        <i class="fm fm-pencil"><img src="/naylius/images/icons/message.png"></i></div>
        <div id="message_state" class="w-form-state"></div>
    </div>
    <div id="message_row" class="form-row">
            <div class="form-label"><label for="cname">Prove you're not a robot</label></div>
                        <div class="form-field">
                <div class="captcha-area">
    <div class="g-recaptcha" data-sitekey="6Ld2mGAUAAAAAPniMDML_IPLDlr9hxEcz87h5d0o"></div>
    <img class="captcha-img" src="/naylius/images/icons/captcha.jpg">
    </div>
    </div>
    </div>
    <input class="button home-btn" type="submit" name="submit" value="SUBMIT">
    <div class="contact-output" style="display: none;"></div>
</form></div>




<div class="end"></div>

	
</div>

<script type="text/javascript">
$(document).ready(function(){   
	//$('#star-rating').rating();


$(".contact-form").submit(function(e){

    e.preventDefault();

    var form_data = $(this).serialize();
   /* $.ajax({ //make ajax request to cart_process.php
        url: "/contact_functions.php",
        type: "POST",
        dataType: "json", //expect json value from server
        data: $(this).serialize()
    }).done(function(data){ //on Ajax success

    	//if (data.indexOf("Your contact request have submitted successfully.") >= 0){

    		if (data.indexOf("Message has been sent") >= 0){
    		$("#cname").val('');
    		$("#cemail").val('');
    		$("#cphone").val('');
    		$("#cmessage").val('');
    	}

        $(".contact-output").html(data); //total items in cart-info element
    });
    return false;

*/

   $.ajax({
           type: "POST",
           //url: "/includes/send_mail_smtp.php",
           url: "/valuations_functions.php",
           data: $(this).serialize(), // serializes the form's elements.
           success: function(data){
               data = JSON.parse(data);
               if(data.send != 'success'){
                   alert("Error: " + data.msg);
               }else{
                    $("#cname").val('');
                    $("#cemail").val('');
                    $("#cphone").val('');
                    $("#caddress").val('');
                    $("#cmessage").val('');
                    
                    alert("Success: Message has been sent.");
               }
           }
         });

    e.preventDefault();

    

});




});

</script>
    
<?php include 'includes/footer.php';?>
    
           






