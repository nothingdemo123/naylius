 <?php include 'includes/header.php';?>
<?php include 'includes/class.upload.php';?>
<head>
        <title>Admin: Property Listing</title>
        <script src="/naylius/admin/javascript/tinymce/tinymce.min.js" type="text/javascript"></script>
        <script type="text/JavaScript" src="/naylius/admin/javascript/sha512.js"></script>
        <script src="/naylius/admin/javascript/forms.js" type="text/javascript"></script>
        <script src="/naylius/admin/javascript/properties.js" type="text/javascript"></script>
        <style type="text/css">
        	.mce-label{
    			display: none !important;
			}
        </style>
        <script src="/naylius/admin/javascript/sortable.js"></script>
       
<?php 

/*
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAvMmVnSQ_pHF0pLkOgRIJmvxNi5rIE5O8"></script>
*/ 

?>



</head>



<div class="page-content">
<h1>Admin: Property Listing</h1>

<?php 
/*
php_value upload_max_filesize 50M
php_value post_max_size 51M

phpinfo();

*/

$config_qu = $mysqli->query('select * FROM site_config WHERE id = 1');

$config = mysqli_fetch_array($config_qu);

if($config){
	$c_sales = $config['sales'];
	$c_lettings = $config['lettings'];
	$c_rightmove = $config['rightmove'];
	$c_rightmove_ref = $config['rightmove_ref'];
	$c_zoopla = $config['zoopla'];
	$c_zoopla_ref = $config['zoopla_ref'];
	$c_onthemarket = $config['onthemarket'];
	$c_onthemarket_ref = $config['onthemarket_ref'];
	$c_boomin = $config['boomin'];
	$c_boomin_ref = $config['boomin_ref'];
	$c_pezi = 1;
	$c_pezi_ref = "31553684";
}


$script = "";

$returnMessage = "";

$price_qualifier = "";

$zoopla_enabled = false;

//	$itemname = "";
	
//	$headline = "";
	$referencenumber = "";
	$propertynumber = "";
	$propertyname = "";
	$price = 0;
	$displayprice = "";
	$displaypricemonth = "";
	$roadname = "";
	$address = "";
	$area = "";
	$city = "";
	$postcode = "";
	$propertytype = "";
	$typeofoffer = "";
	$bedrooms = "";
	$bathrooms = "";
	$diningrooms = "";
	$garden = "";
	$garage = "";


	$intro_description = "";
	$full_description = "";
	$feature_1 = "";
	$feature_2 = "";
	$feature_3 = "";
	$feature_4 = "";
	$feature_5 = "";
	$feature_6 = "";
	$feature_7 = "";
	$feature_8 = "";
	$feature_9 = "";
	$feature_10 = "";
	$feature_11 = "";
	$feature_12 = "";
	$feature_13 = "";
	$feature_14 = "";
	$image_1 = "";
	$image_2 = "";
	$image_3 = "";
	$image_4 = "";
	$image_5 = "";
	$image_6 = "";
	$image_7 = "";
	$image_8 = "";
	$image_9 = "";
	$image_10 = "";
	$image_11 = "";
	$image_12 = "";
	$image_13 = "";
	$image_14 = "";
	$image_15 = "";
	$image_16 = "";
	$floor_plan = "";
	$window_card = "";

	$utilities = "";
	$term = "";

	$available_from = "";
	$construction = "";
	$furnished = "";

	$meta_title = "";

	$sale_type = "";
	$lat = "51.546447";
	$long = "-0.157002";
	$lng = "-0.157002";
	$furnishing = "";

	$listing_type = "";

	$epc_cur = 0;
	$epc_pot = 0;

	$co2_cur = 0;
	$co2_pot = 0;

	$virtual_tour = "";
	$material_info = "";

	$council_tax_band = "";
	$tenure = "";
	$ground_rent = 0;
	$service_charge = 0;
	$review_period = 0;
	$percentage_increase = 0;
	$shared_ownership = 0;
	$deposit = 0;
	$years_remaining = 0;

	$heating = "";
	$sewerage = "";
	$water = "";
	$electricity = "";
	$broadband = "";
	$flooded = 0;
	$sources_of_flooding = "";
	$flood_defences = 0;
	$listed = 0;
	$restrictions = 0;
	$required_access = 0;
	$rights_of_way = 0;




if (isset($_GET['id']) && is_numeric($_GET['id']) && $_GET['id'] > 0){

// query db

	echo "<h1>Admin: Property Listing</h1>";

	$id = $_GET['id'];

	$result = $mysqli->query('select * FROM property_listings WHERE id = '. $id);

	$row = mysqli_fetch_array($result);

	if($row){
		$price_qualifier = $row['price_qualifier'];


		$meta_title = $row['meta_title'];

		$referencenumber = $row['referencenumber'];
		$referencene_ext = $row['referencene_ext'];
		$headline = $row['headline'];
		$propertynumber = $row['propertynumber'];
		$propertyname = $row['propertyname'];
		$price = $row['price'];
		$displayprice = $row['displayprice'];
		$displaypricemonth = $row['displaypricemonth'];
		$roadname = $row['roadname'];
		$address = $row['address'];
		$area = $row['area'];
		$city = $row['city'];
		$postcode = $row['postcode'];
		if ($row['lat'] != 0){
			$lat = $row['lat'];
		}
		if ($row['lng'] != 0){
			$lng = $row['lng'];
			$long = $row['lng'];
		}

		$propertytype = $row['propertytype'];
		$typeofoffer = $row['typeofoffer'];
		$bedrooms = $row['bedrooms'];
		$bathrooms = $row['bathrooms'];
		$receptions = $row['receptions'];
		$diningrooms = $row['diningrooms'];
		$garden = $row['garden'];
		$garage = $row['garage'];
		$permitparking = $row['permitparking'];


		$intro_description = $row['intro_description'];
		$full_description = $row['full_description'];
		$feature_1 = $row['feature_1'];
		$feature_2 = $row['feature_2'];
		$feature_3 = $row['feature_3'];
		$feature_4 = $row['feature_4'];
		$feature_5 = $row['feature_5'];
		$feature_6 = $row['feature_6'];
		$feature_7 = $row['feature_7'];
		$feature_8 = $row['feature_8'];
		$feature_9 = $row['feature_9'];
		$feature_10 = $row['feature_10'];
		$feature_11 = $row['feature_11'];
		$feature_12 = $row['feature_12'];
		$feature_13 = $row['feature_13'];
		$feature_14 = $row['feature_14'];
		$image_1 = $row['image_1'];
		$image_2 = $row['image_2'];
		$image_3 = $row['image_3'];
		$image_4 = $row['image_4'];
		$image_5 = $row['image_5'];
		$image_6 = $row['image_6'];
		$image_7 = $row['image_7'];
		$image_8 = $row['image_8'];
		$image_9 = $row['image_9'];
		$image_10 = $row['image_10'];
		$image_11 = $row['image_11'];
		$image_12 = $row['image_12'];
		$image_13 = $row['image_13'];
		$image_14 = $row['image_14'];
		$image_15 = $row['image_15'];
		$image_16 = $row['image_16'];
		$floor_plan = $row['floor_plan'];

		$window_card = $row['window_card'];

		$utilities = $row['utilities'];
		$term = $row['term'];

		$available_from = $row['available_from'];
		$construction = $row['construction'];
		$furnished = $row['furnished'];

		$p_enabled = $row['p_enabled'];

		$item_url = $row['item_url'];


		$listing_type = $row['listing_type'];


		$epc_cur = $row['epc_cur'];
		$epc_pot = $row['epc_pot'];

		$co2_cur = $row['co2_cur'];
		$co2_pot = $row['co2_pot'];

		$virtual_tour = $row['virtual_tour'];
		$material_info = $row['material_info'];

		$council_tax_band = $row['council_tax_band'];
		$tenure = $row['tenure'];
		$ground_rent = $row['ground_rent'];
		$service_charge = $row['service_charge'];

		$review_period = $row['review_period'];
		$percentage_increase = $row['percentage_increase'];
		$shared_ownership = $row['shared_ownership'];
		$deposit = $row['deposit'];
		$years_remaining = $row['years_remaining'];

		$heating = $row['heating'];
		$sewerage = $row['sewerage'];
		$water = $row['water'];
		$electricity = $row['electricity'];
		$broadband = $row['broadband'];
		$flooded = $row['flooded'];
		$sources_of_flooding = $row['sources_of_flooding'];
		$flood_defences = $row['flood_defences'];
		$listed = $row['listed'];
		$restrictions = $row['restrictions'];
		$required_access = $row['required_access'];
		$rights_of_way = $row['rights_of_way'];


	}
}
else{

		$id = 0;

		$referencenumber = "";
		$propertyname = "";
		$headline = "";
		$price = 0;
		$displayprice = "";
		$displaypricemonth = "";
		$roadname = "";
		$address = "";
		$area = "";
		$city = "";
		$postcode = "";
		$lat = "";
		$lng = "";
		$propertytype = "";
		$typeofoffer = "";
		$bedrooms = "";
		$bathrooms = "";
		$receptions = "";
		$diningrooms = "";
		$garden = "";
		$garage = "";
		$permitparking = "";


		$intro_description = "";
		$full_description = "";
		$feature_1 = "";
		$feature_2 = "";
		$feature_3 = "";
		$feature_4 = "";
		$feature_5 = "";
		$feature_6 = "";
		$feature_7 = "";
		$feature_8 = "";
		$feature_9 = "";
		$feature_10 = "";
		$feature_11 = "";
		$feature_12 = "";
		$feature_13 = "";
		$feature_14 = "";
		$image_1 = "";
		$image_2 = "";
		$image_3 = "";
		$image_4 = "";
		$image_5 = "";
		$image_6 = "";
		$image_7 = "";
		$image_8 = "";
		$image_9 = "";
		$image_10 = "";
		$image_11 = "";
		$image_12 = "";
		$image_13 = "";
		$image_14 = "";
		$image_15 = "";
		$image_16 = "";
		$floor_plan = "";

		$p_enabled = 0;


		$meta_title = "";

		$epc_cur = 0;
		$epc_pot = 0;

		$virtual_tour = "";
		$material_info = "";

		$council_tax_band = "";
		$tenure = "";
		$ground_rent = 0;
		$service_charge = 0;
		$review_period = 0;
		$percentage_increase = 0;
		$shared_ownership = 0;
		$deposit = 0;
		$years_remaining = 0;

		$utilities = "";
	$term = "";

	$available_from = "";
	$construction = "";
	$furnished = "";

		$heating = "";
	$sewerage = "";
	$water = "";
	$electricity = "";
	$broadband = "";
	$flooded = 0;
	$sources_of_flooding = "";
	$flood_defences = 0;
	$listed = 0;
	$restrictions = 0;
	$required_access = 0;
	$rights_of_way = 0;

}



if ($referencenumber != "" && $full_description != "" && $typeofoffer != "" && $roadname !=  "" && $address != "" && $area != "" && $city != "" && $postcode != "" && $lat != 0 && $lng != 0 && $price != 0 && $propertytype != "" && ($feature_1 != "" || $feature_2 != "" || $feature_3 != "" || $feature_4 != "" || $feature_5 != "" || $feature_6 != "" || $feature_7 != "" || $feature_8 != "" || $feature_9 != "" || $feature_10 != "") && $bedrooms != "" && $bathrooms != "" && $receptions != ""){
	$zoopla_enabled = true;
}

function AddUpdatePropertyPAPI($strJSON){
	$ch = curl_init();
	//curl_setopt($ch, CURLOPT_URL, "https://adfapi.rightmove.co.uk/v1/property/sendpropertydetails");
	curl_setopt($ch, CURLOPT_URL, "https://pezy.co.uk/live/property/addproperty");
	curl_setopt($ch, CURLOPT_VERBOSE, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	//curl_setopt($ch, CURLOPT_SSLCERT, __DIR__.'/streeten.pem');
	//curl_setopt($ch, CURLOPT_SSLCERTPASSWD, 'zhlnpg6O');
	// curl_setopt($ch, CURLOPT_SSLVERSION, 5); // let server decide
	// curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // this stops the data returning
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Signature: 1224eeb9af12446ad48b59afc179b49f656ee002aa6397d7410c4c6c54d5db26684')); 
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $strJSON);

	$chData = curl_exec($ch);
	$zMessage = "";

	$info = curl_getinfo($ch);


	//echo $zMessage ." - cURL request failed, error = ; info = " . print_r($info, true) . "<br><br>";
/*
	if (!$chData){
	   $error = curl_error($ch);
	   $info = curl_getinfo($ch);
	   $zMessage = $info["http_code"];
	   echo $zMessage ." - cURL request failed, error = {$error}; info = " . print_r($info, true) . "<br><br>";
	}
*/
	


	if(!curl_errno($ch)){
	  $info = curl_getinfo($ch);
	  $zMessage = json_decode($chData, true);	

	  //echo "1response body is::\n" . $chData;
	} else {
	  $zMessage = curl_error($ch);
	  //echo "response body is::\n" . $zMessage;
		$zMessage = json_decode($chData, true);
	}

	curl_close($ch);
	return $zMessage;
}


function AddUpdatePropertyBoomin($strJSON){
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, "https://rtdf.boomin.com/v1/property/sendpropertydetails");
	//curl_setopt($ch, CURLOPT_URL, "https://training-rtdf.boomin.dev/v1/property/sendpropertydetails");
	curl_setopt($ch, CURLOPT_VERBOSE, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_SSLCERT, 'boomin-cert-live.pem');
	//curl_setopt($ch, CURLOPT_SSLKEY, 'clientboomin.key');
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $strJSON);

	//echo $strJSON;

	$chData = curl_exec($ch);
	$zMessage = "";

	if(!curl_errno($ch)){
	  $info = curl_getinfo($ch);
	  $zMessage = json_decode($chData, true);	

	  //echo "response body is::\n" . $chData;
	} else {
	  //$zMessage = curl_error($ch);
		$zMessage = json_decode($chData, true);
		//echo "response body is::\n" . $chData;
	}

	curl_close($ch);
	return $zMessage;
}

function RemovePropertyBoomin($strJSON){
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, "https://rtdf.boomin.com/v1/property/removeproperty");
	//curl_setopt($ch, CURLOPT_URL, "https://training-rtdf.boomin.dev/v1/property/removeproperty");
	curl_setopt($ch, CURLOPT_VERBOSE, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_SSLCERT, 'boomin-cert-live.pem');
	//curl_setopt($ch, CURLOPT_SSLKEY, 'clientboomin.key');
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $strJSON);

	//echo $strJSON;

	$chData = curl_exec($ch);
	$zMessage = "";

	if(!curl_errno($ch)){
	  $info = curl_getinfo($ch);
	  $zMessage = json_decode($chData, true);	

	  //echo "response body is::\n" . $chData;
	} else {
	  //$zMessage = curl_error($ch);
		$zMessage = json_decode($chData, true);
		//echo "response body is::\n" . $chData;
	}

	curl_close($ch);
	return $zMessage;
}

function AddUpdatePropertyRightMove($strJSON){
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, "https://adfapi.rightmove.co.uk/v1/property/sendpropertydetails");
	//curl_setopt($ch, CURLOPT_URL, "https://adfapi.adftest.rightmove.com/v1/property/sendpropertydetails");
	curl_setopt($ch, CURLOPT_VERBOSE, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_SSLCERT, 'streeten.pem');
	curl_setopt($ch, CURLOPT_SSLCERTPASSWD, 'J7X6m0jebQ');
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	// curl_setopt($ch, CURLOPT_SSLVERSION, 5); // let server decide
	// curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // this stops the data returning
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $strJSON);

	$chData = curl_exec($ch);
	$zMessage = "";

	if(!curl_errno($ch)){
	  $info = curl_getinfo($ch);
	  //echo "error: " . $info;
	  $zMessage = json_decode($chData, true);	

	  //echo "response body is::\n" . $chData;
	} else {
	  	//$zMessage = curl_error($ch);
		//echo "response body is::\n" . $zMessage;
		$zMessage = json_decode($chData, true);
	}

	curl_close($ch);
	return $zMessage;

}


function AddUpdatePropertyOnTheMarket($strJSON){
	$ch = curl_init();


	//curl_setopt($ch, CURLOPT_URL, "https://realtime-api.onthemarket.com/v1/property/sendpropertydetails");
	curl_setopt($ch, CURLOPT_URL, "https://realtime-api.onthemarket.com/v1/property/sendpropertydetails");
	curl_setopt($ch, CURLOPT_VERBOSE, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	//curl_setopt($ch, CURLOPT_SSLCERT, 'otm-certificate.pem');
	curl_setopt($ch, CURLOPT_SSLCERT, 'certificate398061105142165834.pem');
	//curl_setopt($ch, CURLOPT_SSLCERTPASSWD, 'zhlnpg6O');
	// curl_setopt($ch, CURLOPT_SSLVERSION, 5); // let server decide
	// curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // this stops the data returning
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $strJSON);

	
	//echo ".....1..";
	$chData = curl_exec($ch);
	//echo "<h1>".curl_getinfo($ch, CURLOPT_RETURNTRANSFER)."</h1>";
	$zMessage = "";

	if(!curl_errno($ch)){
	  $info = curl_getinfo($ch);
	  $zMessage = json_decode($chData, true);

	  //echo "<h2>Success: response body is::\n" . json_encode($info)."</h2>";
	} else {
	  //$zMessage = curl_error($ch);
		$zMessage = $chData;

		//echo curl_errno($ch) . " - Failed: response body is::\n" . $chData;
	}

	curl_close($ch);
	return $zMessage;
}



