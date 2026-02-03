<?php include 'includes/header.php';?>
<?php include 'includes/class.upload.php';?>
<head>
        <title>Admin: Property Listing</title>
        <script src="/naylius/admin/javascript/tinymce/tinymce.min.js" type="text/javascript"></script>
        <script type="text/JavaScript" src="/naylius/admin/javascript/sha512.js"></script>
        <script src="/naylius/admin/javascript/forms.js" type="text/javascript"></script>
        <style type="text/css">
        	.mce-label{
    			display: none !important;
			}
        </style>
        <script src="/naylius/admin/javascript/sortable.js"></script>
</head>



<div class="page-content">
<h1>Admin: Property Listing</h1>

<?php 



$config_qu = $mysqli->query('select * FROM site_config WHERE id = 1');

$config = mysqli_fetch_array($config_qu);

if($config){
	$c_sales = $config['sales'];
	$c_lettings = $config['lettings'];
	$c_rightmove = $config['rightmove'];
	$c_zoopla = $config['zoopla'];
}


$script = "";

$returnMessage = "";



$zoopla_enabled = false;

//	$itemname = "";
	
//	$headline = "";
	$referencenumber = "";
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

	$sale_type = "";
	$lat = 0;
	$long = 0;
	$furnishing = "";

	$listing_type = "";



if (isset($_GET['id']) && is_numeric($_GET['id']) && $_GET['id'] > 0){

// query db

	echo "<h1>Admin: Property Listing</h1>";

	$id = $_GET['id'];

	$result = $mysqli->query('select * FROM property_listings WHERE id = '. $id);

	$row = mysqli_fetch_array($result);

	if($row){
		$referencenumber = $row['referencenumber'];
		$headline = $row['headline'];
		$propertyname = $row['propertyname'];
		$price = $row['price'];
		$displayprice = $row['displayprice'];
		$roadname = $row['roadname'];
		$address = $row['address'];
		$area = $row['area'];
		$city = $row['city'];
		$postcode = $row['postcode'];
		$lat = $row['lat'];
		$lng = $row['lng'];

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

		$p_enabled = $row['p_enabled'];

		$item_url = $row['item_url'];


		$listing_type = $row['listing_type'];
	}
}
else{

		$id = 0;

		$referencenumber = "";
		$propertyname = "";
		$headline = "";
		$price = 0;
		$displayprice = "";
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
}



if ($referencenumber != "" && $full_description != "" && $typeofoffer != "" && $roadname !=  "" && $address != "" && $area != "" && $city != "" && $postcode != "" && $lat != 0 && $lng != 0 && $price != 0 && $propertytype != "" && ($feature_1 != "" || $feature_2 != "" || $feature_3 != "" || $feature_4 != "" || $feature_5 != "" || $feature_6 != "" || $feature_7 != "" || $feature_8 != "") && $bedrooms != "" && $bathrooms != "" && $receptions != ""){
	$zoopla_enabled = true;
}


function AddUpdateProperty($strJSON){
	$tuCurl = curl_init();
	curl_setopt($tuCurl, CURLOPT_URL, "https://realtime-listings-api.webservices.zpg.co.uk/live/v1/listing/update");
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
	curl_setopt($tuCurl, CURLOPT_HTTPHEADER, array('Content-Type: application/json;profile=http://realtime-listings.webservices.zpg.co.uk/docs/v1.1/schemas/listing/update.json', 'Content-Length: ' . strlen($strJSON), 'ZPG-Listing-ETag: 123'));

	$tuData = curl_exec($tuCurl);


	$zMessage = "";

	if(!curl_errno($tuCurl)){
	  $info = curl_getinfo($tuCurl);
	  //echo 'Took ' . $info['total_time'] . ' seconds to send a request to ' . $info['url'] . "\n";
	  //echo "response body is::\n" . $tuData;

	  $zMessage = json_decode($tuData, true);	

	  echo "response body is::\n" . $tuData;
	} else {
	  //echo 'Curl error: ' . curl_error($tuCurl);

	  $zMessage = curl_error($tuCurl);

	}

	curl_close($tuCurl);
	//echo $tuData;


	return $zMessage;

}

