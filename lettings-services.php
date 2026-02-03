<?php include 'includes/header.php';?>

<?php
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
</head>

<div class="page-content">
	<div class="page-header">
		<h1><?php echo $title; ?></h1>
	</div>
	<?php echo $content; ?> 

	<div style="text-align: center;">
		<style type="text/css">
			.client-money-protection {
			    max-width: 500px;
			    margin: 0 auto;
			    text-align: center !important;
			    border: 1px solid;
			    padding-top: 1em;
			    margin-top: 2em;
			    min-width: 300px;
			    width: 49%;
			    display: inline-block;
			}
		</style>
			<div class="client-money-protection">
			<h3>Click to View/Download</h3>
			<a href="/naylius/pdfs/Sanchin-Limited-CMP-Ceritificate-31082026.pdf" target="_blank">
				<img src="/naylius/images/Sanchin-Limited-CMP-Ceritificate-31082026.jpg">
			</a>
		</div>
		<div class="client-money-protection">
			<h3>Click to View/Download</h3>
			<a href="/naylius/pdfs/Propertymark_CMP_Security_Certificate.pdf" target="_blank">
				<img src="/naylius/images/Propertymark_CMP_Security_Certificate.jpg">
			</a>
		</div>
	<!--	<div class="client-money-protection">
			<h3>Click to View/Download</h3>
			<a href="/naylius/pdfs/Propertymark-CMP-Main-Scheme-Certificate.pdf" target="_blank">
				<img src="/naylius/images/CMP-Main.jpg">
			</a>
		</div> -->
	</div>
</div>
    
<?php include 'includes/footer.php';?>
    
           






