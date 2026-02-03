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
		<div class="client-money-protection">
		<h3>Click to View/Download</h3>
		<a href="/naylius/pdfs/Client Money Protection - Certificate (Email).pdf" target="_blank">
			<img src="/naylius/images/client-money-protection.jpg">
		</a>
	</div>
</div>
    
<?php include 'includes/footer.php';?>
    
           