function DeleteUpdateProperty($strJSON){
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

	  echo "response body is::\n" . $tuData;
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



	define('UPLOAD_DIR', '../images/property/test/');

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

		return UPLOAD_DIR . $filename;
	}

	if (is_numeric($_POST['id'])){




		$uploadErr = "";
		// get form data, making sure it is valid

		$extra = "";
		$fld = "";
		$val = "";

		$id = $_POST['id'];


		$listing_type = $_POST['listing_type'];

		$propertyname = $_POST['propertyname'];
		$referencenumber = $_POST['referencenumber'];
		$headline = $_POST['headline'];
		$roadname = $_POST['roadname'];
		$address = $_POST['address'];
		$area = $_POST['area'];
		$city = $_POST['city'];
		$postcode = $_POST['postcode'];

		$lat = $_POST['lat']; // need to do
		if ($lat == ""){
			$lat = 0;
		}
		$lng = $_POST['lng']; // need to do
		if ($lng == ""){
			$lng = 0;
		}

		$price = $_POST['price'];
		$displayprice = $_POST['displayprice'];

		$propertytype = $_POST['propertytype'];
		$typeofoffer = $_POST['typeofoffer'];
		$bedrooms = $_POST['bedrooms'];
		$bathrooms = $_POST['bathrooms'];
		$receptions = $_POST['receptions']; // need to do
		$diningrooms = $_POST['diningrooms'];
		$garden = $_POST['garden'];
		$garage = $_POST['garage'];

		$permitparking = $_POST['permitparking']; // need to do


		$intro_description = $_POST['intro_description'];
		$full_description = $_POST['full_description'];
		$feature_1 = $_POST['feature_1'];
		$feature_2 = $_POST['feature_2'];
		$feature_3 = $_POST['feature_3'];
		$feature_4 = $_POST['feature_4'];
		$feature_5 = $_POST['feature_5'];
		$feature_6 = $_POST['feature_6'];
		$feature_7 = $_POST['feature_7'];
		$feature_8 = $_POST['feature_8'];



		// FLOOR PLAN


		$floor_plan = "";

		if (isset($_POST['floor_plan'])){
			$floor_plan = $_POST['floor_plan'];
		}

		if ($floor_plan != "" && strpos($floor_plan, 'data:image/') !== false){
			$floor_plan = uploadImage($floor_plan);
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



		$edited_link = str_replace(" ", "-", $propertyname);
		$edited_link = strtolower(str_replace(['<', '&', '=', '@', ':', '?', '/', ']', '[', '~', '^', '>', '|', '}', '{', '%', '#', '\\', '*', '`', '^', '%', '', '','\'', '.', ','], '', $edited_link));


		$name_cnt = $mysqli->query("SELECT Count(*) as count FROM property_listings WHERE item_url = '".$edited_link."' AND id != $id");


		$n_cnt = mysqli_fetch_array($name_cnt);

		if($n_cnt){
			if ($n_cnt['count'] > 0){
				$edited_link = $edited_link ."-".$n_cnt['count'];
			}
		}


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

							$result = $mysqli->query("UPDATE property_listings SET listing_type = '".addslashes($referencenumber)."', referencenumber = '".addslashes($referencenumber)."', headline = '".addslashes($headline)."', propertyname = '".addslashes($propertyname)."', price = ".addslashes($price).", displayprice = '".addslashes($displayprice)."', roadname = '".addslashes($roadname)."', address = '".addslashes($address)."', area = '".addslashes($area)."', city = '".addslashes($city)."', postcode = '".addslashes($postcode)."', propertytype = '".addslashes($propertytype)."', typeofoffer = '".addslashes($typeofoffer)."', bedrooms = '".addslashes($bedrooms)."', bathrooms = '".addslashes($bathrooms)."', diningrooms = '".addslashes($diningrooms)."',  garden = '".addslashes($garden)."', garage = '".addslashes($garage)."', intro_description = '".addslashes($intro_description)."', full_description = '".addslashes($full_description)."', feature_1 = '".addslashes($feature_1)."', feature_2 = '".addslashes($feature_2)."', feature_3 = '".addslashes($feature_3)."', feature_4 = '".addslashes($feature_4)."', feature_5 = '".addslashes($feature_5)."', feature_6 = '".addslashes($feature_6)."', feature_7 = '".addslashes($feature_7)."', feature_8 = '".addslashes($feature_8)."', image_1 = '".addslashes($image_1)."', image_2 = '".addslashes($image_2)."', image_3 = '".addslashes($image_3)."', image_4 = '".addslashes($image_4)."', image_5 = '".addslashes($image_5)."', image_6 = '".addslashes($image_6)."', image_7 = '".addslashes($image_7)."', image_8 = '".addslashes($image_8)."', image_9 = '".addslashes($image_9)."', image_10 = '".addslashes($image_10)."', image_11 = '".addslashes($image_11)."', image_12 = '".addslashes($image_12)."', image_13 = '".addslashes($image_13)."', image_14 = '".addslashes($image_14)."', image_15 = '".addslashes($image_15)."', image_16 = '".addslashes($image_16)."', floor_plan = '".addslashes($floor_plan)."', item_url ='".$edited_link."', lat = ".$lat.", lng = ".$lng.", receptions = '".addslashes($receptions)."', permitparking = '".addslashes($permitparking)."', p_enabled = ". $p_enabled ."  WHERE id = " . $id);

						
						if ($result == '1'){
							$returnMessage = '<td><p class="success">SUCCESS: Property successfully updated.</p></td>';
						}
						else{

							$returnMessage = '<td><p class="error">ERROR: Property unable to be updated.</p></td>';
						}

					}
					else{

								$result = $mysqli->query("INSERT INTO property_listings (listing_type, referencenumber, headline, propertyname, price, displayprice, roadname, address, area, city, postcode, propertytype, typeofoffer, bedrooms, bathrooms, diningrooms,  garden, garage, intro_description, full_description, feature_1, feature_2, feature_3, feature_4, feature_5, feature_6, feature_7, feature_8, image_1, image_2, image_3, image_4, image_5, image_6, image_7, image_8, image_9, image_10, image_11, image_12, image_13, image_14, image_15, image_16, floor_plan, item_url, lat, lng, receptions, permitparking) VALUES ('".addslashes($referencenumber)."', '".addslashes($referencenumber)."', '".addslashes($headline)."', '".addslashes($propertyname)."', ".addslashes($price).", '".addslashes($displayprice)."', '".addslashes($roadname)."', '".addslashes($address)."', '".addslashes($area)."', '".addslashes($city)."', '".addslashes($postcode)."', '".addslashes($propertytype)."', '".addslashes($typeofoffer)."', '".addslashes($bedrooms)."', '".addslashes($bathrooms)."', '".addslashes($diningrooms)."',  '".addslashes($garden)."', '".addslashes($garage)."', '".addslashes($intro_description)."', '".addslashes($full_description)."', '".addslashes($feature_1)."', '".addslashes($feature_2)."', '".addslashes($feature_3)."', '".addslashes($feature_4)."', '".addslashes($feature_5)."', '".addslashes($feature_6)."', '".addslashes($feature_7)."', '".addslashes($feature_8)."', '".addslashes($image_1)."', '".addslashes($image_2)."', '".addslashes($image_3)."', '".addslashes($image_4)."', '".addslashes($image_5)."', '".addslashes($image_6)."', '".addslashes($image_7)."', '".addslashes($image_8)."', '".addslashes($image_9)."', '".addslashes($image_10)."', '".addslashes($image_11)."', '".addslashes($image_12)."', '".addslashes($image_13)."', '".addslashes($image_14)."', '".addslashes($image_15)."', '".addslashes($image_16)."', '".addslashes($floor_plan)."', '".$edited_link."', ".$lat.", ".$lng.", '".addslashes($receptions)."', '".addslashes($permitparking)."')");

						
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

					if (isset($_POST['p_zoopla']) && $_POST['p_zoopla'] == "on"){
						$snd_zoopla = true;
					}

					if ($snd_zoopla && $result == '1'){

							$addUpdatePropertyObj->branch_reference = "42040";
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
							}

							$addUpdatePropertyObj->life_cycle_status  = $life_cycle_status;
							$addUpdatePropertyObj->listing_reference  = $referencenumber;

							$addUpdatePropertyObj->location->property_number_or_name  = $address . ", " . $roadname;
							$addUpdatePropertyObj->location->street_name  = $roadname;

							$addUpdatePropertyObj->location->town_or_city  = $area;
							$addUpdatePropertyObj->location->county  = $area;
							$addUpdatePropertyObj->location->postal_code  = $postcode;
							$addUpdatePropertyObj->location->country_code  = "GB-BIR";
							$addUpdatePropertyObj->location->coordinates->latitude = floatval($lat);
							$addUpdatePropertyObj->location->coordinates->longitude = floatval($lng);
							$addUpdatePropertyObj->pricing->transaction_type  = "sale";
							$addUpdatePropertyObj->pricing->price = intval($price);
							$addUpdatePropertyObj->pricing->currency_code  = "GBP";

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
						    }

							$addUpdatePropertyObj->property_type  = $property_type;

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

						    if (count($features) > 0){

								$addUpdatePropertyObj->feature_list = $features;
							}

							$p_bedrooms = explode(" ", $bedrooms);

							if ($p_bedrooms[0] == "Studio"){
								$p_bedrooms = 1;
							} else{
								$p_bedrooms = intval($p_bedrooms[0]);
							}

							$addUpdatePropertyObj->total_bedrooms = intval($p_bedrooms);

							$p_bathrooms = explode(" ", $bathrooms);

							$addUpdatePropertyObj->bathrooms = intval($p_bathrooms[0]);

							$p_living_rooms = explode(" ", $receptions);

							$addUpdatePropertyObj->living_rooms = intval($p_living_rooms[0]);

							$addUpdatePropertyObj->google_street_view->coordinates->latitude  = floatval($lat);
							$addUpdatePropertyObj->google_street_view->coordinates->longitude  = floatval($lng);

							$addUpdatePropertyObj->google_street_view->pitch = 0;
							$addUpdatePropertyObj->google_street_view->heading = 0;

							$display_address = $roadname . ", " . $area . ", " . $city;

							//$addUpdatePropertyObj->display_address = $display_address;

							$addUpdatePropertyObj->display_address = "somewhere";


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

							$addUpdatePropertyObj->content = $media;


							if ($p_enabled == 1){
							
								$zooplaMsg = AddUpdateProperty(json_encode($addUpdatePropertyObj));

							} else{

								$deleteUpdateProperty->listing_reference = $referencenumber;

								$zooplaMsg = DeleteUpdateProperty(json_encode($deleteUpdateProperty));

							}


							$save_type = "inserted";

							if ($id > 0){
								$save_type = "updated";
							}	


							//echo "<h2>".json_encode($addUpdatePropertyObj)."</h2>";


							if (array_key_exists("STATUS",$zooplaMsg) == "FAILURE"){
								$returnMessage = '<td><p class="error">'.$zooplaMsg['errors'][0]['message'].'<br>&nbsp;<br>Error path: '.$zooplaMsg['errors'][0]['path'].'<br> ('.$zooplaMsg.')</p></td>';
							}
								
			

							if (array_key_exists("status",$zooplaMsg) == "OK"){
								$returnMessage = '<td><p class="success">'.$rtn_string.' Zoopla Upload status: '.$zooplaMsg['status'].'<br>&nbsp;<br>View Zoopla Listing <a href="'.$zooplaMsg['url'].'" target="_blank">here</a></p></td>';
								
							}
							

							//echo "<h2>".json_encode($addUpdatePropertyObj)."</h2>";


						//$addUpdatePropertyObj->administration_fees = $paulLeeAdminFeeDetails;

					}

				
			}

		}
	}
}


	//referencenumber = '".$referencenumber."', propertyname = '".$propertyname."', price = ".$price.", displayprice = '".$displayprice."', displaypricemonth = '".$displaypricemonth."', roadname = '".$roadname."', address = '".$address."', area = '".$area."', city = '".$city."', postcode = '".$postcode."', propertytype = '".$propertytype."', typeofoffer = '".$typeofoffer."', bedrooms = '".$bedrooms."', bathrooms = '".$bathrooms."', diningrooms = '".$diningrooms."',  garden = '".$garden."', garage = '".$garage."', intro_description = '".$intro_description."', full_description = '".$full_description."', feature_1 = '".$feature_1."', feature_2 = '".$feature_2."', feature_3 = '".$feature_3."', feature_4 = '".$feature_4."', feature_5 = '".$feature_5."', feature_6 = '".$feature_6."', feature_7 = '".$feature_7."', feature_8 = '".$feature_8."', image_1 = '".$image_1."', image_2 = '".$image_2."', image_3 = '".$image_3."', image_4 = '".$image_4."', image_5 = '".$image_5."', image_6 = '".$image_6."', image_7 = '".$image_7."', image_8 = '".$image_8."', image_9 = '".$image_9."', image_10 = '".$image_10."', image_11 = '".$image_11."', image_12 = '".$image_12."', image_13 = '".$image_13."', image_14 = '".$image_14."', image_15 = '".$image_15."', image_16 = '".$image_16."', floor_plan = '".$floor_plan."'


