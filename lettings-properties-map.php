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

	$loc_list = generate_properties_map_front_lettings($mysqli);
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
</div>
    


<div class="map-wrapper" style="">
    <div class="map"></div>
</div>
<ul class="locations" style="display: none;"> 
	<?php echo $loc_list; ?>
</ul>
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAvMmVnSQ_pHF0pLkOgRIJmvxNi5rIE5O8"></script>
<!--<script src="http://maps.google.com/maps/api/js?sensor=false" type="text/javascript"></script>-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ui-map/3.0-rc1/jquery.ui.map.js" type="text/javascript"></script>
<script src="javascript/easyBCMap.js" type="text/javascript"></script>
<script type="text/javascript">
    $(".map").easyBCMap({
        disableDefaultUI: false
    });
</script>
        </div>


<?php include 'includes/footer.php';?>
    
           