function AddUpdatePropertyZoopla($strJSON){
	$tuCurl = curl_init();
	curl_setopt($tuCurl, CURLOPT_URL, "https://realtime-listings-api.webservices.zpg.co.uk/live/v2/listing/update");
	//curl_setopt($tuCurl, CURLOPT_URL, "https://realtime-listings-api.webservices.zpg.co.uk/sandbox/v1/listing/update");
	//https://realtime-listings-api.webservices.zpg.co.uk/live/v1/
	curl_setopt($tuCurl, CURLOPT_PORT , 443);
	curl_setopt($tuCurl, CURLOPT_VERBOSE, 0);
	curl_setopt($tuCurl, CURLOPT_HEADER, 0);
	curl_setopt($tuCurl, CURLOPT_SSLVERSION, 6);
	curl_setopt($tuCurl, CURLOPT_SSL_VERIFYPEER, FALSE);
	curl_setopt($tuCurl, CURLOPT_SSLKEY, "private.pem");
	curl_setopt($tuCurl, CURLOPT_SSLCERTTYPE, "PEM");
	curl_setopt($tuCurl, CURLOPT_SSLCERT, "certificate.crt");
	curl_setopt($tuCurl, CURLOPT_POST, 1);
	curl_setopt($tuCurl, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($tuCurl, CURLOPT_POSTFIELDS, $strJSON);
	//curl_setopt($tuCurl, CURLOPT_HTTPHEADER, array('Content-Type: application/json;profile=http://realtime-listings.webservices.zpg.co.uk/docs/v1.1/schemas/listing/update.json', 'Content-Length: ' . strlen($strJSON), 'ZPG-Listing-ETag: 123'));

	curl_setopt($tuCurl, CURLOPT_HTTPHEADER, array('Content-Type: application/json;profile=https://realtime-listings.webservices.zpg.co.uk/docs/v2.3/schemas/listing/update.json', 'Content-Length: ' . strlen($strJSON), 'ZPG-Listing-ETag: 123'));

	$tuData = curl_exec($tuCurl);


	$zMessage = "";

	if(!curl_errno($tuCurl)){
	  $info = curl_getinfo($tuCurl);
	  //echo 'Took ' . $info['total_time'] . ' seconds to send a request to ' . $info['url'] . "\n";
	  //echo "response body is::\n" . $tuData;

	  $zMessage = json_decode($tuData, true);	

	  //echo "response body is::\n" . $tuData;
	} else {
	  //echo 'Curl error: ' . curl_error($tuCurl);

	  $zMessage = curl_error($tuCurl);

	}

	curl_close($tuCurl);
	//echo $tuData;


	return $zMessage;

}

function DeleteUpdatePropertyZoopla($strJSON){
	$tuCurl = curl_init();
	curl_setopt($tuCurl, CURLOPT_URL, "https://realtime-listings-api.webservices.zpg.co.uk/live/v1/listing/delete");
	//curl_setopt($tuCurl, CURLOPT_URL, "https://realtime-listings-api.webservices.zpg.co.uk/sandbox/v1/listing/delete");
	curl_setopt($tuCurl, CURLOPT_PORT , 443);
	curl_setopt($tuCurl, CURLOPT_VERBOSE, 0);
	curl_setopt($tuCurl, CURLOPT_HEADER, 0);
	curl_setopt($tuCurl, CURLOPT_SSLVERSION, 6);
	curl_setopt($tuCurl, CURLOPT_SSL_VERIFYPEER, FALSE);
	curl_setopt($tuCurl, CURLOPT_SSLKEY, "private.pem");
	curl_setopt($tuCurl, CURLOPT_SSLCERTTYPE, "PEM");
	curl_setopt($tuCurl, CURLOPT_SSLCERT, "certificate.crt");
	curl_setopt($tuCurl, CURLOPT_POST, 1);
	curl_setopt($tuCurl, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($tuCurl, CURLOPT_POSTFIELDS, $strJSON);
	curl_setopt($tuCurl, CURLOPT_HTTPHEADER, array('Content-Type: application/json;profile=http://realtime-listings.webservices.zpg.co.uk/docs/v1.1/schemas/listing/delete.json', 'Content-Length: ' . strlen($strJSON)));

	$tuData = curl_exec($tuCurl);

	$zMessage = "";

	if(!curl_errno($tuCurl)){
	  $info = curl_getinfo($tuCurl);
	  //echo 'Took ' . $info['total_time'] . ' seconds to send a request to ' . $info['url'] . "\n";
	  //echo "response body is::\n" . $tuData;

	  $zMessage = json_decode($tuData, true);	

	  //echo "response body is::\n" . $tuData;
	} else {
	  //echo 'Curl error: ' . curl_error($tuCurl);

	  $zMessage = curl_error($tuCurl);

	}

	curl_close($tuCurl);
	//echo $tuData;


	return $zMessage;


}

if (isset($_GET['success'])){
	$returnSuccess = '<td><p class="success">SUCCESS: Property successfully inserted.</p></td>';
}

//Update

if (isset($_POST['update'])){



	define('UPLOAD_DIR', '../images/property/');

	function uploadImage($image){
		$img = $image;
		$img = str_replace('data:image/jpeg;base64,', '', $img);
		$img = str_replace('data:image/png;base64,', '', $img);
		$img = str_replace(' ', '+', $img);
		$data = base64_decode($img);

		$filename = uniqid() . '.jpg';

		$file = UPLOAD_DIR . $filename;
		$success = file_put_contents($file, $data);
		//print $success ? $file : 'Unable to save the file.';


		//file_put_contents($file, file_get_contents($image));

		//$fp = fopen($file, 'w');
		//fwrite($fp, $data);
		//fclose($fp);

		return UPLOAD_DIR . $filename;


	}

	if (is_numeric($_POST['id'])){




		$uploadErr = "";
		// get form data, making sure it is valid

		$extra = "";
		$fld = "";
		$val = "";

		$id = $_POST['id'];

		$price_qualifier = $_POST['price_qualifier'];


		if ($c_sales == 1 && $c_lettings == 1){ 
			$listing_type = $_POST['listing_type'];
		} else{
			if ($c_sales == 0 && $c_lettings == 1){
				$listing_type = "Lettings";
			}
			if ($c_sales == 1 && $c_lettings == 0){
				$listing_type = "Sales";
			}
		}
		

		$meta_title = trim($_POST['meta_title']);
		
		$propertynumber = trim($_POST['propertynumber']);
		$propertyname = trim($_POST['propertyname']);
		$referencenumber = trim($_POST['referencenumber']);
		$referencene_ext = trim($_POST['referencene_ext']);
		$headline = trim($_POST['headline']);
		$roadname = trim($_POST['roadname']);
		$address = trim($_POST['address']);
		$area = trim($_POST['area']);
		$city = trim($_POST['city']);
		$postcode = trim($_POST['postcode']);

		$lat = $_POST['lat']; // need to do
		if ($lat == ""){
			$lat = 0;
		}
		$lng = $_POST['lng']; // need to do
		if ($lng == ""){
			$lng = 0;
		}

		$price = trim($_POST['price']);
		$displayprice = trim($_POST['displayprice']);
		$displaypricemonth = trim($_POST['displaypricemonth']);

		$propertytype = $_POST['propertytype'];
		$typeofoffer = $_POST['typeofoffer'];
		$bedrooms = $_POST['bedrooms'];
		$bathrooms = $_POST['bathrooms'];
		$receptions = $_POST['receptions']; // need to do
		$diningrooms = $_POST['diningrooms'];
		$garden = $_POST['garden'];
		$garage = $_POST['garage'];

		$utilities = trim($_POST['utilities']);
		$term = trim($_POST['term']);
		$furnished = trim($_POST['furnished']);

		$permitparking = $_POST['permitparking']; // need to do


		$intro_description = trim($_POST['intro_description']);
		$full_description = trim($_POST['full_description']);
		$feature_1 = trim($_POST['feature_1']);
		$feature_2 = trim($_POST['feature_2']);
		$feature_3 = trim($_POST['feature_3']);
		$feature_4 = trim($_POST['feature_4']);
		$feature_5 = trim($_POST['feature_5']);
		$feature_6 = trim($_POST['feature_6']);
		$feature_7 = trim($_POST['feature_7']);
		$feature_8 = trim($_POST['feature_8']);
		$feature_9 = trim($_POST['feature_9']);
		$feature_10 = trim($_POST['feature_10']);
		$feature_11 = trim($_POST['feature_11']);
		$feature_12 = trim($_POST['feature_12']);
		$feature_13 = trim($_POST['feature_13']);
		$feature_14 = trim($_POST['feature_14']);


		$council_tax_band = $_POST['council_tax_band'];
		$tenure = $_POST['tenure'];

		$service_charge = trim($_POST['service_charge']);
		$ground_rent = trim($_POST['ground_rent']);

		$review_period = trim($_POST['review_period']);
		$percentage_increase = trim($_POST['percentage_increase']);
		$shared_ownership = trim($_POST['shared_ownership']);
		$deposit = trim($_POST['deposit']);

		$years_remaining = trim($_POST['years_remaining']);
		$utilities = trim($_POST['utilities']);
		$term = trim($_POST['term']);

		$available_from = trim($_POST['available_from']);
		$construction = trim($_POST['construction']);
		$furnished = trim($_POST['furnished']);


		$heating = $_POST['heating'];
		$sewerage = $_POST['sewerage'];
		$water = $_POST['water'];
		$electricity = $_POST['electricity'];
		$broadband = $_POST['broadband'];
		$flooded = trim($_POST['flooded']);
		$sources_of_flooding = $_POST['sources_of_flooding'];
		$flood_defences = trim($_POST['flood_defences']);
		$listed = trim($_POST['listed']);
		$restrictions = trim($_POST['restrictions']);
		$required_access = trim($_POST['required_access']);
		$rights_of_way = trim($_POST['rights_of_way']);

		if(isset($heating)) {
			$heating = implode(',', $heating);
			//echo strlen($heating);
		}
		if(isset($sewerage)) {
			$sewerage = implode(',', $sewerage);
			//echo strlen($heating);
		}
		if(isset($water)) {
			$water = implode(',', $water);
			//echo strlen($heating);
		}
		if(isset($electricity)) {
			$electricity = implode(',', $electricity);
			//echo strlen($heating);
		}
		if(isset($broadband)) {
			$broadband = implode(',', $broadband);
			//echo strlen($broadband);
		}
		if(isset($sources_of_flooding)) {
			$sources_of_flooding = implode(',', $sources_of_flooding);
		}
		// FLOOR PLAN


		$floor_plan = "";

		if (isset($_POST['floor_plan'])){
			$floor_plan = $_POST['floor_plan'];
		}

		if ($floor_plan != "" && strpos($floor_plan, 'data:image/') !== false){
			$floor_plan = uploadImage($floor_plan);
		}


		$window_card = "";

		if (isset($_POST['window_card'])){
			$window_card = $_POST['window_card'];
		}

		if ($window_card != "" && strpos($window_card, 'data:image/') !== false){
			$window_card = uploadImage($window_card);
		}

		/// IMAGE 1

		$image_1 = "";

		if (isset($_POST['image_1'])){
			$image_1 = $_POST['image_1'];
		}

		if ($image_1 != "" && strpos($image_1, 'data:image/') !== false){
			$image_1 = uploadImage($image_1);
		}

		/// IMAGE 2

		$image_2 = "";

		if (isset($_POST['image_2'])){
			$image_2 = $_POST['image_2'];
		}

		if ($image_2 != "" && strpos($image_2, 'data:image/') !== false){
			$image_2 = uploadImage($image_2);
		}

		/// IMAGE 3

		$image_3 = "";

		if (isset($_POST['image_3'])){
			$image_3 = $_POST['image_3'];
		}

		if ($image_3 != "" && strpos($image_3, 'data:image/') !== false){
			$image_3 = uploadImage($image_3);
		}

		/// IMAGE 4

		$image_4 = "";

		if (isset($_POST['image_4'])){
			$image_4 = $_POST['image_4'];
		}

		if ($image_4 != "" && strpos($image_4, 'data:image/') !== false){
			$image_4 = uploadImage($image_4);
		}

		/// IMAGE 5

		$image_5 = "";

		if (isset($_POST['image_5'])){
			$image_5 = $_POST['image_5'];
		}

		if ($image_5 != "" && strpos($image_5, 'data:image/') !== false){
			$image_5 = uploadImage($image_5);
		}

		/// IMAGE 6

		$image_6 = "";

		if (isset($_POST['image_6'])){
			$image_6 = $_POST['image_6'];
		}

		if ($image_6 != "" && strpos($image_6, 'data:image/') !== false){
			$image_6 = uploadImage($image_6);
		}

		/// IMAGE 7

		$image_7 = "";

		if (isset($_POST['image_7'])){
			$image_7 = $_POST['image_7'];
		}

		if ($image_7 != "" && strpos($image_7, 'data:image/') !== false){
			$image_7 = uploadImage($image_7);
		}


		/// IMAGE 8

		$image_8 = "";

		if (isset($_POST['image_8'])){
			$image_8 = $_POST['image_8'];
		}

		if ($image_8 != "" && strpos($image_8, 'data:image/') !== false){
			$image_8 = uploadImage($image_8);
		}



		/// IMAGE 9

		$image_9 = "";

		if (isset($_POST['image_9'])){
			$image_9 = $_POST['image_9'];
		}

		if ($image_9 != "" && strpos($image_9, 'data:image/') !== false){
			$image_9 = uploadImage($image_9);
		}


		/// IMAGE 10

		$image_10 = "";

		if (isset($_POST['image_10'])){
			$image_10 = $_POST['image_10'];
		}

		if ($image_10 != "" && strpos($image_10, 'data:image/') !== false){
			$image_10 = uploadImage($image_10);
		}

		/// IMAGE 11

		$image_11 = "";

		if (isset($_POST['image_11'])){
			$image_11 = $_POST['image_11'];
		}

		if ($image_11 != "" && strpos($image_11, 'data:image/') !== false){
			$image_11 = uploadImage($image_11);
		}

		/// IMAGE 12

		$image_12 = "";

		if (isset($_POST['image_12'])){
			$image_12 = $_POST['image_12'];
		}

		if ($image_12 != "" && strpos($image_12, 'data:image/') !== false){
			$image_12 = uploadImage($image_12);
		}

		/// IMAGE 13

		$image_13 = "";

		if (isset($_POST['image_13'])){
			$image_13 = $_POST['image_13'];
		}

		if ($image_13 != "" && strpos($image_13, 'data:image/') !== false){
			$image_13 = uploadImage($image_13);
		}


		/// IMAGE 14

		$image_14 = "";

		if (isset($_POST['image_14'])){
			$image_14 = $_POST['image_14'];
		}

		if ($image_14 != "" && strpos($image_14, 'data:image/') !== false){
			$image_14 = uploadImage($image_14);
		}

		/// IMAGE 15

		$image_15 = "";

		if (isset($_POST['image_15'])){
			$image_15 = $_POST['image_15'];
		}

		if ($image_15 != "" && strpos($image_15, 'data:image/') !== false){
			$image_15 = uploadImage($image_15);
		}

		/// IMAGE 16

		$image_16 = "";

		if (isset($_POST['image_16'])){
			$image_16 = $_POST['image_16'];
		}

		if ($image_16 != "" && strpos($image_16, 'data:image/') !== false){
			$image_16 = uploadImage($image_16);
		}



		$p_enabled = 0;

		if (isset($_POST['p_enabled']) && $_POST['p_enabled'] == "on"){
			$p_enabled = 1;
		}

		//$floor_plan = ""; //$_FILES['floor_plan'];

		$epc_cur = $_POST['epc_cur'];
		$epc_pot = $_POST['epc_pot'];

		$co2_cur = $_POST['co2_cur'];
		$co2_pot = $_POST['co2_pot'];

		$virtual_tour = $_POST['virtual_tour'];

		$material_info = $_POST['material_info'];


		$edited_link = str_replace(" ", "-", $propertyname);
		$edited_link = strtolower(str_replace(['<', '&', '=', '@', ':', '?', '/', ']', '[', '~', '^', '>', '|', '}', '{', '%', '#', '\\', '*', '`', '^', '%', '', '','\'', '.', ',', '\''], '', $edited_link));

		$ext = "";

		if ($id > 0){
			$ext = " AND id != $id";
		}


		$name_cnt = $mysqli->query("SELECT Count(*) as count FROM property_listings WHERE item_url LIKE '%".$edited_link."%'".$ext);


		$n_cnt = mysqli_fetch_array($name_cnt);

		if($n_cnt){
			if ($n_cnt['count'] > 0){

				$nw_cnt = $n_cnt['count'];

				$nw_cnt = $nw_cnt + 1;

				//echo "Row count: " . $n_cnt['count'];
				//echo "New count: " . $nw_cnt;

				

				$edited_link = $edited_link ."-".$id;

			}
		}



		$item_url = $edited_link;


		/*if ($firstname == '' || $lastname == '' || $email == ''){

			// generate error message

			$returnMessage .= '<td><p class="error">ERROR: Please fill in all required fields!</p></td>';

			//renderForm($id, $firstname, $lastname, $error);
		}*/

		$m_cont = true;

		if ($m_cont) {



			

			if (empty($returnMessage)) {

				$result = '';


					if ($id > 0){

							$result = $mysqli->query("UPDATE property_listings SET meta_title = '".addslashes($meta_title)."', referencene_ext = '".addslashes($referencene_ext)."', price_qualifier = '".addslashes($price_qualifier)."', listing_type = '".addslashes($listing_type)."', referencenumber = '".addslashes($referencenumber)."', headline = '".addslashes($headline)."', propertynumber = '".addslashes($propertynumber)."', propertyname = '".addslashes($propertyname)."', price = ".addslashes($price).", displayprice = '".addslashes($displayprice)."', displaypricemonth = '".addslashes($displaypricemonth)."', roadname = '".addslashes($roadname)."', address = '".addslashes($address)."', area = '".addslashes($area)."', city = '".addslashes($city)."', postcode = '".addslashes($postcode)."', propertytype = '".addslashes($propertytype)."', typeofoffer = '".addslashes($typeofoffer)."', bedrooms = '".addslashes($bedrooms)."', bathrooms = '".addslashes($bathrooms)."', diningrooms = '".addslashes($diningrooms)."',  garden = '".addslashes($garden)."', garage = '".addslashes($garage)."', intro_description = '".addslashes($intro_description)."', full_description = '".addslashes($full_description)."', feature_1 = '".addslashes($feature_1)."', feature_2 = '".addslashes($feature_2)."', feature_3 = '".addslashes($feature_3)."', feature_4 = '".addslashes($feature_4)."', feature_5 = '".addslashes($feature_5)."', feature_6 = '".addslashes($feature_6)."', feature_7 = '".addslashes($feature_7)."', feature_8 = '".addslashes($feature_8)."', feature_9 = '".addslashes($feature_9)."', feature_10 = '".addslashes($feature_10)."', feature_11 = '".addslashes($feature_11)."', feature_12 = '".addslashes($feature_12)."', feature_13 = '".addslashes($feature_13)."', feature_14 = '".addslashes($feature_14)."', image_1 = '".addslashes($image_1)."', image_2 = '".addslashes($image_2)."', image_3 = '".addslashes($image_3)."', image_4 = '".addslashes($image_4)."', image_5 = '".addslashes($image_5)."', image_6 = '".addslashes($image_6)."', image_7 = '".addslashes($image_7)."', image_8 = '".addslashes($image_8)."', image_9 = '".addslashes($image_9)."', image_10 = '".addslashes($image_10)."', image_11 = '".addslashes($image_11)."', image_12 = '".addslashes($image_12)."', image_13 = '".addslashes($image_13)."', image_14 = '".addslashes($image_14)."', image_15 = '".addslashes($image_15)."', image_16 = '".addslashes($image_16)."', floor_plan = '".addslashes($floor_plan)."', council_tax_band = '".addslashes($council_tax_band)."', tenure = '".addslashes($tenure)."', utilities = '".addslashes($utilities)."', term = '".addslashes($term)."', service_charge = '".addslashes($service_charge)."', ground_rent = '".addslashes($ground_rent)."', review_period = '".addslashes($review_period)."', percentage_increase = '".addslashes($percentage_increase)."', shared_ownership = '".addslashes($shared_ownership)."', deposit = '".addslashes($deposit)."', years_remaining = '".addslashes($years_remaining)."', window_card = '".addslashes($window_card)."', item_url ='".$edited_link."', lat = ".$lat.", lng = ".$lng.", receptions = '".addslashes($receptions)."', permitparking = '".addslashes($permitparking)."', p_enabled = ". $p_enabled .", epc_cur = ".$epc_cur.", epc_pot = ".$epc_pot.", co2_cur = ".$co2_cur.", co2_pot = ".$co2_pot.", virtual_tour = '".$virtual_tour."', material_info = '".$material_info."', available_from = '".$available_from."', construction = '".$construction."', furnished = '".$furnished."', heating = '".$heating."', sewerage = '".$sewerage."', water = '".$water."', electricity = '".$electricity."', broadband = '".$broadband."', flooded = ".$flooded.", sources_of_flooding = '".$sources_of_flooding."', flood_defences = ".$flood_defences.", listed = ".$listed.", restrictions = ".$restrictions.", required_access = ".$required_access.", rights_of_way = ".$rights_of_way." WHERE id = " . $id);

					

						
						if ($result == '1'){
							$returnMessage = '<td><p class="success">SUCCESS: Property successfully updated.</p></td>';
						}
						else{

							$returnMessage = '<td><p class="error">ERROR: Property unable to be updated.</p></td>';
						}

					}
					else{
								$new_ref = "";

								$ref_val_itm = $mysqli->query("SELECT MAX(referencenumber) as lastref, MAX(referencenumber) + 1 as newref FROM property_listings");

								$ref_val = mysqli_fetch_array($ref_val_itm);

								if ($ref_val){
									$new_ref = $ref_val['newref'];

									//echo $ref_val['lastref'];
								}

		//$review_period = trim($_POST['review_period']);
		//$percentage_increase = trim($_POST['percentage_increase']);
		//$shared_ownership = trim($_POST['shared_ownership']);
		//$deposit = trim($_POST['deposit']);



								$result = $mysqli->query("INSERT INTO property_listings (meta_title, referencene_ext, price_qualifier, listing_type, referencenumber, headline, propertynumber, propertyname, price, displayprice, displaypricemonth, roadname, address, area, city, postcode, propertytype, typeofoffer, bedrooms, bathrooms, diningrooms,  garden, garage, intro_description, full_description, feature_1, feature_2, feature_3, feature_4, feature_5, feature_6, feature_7, feature_8, feature_9, feature_10, feature_11, feature_12, feature_13, feature_14, image_1, image_2, image_3, image_4, image_5, image_6, image_7, image_8, image_9, image_10, image_11, image_12, image_13, image_14, image_15, image_16, floor_plan, item_url, lat, lng, receptions, permitparking, window_card, epc_cur, epc_pot, co2_cur, co2_pot, virtual_tour, material_info, council_tax_band, tenure, service_charge, ground_rent, review_period, percentage_increase, shared_ownership, deposit, years_remaining, utilities, term, available_from, construction, furnished, heating, sewerage, water, electricity, broadband, flooded, sources_of_flooding, flood_defences, listed, restrictions, required_access, rights_of_way) VALUES ('".addslashes($meta_title)."', '".addslashes($referencene_ext)."', '".addslashes($price_qualifier)."', '".addslashes($listing_type)."', '".addslashes($new_ref)."', '".addslashes($headline)."', '".addslashes($propertynumber)."', '".addslashes($propertyname)."', ".addslashes($price).", '".addslashes($displayprice)."', '".addslashes($displaypricemonth)."', '".addslashes($roadname)."', '".addslashes($address)."', '".addslashes($area)."', '".addslashes($city)."', '".addslashes($postcode)."', '".addslashes($propertytype)."', '".addslashes($typeofoffer)."', '".addslashes($bedrooms)."', '".addslashes($bathrooms)."', '".addslashes($diningrooms)."',  '".addslashes($garden)."', '".addslashes($garage)."', '".addslashes($intro_description)."', '".addslashes($full_description)."', '".addslashes($feature_1)."', '".addslashes($feature_2)."', '".addslashes($feature_3)."', '".addslashes($feature_4)."', '".addslashes($feature_5)."', '".addslashes($feature_6)."', '".addslashes($feature_7)."', '".addslashes($feature_8)."', '".addslashes($feature_9)."', '".addslashes($feature_10)."', '".addslashes($feature_11)."', '".addslashes($feature_12)."', '".addslashes($feature_13)."', '".addslashes($feature_14)."','".addslashes($image_1)."', '".addslashes($image_2)."', '".addslashes($image_3)."', '".addslashes($image_4)."', '".addslashes($image_5)."', '".addslashes($image_6)."', '".addslashes($image_7)."', '".addslashes($image_8)."', '".addslashes($image_9)."', '".addslashes($image_10)."', '".addslashes($image_11)."', '".addslashes($image_12)."', '".addslashes($image_13)."', '".addslashes($image_14)."', '".addslashes($image_15)."', '".addslashes($image_16)."', '".addslashes($floor_plan)."', '".$edited_link."', ".$lat.", ".$lng.", '".addslashes($receptions)."', '".addslashes($permitparking)."', '".addslashes($floor_plan)."', $epc_cur, $epc_pot, $co2_cur, $co2_pot, '".addslashes($virtual_tour)."', '".addslashes($material_info)."', '".addslashes($council_tax_band)."',  '".addslashes($tenure)."',  '".addslashes($service_charge)."',  '".addslashes($ground_rent)."',  '".addslashes($review_period)."',  '".addslashes($percentage_increase)."',  '".addslashes($shared_ownership)."',  '".addslashes($deposit)."',  '".addslashes($years_remaining)."',  '".addslashes($utilities)."',  '".addslashes($term)."',  '".addslashes($available_from)."',  '".addslashes($construction)."', '".addslashes($furnished)."', '".addslashes($heating)."', '".addslashes($sewerage)."', '".addslashes($water)."', '".addslashes($electricity)."', '".addslashes($broadband)."', ".addslashes($flooded).", '".addslashes($sources_of_flooding)."', ".addslashes($flood_defences).", ".addslashes($listed).", ".addslashes($restrictions).", ".addslashes($required_access).", ".addslashes($rights_of_way).")");

									//echo "INSERT INTO property_listings (meta_title, referencene_ext, price_qualifier, listing_type, referencenumber, headline, propertynumber, propertyname, price, displayprice, displaypricemonth, roadname, address, area, city, postcode, propertytype, typeofoffer, bedrooms, bathrooms, diningrooms,  garden, garage, intro_description, full_description, feature_1, feature_2, feature_3, feature_4, feature_5, feature_6, feature_7, feature_8, feature_9, feature_10, image_1, image_2, image_3, image_4, image_5, image_6, image_7, image_8, image_9, image_10, image_11, image_12, image_13, image_14, image_15, image_16, floor_plan, item_url, lat, lng, receptions, permitparking, window_card, epc_cur, epc_pot, co2_cur, co2_pot, virtual_tour, council_tax_band, tenure, service_charge, ground_rent, review_period, percentage_increase, shared_ownership, deposit, years_remaining) VALUES ('".addslashes($meta_title)."', '".addslashes($referencene_ext)."', '".addslashes($price_qualifier)."', '".addslashes($listing_type)."', '".addslashes($new_ref)."', '".addslashes($headline)."', '".addslashes($propertynumber)."', '".addslashes($propertyname)."', ".addslashes($price).", '".addslashes($displayprice)."', '".addslashes($displaypricemonth)."', '".addslashes($roadname)."', '".addslashes($address)."', '".addslashes($area)."', '".addslashes($city)."', '".addslashes($postcode)."', '".addslashes($propertytype)."', '".addslashes($typeofoffer)."', '".addslashes($bedrooms)."', '".addslashes($bathrooms)."', '".addslashes($diningrooms)."',  '".addslashes($garden)."', '".addslashes($garage)."', '".addslashes($intro_description)."', '".addslashes($full_description)."', '".addslashes($feature_1)."', '".addslashes($feature_2)."', '".addslashes($feature_3)."', '".addslashes($feature_4)."', '".addslashes($feature_5)."', '".addslashes($feature_6)."', '".addslashes($feature_7)."', '".addslashes($feature_8)."', '".addslashes($feature_9)."', '".addslashes($feature_10)."','".addslashes($image_1)."', '".addslashes($image_2)."', '".addslashes($image_3)."', '".addslashes($image_4)."', '".addslashes($image_5)."', '".addslashes($image_6)."', '".addslashes($image_7)."', '".addslashes($image_8)."', '".addslashes($image_9)."', '".addslashes($image_10)."', '".addslashes($image_11)."', '".addslashes($image_12)."', '".addslashes($image_13)."', '".addslashes($image_14)."', '".addslashes($image_15)."', '".addslashes($image_16)."', '".addslashes($floor_plan)."', '".$edited_link."', ".$lat.", ".$lng.", '".addslashes($receptions)."', '".addslashes($permitparking)."', '".addslashes($floor_plan)."', $epc_cur, $epc_pot, $co2_cur, $co2_pot, '".addslashes($virtual_tour)."', '".addslashes($council_tax_band)."',  '".addslashes($tenure)."'),  '".addslashes($service_charge)."'),  '".addslashes($ground_rent)."'),  '".addslashes($review_period)."'),  '".addslashes($percentage_increase)."'),  '".addslashes($shared_ownership)."',  '".addslashes($deposit)."',  '".addslashes($years_remaining)."')";

								//echo "INSERT INTO property_listings (price_qualifier, listing_type, referencenumber, headline, propertynumber, propertyname, price, displayprice, displaypricemonth, roadname, address, area, city, postcode, propertytype, typeofoffer, bedrooms, bathrooms, diningrooms,  garden, garage, intro_description, full_description, feature_1, feature_2, feature_3, feature_4, feature_5, feature_6, feature_7, feature_8, image_1, image_2, image_3, image_4, image_5, image_6, image_7, image_8, image_9, image_10, image_11, image_12, image_13, image_14, image_15, image_16, floor_plan, item_url, lat, lng, receptions, permitparking, window_card) VALUES ('".addslashes($price_qualifier)."', '".addslashes($listing_type)."', '".addslashes($referencenumber)."', '".addslashes($headline)."', '".addslashes($propertynumber)."', '".addslashes($propertyname)."', ".addslashes($price).", '".addslashes($displayprice)."', '".addslashes($displaypricemonth)."', '".addslashes($roadname)."', '".addslashes($address)."', '".addslashes($area)."', '".addslashes($city)."', '".addslashes($postcode)."', '".addslashes($propertytype)."', '".addslashes($typeofoffer)."', '".addslashes($bedrooms)."', '".addslashes($bathrooms)."', '".addslashes($diningrooms)."',  '".addslashes($garden)."', '".addslashes($garage)."', '".addslashes($intro_description)."', '".addslashes($full_description)."', '".addslashes($feature_1)."', '".addslashes($feature_2)."', '".addslashes($feature_3)."', '".addslashes($feature_4)."', '".addslashes($feature_5)."', '".addslashes($feature_6)."', '".addslashes($feature_7)."', '".addslashes($feature_8)."', '".addslashes($image_1)."', '".addslashes($image_2)."', '".addslashes($image_3)."', '".addslashes($image_4)."', '".addslashes($image_5)."', '".addslashes($image_6)."', '".addslashes($image_7)."', '".addslashes($image_8)."', '".addslashes($image_9)."', '".addslashes($image_10)."', '".addslashes($image_11)."', '".addslashes($image_12)."', '".addslashes($image_13)."', '".addslashes($image_14)."', '".addslashes($image_15)."', '".addslashes($image_16)."', '".addslashes($floor_plan)."', '".$edited_link."', ".$lat.", ".$lng.", '".addslashes($receptions)."', '".addslashes($permitparking)."', '".addslashes($floor_plan)."')";

						
						if ($result == '1'){
							$returnMessage = '<td><p class="success">SUCCESS: Property successfully inserted.</p></td>';


								$id = mysqli_insert_id($mysqli);
								$script = "<script>window.location.href = '/admin/property.php?id=$id&success';</script>";
						}
						else{
							$returnMessage = '<td><p class="error">ERROR: Property unable to be inserted.</p></td>';
						}

					}


					$snd_zoopla = false;
					$snd_rightmove = false;
					$snd_onthemarket = false;
					$snd_boomin = false;
					$snd_pezi = false;

					if (isset($_POST['p_zoopla']) && $_POST['p_zoopla'] == "on"){
						$snd_zoopla = true;
					}

					if (isset($_POST['p_rightmove']) && $_POST['p_rightmove'] == "on"){
						$snd_rightmove = true;
					}

					if (isset($_POST['p_onthemarket']) && $_POST['p_onthemarket'] == "on"){
						$snd_onthemarket = true;
					}

					if (isset($_POST['p_boomin']) && $_POST['p_boomin'] == "on"){
						$snd_boomin = true;
					}
					if (isset($_POST['p_pezi']) && $_POST['p_pezi'] == "on"){
						$snd_pezi = true;
					}

					



					if ($snd_zoopla && $result == '1'){

							

							// FOR TESTING ONLY
							/*if ($listing_type == "Sales"){
								$c_zoopla_ref = "42040";
							}

							if ($listing_type == "Lettings"){
								$c_zoopla_ref = "35956";
							}*/
							// FOR TESTING ONLY

						    $price_qualifier_val = "";
						    $price_qualifier_val = addslashes($price_qualifier);
						    switch ($price_qualifier_val) {
						        case "Fixed Price":
						            $price_qualifier_val = "fixed_price";
						            break;
						        case "From":
						            $price_qualifier_val = "from";
						            break;
						        case "Guide Price":
						            $price_qualifier_val = "guide_price";
						            break;
						        case "Non Quoting":
						            $price_qualifier_val = "non_quoting";
						            break;
						        case "Offers in the region of":
						            $price_qualifier_val = "offers_in_the_region_of";
						            break;
						        case "Offers Over":
						            $price_qualifier_val = "offers_over";
						            break;
						        case "Price on Application":
						            $price_qualifier_val = "price_on_application";
						            break;
						        case "Sale by Tender":
						            $price_qualifier_val = "sale_by_tender";
						            break;
						    }

							$c_zoopla_ref = $config['zoopla_ref'];

							$addUpdatePropertyObj->branch_reference = $c_zoopla_ref;

							//"42040"
							$addUpdatePropertyObj->category = "residential";
						    
							$addUpdatePropertyObj->detailed_description[0]->text = $full_description; //str_replace("\r\n",'', addslashes($full_description));

							$life_cycle_status = "";
							$chosen_status = addslashes($typeofoffer);
							switch ($chosen_status) {
							    case "Available":
							        $life_cycle_status = "available";
							        break;
							    case "SSTC":
							        $life_cycle_status = "sold_subject_to_contract";
							        break;
							    case "Under Offer":
							        $life_cycle_status = "under_offer";
							        break;
							    case "Reserved":
							        $life_cycle_status = "under_offer";
							        break;
							    case "Sold":
							        $life_cycle_status = "sold";
							        break;
							    case "New Instruction":
							        $life_cycle_status = "available";
							        break;
							    case "Price Amended":
							        $life_cycle_status = "available";
							        break;
							    // Lettings
					            case "To Let":
						            $life_cycle_status = "available";
						            break;
						        case "New":
						            $life_cycle_status = "available";
						            break;
						        //case "Under Offer":
						            //$life_cycle_status = "under_offer";
						            //break;
						        case "Let":
						            $life_cycle_status = "let_agreed";
						            break;
							}

							$ref_num = $referencenumber;

							if ($referencene_ext != ""){
								$ref_num = $ref_num . "-" . $referencene_ext;
							}

							$addUpdatePropertyObj->life_cycle_status  = $life_cycle_status;
							$addUpdatePropertyObj->listing_reference  = $ref_num;

							

							$addUpdatePropertyObj->location->property_number_or_name  = trim($address) . ", " . trim($roadname);
							$addUpdatePropertyObj->location->street_name  = trim($roadname);

							$addUpdatePropertyObj->location->town_or_city  = trim($area);
							$addUpdatePropertyObj->location->county  = trim($area);
							$addUpdatePropertyObj->location->postal_code  = trim($postcode);
							$addUpdatePropertyObj->location->country_code  = "GB-BIR";
							$addUpdatePropertyObj->location->coordinates->latitude = floatval($lat);
							$addUpdatePropertyObj->location->coordinates->longitude = floatval($lng);


							if ($council_tax_band != ""){
						    		$addUpdatePropertyObj->local_authority->council_tax_band   = $council_tax_band;
						    	}

						   
							    $chosen_tenure = addslashes($tenure);
							    $ne_tenure = "";
							    switch ($chosen_tenure) {
							        case "Feudal":
							            $ne_tenure = 'feudal';
							            break;
							        case "Freehold":
							            $ne_tenure = 'freehold';
							            break;
							        case "Leasehold":
							            $ne_tenure = 'leasehold';
							            break;
							        case "Share of Freehold":
							            $ne_tenure = 'share_of_freehold';
							            break;
							    }

							    if ($ne_tenure != ""){
							    	$addUpdatePropertyObj->tenure->type  = $ne_tenure; 
							    }
							
							if ($service_charge > 0){
								$addUpdatePropertyObj->service_charge->charge = intval($service_charge);
								$addUpdatePropertyObj->service_charge->frequency = "per_year";
							}
							if ($ground_rent > 0){
								//$addUpdatePropertyObj->ground_rent = intval($ground_rent);
								$addUpdatePropertyObj->ground_rent->amount = intval($ground_rent);
							}
							if ($review_period > 0){
								$addUpdatePropertyObj->ground_rent->amount->review_period = intval($review_period);
							}
							if ($percentage_increase > 0){
								$addUpdatePropertyObj->ground_rent->amount->percentage_increase = intval($percentage_increase);
							}
							if ($ne_tenure == "leasehold"){
								if ($years_remaining > 0){ 
									//$addUpdatePropertyObj->tenure->type = $ne_tenure; 
									$addUpdatePropertyObj->tenure->years_remaining = intval($years_remaining);
								}
								if ($shared_ownership > 0){
									$addUpdatePropertyObj->tenure->shared_ownership->percentage = intval($shared_ownership);
								}
							}

							if ($ne_tenure == "share_of_freehold"){
								/*if ($shared_ownership > 0){
									$addUpdatePropertyObj->tenure->shared_ownership->percentage = intval($shared_ownership);
								}*/
							}
							if ($deposit > 0){
								$addUpdatePropertyObj->deposit = intval($deposit);
							}


							$transaction_type_is = "";
							$price_is = 0;

							if ($listing_type == "Sales"){
								$transaction_type_is = "sale";
							}

							if ($listing_type == "Lettings"){

								

								$page_qu = $mysqli->query("select * FROM web_pages WHERE title = 'Tenancy Information'");

								$page_itm = mysqli_fetch_array($page_qu);

								if($page_itm){
									$addUpdatePropertyObj->administration_fees = $page_itm['content'];
								}


								$transaction_type_is = "rent";
								$addUpdatePropertyObj->pricing->rent_frequency = "per_week";
								
							}

							$addUpdatePropertyObj->pricing->transaction_type  = $transaction_type_is;
							$addUpdatePropertyObj->pricing->price = floatval($price);
							$addUpdatePropertyObj->pricing->currency_code  = "GBP";

							if ($price_qualifier_val != ""){
								$addUpdatePropertyObj->pricing->price_qualifier = $price_qualifier_val;
							}	

						    $property_type = "";
						    $chosen_property_type = addslashes($propertytype);
						    switch ($chosen_property_type) {
						        case "Flat":
						            $property_type = "flat";
						            break;
						        case "Triplex":
						            $property_type = "maisonette";
						            break;
						        case "Duplex":
						            $property_type = "maisonette";
						            break;
						        case "Maisonette":
						            $property_type = "maisonette";
						            break;
						        case "Garden Flat":
						            $property_type = "flat";
						            break;
						        case "House":
						            $property_type = "terraced";
						            break;
						        case "Town House":
						            $property_type = "town_house";
						            break;
						        case "Mews House":
						            $property_type = "mews";
						            break;
						        case "Canal House Boat":
						            $property_type = "houseboat";
						            break;
						        case "Studio":
						            $property_type = "studio";
						            break;
						        case "Office":
						            $property_type = "office";
						            break;
						        case "Semi Detached House":
						            $property_type = "semi_detached";
						            break;

						    }

						    if ($propertytype != "Room"){
							$addUpdatePropertyObj->property_type  = $property_type;
						    }


							$features = [];

						    if($feature_1 != ''){
						        array_push($features, trim($feature_1));
						    }
						    if($feature_2 != ''){
						        array_push($features, trim($feature_2));
						    }
						    if($feature_3 != ''){
						        array_push($features, trim($feature_3));
						    }
						    if($feature_4 != ''){
						        array_push($features, trim($feature_4));
						    }
						    if($feature_5 != ''){
						        array_push($features, trim($feature_5));
						    }
						    if($feature_6 != ''){
						        array_push($features, trim($feature_6));
						    }
						    if($feature_7 != ''){
						        array_push($features, trim($feature_7));
						    }
						    if($feature_8 != ''){
						        array_push($features, trim($feature_8));
						    }
						    if($feature_9 != ''){
						        array_push($features, trim($feature_9));
						    }
						    if($feature_10 != ''){
						        array_push($features, trim($feature_10));
						    }
						    if($feature_11 != ''){
						        array_push($features, trim($feature_11));
						    }
						    if($feature_12 != ''){
						        array_push($features, trim($feature_12));
						    }
						    if($feature_13 != ''){
						        array_push($features, trim($feature_13));
						    }
						    if($feature_14 != ''){
						        array_push($features, trim($feature_14));
						    }

						    if (count($features) > 0){

								$addUpdatePropertyObj->feature_list = $features;
							}

							$p_bedrooms = explode(" ", $bedrooms);

							if ($p_bedrooms[0] == "Studio" || $p_bedrooms[0] == "Room"){
								$p_bedrooms = 1;
							} else{
								$p_bedrooms = intval($p_bedrooms[0]);
							}

							if ($bedrooms != "Room"){

								$addUpdatePropertyObj->total_bedrooms = intval($p_bedrooms);
								$addUpdatePropertyObj->shared_accommodation = false;
							} else {
								$addUpdatePropertyObj->available_bedrooms = intval($p_bedrooms);
								$addUpdatePropertyObj->shared_accommodation = true;
							}

							if  ($bathrooms == "Shower Room" || $bathrooms == "Large Shower Room" || $bathrooms == "En-suite Shower"){
								$p_bathrooms = "1";
								$addUpdatePropertyObj->bathrooms = intval($p_bathrooms);
							}  else{
								$p_bathrooms = explode(" ", $bathrooms);
								$addUpdatePropertyObj->bathrooms = intval($p_bathrooms[0]);
							}

							//$addUpdatePropertyObj->bathrooms = intval($p_bathrooms[0]);

							$p_living_rooms = explode(" ", $receptions);

							$addUpdatePropertyObj->living_rooms = intval($p_living_rooms[0]);

							$addUpdatePropertyObj->google_street_view->coordinates->latitude  = floatval($lat);
							$addUpdatePropertyObj->google_street_view->coordinates->longitude  = floatval($lng);

							$addUpdatePropertyObj->google_street_view->pitch = 0;
							$addUpdatePropertyObj->google_street_view->heading = 0;

							$display_address = $roadname . ", " . $area . ", " . $city;

							$addUpdatePropertyObj->display_address = $display_address;

							//$addUpdatePropertyObj->display_address = "somewhere";

							$image_list = array($image_1, $image_2, $image_3, $image_4, $image_5, $image_6, $image_7, $image_8, $image_9, $image_10, $image_11, $image_12, $image_13, $image_14, $image_15, $image_16);


							$media = [];


							foreach ($image_list as $img) {

								$media1 = NULL;
    							
    							if ($img != ""){

    								$media1->type = "image";
    								$media1->url = SITE_URL.str_replace('../', '', $img);
    								$media1->caption = "Image";

							        array_push($media, $media1);
						    	}

							}


							$z_fp = NULL;
    							
							if ($floor_plan != ""){

								$z_fp->type = "floor_plan";
								$z_fp->url = SITE_URL.str_replace('../', '', $floor_plan);
								$z_fp->caption = "FloorPlan";

						        array_push($media, $z_fp);
					    	}

					    	if (!empty($virtual_tour)){

							//$content = [];

							$content1 = NULL;

							$content1->url = $virtual_tour;
							$content1->type = "virtual_tour";
							

							if (!empty($material_info)){
								$content1->caption = $material_info;
							}

							array_push($media, $content1);


							//$addUpdatePropertyObj->content = $content;

						}

							$addUpdatePropertyObj->content = $media;

							$ref_num = $referencenumber;

							if ($referencene_ext != ""){
								$ref_num = $ref_num . "-" . $referencene_ext;
							}


							

							if (!empty($heating)) {
								$heating2 = explode(',', $heating);
								$heating_arr = array();

								if (in_array("Biomass Boiler", $heating2)) { array_push($heating_arr, "biomass_boiler"); }
								if (in_array("Communal", $heating2)) { array_push($heating_arr, "communal"); }
								if (in_array("Electric Mains", $heating2)) { array_push($heating_arr, "electric_mains"); }
								if (in_array("Electric Room Heaters", $heating2)) { array_push($heating_arr, "electric_room_heaters"); }
								if (in_array("Gas Mains", $heating2)) { array_push($heating_arr, "gas_mains"); }
								if (in_array("Heat Pump Air Source", $heating2)) { array_push($heating_arr, "heat_pump_air_source"); }
								if (in_array("Heat Pump Ground Source", $heating2)) { array_push($heating_arr, "heat_pump_ground_source"); }
								if (in_array("LPG", $heating2)) { array_push($heating_arr, "lpg"); }
								if (in_array("Night Storage Heaters", $heating2)) { array_push($heating_arr, "night_storage_heaters"); }
								if (in_array("Oil", $heating2)) { array_push($heating_arr, "oil"); }
								if (in_array("Other", $heating2)) { array_push($heating_arr, "other"); }
								if (in_array("Solar Panels", $heating2)) { array_push($heating_arr, "solar_panels"); }
								if (in_array("Solar Photovoltaic Thermal", $heating2)) { array_push($heating_arr, "solar_photovoltaic_thermal"); }
								if (in_array("Solar Thermal", $heating2)) { array_push($heating_arr, "solar_thermal"); }
								if (in_array("Under Floor Heating", $heating2)) { array_push($heating_arr, "under_floor_heating"); }
								if (in_array("Wood Burner Open Fire", $heating2)) { array_push($heating_arr, "wood_burner_open_fire"); }

								$addUpdatePropertyObj->heating_source = $heating_arr;

							}
							if (!empty($sewerage)) {
								$sewerage2 = explode(',', $sewerage);
								$sewerage_arr = array();

								if (in_array("Mains", $sewerage2)) { array_push($sewerage_arr, "mains"); }
								if (in_array("Septic Tank", $sewerage2)) { array_push($sewerage_arr, "septic_tank"); }
								if (in_array("Cesspit", $sewerage2)) { array_push($sewerage_arr, "cesspit"); }
								if (in_array("Cesspool", $sewerage2)) { array_push($sewerage_arr, "cesspool"); }

								$addUpdatePropertyObj->sewerage_supply = $sewerage_arr;
							}
							if (!empty($water)) {
								$water2 = explode(',', $water);
								$water_arr = array();

								if (in_array("Mains", $water2)) { array_push($water_arr, "mains"); } 
								if (in_array("Private Well", $water2)) { array_push($water_arr, "private_well"); } 
								if (in_array("Private Spring", $water2)) { array_push($water_arr, "private_spring"); } 
								if (in_array("Private Borehole", $water2)) { array_push($water_arr, "private_borehole"); } 
								if (in_array("Private Stream", $water2)) { array_push($water_arr, "private_stream"); } 

								$addUpdatePropertyObj->water_supply = $water_arr;
							}
							if (!empty($electricity)) {
								$electricity2 = explode(',', $electricity);
								$electricity_arr = array();

								if (in_array("Mains Supply", $electricity2)) { array_push($electricity_arr, "mains_supply"); } 
								if (in_array("Private Supply", $electricity2)) { array_push($electricity_arr, "private_supply"); } 
								if (in_array("Solar PV Panels", $electricity2)) { array_push($electricity_arr, "solar_pv_panels"); } 
								if (in_array("Wind Turbine", $electricity2)) { array_push($electricity_arr, "wind_turbine"); } 
								if (in_array("Generator", $electricity2)) { array_push($electricity_arr, "generator"); } 

								$addUpdatePropertyObj->electricity_supply = $electricity_arr;
							}
							if (!empty($broadband)) {
								$broadband2 = explode(',', $broadband);
								$broadband_arr = array();
								if (in_array("Copper Wire", $broadband2)) { array_push($broadband_arr, "adsl"); }
					                    	if (in_array("Cable", $broadband2)) { array_push($broadband_arr, "cable"); }
					                    	if (in_array("Fibre to Cabinet", $broadband2)) { array_push($broadband_arr, "fttc"); }
					                    	if (in_array("Fibre to the Premises", $broadband2)) { array_push($broadband_arr, "fttp"); }
								$addUpdatePropertyObj->broadband_supply = $broadband_arr;
							}
							if (!empty($flooded)) { 

								if ($flooded == 1) {
									$addUpdatePropertyObj->flooding_risks->flooded_within_last_5_years = true; 
									if (!empty($sources_of_flooding)) {
										$sources_of_flooding2 = explode(',', $sources_of_flooding);
										$sources_of_flooding_arr = array();

										if (in_array("River", $sources_of_flooding2)) { array_push($sources_of_flooding_arr, "river"); } 
						                    		if (in_array("Sea", $sources_of_flooding2)) { array_push($sources_of_flooding_arr, "sea"); } 
						                    		if (in_array("Groundwater", $sources_of_flooding2)) { array_push($sources_of_flooding_arr, "groundwater"); } 
						                    		if (in_array("Lake", $sources_of_flooding2)) { array_push($sources_of_flooding_arr, "lake"); } 
						                    		if (in_array("Reservoir", $sources_of_flooding2)) { array_push($sources_of_flooding_arr, "reservoir"); } 
						                    		if (in_array("Other", $sources_of_flooding2)) { array_push($sources_of_flooding_arr, "other"); } 

										$addUpdatePropertyObj->flooding_risks->sources_of_flooding = $sources_of_flooding_arr;
									}

									if (!empty($flood_defences) && $flood_defences == 1) {
										$addUpdatePropertyObj->flooding_risks->flood_defenses_present = true;
									} else if ($flood_defences == 0){
										$addUpdatePropertyObj->flooding_risks->flood_defenses_present = false;
									}
								} else {
									$addUpdatePropertyObj->flooding_risks->flooded_within_last_5_years = false; 
								}


							}
							
							
							if (!empty($listed)) {
								if ($listed == 1) {
									$addUpdatePropertyObj->restrictions->listed_building = true;
								} else{
									$addUpdatePropertyObj->restrictions->listed_building = false;
								}
							}
							if (!empty($restrictions)) {
								if ($restrictions == 1) {
									$addUpdatePropertyObj->restrictions->lease_restrictions = true;
								} else{
									$addUpdatePropertyObj->restrictions->lease_restrictions = false;
								}
							}
							if (!empty($required_access)) {}
							if (!empty($rights_of_way)) {
								if ($rights_of_way == 1) {
									$addUpdatePropertyObj->rights_and_easements->right_of_way_public = true;
								} else{
									$addUpdatePropertyObj->rights_and_easements->right_of_way_public = false;
								}
							}


							if ($p_enabled == 1){
								
								//echo "123aaa";

								//echo json_encode($addUpdatePropertyObj);
							
								$zooplaMsg = AddUpdatePropertyZoopla(json_encode($addUpdatePropertyObj));
								
								

							} else{

								$deleteUpdateProperty->listing_reference = $ref_num;

								$zooplaMsg = DeleteUpdatePropertyZoopla(json_encode($deleteUpdateProperty));

							}


							$save_type = "inserted";

							if ($id > 0){
								$save_type = "updated";
							}	


							//echo "<h2>".json_encode($addUpdatePropertyObj)."</h2> 123";
						
							//print_r($zooplaMsg);


							if (array_key_exists("STATUS",$zooplaMsg) == "FAILURE"){
								$returnMessage = '<td><p class="error">'.$zooplaMsg['errors'][0]['message'].'<br>&nbsp;<br>Error path: '.$zooplaMsg['errors'][0]['path'].'<br> ('.$zooplaMsg.')</p></td>';
							}
								
			

							if (array_key_exists("status",$zooplaMsg) == "OK"){
								$returnMessage = '<td><p class="success">'.$rtn_string.' Zoopla Upload status: '.$zooplaMsg['status'].'<br>&nbsp;<br>View Zoopla Listing <a href="'.$zooplaMsg['url'].'" target="_blank">here</a></p></td>';
								
							}
							

							//echo "<h2>".json_encode($addUpdatePropertyObj)."</h2>";


						//$addUpdatePropertyObj->administration_fees = $paulLeeAdminFeeDetails;

					}
					if (($snd_rightmove || $snd_onthemarket || $snd_boomin || $snd_pezi) && $result == '1'){


						/*

								$c_sales = $config['sales'];
								$c_lettings = $config['lettings'];
								$c_rightmove = $config['rightmove'];
								$c_rightmove_ref = $config['rightmove_ref'];
								$c_zoopla = $config['zoopla'];
								$c_zoopla_ref = $config['zoopla_ref'];
								$c_onthemarket = $config['onthemarket'];
								$c_onthemarket_ref = $config['onthemarket_ref'];


						*/

							$rm_network_id = 4062;

							$otm_network_id = 1000503;

							$boomin_network_id = 1955633409;

							//$otm_feed_id = 50910;

							$otm_feed_id = intval($config['onthemarket_ref']);
							$c_rightmove_ref = intval($config['rightmove_ref']);
							$c_boomin_ref = intval($config['boomin_ref']);

							$pi_enabled = false;

							if ($p_enabled == 1){
								$pi_enabled = true;
							}
							
							// FOR TESTING ONLY
							/*if ($listing_type == "Sales"){
								$c_rightmove_ref = 95746;
							}

							if ($listing_type == "Lettings"){
								$c_rightmove_ref = 91324;
							}*/
							// FOR TESTING ONLY

							if ($listing_type == "Sales"){
								$rm_channel = 1;
							}

							if ($listing_type == "Lettings"){
								$rm_channel = 2;
							}

						    /* Set Network */
						    $addUpdatePropertyObjRM->network->network_id = $rm_network_id;
						    $addUpdatePropertyObjOTM->network->network_id = $otm_network_id;
						    $addUpdatePropertyObjBoomin->network->network_id = $boomin_network_id;

						    
						    /* Branch Details Setting */
						    $addUpdatePropertyObjRM->branch->branch_id = $c_rightmove_ref;
						    $addUpdatePropertyObjOTM->branch->branch_id = $otm_feed_id;
						    $addUpdatePropertyObjBoomin->branch->branch_id = $c_boomin_ref;
						    $addUpdatePropertyObjPezi->branch->branch_id = $c_pezi_ref;

						    $addUpdatePropertyObjRM->branch->channel = $rm_channel; 
						    $addUpdatePropertyObjRM->branch->overseas = false;

						    $addUpdatePropertyObjOTM->branch->channel = $rm_channel; 
						    $addUpdatePropertyObjOTM->branch->overseas = false;

						    $addUpdatePropertyObjBoomin->branch->channel = $rm_channel; 
						    $addUpdatePropertyObjBoomin->branch->overseas = false;

						    $addUpdatePropertyObjPezi->branch->channel = $rm_channel;
						    $addUpdatePropertyObjPezi->branch->overseas = false;


							$ref_num = $referencenumber;

							if ($referencene_ext != ""){
								$ref_num = $ref_num . "-" . $referencene_ext;
							}

						    /* Property Details Setting */
						    $addUpdatePropertyObjRM->property->agent_ref = $ref_num;
						    $addUpdatePropertyObjRM->property->published = $pi_enabled;

						    $addUpdatePropertyObjPezi->property->agent_ref = $referencenumber;
						    $addUpdatePropertyObjPezi->property->published = $pi_enabled;

						    $addUpdatePropertyObjOTM->property->agent_ref = $ref_num;
						    $addUpdatePropertyObjOTM->property->published = $pi_enabled;

						    $addUpdatePropertyObjBoomin->property->agent_ref = $ref_num;
						    $addUpdatePropertyObjBoomin->property->published = $pi_enabled;

						    $property_type = "";
						    $chosen_property_type = addslashes($propertytype);
						    switch ($chosen_property_type) {
						        case "Flat":
						            $property_type = 8;
						            break;
						        case "Triplex":
						            $property_type = 59;
						            break;
						        case "Duplex":
						            $property_type = 56;
						            break;
						        case "Maisonette":
						            $property_type = 11;
						            break;
						        case "Garden Flat":
						            $property_type = 0;
						            break;
						        case "House":
						            $property_type = 26;
						            break;
						        case "Town House":
						            $property_type = 22;
						            break;
						        case "Mews House":
						            $property_type = 5;
						            break;
						        case "Canal House Boat":
						            $property_type = 0;
						            break;
						        case "Studio":
						            $property_type = 9;
						            break;
						        case "Office":
						            $property_type = 178;
						            break;
						        case "Semi Detached House":
						            $property_type = 3;
						            break;
						    }

						    $addUpdatePropertyObjPezi->property->property_type = addslashes($propertytype);

						    $addUpdatePropertyObjRM->property->property_type = $property_type;

						    $addUpdatePropertyObjOTM->property->property_type = $property_type;

						    $addUpdatePropertyObjBoomin->property->property_type = $property_type;

						    $life_cycle_status = "";
							$chosen_status = addslashes($typeofoffer);
							switch ($chosen_status) {
							    case "Available":
							        $life_cycle_status = 1;
							        break;
							    case "SSTC":
							        $life_cycle_status = 2;
							        break;
							    case "Under Offer":
							        $life_cycle_status = 4;
							        break;
							    case "Reserved":
							        $life_cycle_status = 5;
							        break;
							    case "Sold":
							        $life_cycle_status = 2;
							        break;
							    case "New Instruction":
							        $life_cycle_status = 1;
							        break;
							    case "Price Amended":
							        $life_cycle_status = 1;
							        break;

							    // Lettings
					            case "To Let":
						            $life_cycle_status = 1;
						            break;
						        case "New":
						            $life_cycle_status = 1;
						            break;
						        case "Let":
						            $life_cycle_status = 6;
						            break;
							}

							$addUpdatePropertyObjPezi->property->status = addslashes($typeofoffer);

						    $addUpdatePropertyObjRM->property->status = $life_cycle_status;

						    $addUpdatePropertyObjOTM->property->status = $life_cycle_status;

						    $addUpdatePropertyObjBoomin->property->status = $life_cycle_status;

						    $p_pieces = explode(" ", $postcode);

						    $rm_address_to_display = $address . ", " . $area . ", " . $p_pieces[0];

						    $addUpdatePropertyObjRM->property->address->house_name_number = $rm_address_to_display;
						    $addUpdatePropertyObjRM->property->address->town = $area;

						    $addUpdatePropertyObjOTM->property->address->house_name_number = $rm_address_to_display;
						    $addUpdatePropertyObjOTM->property->address->town = $area;

						    $addUpdatePropertyObjBoomin->property->address->house_name_number = $propertynumber . ", " . $roadname;
						    $addUpdatePropertyObjBoomin->property->address->town = $area;

						    $addUpdatePropertyObjRM->property->address->postcode_1 = $p_pieces[0];
						    $addUpdatePropertyObjRM->property->address->postcode_2 = $p_pieces[1];
						    $addUpdatePropertyObjRM->property->address->latitude = floatval($lat);
						    $addUpdatePropertyObjRM->property->address->longitude = floatval($lng);
						    $addUpdatePropertyObjRM->property->address->display_address = $rm_address_to_display;
						    $addUpdatePropertyObjRM->property->details->summary = $intro_description;
						    $addUpdatePropertyObjRM->property->details->description = $full_description;
						    //$addUpdatePropertyObjRM->property->details->furnished_type = furnished_type;

						    $addUpdatePropertyObjPezi->property->property_title = $roadname . ", " . $city . ", " . $p_pieces[0];
						    $addUpdatePropertyObjPezi->property->address->house_name_number = $rm_address_to_display;
						    $addUpdatePropertyObjPezi->property->address->town = $city;
						    $addUpdatePropertyObjPezi->property->address->address_2 = $roadname;
						    $addUpdatePropertyObjPezi->property->address->address_3 = $area;

						    $addUpdatePropertyObjOTM->property->address->postcode_1 = $p_pieces[0];
						    $addUpdatePropertyObjOTM->property->address->postcode_2 = $p_pieces[1];
						    $addUpdatePropertyObjOTM->property->address->latitude = floatval($lat);
						    $addUpdatePropertyObjOTM->property->address->longitude = floatval($lng);
						    $addUpdatePropertyObjOTM->property->address->display_address = $rm_address_to_display;
						    $addUpdatePropertyObjOTM->property->details->summary = $intro_description;
						    $addUpdatePropertyObjOTM->property->details->description = $full_description;

						    $addUpdatePropertyObjBoomin->property->address->postcode_1 = $p_pieces[0];
						    $addUpdatePropertyObjBoomin->property->address->postcode_2 = $p_pieces[1];
						    $addUpdatePropertyObjBoomin->property->address->latitude = floatval($lat);
						    $addUpdatePropertyObjBoomin->property->address->longitude = floatval($lng);
						    $addUpdatePropertyObjBoomin->property->address->display_address = $rm_address_to_display;

						    $addUpdatePropertyObjPezi->property->address->postcode_1 = $p_pieces[0];
						    $addUpdatePropertyObjPezi->property->address->postcode_2 = $p_pieces[1];
						    $addUpdatePropertyObjPezi->property->address->latitude = floatval($lat);
						    $addUpdatePropertyObjPezi->property->address->longitude = floatval($lng);
						    $addUpdatePropertyObjPezi->property->address->display_address = $roadname . ", " . $city . ", " . $p_pieces[0];
						    $addUpdatePropertyObjPezi->property->details->summary = $intro_description;
						    $addUpdatePropertyObjPezi->property->details->description = $full_description;



						    $addUpdatePropertyObjBoomin->property->details->summary = $intro_description;
						    $addUpdatePropertyObjBoomin->property->details->description = $full_description;

						    $features = [];

						    if($feature_1 != ''){
						        array_push($features, $feature_1);
						    }
						    if($feature_2 != ''){
						        array_push($features, $feature_2);
						    }
						    if($feature_3 != ''){
						        array_push($features, $feature_3);
						    }
						    if($feature_4 != ''){
						        array_push($features, $feature_4);
						    }
						    if($feature_5 != ''){
						        array_push($features, $feature_5);
						    }
						    if($feature_6 != ''){
						        array_push($features, $feature_6);
						    }
						    if($feature_7 != ''){
						        array_push($features, $feature_7);
						    }
						    if($feature_8 != ''){
						        array_push($features, $feature_8);
						    }
						    if($feature_9 != ''){
						        array_push($features, $feature_9);
						    }
						    if($feature_10 != ''){
						        array_push($features, $feature_10);
						    }

						    if (count($features) > 0){

								$addUpdatePropertyObjRM->property->details->features = $features;
								$addUpdatePropertyObjPezi->property->details->features = $features;
								$addUpdatePropertyObjOTM->property->details->features = $features;
								$addUpdatePropertyObjBoomin->property->details->features = $features;
							}

							$p_bedrooms = explode(" ", $bedrooms);

							if ($p_bedrooms[0] == "Studio"){
								$p_bedrooms = 1;
							} else{
								$p_bedrooms = intval($p_bedrooms[0]);
							}
						    $addUpdatePropertyObjRM->property->details->bedrooms = intval($p_bedrooms);
						    $addUpdatePropertyObjOTM->property->details->bedrooms = intval($p_bedrooms);
						    $addUpdatePropertyObjBoomin->property->details->bedrooms = intval($p_bedrooms);
						    $addUpdatePropertyObjPezi->property->details->bedrooms = intval($p_bedrooms);

    							if  ($bathrooms == "Shower Room" || $bathrooms == "Large Shower Room" || $bathrooms == "En-suite Shower"){
								$p_bathrooms = "1";
								$addUpdatePropertyObjRM->property->details->bathrooms = intval($p_bathrooms);
						    		$addUpdatePropertyObjOTM->property->details->bathrooms = intval($p_bathrooms);
						    		$addUpdatePropertyObjBoomin->property->details->bathrooms = intval($p_bathrooms);
						    		$addUpdatePropertyObjPezi->property->details->bathrooms = intval($p_bathrooms);
							}  else{
								$p_bathrooms = explode(" ", $bathrooms);
						    		$addUpdatePropertyObjRM->property->details->bathrooms = intval($p_bathrooms[0]);
						    		$addUpdatePropertyObjOTM->property->details->bathrooms = intval($p_bathrooms[0]);
						    		$addUpdatePropertyObjBoomin->property->details->bathrooms = intval($p_bathrooms[0]);
						    		$addUpdatePropertyObjPezi->property->details->bathrooms = intval($p_bathrooms[0]);
							}

						$p_bathrooms = explode(" ", $bathrooms);
						    $addUpdatePropertyObjRM->property->details->bathrooms = intval($p_bathrooms[0]);
						    $addUpdatePropertyObjOTM->property->details->bathrooms = intval($p_bathrooms[0]);
						    $addUpdatePropertyObjBoomin->property->details->bathrooms = intval($p_bathrooms[0]);
						    $addUpdatePropertyObjPezi->property->details->bathrooms = intval($p_bathrooms[0]);

						    $p_living_rooms = explode(" ", $receptions);
						    $addUpdatePropertyObjRM->property->details->reception_rooms = intval($p_living_rooms[0]);
						    $addUpdatePropertyObjOTM->property->details->reception_rooms = intval($p_living_rooms[0]);
						    $addUpdatePropertyObjBoomin->property->details->reception_rooms = intval($p_living_rooms[0]);
						    //addUpdatePropertyObj.property.price_information.administration_fee = administration_fee;
						    $addUpdatePropertyObjPezi->property->details->reception_rooms = intval($p_living_rooms[0]);

						    $rm_price_is = floatval($price);

							if ($listing_type == "Lettings"){
								$rm_price_is = floatval($price * 52 / 12);
							}
						    $addUpdatePropertyObjRM->property->price_information->price = floatval($rm_price_is);
						    $addUpdatePropertyObjOTM->property->price_information->price = floatval($rm_price_is);
						    $addUpdatePropertyObjBoomin->property->price_information->price = floatval($rm_price_is);
						    
						    $addUpdatePropertyObjPezi->property->price_information->price = floatval($price);
						    $addUpdatePropertyObjPezi->price_information->display_price = addslashes($displayprice);


							$image_list = array($image_1, $image_2, $image_3, $image_4, $image_5, $image_6, $image_7, $image_8, $image_9, $image_10, $image_11, $image_12, $image_13, $image_14, $image_15, $image_16);


							$media = [];

							$m_count = 0;

							foreach ($image_list as $img) {

								$media1 = NULL;
    							
    							if ($img != ""){

    								$m_count++;

    								$media1->media_type = 1;
    								$media1->media_url = SITE_URL.str_replace('../', '', $img);
    								$media1->caption = "Image";
    								$media1->sort_order = $m_count;

							        array_push($media, $media1);
						    	}

							}


							$z_fp = NULL;
    							
							if ($floor_plan != ""){

								$z_fp->media_type = 2;
								$z_fp->media_url = SITE_URL.str_replace('../', '', $floor_plan);
								$z_fp->caption = "FloorPlan";

						        array_push($media, $z_fp);
					    	}

						    $addUpdatePropertyObjRM->property->media = $media;
						    $addUpdatePropertyObjOTM->property->media = $media;
						    $addUpdatePropertyObjBoomin->property->media = $media;

						    $addUpdatePropertyObjPezi->property->media = $media;



							if (!empty($heating)) {
								$heating2 = explode(',', $heating);
								$heating_arr = array();


								//Heating related features of the property being sent: 1 Air Conditioning, 2 Central, 3 Double Glazing, 4 Eco-Friendly, 5 Electric, 6 Gas, 7 Gas Central, 8 Night Storage, 9 Oil, 10 Solar, 11 Solar Water, 12 Under Floor, 46 Wood Burner, 47 Open Fire, 48 Biomass Boiler, 49 Ground Source Heat Pump, 50 Air Source Heat Pump, 51 Solar Photovoltaic Thermal, 52 Underfloor Heating, 53 Solar Thermal

								if (in_array("Biomass Boiler", $heating2)) { array_push($heating_arr, 48); }
								//if (in_array("Communal", $heating2)) { array_push($heating_arr, "communal"); }
								if (in_array("Electric Mains", $heating2)) { array_push($heating_arr, 5); }
								if (in_array("Electric Room Heaters", $heating2)) { array_push($heating_arr, 5); }
								if (in_array("Gas Mains", $heating2)) { array_push($heating_arr, 7); }
								if (in_array("Heat Pump Air Source", $heating2)) { array_push($heating_arr, 50); }
								if (in_array("Heat Pump Ground Source", $heating2)) { array_push($heating_arr, 49); }
								if (in_array("LPG", $heating2)) { array_push($heating_arr, 6); }
								if (in_array("Night Storage Heaters", $heating2)) { array_push($heating_arr, 8); }
								if (in_array("Oil", $heating2)) { array_push($heating_arr, 9); }
								//if (in_array("Other", $heating2)) { array_push($heating_arr, "other"); }
								if (in_array("Solar Panels", $heating2)) { array_push($heating_arr, 10); }
								if (in_array("Solar Photovoltaic Thermal", $heating2)) { array_push($heating_arr, 51); }
								if (in_array("Solar Thermal", $heating2)) { array_push($heating_arr, 53); }
								if (in_array("Under Floor Heating", $heating2)) { array_push($heating_arr, 52); }
								if (in_array("Wood Burner Open Fire", $heating2)) { array_push($heating_arr, 46); array_push($heating_arr, 47); }

								$addUpdatePropertyObjOTM->heating = $heating_arr;

							}
							if (!empty($sewerage)) {
								$sewerage2 = explode(',', $sewerage);
								$sewerage_arr = "";

								if (in_array("Mains", $sewerage2)) { $sewerage_arr = "mains_supply"; }
								else{ $sewerage_arr = "private_supply"; }

								$addUpdatePropertyObjOTM->sewerage = $sewerage_arr;
							}
							if (!empty($water)) {
								$water2 = explode(',', $water);
								$water_arr = "";

								if (in_array("Mains", $water2)) { $water_arr = "mains_supply"; } 
								else { $water_arr = "private_supply"; }

								$addUpdatePropertyObjOTM->water = $water_arr;
							}
							if (!empty($electricity)) {
								$electricity2 = explode(',', $electricity);
								$electricity_arr = array();

								if (in_array("Mains Supply", $electricity2)) { array_push($electricity_arr, "mains_supply"); } 
								if (in_array("Private Supply", $electricity2)) { array_push($electricity_arr, "private_supply"); } 
								if (in_array("Solar PV Panels", $electricity2)) { array_push($electricity_arr, "solar_pv_panels"); } 
								if (in_array("Wind Turbine", $electricity2)) { array_push($electricity_arr, "wind_turbine"); } 
								//if (in_array("Generator", $electricity2)) { array_push($electricity_arr, "generator"); } 

								$addUpdatePropertyObjOTM->electricity = $electricity_arr;
							}
							if (!empty($broadband)) {
								$broadband2 = explode(',', $broadband);
								$broadband_arr = array();
								if (in_array("Copper Wire", $broadband2)) { array_push($broadband_arr, "adsl"); }
					            		if (in_array("Cable", $broadband1)) { array_push($broadband_arr, "cable"); }
					            		if (in_array("Fibre to Cabinet", $broadband1)) { array_push($broadband_arr, "fttc"); }
					            		if (in_array("Fibre to the Premises", $broadband1)) { array_push($broadband_arr, "fttp"); }
								$addUpdatePropertyObjOTM->broadband = $broadband_arr;
							}
							if (!empty($flooded)) { 

								if ($flooded == 1) {
									$addUpdatePropertyObjOTM->risks->flooded_in_last_five_years = true; 
									if (!empty($sources_of_flooding)) {
										$sources_of_flooding2 = explode(',', $sources_of_flooding);
										$sources_of_flooding_arr = array();

										if (in_array("River", $sources_of_flooding2)) { array_push($sources_of_flooding_arr, "river"); } 
						                if (in_array("Sea", $sources_of_flooding2)) { array_push($sources_of_flooding_arr, "sea"); } 
						                if (in_array("Groundwater", $sources_of_flooding2)) { array_push($sources_of_flooding_arr, "groundwater"); } 
						                if (in_array("Lake", $sources_of_flooding2)) { array_push($sources_of_flooding_arr, "lake"); } 
						                if (in_array("Reservoir", $sources_of_flooding2)) { array_push($sources_of_flooding_arr, "reservoir"); } 
						                if (in_array("Other", $sources_of_flooding2)) { array_push($sources_of_flooding_arr, "other"); } 

										$addUpdatePropertyObjOTM->risks->sources_of_flooding = sources_of_flooding_arr;
									}

									if (!empty($flood_defences) && $flood_defences == 1) {
										$addUpdatePropertyObjOTM->risks->flood_defences = true;
									} else if ($flood_defences == 0){
										$addUpdatePropertyObjOTM->risks->flood_defences = false;
									}
								} else {
									$addUpdatePropertyObjOTM->risks->flooded_in_last_five_years = false; 
								}


							}
							
							
							if (!empty($listed)) {
								if ($listed == 1) {
									$addUpdatePropertyObjOTM->obligations->listed = true;
								} else{
									$addUpdatePropertyObjOTM->obligations->listed = false;
								}
							}
							if (!empty($restrictions)) {
								if ($restrictions == 1) {
									$addUpdatePropertyObjOTM->obligations->restrictions = true;
								} else{
									$addUpdatePropertyObjOTM->obligations->restrictions = false;
								}
							}
							if (!empty($required_access)) {
								if ($required_access == 1) {
									$addUpdatePropertyObjOTM->obligations->required_access = true;
								} else{
									$addUpdatePropertyObjOTM->obligations->required_access = false;
								}
							}
							if (!empty($rights_of_way)) {
								if ($rights_of_way == 1) {
									$addUpdatePropertyObjOTM->obligations->rights_of_way = true;
								} else{
									$addUpdatePropertyObjOTM->obligations->rights_of_way = false;
								}
							}





							if ($snd_rightmove) {

								$rightmoveMsg = AddUpdatePropertyRightMove(json_encode($addUpdatePropertyObjRM));

								//echo json_encode($addUpdatePropertyObjRM);

								

								//echo $rightmoveMsg;

								//$returnMessage = '<td><p class="error">'.$rightmoveMsg.'</p></td>';
							
								if (array_key_exists("success",$rightmoveMsg) == false){
									$returnMessage = '<td><p class="error">lalala'.$rightmoveMsg['message'].'<br>&nbsp;<br>Error path: '.$rightmoveMsg['errors'][0]['path'].'<br> ('.$rightmoveMsg.')</p></td>';
								}
									
								if (array_key_exists("success",$rightmoveMsg) ==  true){
									$returnMessage = '<td><p class="success">'.$rtn_string.' RightMove Upload status: '.$rightmoveMsg['message'].'<br>&nbsp;<br>View RightMove Listing <a href="'.$rightmoveMsg['property']['rightmove_url'].'" target="_blank">here</a></p></td>';
									
								}
							}


							if ($snd_onthemarket) {

								

								$onthemarketMsg = AddUpdatePropertyOnTheMarket(json_encode($addUpdatePropertyObjOTM));


								$OTMMsg = json_encode($onthemarketMsg);

								//echo $OTMMsg;
							
								if ($onthemarketMsg['success'] == false){
									$returnMessage = '<td><p class="error">'.$onthemarketMsg['message'].'<br>&nbsp;<br>'.$onthemarketMsg['errors'][0]['error_description'].'</p></td>';
								}
									
								if ($onthemarketMsg['success'] == true){
									$returnMessage = '<td><p class="success">'.$onthemarketMsg['message'].'<br>&nbsp;<br>View OnTheMarket Listing <a href="'.$onthemarketMsg['property']['portal_url'].'" target="_blank">here</a></p></td>';
								}



							}

							if ($snd_pezi) {
								$onthemarketMsg = AddUpdatePropertyPAPI(json_encode($addUpdatePropertyObjPezi));

								//print_r($addUpdatePropertyObjOTM);

								$OTMMsg = json_encode($onthemarketMsg);

								//echo $OTMMsg;

								//echo "123(" . $OTMMsg['portal_url'] . ")<br>" . print_r($OTMMsg, true) ."<br>";
							
								if ($OTMMsg['success'] == false){
									$returnMessage = '<td><p class="error"><span>Error</span>'.$OTMMsg['error'].'</p></td>';
								}
									
								if ($OTMMsg['success'] == true){
									$returnMessage = '<td><p class="success"><span>Success</span>View Pezy Listing <a href="'.$OTMMsg['portal_url'].'" target="_blank">here</a></p></td>';
								}
							}

							if ($snd_boomin) {

								
								if ($p_enabled == 1){
								
									$boominMsg = AddUpdatePropertyBoomin(json_encode($addUpdatePropertyObjBoomin));
									//print_r($addUpdatePropertyObjBoomin);

								} else{

									$deleteUpdatePropertyBoomin->listing_reference = $ref_num;
								    $deleteUpdatePropertyBoomin->network->network_id = $boomin_network_id;
						    		$deleteUpdatePropertyBoomin->branch->branch_id = $c_boomin_ref;

						    		$deleteUpdatePropertyBoomin->branch->channel = $rm_channel;

						    		$deleteUpdatePropertyBoomin->property->removal_reason = 11;

						    		$deleteUpdatePropertyBoomin->property->agent_ref = $ref_num;

						    		$rmv_date = (string)date("d-m-Y H:m:s");

						    		$deleteUpdatePropertyBoomin->property->transaction_date = $rmv_date;

									$boominMsg = RemovePropertyBoomin(json_encode($deleteUpdatePropertyBoomin));

									//print_r($deleteUpdatePropertyBoomin);

								}

								

								

								$BMsg = json_encode($boominMsg);

								//$BMsg = $BMsg;

								//print_r($BMsg);

								//echo "<h2>" .$boominMsg['errors'][0]['error_description']. "..</h2>";

								if ($boominMsg['success'] == false){
									$returnMessage = '<td><p class="error">'.$boominMsg['message'].'<br>&nbsp;<br>'.$boominMsg['errors'][0]['error_description'].'</p></td>';
								}
									
								if ($boominMsg['success'] == true){
									$returnMessage = '<td><p class="success">'.$boominMsg['message'].'<br>&nbsp;<br>View Boomin Listing <a href="'.$boominMsg['property']['rightmove_url'].'" target="_blank">here</a></p></td>';
								}
							
								/*
								if ($BMsg['errors'] == true){
									$returnMessage = '<td><p class="error">'.$BMsg['message'].'<br>&nbsp;<br>'.$BMsg['errors'][0]['error_description'].'</p></td>';
								} else if ($BMsg['success'] == true){
									$returnMessage = '<td><p class="success">'.$BMsg['message'].'<br>&nbsp;<br>View Boomin Listing <a href="'.$BMsg['property']['portal_url'].'" target="_blank">here</a></p></td>';
								}
								*/



							}



					}




				
			}

		}
	}
}


?>

<?php 

/*

<script type="text/javascript">
var geocoder = new google.maps.Geocoder();

function geocodePosition(pos) {
  geocoder.geocode({
    latLng: pos
  }, function(responses) {
    if (responses && responses.length > 0) {
      updateMarkerAddress(responses[0].formatted_address);
    } else {
      updateMarkerAddress('Cannot determine address at this location.');
    }
  });
}

function updateMarkerStatus(str) {

}

function updateMarkerPosition(latLng) {


  $("[name=lat]").val(latLng.lat());
  $("[name=lng]").val(latLng.lng());
}

function updateMarkerAddress(str) {

}



function initialize() {

  var gm_lat = $("[name=lat]").val();
  var gm_lng = $("[name=lng]").val();

  if (gm_lat == "" || gm_lng == ""){
		gm_lat = "51.546447";
  		gm_lng = "-0.157002";
  }


  //var latLng = new google.maps.LatLng(51.50254153468575, -0.12138085937499454);
  var latLng = new google.maps.LatLng(gm_lat, gm_lng);
  var map = new google.maps.Map(document.getElementById('mapCanvas'), {
    zoom: 15,
    center: latLng,
    mapTypeId: google.maps.MapTypeId.ROADMAP
  });
  var marker = new google.maps.Marker({
    position: latLng,
    title: 'Point A',
    map: map,
    draggable: true
  });

  // Update current position info.
  //updateMarkerPosition(latLng);
  geocodePosition(latLng);

  // Add dragging event listeners.
  google.maps.event.addListener(marker, 'dragstart', function() {
    updateMarkerAddress('Dragging...');
  });

  google.maps.event.addListener(marker, 'drag', function() {
    updateMarkerStatus('Dragging...');
    updateMarkerPosition(marker.getPosition());
  });

  google.maps.event.addListener(marker, 'dragend', function() {
    updateMarkerStatus('Drag ended');
    geocodePosition(marker.getPosition());
  });
}

// Onload handler to fire off the app.
google.maps.event.addDomListener(window, 'load', initialize);
</script>

*/ ?>


<form  action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>"  method="post" enctype="multipart/form-data" id="property-form">
	<input type="hidden" name="id" value="<?php echo $id; ?>"/>
	<table class="form-table list-table ind-prop-table">
		<tr>
			<td>
				<table>
					<tr>
						<td>
							<p><strong>Listing Type<?php //echo $listing_type; ?>:</strong></p>
						</td>
						<td <?php if ($c_sales == 0 || $c_lettings == 0){ echo 'class="grey-tr"'; } ?>>
							<select name="listing_type" <?php if ($c_sales == 0 || $c_lettings == 0){ echo 'disabled="true"'; } ?>>

								<?php if ($c_sales == 1 && $c_lettings == 1){ ?>
				                    <option value="">-- Please select --</option>
				                    <option <?php if ($listing_type == "Sales") { echo "selected";} ?> value="Sales">Sales</option>
				                    <option <?php if ($listing_type == "Lettings") { echo "selected";} ?> value="Lettings">Lettings</option>
				                <?php } else if ($c_sales == 0 || $c_lettings == 0) {  ?>
				                    <option <?php if ($listing_type == "Sales" || ($listing_type == "" && $c_sales == 1)) { echo "selected";} ?> value="Sales">Sales</option>
				                    <option <?php if ($listing_type == "Lettings" || ($listing_type == "" && $c_lettings == 1)) { echo "selected";} ?> value="Lettings">Lettings</option>
				                <?php } ?>

		                   	</select>
						</td>
					</tr>
					<tr>
						<td colspan="2">
							<h3>Property Details</h3>
						</td>
					</tr>
					<?php if ($item_url != ""){ ?>
					<tr>
						<td>
							<p><strong>Preview:</strong></p>
						</td>
						<td>
							<p><a href="/naylius/property-listings/<?php echo $item_url;?>" target="_blank"> <?php echo $item_url;?> </a></p>
						</td>
					</tr>
					<?php } ?>
					<tr>
						<td>
							<p><strong>Enabled:</strong></p>
						</td>
						<td>
							<p><input type="checkbox" id="p_enabled" name="p_enabled" <?php if ($p_enabled == 1) { echo "checked"; } ?> ></p>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Property Number:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="propertynumber" value="<?php echo $propertynumber; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Meta Title:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="meta_title" value="<?php echo $meta_title; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Property Name:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="propertyname" value="<?php echo $propertyname; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Reference Number:</strong></p>
						</td>
						<td>
							<input maxlength="160" class="input-disabled" style="width: 140px !important;" type="text" name="referencenumber" value="<?php echo $referencenumber; ?>"/> - 
							<input maxlength="160" style="width: 70px !important;" type="text" name="referencene_ext" value="<?php echo $referencene_ext; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Headline:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="headline" value="<?php echo $headline; ?>"/>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td>
				<table>
					<tr>
						<td colspan="2">
							<h3>Location</h3>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Road Name:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="roadname" value="<?php echo $roadname; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Address:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="address" value="<?php echo $address; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Area:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="area" value="<?php echo $area; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>City:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="city" value="<?php echo $city; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Postcode:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="postcode" value="<?php echo $postcode; ?>"/>
						</td>
					</tr>
					<tr style="display: none;">
						<td colspan="2">
						<p style="font-size: 0.9em;">Note: Please drag the map marker to pinpoint the property Lat and Long. Alternatively use the Lat and Long fields below to manually input this data.</p>

						<div id="mapCanvas1" class="map1" style="height: 200px; width: 100%;"></div>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Lat:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="lat"  style="width: 140px !important;" value="<?php echo $lat; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Long:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="lng"  style="width: 140px !important;" value="<?php echo $lng; ?>"/>
						</td>
					</tr>
				</table>
			</td>
		</tr>

		<tr>
			<td>
				<table>
					<tr>
						<td colspan="2">
							<h3>Property</h3>
						</td>
					</tr>

<?php /*

		$heating = trim($_POST['heating']);
		$sewerage = trim($_POST['sewerage']);
		$water = trim($_POST['water']);
		$electricity = trim($_POST['electricity']);
		$broadband = trim($_POST['broadband']);
		$flooded = trim($_POST['flooded']);
		$sources_of_flooding = trim($_POST['sources_of_flooding']);
		$flood_defences = trim($_POST['flood_defences']);
		$listed = trim($_POST['listed']);
		$restrictions = trim($_POST['restrictions']);
		$required_access = trim($_POST['required_access']);
		$rights_of_way = trim($_POST['rights_of_way']);

*/ ?>


					<tr>
						<td style="vertical-align: top;">
							<p><strong>Heating:</strong></p>
						</td>
						<td>
							<?php $heating1 = explode(',', $heating); ?>
							<p style="font-size: 0.9em;">Note: Hold Ctrl to select multiple / deselect.</p>
							<select is="heating" name="heating[]" style="width: 350px !important; height: 200px !important;" multiple="multiple">

								<?php  /*
			                    <option <?php if (in_array("Air Conditioning", $heating1)) { echo "selected";} ?> value="Air Conditioning">Air Conditioning</option>
			                    <option <?php if (in_array("Central", $heating1)) { echo "selected";} ?> value="Central">Central</option>
			                    <option <?php if (in_array("Double Glazing", $heating1)) { echo "selected";} ?> value="Double Glazing">Double Glazing</option>
			                    <option <?php if (in_array("Eco-Friendly", $heating1)) { echo "selected";} ?> value="Eco-Friendly">Eco-Friendly</option>
			                    <option <?php if (in_array("Electric", $heating1)) { echo "selected";} ?> value="Electric">Electric</option>
			                    <option <?php if (in_array("Gas", $heating1)) { echo "selected";} ?> value="Gas">Gas</option>
			                    <option <?php if (in_array("Gas Central", $heating1)) { echo "selected";} ?> value="Gas Central">Gas Central</option>
			                    <option <?php if (in_array("Night Storage", $heating1)) { echo "selected";} ?> value="Night Storage">Night Storage</option>
			                    <option <?php if (in_array("Oil", $heating1)) { echo "selected";} ?> value="Oil">Oil</option>
			                    <option <?php if (in_array("Solar", $heating1)) { echo "selected";} ?> value="Solar">Solar</option>
			                    <option <?php if (in_array("Solar Water", $heating1)) { echo "selected";} ?> value="Solar Water">Solar Water</option>
			                    <option <?php if (in_array("Under Floor", $heating1)) { echo "selected";} ?> value="Under Floor">Under Floor</option>
			                    <option <?php if (in_array("Wood Burner", $heating1)) { echo "selected";} ?> value="Wood Burner">Wood Burner</option>
			                    <option <?php if (in_array("Open Fire", $heating1)) { echo "selected";} ?> value="Open Fire">Open Fire</option>
			                    <option <?php if (in_array("Biomass Boiler", $heating1)) { echo "selected";} ?> value="Biomass Boiler">Biomass Boiler</option>
			                    <option <?php if (in_array("Ground Source Heat Pump", $heating1)) { echo "selected";} ?> value="Ground Source Heat Pump">Ground Source Heat Pump</option>
			                    <option <?php if (in_array("Air Source Heat Pump", $heating1)) { echo "selected";} ?> value="Air Source Heat Pump">Air Source Heat Pump</option>
			                    <option <?php if (in_array("Solar Photovoltaic Thermal", $heating1)) { echo "selected";} ?> value="Solar Photovoltaic Thermal">Solar Photovoltaic Thermal</option>
			                    <option <?php if (in_array("Underfloor Heating", $heating1)) { echo "selected";} ?> value="Underfloor Heating">Underfloor Heating</option>
			                    <option <?php if (in_array("Solar Thermal", $heating1)) { echo "selected";} ?> value="Solar Thermal">Solar Thermal</option>
			                    */ ?>

			                    	<option <?php if (in_array("Biomass Boiler", $heating1)) { echo "selected";} ?> value="Biomass Boiler">Biomass Boiler</option>
						<option <?php if (in_array("Communal", $heating1)) { echo "selected";} ?> value="Communal">Communal</option>
						<option <?php if (in_array("Electric Mains", $heating1)) { echo "selected";} ?> value="Electric Mains">Electric Mains</option>
						<option <?php if (in_array("Electric Room Heaters", $heating1)) { echo "selected";} ?> value="Electric Room Heaters">Electric Room Heaters</option>
						<option <?php if (in_array("Gas Mains", $heating1)) { echo "selected";} ?> value="Gas Mains">Gas Mains</option>
						<option <?php if (in_array("Heat Pump Air Source", $heating1)) { echo "selected";} ?> value="Heat Pump Air Source">Heat Pump Air Source</option>
						<option <?php if (in_array("Heat Pump Ground Source", $heating1)) { echo "selected";} ?> value="Heat Pump Ground Source">Heat Pump Ground Source</option>
						<option <?php if (in_array("LPG", $heating1)) { echo "selected";} ?> value="LPG">LPG</option>
						<option <?php if (in_array("Night Storage Heaters", $heating1)) { echo "selected";} ?> value="Night Storage Heaters">Night Storage Heaters</option>
						<option <?php if (in_array("Oil", $heating1)) { echo "selected";} ?> value="Oil">Oil</option>
						<option <?php if (in_array("Other", $heating1)) { echo "selected";} ?> value="Other">Other</option>
						<option <?php if (in_array("Solar Panels", $heating1)) { echo "selected";} ?> value="Solar Panels">Solar Panels</option>
						<option <?php if (in_array("Solar Photovoltaic Thermal", $heating1)) { echo "selected";} ?> value="Solar Photovoltaic Thermal">Solar Photovoltaic Thermal</option>
						<option <?php if (in_array("Solar Thermal", $heating1)) { echo "selected";} ?> value="Solar Thermal">Solar Thermal</option>
						<option <?php if (in_array("Under Floor Heating", $heating1)) { echo "selected";} ?> value="Under Floor Heating">Under Floor Heating</option>
						<option <?php if (in_array("Wood Burner Open Fire", $heating1)) { echo "selected";} ?> value="Wood Burner Open Fire">Wood Burner Open Fire</option>
			                </select>
						</td>
					</tr> 
					<tr>
						<td style="vertical-align: top;">
							<p><strong>Sewerage:</strong></p>
						</td>
						<td>
							<?php $sewerage1 = explode(',', $sewerage); ?>
							<p style="font-size: 0.9em;">Note: Hold Ctrl to select multiple / deselect.</p>
							<select is="sewerage" name="sewerage[]" style="width: 350px !important; height: 100px !important;" multiple="multiple">
							<option <?php if (in_array("Mains", $sewerage1)) { echo "selected";} ?> value="Mains">Mains</option>
							<option <?php if (in_array("Septic Tank", $sewerage1)) { echo "selected";} ?> value="Septic Tank">Septic Tank</option>
							<option <?php if (in_array("Cesspit", $sewerage1)) { echo "selected";} ?> value="Cesspit">Cesspit</option>
							<option <?php if (in_array("Cesspool", $sewerage1)) { echo "selected";} ?> value="Cesspool">Cesspool</option>
			                   <!-- <option value="">-- Please select --</option>
			                    <option <?php // if ($sewerage == "Mains Supply") { echo "selected";} ?> value="Mains Supply">Mains Supply</option>
			                    <option <?php // if ($sewerage == "Private Supply") { echo "selected";} ?> value="Private Supply">Private Supply</option>-->
			                </select>
						</td>
					</tr> 
					<tr>
						<td style="vertical-align: top;">
							<p><strong>Water:</strong></p>
						</td>
						<td>
							<?php $water1 = explode(',', $water); ?>
							<p style="font-size: 0.9em;">Note: Hold Ctrl to select multiple / deselect.</p>
							<select is="water" name="water[]" style="width: 350px !important; height: 120px !important;" multiple="multiple">
							<option <?php if (in_array("Mains", $water1)) { echo "selected";} ?> value="Mains">Mains</option>
							<option <?php if (in_array("Private Well", $water1)) { echo "selected";} ?> value="Private Well">Private Well</option>
							<option <?php if (in_array("Private Spring", $water1)) { echo "selected";} ?> value="Private Spring">Private Spring</option>
							<option <?php if (in_array("Private Borehole", $water1)) { echo "selected";} ?> value="Private Borehole">Private Borehole</option>
							<option <?php if (in_array("Private Stream", $water1)) { echo "selected";} ?> value="Private Stream">Private Stream</option>

								<!--
			                    <option value="">-- Please select --</option>
			                    <option <?php// if ($water == "Mains Supply") { echo "selected";} ?> value="Mains Supply">Mains Supply</option>
			                    <option <?php// if ($water == "Private Supply") { echo "selected";} ?> value="Private Supply">Private Supply</option> -->
			                </select>
						</td>
					</tr> 
					<tr>
						<td style="vertical-align: top;">
							<p><strong>Electricity:</strong></p>
						</td>
						<td>
							<?php $electricity1 = explode(',', $electricity); ?>
							<p style="font-size: 0.9em;">Note: Hold Ctrl to select multiple / deselect.</p>
							<select is="electricity" name="electricity[]" style="width: 350px !important; height: 120px !important;" multiple="multiple">
							<option <?php if (in_array("Mains Supply", $electricity1)) { echo "selected";} ?> value="Mains Supply">Mains Supply</option>
							<option <?php if (in_array("Private Supply", $electricity1)) { echo "selected";} ?> value="Private Supply">Private Supply</option>
							<option <?php if (in_array("Solar PV Panels", $electricity1)) { echo "selected";} ?> value="Solar PV Panels">Solar PV Panels</option>
							<option <?php if (in_array("Wind Turbine", $electricity1)) { echo "selected";} ?> value="Wind Turbine">Wind Turbine</option>
							<option <?php if (in_array("Generator", $electricity1)) { echo "selected";} ?> value="Generator">Generator</option>
							
								<!--
									<select name="electricity" style="width: 250px !important;">
			                    <option value="">-- Please select --</option>
			                    <option <?php// if ($electricity == "Mains Supply") { echo "selected";} ?> value="Mains Supply">Mains Supply</option>
			                    <option <?php// if ($electricity == "Private Supply") { echo "selected";} ?> value="Private Supply">Private Supply</option>
			                    <option <?php// if ($electricity == "Wind Turbine") { echo "selected";} ?> value="Wind Turbine">Wind Turbine</option>
			                    <option <?php// if ($electricity == "Solar PV Panels") { echo "selected";} ?> value="Solar PV Panels">Solar PV Panels</option>

			            -->
			                </select>
						</td>
					</tr> 
					<tr>
						<td style="vertical-align: top;">
							<p><strong>Broadband:</strong></p>
						</td>
						<td>
							<?php $broadband1 = explode(',', $broadband); ?>
							<p style="font-size: 0.9em;">Note: Hold Ctrl to select multiple / deselect.</p>
							<select name="broadband[]"  style="width: 350px !important; height: 100px !important;"  multiple="multiple">
			                    
			                    <option <?php if (in_array("Copper Wire", $broadband1)) { echo "selected";} ?> value="Copper Wire">Copper Wire</option>
			                    <option <?php if (in_array("Cable", $broadband1)) { echo "selected";} ?> value="Cable">Cable</option>
			                    <option <?php if (in_array("Fibre to Cabinet", $broadband1)) { echo "selected";} ?> value="Fibre to Cabinet">Fibre to Cabinet</option>
			                    <option <?php if (in_array("Fibre to the Premises", $broadband1)) { echo "selected";} ?> value="Fibre to the Premises">Fibre to the Premises</option>
			                </select>
						</td>
					</tr> 

					<tr>
						<td>
							<p><strong>Flooded In The Last Five Years:</strong></p>
						</td>
						<td>
							<select name="flooded" style="width: 250px !important;">
			                    <option <?php if ($flooded == 1) { echo "selected";} ?> value="1">Yes</option>
			                    <option <?php if ($flooded == 0) { echo "selected";} ?> value="0">No</option>
			                </select>
						</td>
					</tr> 
					<tr>
						<td style="vertical-align: top;">
							<p><strong>Sources of Flooding:</strong></p>
						</td>
						<td>
							<?php $sources_of_flooding1 = explode(',', $sources_of_flooding); ?>
							<p style="font-size: 0.9em;">Note: Hold Ctrl to select multiple / deselect.</p>
							<select name="sources_of_flooding[]"  style="width: 350px !important; height: 140px !important;"  multiple="multiple">
			                    <option <?php if (in_array("River", $sources_of_flooding1)) { echo "selected";} ?> value="River">River</option>
			                    <option <?php if (in_array("Sea", $sources_of_flooding1)) { echo "selected";} ?> value="Sea">Sea</option>
			                    <option <?php if (in_array("Groundwater", $sources_of_flooding1)) { echo "selected";} ?> value="Groundwater">Groundwater</option>
			                    <option <?php if (in_array("Lake", $sources_of_flooding1)) { echo "selected";} ?> value="Lake">Lake</option>
			                    <option <?php if (in_array("Reservoir", $sources_of_flooding1)) { echo "selected";} ?> value="Reservoir">Reservoir</option>
			                    <option <?php if (in_array("Other", $sources_of_flooding1)) { echo "selected";} ?> value="Other">Other</option>
			                </select>
						</td>
					</tr> 
					<tr>
						<td>
							<p><strong>Flood Defences:</strong></p>
						</td>
						<td>
							<select name="flood_defences" style="width: 250px !important;">
			                    <option <?php if ($flood_defences == 1) { echo "selected";} ?> value="1">Yes</option>
			                    <option <?php if ($flood_defences == 0) { echo "selected";} ?> value="0">No</option>
			                </select>
						</td>
					</tr> 
					<tr>
						<td>
							<p><strong>Listed:</strong></p>
						</td>
						<td>
							<select name="listed" style="width: 250px !important;">
			                    <option <?php if ($listed == 1) { echo "selected";} ?> value="1">Yes</option>
			                    <option <?php if ($listed == 0) { echo "selected";} ?> value="0">No</option>
			                </select>
						</td>
					</tr> 
					<tr>
						<td>
							<p><strong>Restrictions:</strong></p>
						</td>
						<td>
							<select name="restrictions" style="width: 250px !important;">
			                    <option <?php if ($restrictions == 1) { echo "selected";} ?> value="1">Yes</option>
			                    <option <?php if ($restrictions == 0) { echo "selected";} ?> value="0">No</option>
			                </select>
						</td>
					</tr> 
					<tr>
						<td>
							<p><strong>Required Access:</strong></p>
						</td>
						<td>
							<select name="required_access" style="width: 250px !important;">
			                    <option <?php if ($required_access == 1) { echo "selected";} ?> value="1">Yes</option>
			                    <option <?php if ($required_access == 0) { echo "selected";} ?> value="0">No</option>
			                </select>
						</td>
					</tr> 
					<tr>
						<td>
							<p><strong>Rights of Way:</strong></p>
						</td>
						<td>
							<select name="rights_of_way" style="width: 250px !important;">
			                    <option <?php if ($rights_of_way == 1) { echo "selected";} ?> value="1">Yes</option>
			                    <option <?php if ($rights_of_way == 0) { echo "selected";} ?> value="0">No</option>
			                </select>
						</td>
					</tr> 

					
					<tr>
						<td>
							<p><strong>Utilities</strong></p>
						</td>
						<td>
							<input maxlength="500" type="text" name="utilities" value="<?php echo $utilities; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Term</strong></p>
						</td>
						<td>
							<input maxlength="500" type="text" name="term" value="<?php echo $term; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Available from</strong></p>
						</td>
						<td>
							<input maxlength="300" type="text" name="available_from" value="<?php echo $available_from; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Construction</strong></p>
						</td>
						<td>
							<input maxlength="300" type="text" name="construction" value="<?php echo $construction; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Furnished:</strong></p>
						</td>
						<td>
							<select name="furnished" style="width: 250px !important;">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($furnished == "Furnished") { echo "selected";} ?> value="Furnished">Furnished</option>
			                    <option <?php if ($furnished == "Unfurnished") { echo "selected";} ?> value="Unfurnished">Unfurnished</option>
			                    <option <?php if ($furnished == "Part Furnished") { echo "selected";} ?> value="Part Furnished">Part Furnished</option>
			                </select>
						</td>
					</tr> 
					<tr>
						<td>
							<p><strong>Tenure:</strong></p>
						</td>
						<td>
							<select name="tenure" style="width: 250px !important;">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($tenure == "Feudal") { echo "selected";} ?> value="Feudal">Feudal</option>
			                    <option <?php if ($tenure == "Freehold") { echo "selected";} ?> value="Freehold">Freehold</option>
			                    <option <?php if ($tenure == "Leasehold") { echo "selected";} ?> value="Leasehold">Leasehold</option>
			                    <option <?php if ($tenure == "Share of Freehold") { echo "selected";} ?> value="Share of Freehold">Share of Freehold</option>
			                 
			                </select>
						</td>
					</tr> 
					<tr>
						<td>
							<p><strong>Council Tax Band :</strong></p>
						</td>
						<td>
							<select name="council_tax_band" style="width: 250px !important;">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($council_tax_band == "A") { echo "selected";} ?> value="A">A</option>
			                    <option <?php if ($council_tax_band == "B") { echo "selected";} ?> value="B">B</option>
			                    <option <?php if ($council_tax_band == "C") { echo "selected";} ?> value="C">C</option>
			                    <option <?php if ($council_tax_band == "D") { echo "selected";} ?> value="D">D</option>
			                    <option <?php if ($council_tax_band == "E") { echo "selected";} ?> value="E">E</option>
			                    <option <?php if ($council_tax_band == "F") { echo "selected";} ?> value="F">F</option>
			                    <option <?php if ($council_tax_band == "G") { echo "selected";} ?> value="G">G</option>
			                    <option <?php if ($council_tax_band == "H") { echo "selected";} ?> value="H">H</option>
			                    <option <?php if ($council_tax_band == "I") { echo "selected";} ?> value="I">I</option>
			                 
			                </select>
						</td>
					</tr>
					<tr style="display: none;">

						<td>
							<p><strong>Price Qualifier</strong></p>
						</td>
						<td>
							<select name="price_qualifier"  style="width: 250px !important;">
				                    <option value="">-- Please select --</option>
				                    <option <?php if ($price_qualifier == "Fixed Price") { echo "selected";} ?> value="Fixed Price">Fixed Price</option>
				                    <option <?php if ($price_qualifier == "From") { echo "selected";} ?> value="From">From</option>
				                    <option <?php if ($price_qualifier == "Guide Price") { echo "selected";} ?> value="Guide Price">Guide Price</option>
				                    <option <?php if ($price_qualifier == "Non Quoting") { echo "selected";} ?> value="Non Quoting">Non Quoting</option>
				                    <option <?php if ($price_qualifier == "Offers in the region of") { echo "selected";} ?> value="Offers in the region of">Offers in the region of</option>
				                    <option <?php if ($price_qualifier == "Offers Over") { echo "selected";} ?> value="Offers Over">Offers Over</option>
				                    <option <?php if ($price_qualifier == "Price on Application") { echo "selected";} ?> value="Price on Application">Price on Application</option>
				                    <option <?php if ($price_qualifier == "Sale by Tender") { echo "selected";} ?> value="Sale by Tender">Sale by Tender</option>
		                   	</select>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Service Charge</strong><span class="lettings-typeofoffer1"> (Per Year)</span><strong></strong></p>
						</td>
						<td>
							£&nbsp;<input maxlength="160" type="number" name="service_charge" style="width: 140px !important;" step=".01" value="<?php echo $service_charge; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Ground Rent</strong><span class="lettings-typeofoffer"> (Per Week)</span><strong></strong></p>
						</td>
						<td>
							£&nbsp;<input maxlength="160" type="number" name="ground_rent" style="width: 140px !important;" step=".01" value="<?php echo $ground_rent; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Ground Rent Review Period</strong><span class="lettings-typeofoffer1"> (Years)</span><strong></strong></p>
						</td>
						<td>
							<input maxlength="160" type="number" name="review_period" style="width: 140px !important;" value="<?php echo $review_period; ?>"/>&nbsp;between reviews
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Ground Rent % Increase</strong><span class="lettings-typeofoffer1"></span><strong></strong></p>
						</td>
						<td>
							<input maxlength="160" type="number" name="percentage_increase" style="width: 140px !important;" value="<?php echo $percentage_increase; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Shared Ownership (Leasehold Only - Maximum 99%) </strong><span class="lettings-typeofoffer"> Per Week</span><strong></strong></p>
						</td>
						<td>
							<input maxlength="160" type="number" max="99" name="shared_ownership" style="width: 140px !important;" value="<?php echo $shared_ownership; ?>"/>&nbsp;% being sold
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>Leasehold Years Remaining (Leasehold Only) </strong><span class="lettings-typeofoffer1"> (Years)</span><strong></strong></p>
						</td>
						<td>
							<input maxlength="160" type="number" name="years_remaining" style="width: 140px !important;" value="<?php echo $years_remaining; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Deposit</strong><span class="lettings-typeofoffer1"> </span><strong></strong></p>
						</td>
						<td>
							£&nbsp;<input maxlength="160" type="number" name="deposit" style="width: 140px !important;" step=".01" value="<?php echo $deposit; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Price</strong><span class="lettings-typeofoffer"> (Per Week)</span><strong>:</strong></p>
						</td>
						<td>
							£&nbsp;<input maxlength="160" type="number" name="price" style="width: 140px !important;" value="<?php echo $price; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Display Price:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="displayprice" style="width: 140px !important;" value="<?php echo $displayprice; ?>"/>
						</td>
					</tr>
					<tr class="lettings-typeofoffer">
						<td>
							<p><strong>Display Price</strong> (Monthly)<strong>:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="text" name="displaypricemonth" style="width: 140px !important;" value="<?php echo $displaypricemonth; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Property Type:</strong></p>
						</td>
						<td>
							<select name="propertytype">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($propertytype == "Flat") { echo "selected";} ?> value="Flat">Flat</option>
			                    <option <?php if ($propertytype == "Triplex") { echo "selected";} ?> value="Triplex">Triplex</option>
			                    <option <?php if ($propertytype == "Duplex") { echo "selected";} ?> value="Duplex">Duplex</option>
			                    <option <?php if ($propertytype == "Maisonette") { echo "selected";} ?> value="Maisonette">Maisonette</option>
			                    <option <?php if ($propertytype == "Garden Flat") { echo "selected";} ?> value="Garden Flat">Garden Flat</option>
			                    <option <?php if ($propertytype == "House") { echo "selected";} ?> value="House">House</option>
			                    <option <?php if ($propertytype == "Town House") { echo "selected";} ?> value="Town House">Town House</option>
			                    <option <?php if ($propertytype == "Semi Detached House") { echo "selected";} ?> value="Semi Detached House">Semi Detached House</option>
			                    <option <?php if ($propertytype == "Mews House") { echo "selected";} ?> value="Mews House">Mews House</option>
			                    <option <?php if ($propertytype == "Canal House Boat") { echo "selected";} ?> value="Canal House Boat">Canal House Boat</option>
			                    <option <?php if ($propertytype == "Studio") { echo "selected";} ?> value="Studio">Studio</option>
			                    <option <?php if ($propertytype == "Office") { echo "selected";} ?> value="Office">Office</option>


			                    
			                    
			                </select>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Status:</strong></p>
						</td>
						<td>
							<select name="typeofoffer">
			                    <option value="">-- Please select --</option>
			                    <option class="sales-typeofoffer" <?php if ($typeofoffer == "Available") { echo "selected";} ?> value="Available">Available</option>
			                    <option class="sales-typeofoffer" <?php if ($typeofoffer == "SSTC") { echo "selected";} ?> value="SSTC">SSTC</option>
			                    <option class="sales-typeofoffer" <?php if ($typeofoffer == "Under Offer") { echo "selected";} ?> value="Under Offer">Under Offer</option>
			                    <option class="sales-typeofoffer" <?php if ($typeofoffer == "Reserved") { echo "selected";} ?> value="Reserved">Reserved</option>
			                    <option class="sales-typeofoffer" <?php if ($typeofoffer == "Sold") { echo "selected";} ?> value="Sold">Sold</option>
			                    <option class="sales-typeofoffer" <?php if ($typeofoffer == "New Instruction") { echo "selected";} ?> value="New Instruction">New Instruction</option>
			                    <option class="sales-typeofoffer" <?php if ($typeofoffer == "Price Amended") { echo "selected";} ?> value="Price Amended">Price Amended</option>

			                    <option class="lettings-typeofoffer" <?php if ($typeofoffer == "To Let") { echo "selected";} ?> value="To Let">To Let</option>
			                    <option class="lettings-typeofoffer" <?php if ($typeofoffer == "New") { echo "selected";} ?> value="New">New</option>
			                    <option class="lettings-typeofoffer" <?php if ($typeofoffer == "Under Offer") { echo "selected";} ?> value="Under Offer">Under Offer</option>
			                    <option class="lettings-typeofoffer" <?php if ($typeofoffer == "Let") { echo "selected";} ?> value="Let">Let</option>
			                </select>
						</td>
					</tr>

					<!-- -->
					<tr>
						<td>
							<p><strong>Bedroom:</strong></p>
						</td>
						<td>
							<select name="bedrooms">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($bedrooms == "Studio") { echo "selected";} ?> value="Studio">Studio</option>
			                    <option <?php if ($bedrooms == "1 Bedroom") { echo "selected";} ?> value="1 Bedroom">1 Bedroom</option>
			                    <option <?php if ($bedrooms == "2 Bedrooms") { echo "selected";} ?> value="2 Bedrooms">2 Bedrooms</option>
			                    <option <?php if ($bedrooms == "3 Bedrooms") { echo "selected";} ?> value="3 Bedrooms">3 Bedrooms</option>
			                    <option <?php if ($bedrooms == "4 Bedrooms") { echo "selected";} ?> value="4 Bedrooms">4 Bedrooms</option>
			                    <option <?php if ($bedrooms == "5 Bedrooms") { echo "selected";} ?> value="5 Bedrooms">5 Bedrooms</option>
			                    <option <?php if ($bedrooms == "6 Bedrooms") { echo "selected";} ?> value="6 Bedrooms">6 Bedrooms</option>
			                    <option <?php if ($bedrooms == "Room") { echo "selected";} ?> value="Room">Room</option>
			                </select>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>Bathroom:</strong></p>
						</td>
						<td>
							<select name="bathrooms">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($bathrooms == "1 Bathroom") { echo "selected";} ?> value="1 Bathroom">1 Bathroom</option>
			                    <option <?php if ($bathrooms == "2 Bathrooms") { echo "selected";} ?> value="2 Bathrooms">2 Bathrooms</option>
			                    <option <?php if ($bathrooms == "3 Bathrooms") { echo "selected";} ?> value="3 Bathrooms">3 Bathrooms</option>
			                    <option <?php if ($bathrooms == "4 Bathrooms") { echo "selected";} ?> value="4 Bathrooms">4 Bathrooms</option>
			                    <option <?php if ($bathrooms == "5 Bathrooms") { echo "selected";} ?> value="5 Bathrooms">5 Bathrooms</option>

			                    <option <?php if ($bathrooms == "Shower Room") { echo "selected";} ?> value="Shower Room">Shower Room</option>
			                    <option <?php if ($bathrooms == "Large Shower Room") { echo "selected";} ?> value="Large Shower Room">Large Shower Room</option>
			                    <option <?php if ($bathrooms == "En-suite Shower") { echo "selected";} ?> value="En-suite Shower">En-suite Shower</option>
			                </select>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>Receptions:</strong></p>
						</td>
						<td>
							<select name="receptions">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($receptions == "No") { echo "selected";} ?> value="No">No</option>
			                    <option <?php if ($receptions == "1 Reception") { echo "selected";} ?> value="1 Reception">1 Reception</option>
			                    <option <?php if ($receptions == "2 Receptions") { echo "selected";} ?> value="2 Receptions">2 Receptions</option>
			                    <option <?php if ($receptions == "3 Receptions") { echo "selected";} ?> value="3 Receptions">3 Receptions</option>
			                    <option <?php if ($receptions == "4 Receptions") { echo "selected";} ?> value="4 Receptions">4 Receptions</option>
			                    <option <?php if ($receptions == "5 Receptions") { echo "selected";} ?> value="5 Receptions">5 Receptions</option>
			                </select>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>Dining Room:</strong></p>
						</td>
						<td>
							<select name="diningrooms">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($diningrooms == "No") { echo "selected";} ?> value="No">No</option>
			                    <option <?php if ($diningrooms == "1 Dining Room") { echo "selected";} ?> value="1 Dining Room">1 Dining Room</option>
			                    <option <?php if ($diningrooms == "2 Dining Rooms") { echo "selected";} ?> value="2 Dining Rooms">2 Dining Rooms</option>
			                    <option <?php if ($diningrooms == "3 Dining Rooms") { echo "selected";} ?> value="3 Dining Rooms">3 Dining Rooms</option>
			                </select>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>Garden:</strong></p>
						</td>
						<td>
							<select name="garden">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($garden == "No") { echo "selected";} ?> value="No">No</option>
			                    <option <?php if ($garden == "Front Garden") { echo "selected";} ?> value="Front Garden">Front Garden</option>
			                    <option <?php if ($garden == "Rear Garden") { echo "selected";} ?> value="Rear Garden">Rear Garden</option>
			                    <option <?php if ($garden == "Front & Rear Garden") { echo "selected";} ?> value="Front & Rear Garden">Front & Rear Garden</option>
			                    <option <?php if ($garden == "Roof Terrace") { echo "selected";} ?> value="Roof Terrace">Roof Terrace</option>
			                    <option <?php if ($garden == "Private Garden") { echo "selected";} ?> value="Private Garden">Private Garden</option>
			                    <option <?php if ($garden == "Patio Garden") { echo "selected";} ?> value="Patio Garden">Patio Garden</option>
			                    <option <?php if ($garden == "Balcony") { echo "selected";} ?> value="Balcony">Balcony</option>
			                    <option <?php if ($garden == "Communal Garden") { echo "selected";} ?> value="Communal Garden">Communal Garden</option>
			                </select>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>Parking:</strong></p>
						</td>
						<td>
							<select name="garage">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($garage == "No") { echo "selected";} ?> value="No">No</option>
			                    <option <?php if ($garage == "OSP") { echo "selected";} ?> value="OSP">OSP</option>
			                    <option <?php if ($garage == "2") { echo "selected";} ?> value="2">2</option>
			                    <option <?php if ($garage == "Garage") { echo "selected";} ?> value="Garage">Garage</option>
			                    <option <?php if ($garage == "Sm Garage") { echo "selected";} ?> value="Sm Garage">Sm Garage</option>
			                  <option <?php if ($garage == "Residents car parking permit available to purchase from local authority") { echo "selected";} ?> value="Residents car parking permit available to purchase from local authority">Residents car parking permit available to purchase from local authority</option>
			                  <option <?php if ($garage == "This flat is NOT entitled to purchase a residents car parking permit") { echo "selected";} ?> value="This flat is NOT entitled to purchase a residents car parking permit">This flat is NOT entitled to purchase a residents car parking permit</option>


			                  
			                </select>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Permit Parking:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="number" name="permitparking" style="width: 140px !important;" value="<?php echo $permitparking; ?>"/>
						</td>
					</tr>
					<tr>
						<td style="vertical-align: top;">
							<p><strong>Intro Description:</strong></p>
						</td>
						<td>
							<textarea maxlength="500" type="text" rows="7" name="intro_description"><?php echo $intro_description; ?></textarea> 
						</td>
					</tr>
					<tr>
						<td style="vertical-align: top;">
							<p><strong>Description:</strong></p>
						</td>
						<td id="full_description_tiny">
							<textarea maxlength="500" type="text" class="description" rows="7" name="full_description"><?php echo $full_description; ?></textarea> 
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>EPC Current:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="number" name="epc_cur" style="width: 140px !important;" value="<?php echo $epc_cur; ?>"/>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>EPC Potential:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="number" name="epc_pot" style="width: 140px !important;" value="<?php echo $epc_pot; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>CO2 Current:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="number" name="co2_cur" style="width: 140px !important;" value="<?php echo $co2_cur; ?>"/>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>CO2 Potential:</strong></p>
						</td>
						<td>
							<input maxlength="160" type="number" name="co2_pot" style="width: 140px !important;" value="<?php echo $co2_pot; ?>"/>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>Virtual Tour Link:</strong></p>
						</td>
						<td>
							<input maxlength="255" type="text" name="virtual_tour" value="<?php echo $virtual_tour; ?>"/>
						</td>
					</tr>
					<tr>
						<td>
							<p><strong>Material Information Link:</strong></p>
						</td>
						<td>
							<input maxlength="255" type="text" name="material_info" value="<?php echo $material_info; ?>"/>
						</td>
					</tr>
					
				</table>
			</td>
		</tr>

		<tr>
			<td>
				<table class="feature-table" id="feature-table">
					<tr>
						<td colspan="2">
							<h3>Features</h3>
						</td>
					</tr>
					<tr>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 1:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_1" value="<?php echo $feature_1; ?>"/>
							</td>
							</tr>


							</table>
						</td>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 2:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_2"  value="<?php echo $feature_2; ?>"/>
							</td>
							</tr>


							</table>
						</td>
					</tr>
										<tr>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 3:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_3" value="<?php echo $feature_3; ?>"/>
							</td>
							</tr>


							</table>
						</td>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 4:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_4"  value="<?php echo $feature_4; ?>"/>
							</td>
							</tr>


							</table>
						</td>
					</tr>

										<tr>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 5:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_5" value="<?php echo $feature_5; ?>"/>
							</td>
							</tr>


							</table>
						</td>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 6:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_6"  value="<?php echo $feature_6; ?>"/>
							</td>
							</tr>
							</table>
							</td>
							</tr>
										<tr>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 7:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_7" value="<?php echo $feature_7; ?>"/>
							</td>
							</tr>


							</table>
						</td>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 8:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_8"  value="<?php echo $feature_8; ?>"/>
							</td>
							</tr>

							</table>
						</td>
						<td>

					</tr>

					<tr>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 9:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_9" value="<?php echo $feature_9; ?>"/>
							</td>
							</tr>


							</table>
						</td>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 10:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_10"  value="<?php echo $feature_10; ?>"/>
							</td>
							</tr>

							</table>
						</td>
						<td>

					</tr>
					<tr>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 11:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_11" value="<?php echo $feature_11; ?>"/>
							</td>
							</tr>


							</table>
						</td>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 12:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_12"  value="<?php echo $feature_12; ?>"/>
							</td>
							</tr>

							</table>
						</td>
						<td>

					</tr>
										<tr>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 13:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_13" value="<?php echo $feature_13; ?>"/>
							</td>
							</tr>


							</table>
						</td>
						<td>
							<table>
								<tr>
							<td>
								<p><strong>Feature 14:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_14"  value="<?php echo $feature_14; ?>"/>
							</td>
							</tr>

							</table>
						</td>
						<td>

					</tr>
				</table>
			</td>
		</tr>



		<tr>
			<td>
				<table class="feature-table">
					<tr>
						<td colspan="2">
							<h3>Files</h3>
						</td>
					</tr>
					<tr>
						<td>
				            <div id="formdiv" style="text-align: left;">
				            	<p><strong>Images:</strong></p>
				            	<p style="font-size: 0.9em;">Note: Max total of 16 images.</p>
		                    </div>
		                    <ol id="pictures" class="pictures">
		                    	<?php 


		                    		if ($image_1 != "") { echo '<li id="abcd1" class="abcd" data-order="1" style=""><img class="thumbnail" src="'.$image_1.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_1" value="'.$image_1.'"></li>';}
		                    		if ($image_2 != "") { echo '<li id="abcd2" class="abcd" data-order="2" style=""><img class="thumbnail" src="'.$image_2.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_2" value="'.$image_2.'"></li>';}
		                    		if ($image_3 != "") { echo '<li id="abcd3" class="abcd" data-order="3" style=""><img class="thumbnail" src="'.$image_3.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_3" value="'.$image_3.'"></li>';}
		                    		if ($image_4 != "") { echo '<li id="abcd4" class="abcd" data-order="4" style=""><img class="thumbnail" src="'.$image_4.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_4" value="'.$image_4.'"></li>';}
		                    		if ($image_5 != "") { echo '<li id="abcd5" class="abcd" data-order="5" style=""><img class="thumbnail" src="'.$image_5.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_5" value="'.$image_5.'"></li>';}
		                    		if ($image_6 != "") { echo '<li id="abcd6" class="abcd" data-order="6" style=""><img class="thumbnail" src="'.$image_6.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_6" value="'.$image_6.'"></li>';}
		                    		if ($image_7 != "") { echo '<li id="abcd7" class="abcd" data-order="7" style=""><img class="thumbnail" src="'.$image_7.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_7" value="'.$image_7.'"></li>';}
		                    		if ($image_8 != "") { echo '<li id="abcd8" class="abcd" data-order="8" style=""><img class="thumbnail" src="'.$image_8.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_8" value="'.$image_8.'"></li>';}
		                    		if ($image_9 != "") { echo '<li id="abcd9" class="abcd" data-order="9" style=""><img class="thumbnail" src="'.$image_9.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_9" value="'.$image_9.'"></li>';}
		                    		if ($image_10 != "") { echo '<li id="abcd10" class="abcd" data-order="10" style=""><img class="thumbnail" src="'.$image_10.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_10" value="'.$image_10.'"></li>';}
		                    		if ($image_11 != "") { echo '<li id="abcd11" class="abcd" data-order="11" style=""><img class="thumbnail" src="'.$image_11.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_11" value="'.$image_11.'"></li>';}
		                    		if ($image_12 != "") { echo '<li id="abcd12" class="abcd" data-order="12" style=""><img class="thumbnail" src="'.$image_12.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_12" value="'.$image_12.'"></li>';}
		                    		if ($image_13 != "") { echo '<li id="abcd13" class="abcd" data-order="13" style=""><img class="thumbnail" src="'.$image_13.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_13" value="'.$image_13.'"></li>';}
		                    		if ($image_14 != "") { echo '<li id="abcd14" class="abcd" data-order="14" style=""><img class="thumbnail" src="'.$image_14.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_14" value="'.$image_14.'"></li>';}
		                    		if ($image_15 != "") { echo '<li id="abcd15" class="abcd" data-order="15" style=""><img class="thumbnail" src="'.$image_15.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_15" value="'.$image_15.'"></li>';}
		                    		if ($image_16 != "") { echo '<li id="abcd16" class="abcd" data-order="16" style=""><img class="thumbnail" src="'.$image_16.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="image_16" value="'.$image_16.'"></li>';}


		                    	?>
		                    </ol>

				           			<div id="filediv"><input name="file[]" type="file" id="file123" multiple accept="image/x-png,image/jpeg" />

				            </div>
						</td>
					</tr>
					<tr>
						<td>
				            <div id="formdiv" style="text-align: left;">
				            	<p><strong>Floor Plan:</strong></p>
		                    </div>
		                    <ol id="floorplan" class="floorplans">
				                <?php if ($floor_plan != "") 
				                

				                 echo '<li id="abcde1" class="abcde" style=""><img class="thumbnail" src="'.$floor_plan.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="floor_plan" value="'.$floor_plan.'"></li>'

				                ?>
		                    </ol>

				           			<div id="filediv"><input name="file[]" type="file" id="file-fp" accept="image/x-png,image/jpeg" />

				            </div>
						</td>
					</tr>
					<tr>
						<td>
				            <div id="formdiv" style="text-align: left;">
				            	<p><strong>Window Card:</strong></p>
		                    </div>
		                    <ol id="windowcard" class="floorplans">
				                <?php if ($window_card != "") 
				                

				                 echo '<li id="abcdee1" class="abcdee" style=""><img class="thumbnail" src="'.$window_card.'"><img id="img" src="/naylius/admin/images/icons/cross.png" alt="delete" title="delete" class="delete-cross"><input type="hidden" class="image-text" name="window_card" value="'.$window_card.'"></li>'

				                ?>
		                    </ol>




				           			<div id="filediv"><input name="file[]" type="file" id="window-fp" accept="image/x-png,image/jpeg" />





				            </div>

				            		                    <?php if ($window_card != "")

		                    	echo "<a class='button' style='display: inline-block;
    margin-top: 3em;
    margin-left: 2em;
    margin-bottom: 1em;' target='_blank' href='/naylius/window-card/".$item_url."'>Generate Window Card</a>";

		                    ?>
						</td>
					</tr>
				</table>
			</td>
		</tr>

		<?php //if ($returnMessage != '') { echo $returnMessage;} ?>
		<!--<tr>
			<td>
				<?php /*
					if ($id > 0){ echo '<input type="submit" name="update" class="button" value="Update" onclick="return validateaccountsettings(this.form, this.form.firstname, this.form.lastname, this.form.email, this.form.password, this.form.confirmpwd);">'; } */
				?>
			</td>
		</tr>-->
	</table>

<div class="show-side-menu">
		<img src="/naylius/images/icons/feeder-menu-open.png">
	</div>
	<table class="form-table list-table side-menu">
		<tr>
		<td class="hide-slide-menu" style="vertical-align: top;">
				<img class="side-menu-close" src="/naylius/images/icons/menu-close-white.png">
			</td>
			<td>
				<table>
					<tr>
						<td colspan="2">
							<h3>Feeder Publishing</h3>
						</td>
					</tr>					
					<tr>

						<td>

							<table class="feature-table"> 
							<tr>
								<td <?php if ($c_zoopla == 0 || $c_zoopla_ref == "") { echo "class='grey-tr'"; } ?> style="width: 50px !important;"><img class="feeder-img" alt="Zoopla" title="Zoopla" src="images/icons/zoopla-icon.jpg">
								</td>
								<td>
									<p><input type="checkbox" id="p_zoopla" name="p_zoopla" onclick="return ValidatePropertySendFeeder(this.form)" <?php if ($c_zoopla == 0 || $c_zoopla_ref == "") { echo "disabled"; } ?> ></p>
								</td>
								<td>									
									<?php 

										if ($c_zoopla == 0 || $c_zoopla_ref == "") { 

											echo "<p style='font-size: 0.8em;'><i>Zoopla not configured.</i>";

											if ($c_zoopla_ref == ""){ echo "<br><i style='font-size: 0.8em; color:#E61515;'>Zoopla REFNO required.</i>";} 

											echo "</p>"; 

										} 
										else { echo "<p style='font-size: 0.8em;'><i>Upload to Zoopla?</i></p>"; }

									?>
									</td>
							</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td>

							<table class="feature-table"> 
							<tr>
								<td <?php if ($c_rightmove == 0 || $c_rightmove_ref == "") { echo "class='grey-tr'"; } ?> style="width: 50px !important;"><img class="feeder-img" alt="RightMove" title="RightMove" src="images/icons/rightmove-icon.jpg">
								</td>
								<td>
									<p><input type="checkbox" id="p_rightmove" name="p_rightmove" onclick="return ValidatePropertySendFeeder(this.form)" <?php if ($c_rightmove == 0 || $c_rightmove_ref == "") { echo "disabled"; } ?> ></p>
								</td>
								<td>
									<?php 

										if ($c_rightmove == 0 || $c_rightmove_ref == "") { 
											echo "<p style='font-size: 0.8em;'><i>RightMove not configured.</i>"; 

											if ($c_zoopla_ref == ""){ echo "<br><i style='font-size: 0.8em; color:#E61515;'>RightMove REFNO required.</i>";} 

											echo "</p>"; 
										} 
										else { echo "<p style='font-size: 0.8em;'><i>Upload to RightMove?</i></p>"; }

									?>
								</td>
							</tr>
							</table>

						</td>
					</tr>

					<tr>
						<td>

							<table class="feature-table"> 
							<tr>
								<td <?php if ($c_onthemarket == 0 || $c_onthemarket_ref == "") { echo "class='grey-tr'"; } ?> style="width: 50px !important;"><img class="feeder-img" alt="OnTheMarket" title="OnTheMarket" src="images/icons/OTM-icon.jpg">
								</td>
								<td>
									<p><input type="checkbox" id="p_onthemarket" name="p_onthemarket" onclick="return ValidatePropertySendFeeder(this.form)" <?php if ($c_onthemarket == 0 || $c_onthemarket_ref == "") { echo "disabled"; } ?> ></p>
								</td>
								<td>
									<?php 

										if ($c_onthemarket == 0 || $c_onthemarket_ref == "") { 
											echo "<p style='font-size: 0.8em;'><i>OnTheMarket not configured.</i>"; 

											if ($c_onthemarket_ref == ""){ echo "<br><i style='font-size: 0.8em; color:#E61515;'>OnTheMarket REFNO required.</i>";} 

											echo "</p>"; 
										} 
										else { echo "<p style='font-size: 0.8em;'><i>Upload to OnTheMarket?</i></p>"; }

									?>
								</td>
							</tr>
							</table>

						</td>
					</tr>

					<tr style="display: none;">
						<td>

							<table class="feature-table"> 
							<tr>
								<td <?php if ($c_boomin == 0 || $c_boomin_ref == "") { echo "class='grey-tr'"; } ?> style="width: 50px !important;"><img class="feeder-img" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png">
								</td>
								<td>
									<p><input type="checkbox" id="p_boomin" name="p_boomin" onclick="return ValidatePropertySendFeeder(this.form)" <?php if ($c_boomin == 0 || $c_boomin_ref == "") { echo "disabled"; } ?> ></p>
								</td>
								<td>
									<?php 

										if ($c_boomin == 0 || $c_boomin_ref == "") { 
											echo "<p style='font-size: 0.8em;'><i>Boomin not configured.</i>"; 

											if ($c_boomin_ref == ""){ echo "<br><i style='font-size: 0.8em; color:#E61515;'>Boomin REFNO required.</i>";} 

											echo "</p>"; 
										} 
										else { echo "<p style='font-size: 0.8em;'><i>Upload to Boomin?</i></p>"; }

									?>
								</td>
							</tr>
							</table>

						</td>
					</tr>
										<tr>
						<td>

							<table class="feature-table"> 
							<tr>
								<td <?php if ($c_pezi == 0 || $c_pezi_ref == "") { echo "class='grey-tr'"; } ?> style="width: 50px !important;"><img class="feeder-img" alt="Pezi" title="Pezi" src="images/icons/pezy-icon.jpg">
								</td>
								<td>
									<p><input type="checkbox" id="p_pezi" name="p_pezi" onclick="return ValidatePropertySendFeeder(this.form)" <?php if ($c_pezi == 0 || $c_pezi_ref == "") { echo "disabled"; } ?> ></p>
								</td>
								<td>
									<?php 

										if ($c_onthemarket == 0 || $c_onthemarket_ref == "") { 
											echo "<p style='font-size: 0.8em;'><i>Pezy not configured.</i>"; 

											if ($c_onthemarket_ref == ""){ echo "<br><i style='font-size: 0.8em; color:#E61515;'>Pezy REFNO required.</i>";} 

											echo "</p>"; 
										} 
										else { echo "<p style='font-size: 0.8em;'><i>Upload to Pezy?</i></p>"; }

									?>
								</td>
							</tr>
							</table>

						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>



	<?php 

        
            echo '
            
            <div class="form-submit-buttons">
            <table class="form-submit-buttons1"><tr>

            ';



            if ($returnMessage != '') { echo $returnMessage;} 
            //if ($returnSuccess != '') { echo $returnSuccess;} 


            //if ($id > 0){

            	echo '
                    <td><input type="submit" name="update" class="button" id="update-btn" value="Update"></td>
                '; // }
                    /*else { echo '
                    <td><input type="submit" name="update" class="button" value="Save"></td>
                '; } */
        

        echo '</tr></table></div>
            ';

        ?>

</form>



</div>

<script>
tinymce.init({
  selector: '.description',  // change this value according to your HTML
  resize: true,
  menubar:false,
  toolbar: "bold | italic | bulletlist | numberlist | removeformat | code",
  formats: {
        bold : {inline : 'b' },  
        //italic : {inline : 'i' },
        //underline : {inline : 'u'}
    },
	valid_elements: "b,i,p,br",
    force_br_newlines : true,
    force_p_newlines : false,
    forced_root_block : '',
  setup: function(editor) {
    editor.on('click', function(e) {
      console.log('Editor was clicked');
    });
  }
});


$(document).ready(function () {

	$('[name=listing_type]').change(function (){
		listingTypeChange(true);
	})


	function listingTypeChange(event) {

		var ddl = $('[name=listing_type] option:selected').val();


		if (event){
			$('[name=typeofoffer] option').eq(0).prop('selected', true);

			$("[name=displaypricemonth]").val("");
		}		
	
		if (ddl == "Sales"){
			$(".lettings-typeofoffer").css("display", "none");
			$(".sales-typeofoffer").css("display", "");
		} else if (ddl == "Lettings"){
			$(".lettings-typeofoffer").css("display", "");
			$(".sales-typeofoffer").css("display", "none");
		} else{
			$(".lettings-typeofoffer").css("display", "none");
			$(".sales-typeofoffer").css("display", "none");
		}
	}


	listingTypeChange(false);

});

</script>


<?php if ($script != ""){
 	echo $script;
}
?>


    
<?php include 'includes/footer.php';?>
    
           