//referencenumber, propertyname, price, displayprice, displaypricemonth, roadname, address, area, city, postcode, propertytype, typeofoffer, bedrooms, bathrooms, diningrooms,  garden, garage, intro_description, full_description, feature_1, feature_2, feature_3, feature_4, feature_5, feature_6, feature_7, feature_8, image_1, image_2, image_3, image_4, image_5, image_6, image_7, image_8, image_9, image_10, image_11, image_12, image_13, image_14, image_15, image_16, floor_plan

//'".$referencenumber."', '".$propertyname."', '".$price."', '".$displayprice."', '".$displaypricemonth."', '".$roadname."', '".$address."', '".$area."', '".$city."', '".$postcode."', '".$propertytype."', '".$typeofoffer."', '".$bedrooms."', '".$bathrooms."', '".$diningrooms."',  '".$garden."', '".$garage."', '".$intro_description."', '".$full_description."', '".$feature_1."', '".$feature_2."', '".$feature_3."', '".$feature_4."', '".$feature_5."', '".$feature_6."', '".$feature_7."', '".$feature_8."', '".$image_1."', '".$image_2."', '".$image_3."', '".$image_4."', '".$image_5."', '".$image_6."', '".$image_7."', '".$image_8."', '".$image_9."', '".$image_10."', '".$image_11."', '".$image_12."', '".$image_13."', '".$image_14."', '".$image_15."', '".$image_16."', '".$floor_plan."'



