<?php include 'includes/header.php';?>
<head>
        <title><?php echo "Pay" . " | " . SITE_NAME; ?></title>
        <meta name="description" content="">
</head>
<style type="text/css">

</style>

<div class="page-content">
	<h1>Pay</h1>
    <form class="paypal" action="includes/pp/process.php" method="post" id="paypal_form" target="_blank">
        <input type="input" name="cmd" value="_xclick" />
        <input type="input" name="no_note" value="1" />
        <input type="input" name="lc" value="UK" />
        <input type="input" name="currency_code" value="GBP" />
        <input type="input" name="bn" value="PP-BuyNowBF:btn_buynow_LG.gif:NonHostedGuest" />
        <input type="input" name="first_name" value="Customer's First Name" />
        <input type="input" name="last_name" value="Customer's Last Name" />
        <input type="input" name="payer_email" value="customer@example.com" />
        <input type="input" name="item_number" value="123456" / >
        <input type="submit" name="submit" value="Submit Payment"/>
    </form>
</div>



    
<?php include 'includes/footer.php';?>
    
           






