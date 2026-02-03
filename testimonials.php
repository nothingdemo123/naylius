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

<div class="page-content" style="max-width: 1280px;">
	<div class="page-header">
		<h1><?php echo $title; ?></h1>
	</div>
	<?php echo $content; ?> 

	<script src="https://npmcdn.com/imagesloaded@4.1/imagesloaded.pkgd.min.js"></script>
	<script src="https://npmcdn.com/masonry-layout@4.0/dist/masonry.pkgd.min.js"></script>
	<script type="text/javascript">
		var $grid = $('.test-test-sec').imagesLoaded( function() {
            // init Masonry after all images have loaded
            $grid.masonry({
                itemSelector: '.hm-test-itm'
            });
        });
	</script>
</div>
    
<?php include 'includes/footer.php';?>
    
           