?>


<form  action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>"  method="post" enctype="multipart/form-data" id="property-form">
	<input type="hidden" name="id" value="<?php echo $id; ?>"/>
	<table class="form-table list-table">
		<tr>
			<td>
				<table>
					<tr>
						<td>
							<p><strong>Listing Type:</strong></p>
						</td>
						<td <?php if ($c_sales == 0 || $c_lettings == 0){ echo 'class="grey-tr"'; } ?>>
							<select name="listing_type" <?php if ($c_sales == 0 || $c_lettings == 0){ echo 'disabled="true"'; } ?>>

								<?php if ($c_sales == 1 && $c_lettings == 1){ ?>
				                    <option value="">-- Please select --</option>
				                    <option <?php if ($listing_type == "Sales") { echo "selected";} ?> value="Sales">Sales</option>
				                    <option <?php if ($listing_type == "Lettings") { echo "selected";} ?> value="Lettings">Lettings</option>
				                <?php } else if ($c_sales == 0 || $c_lettings == 0) {  ?>
				                    <option <?php if ($listing_type == "Sales") { echo "selected";} ?> value="Sales">Sales</option>
				                    <option <?php if ($listing_type == "Lettings") { echo "selected";} ?> value="Lettings">Lettings</option>
				                <?php } ?>

		                   	</select>
						</td>
					</tr>
					<tr>
						<td colspan="2">
							<h3>Property Details</h3>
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
							<input maxlength="160" type="text" name="referencenumber" value="<?php echo $referencenumber; ?>"/>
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
					<tr>
						<td>
							<p><strong>Price:</strong></p>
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
							£&nbsp;<input maxlength="160" type="text" name="displayprice" style="width: 140px !important;" value="<?php echo $displayprice; ?>"/>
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
			                    <option <?php if ($propertytype == "Mews House") { echo "selected";} ?> value="Mews House">Mews House</option>
			                    <option <?php if ($propertytype == "Canal House Boat") { echo "selected";} ?> value="Canal House Boat">Canal House Boat</option>
			                    <option <?php if ($propertytype == "Studio") { echo "selected";} ?> value="Studio">Studio</option>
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
			                    <option <?php if ($typeofoffer == "Available") { echo "selected";} ?> value="Available">Available</option>
			                    <option <?php if ($typeofoffer == "SSTC") { echo "selected";} ?> value="SSTC">SSTC</option>
			                    <option <?php if ($typeofoffer == "Under Offer") { echo "selected";} ?> value="Under Offer">Under Offer</option>
			                    <option <?php if ($typeofoffer == "Reserved") { echo "selected";} ?> value="Reserved">Reserved</option>
			                    <option <?php if ($typeofoffer == "Sold") { echo "selected";} ?> value="Sold">Sold</option>
			                    <option <?php if ($typeofoffer == "New Instruction") { echo "selected";} ?> value="New Instruction">New Instruction</option>
			                    <option <?php if ($typeofoffer == "Price Amended") { echo "selected";} ?> value="Price Amended">Price Amended</option>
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
			                </select>
						</td>
					</tr>

					<tr>
						<td>
							<p><strong>Garage:</strong></p>
						</td>
						<td>
							<select name="garage">
			                    <option value="">-- Please select --</option>
			                    <option <?php if ($garage == "No") { echo "selected";} ?> value="No">No</option>
			                    <option <?php if ($garage == "OSP") { echo "selected";} ?> value="OSP">OSP</option>
			                    <option <?php if ($garage == "2") { echo "selected";} ?> value="2">2</option>
			                    <option <?php if ($garage == "Garage") { echo "selected";} ?> value="Garage">Garage</option>
			                    <option <?php if ($garage == "Sm Garage") { echo "selected";} ?> value="Sm Garage">Sm Garage</option>
			                  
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
								<p><strong>Feature 5:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_5"  value="<?php echo $feature_5; ?>"/>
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
								<p><strong>Feature 2:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_2" value="<?php echo $feature_2; ?>"/>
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
								<p><strong>Feature 7:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_7"  value="<?php echo $feature_7; ?>"/>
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
								<p><strong>Feature 4:</strong></p>
							</td>
							<td>
								<input maxlength="255" type="text" name="feature_4" value="<?php echo $feature_4; ?>"/>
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


	<table class="form-table list-table side-menu">
		<tr>
			<td>
				<table>
					<tr>
						<td colspan="2">
							<h3>Publishing Details</h3>
						</td>
					</tr>
					<?php if ($item_url != ""){ ?>
					<tr>
						<td>
							<p><strong>Preview:</strong> <a href="/naylius/property-listings/<?php echo $item_url;?>" target="_blank"> <?php echo $item_url;?> </a></p>
						</td>
					</tr>
					<?php } ?>
					<tr>
						<td>
							<p><strong>Enabled:</strong> <input type="checkbox" id="p_enabled" name="p_enabled" <?php if ($p_enabled == 1) { echo "checked"; } ?> ></p>
						</td>
					</tr>

					
					<tr>
						<td>

							<table class="feature-table"> 
							<tr>
								<td <?php if ($c_zoopla == 0) { echo "class='grey-tr'"; } ?> style="width: 50px !important;"><img class="feeder-img" alt="Zoopla" title="Zoopla" src="images/icons/zoopla-icon.jpg">
								</td>
								<td>
									<p><input type="checkbox" id="p_zoopla" name="p_zoopla" onclick="return ValidatePropertySendFeeder(this.form)" <?php if ($c_zoopla == 0) { echo "disabled"; } ?> ></p>
								</td>
								<td>									
									<?php 

										if ($c_zoopla == 0) { echo "<p style='font-size: 0.8em;'><i>Zoopla not configured.</i></p>"; } 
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
								<td <?php if ($c_rightmove == 0) { echo "class='grey-tr'"; } ?> style="width: 50px !important;"><img class="feeder-img" alt="RightMove" title="RightMove" src="images/icons/rightmove-icon.jpg">
								</td>
								<td>
									<p><input type="checkbox" id="p_rightmove" name="p_rightmove" onclick="return ValidatePropertySendFeeder(this.form)" <?php if ($c_rightmove == 0) { echo "disabled"; } ?> ></p>
								</td>
								<td>
									<?php 

										if ($c_rightmove == 0) { echo "<p style='font-size: 0.8em;'><i>RightMove not configured.</i></p>"; } 
										else { echo "<p style='font-size: 0.8em;'><i>Upload to RightMove?</i></p>"; }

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
  resize: false,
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

</script>


<?php if ($script != ""){
 	echo $script;
}
?>
    
<?php include 'includes/footer.php';?>
    
           






