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


	$properties = generate_properties_front_lettings($mysqli);

	//$properties = generate_properties_front_resize($mysqli);

?>

<head>
        <title><?php echo $title . " | " . SITE_NAME; ?></title>
        <meta name="description" content="<?php echo $meta_description; ?>">
</head>
<style type="text/css">

</style>

<div class="page-content">

	<?php echo $content; ?> 

	<div class="filter-outer">
<table>
<tbody><tr>
<td>Order by: </td>
<td>
	<select id="hilow" style="width: 150px;">
		<option selected="">Low / High</option>
		<option>High / Low</option>
	</select>
	</td>
</tr>
<tr>
	<td>Filter by: </td>
<td>
	<select id="bed" style="width: 150px;">
		<option selected>All Bedrooms</option>
		<option>1 Bedroom</option>
		<option>2 Bedrooms</option>
		<option>3 Bedrooms</option>
		<option>4 Bedrooms</option>
		<option>5 Bedrooms</option>
		<option>6 Bedrooms</option>
	</select>
	</td>
	</tr>
</tbody></table>

</div>

	<div id="properties-outer" class="properties-outer">
		<?php echo $properties; ?>
	</div>
</div>


<script src="https://npmcdn.com/imagesloaded@4.1/imagesloaded.pkgd.min.js"></script>
<script src="https://npmcdn.com/masonry-layout@4.0/dist/masonry.pkgd.min.js"></script>

<script type="text/javascript">

var lowHigh = $('.properties-outer').find('.property').get();
var highLow = $('.properties-outer').find('.property').get().reverse();

	$('#hilow').change(function(){

		//$(".property-list").attr("style", "");

		var selectedText = $("#hilow option:selected").html();

		if (selectedText == "High / Low"){
			$(".properties-outer").html(highLow);
		} else{
			$(".properties-outer").html(lowHigh);
		}
/*
		var $grid = $('#properties-outer').imagesLoaded( function() {
            // init Masonry after all images have loaded
            $grid.masonry({
                itemSelector: '.property-list'
            });
        });

		$grid.masonry('reloadItems');

*/

	});


$('#bed').change(function(){

		//$(".property-list").attr("style", "");

		$(".property").css("display", "");

		var selectedText = $("#bed option:selected").html();

		if (selectedText != "All Bedrooms"){

			var bed = selectedText.split(" ");

			$(".lst-bedrooms").each(function(e){

				var jaja = $(this).html();
				if ($(this).html() != bed[0]){

					var kaka = $(this).parent().parent().parent();

					$(this).parents(".property").css("display", "none");
				}
			});

		} else{
			$(".property").css("display", "");
		}

	});

</script>
    
<?php include 'includes/footer.php';?>
    
           






