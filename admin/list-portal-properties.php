 <?php include 'includes/header.php';?>
<?php include 'includes/class.upload.php';?>
<head>
        <title>Admin: Portal Property Listings</title>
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
       






</head>



<div class="page-content">
<h1>Admin: Portal Property Listings</h1>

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

function DeleteUpdatePropertyOnTheMarket($strJSON){
	$ch = curl_init();


	//curl_setopt($ch, CURLOPT_URL, "https://realtime-api.onthemarket.com/v1/property/sendpropertydetails");
	curl_setopt($ch, CURLOPT_URL, "https://realtime-api.onthemarket.com/v1/property/removeproperty");
	curl_setopt($ch, CURLOPT_VERBOSE, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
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


function ListPropertyZoopla($strJSON){
	$tuCurl = curl_init();
	curl_setopt($tuCurl, CURLOPT_URL, "https://realtime-listings-api.webservices.zpg.co.uk/live/v1/listing/list");
	//curl_setopt($tuCurl, CURLOPT_URL, "https://realtime-listings-api.webservices.zpg.co.uk/sandbox/v1/listing/update");
	//echo "https://realtime-listings-api.webservices.zpg.co.uk/live/v1/listing/update";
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
	curl_setopt($tuCurl, CURLOPT_HTTPHEADER, array('Content-Type: application/json;profile=http://realtime-listings.webservices.zpg.co.uk/docs/v1.2/schemas/listing/list.json')); 
	//curl_setopt($tuCurl, CURLOPT_HTTPHEADER, array('Content-Type: application/json;profile=https://realtime-listings-api.webservices.zpg.co.uk/live/v1/listing/list', 'Content-Length: ' . strlen($strJSON), ''));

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

function ListPropertyOnTheMarket($strJSON){
	$ch = curl_init();


	//curl_setopt($ch, CURLOPT_URL, "https://realtime-api.onthemarket.com/v1/property/sendpropertydetails");
	curl_setopt($ch, CURLOPT_URL, "https://realtime-api.onthemarket.com/v1/property/getbranchpropertylist");
	curl_setopt($ch, CURLOPT_VERBOSE, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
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

function ListPropertyBoomin($strJSON){
	$ch = curl_init();
	//curl_setopt($ch, CURLOPT_URL, "https://rtdf.boomin.com/v1/property/sendpropertydetails");
	curl_setopt($ch, CURLOPT_URL, "https://rtdf.boomin.com/v1/property/getbranchpropertylist");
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

function ListPropertyRightMove($strJSON){
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, "https://adfapi.rightmove.co.uk/v1/property/getbranchpropertylist");
	//curl_setopt($ch, CURLOPT_URL, "https://adfapi.adftest.rightmove.com/v1/property/sendpropertydetails");
	curl_setopt($ch, CURLOPT_VERBOSE, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_SSLCERT, 'streeten.pem');
	curl_setopt($ch, CURLOPT_SSLCERTPASSWD, 'zhlnpg6O');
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


if (isset($_POST['remove'])){
	$refno = $_POST['refno'];

	$p_zoopla = $_POST['p_zoopla'];
	$p_otm = $_POST['p_otm'];
	$p_boomin = $_POST['p_boomin'];
	$p_rightmove = $_POST['p_rightmove'];

	$rm_network_id = 4062;
	$otm_network_id = 1000503;
	$boomin_network_id = 1955633409;

	$pi_enabled = false;

	$rm_channel = 1;

	$otm_feed_id = intval($config['onthemarket_ref']);
	$c_rightmove_ref = intval($config['rightmove_ref']);
	$c_boomin_ref = intval($config['boomin_ref']);

	$addUpdatePropertyObjRM->network->network_id = $rm_network_id;
    $addUpdatePropertyObjOTM->network->network_id = $otm_network_id;
    $addUpdatePropertyObjBoomin->network->network_id = $boomin_network_id;

    $addUpdatePropertyObjRM->branch->branch_id = $c_rightmove_ref;
    $addUpdatePropertyObjOTM->branch->branch_id = $otm_feed_id;
    $addUpdatePropertyObjBoomin->branch->branch_id = $c_boomin_ref;

    $addUpdatePropertyObjRM->property->agent_ref = $refno;
    //$addUpdatePropertyObjRM->property->published = $pi_enabled;

    $addUpdatePropertyObjOTM->property->agent_ref = $refno;
    //$addUpdatePropertyObjOTM->property->published = $pi_enabled;

    $addUpdatePropertyObjBoomin->property->agent_ref = $refno;
    //$addUpdatePropertyObjBoomin->property->published = $pi_enabled;

    $addUpdatePropertyObjRM->branch->channel = $rm_channel; 
    //$addUpdatePropertyObjRM->branch->overseas = false;

    $addUpdatePropertyObjOTM->branch->channel = $rm_channel; 
    //$addUpdatePropertyObjOTM->branch->overseas = false;

    $addUpdatePropertyObjBoomin->branch->channel = $rm_channel; 
    //$addUpdatePropertyObjBoomin->branch->overseas = false;

	$returnMessage = '<td>';//'<td><p class="success">SUCCESS: Property successfully removed from: ';

	$rtn = "";

	if ($p_zoopla == 1){
		$deleteUpdateProperty->listing_reference = $refno;
		$zooplaMsg = DeleteUpdatePropertyZoopla(json_encode($deleteUpdateProperty));
		if (array_key_exists("STATUS",$zooplaMsg) == "FAILURE"){
			$returnMessage .= '<td><p class="error">'.$zooplaMsg['errors'][0]['message'].'<br>&nbsp;<br>Error path: '.$zooplaMsg['errors'][0]['path'].'<br> ('.$zooplaMsg.')</p></td>';
		}
		if (array_key_exists("status",$zooplaMsg) == "OK"){
			$returnMessage .= '<p class="success">'.$rtn_string.' Zoopla Upload status: '.$zooplaMsg['status'].'</p>';
			
		}
		//if ($rtn != ""){ $rtn .= ", Zoopla"; } else { $rtn .= "Zoopla"; }
	}
	if ($p_otm == 1){
		$onthemarketMsg = DeleteUpdatePropertyOnTheMarket(json_encode($addUpdatePropertyObjOTM));
							
		if ($onthemarketMsg['success'] == false){
			$returnMessage .= '<p class="error">'.$onthemarketMsg['message'].'<br>&nbsp;<br>'.$onthemarketMsg['errors'][0]['error_description'].'</p>';
		}
		if ($onthemarketMsg['success'] == true){
			$returnMessage .= '<p class="success">'.$onthemarketMsg['message'].'</p>';
		}

		if ($rtn != ""){ $rtn .= ", OnTheMarket"; } else { $rtn .= "OnTheMarket"; }
	}
	if ($p_boomin == 1){

		$deleteUpdatePropertyBoomin->listing_reference = $refno;
	    $deleteUpdatePropertyBoomin->network->network_id = $boomin_network_id;
		$deleteUpdatePropertyBoomin->branch->branch_id = $c_boomin_ref;

		$deleteUpdatePropertyBoomin->branch->channel = $rm_channel;

		$deleteUpdatePropertyBoomin->property->removal_reason = 11;

		$deleteUpdatePropertyBoomin->property->agent_ref = $refno;

		$rmv_date = (string)date("d-m-Y H:m:s");

		$deleteUpdatePropertyBoomin->property->transaction_date = $rmv_date;

		$boominMsg = RemovePropertyBoomin(json_encode($deleteUpdatePropertyBoomin));

		if ($boominMsg['success'] == false){
			$returnMessage .= '<p class="error">'.$boominMsg['message'].'<br>&nbsp;<br>'.$boominMsg['errors'][0]['error_description'].'</p></td>';
		}
			
		if ($boominMsg['success'] == true){
			$returnMessage .= '<p class="success">Boomin:'.$boominMsg['message'].'</p>';
		}

		//if ($rtn != ""){ $rtn .= ", Boomin"; } else { $rtn .= "Boomin"; }
	}
	if ($p_rightmove == 1){
		if ($rtn != ""){ $rtn .= ", RightMove"; } else { $rtn .= "RightMove"; }
	}

	//$returnMessage .= $rtn .'.</p></td>';
	$returnMessage .= '</td>';

	//$script = "<script>window.location.href = '/admin/list-portal-properties.php?success';</script>";

}



$zooplaArray = array();
$otmArray = array();
$boominArray = array();
$rmArray = array();

$listProperties->branch_reference = $c_zoopla_ref;

$zooplaMsg = ListPropertyZoopla(json_encode($listProperties));

//echo json_decode($zooplaMsg)

//if (array_key_exists("STATUS",$zooplaMsg) == "OK"){
//print_r($zooplaMsg);
//}
//Update


$keys = array_keys($zooplaMsg);

$cnt = 0;

for($i = 0; $i < count($zooplaMsg); $i++) {
    //echo $keys[$i] . "{<br>";
    foreach($zooplaMsg[$keys[$i]] as $key => $value) {

    	$cnt++;
        //echo  "<a target='_blank' href='". $value["url"] ."'>" . $value["listing_reference"] . "</a><br>";

        $zooplaArray[$value["listing_reference"]] = $value["url"];
    }
    //echo "}<br>";
}

//echo "<p><strong>Total: " .$cnt . "</strong></p>";
//echo "<p>&nbsp;</p>";
//print_r($zooplaArray);

$otm_network_id = 1000503;

$listPropertiesOTM->branch->branch_id = intval($c_onthemarket_ref);
$listPropertiesOTM->network->network_id = $otm_network_id;

$OTMMsg = ListPropertyOnTheMarket(json_encode($listPropertiesOTM));
$cnt = 0;

    foreach($OTMMsg["property"] as $key => $value) {

    	$cnt++;
        //echo  "<a target='_blank' href='https://www.onthemarket.com/details/". $value["portal_id"] ."'>" . $value["agent_ref"] . "</a><br>";

        $otmArray[$value["agent_ref"]] = $value["portal_id"];
    }


$boomin_network_id = 1955633409;

$listPropertiesBoomin->branch->branch_id = intval($c_boomin_ref);
$listPropertiesBoomin->network->network_id = $boomin_network_id;

//$boominMsg = ListPropertyBoomin(json_encode($listPropertiesBoomin));
$cnt = 0;

//print_r($boominMsg);


    foreach($boominMsg["property"] as $key => $value) {

    	$cnt++;
        //echo  "<a target='_blank' href='https://www.onthemarket.com/details/". $value["portal_id"] ."'>" . $value["agent_ref"] . "</a><br>";
        if ($value["rightmove_id"] == 0) {
        	$boominArray[$value["agent_ref"]] = "value";
        } else {
        	$boominArray[$value["agent_ref"]] = $value["rightmove_id"];
        }
        
    }


$rm_network_id = 4062;

$listPropertiesRM->branch->branch_id = intval($c_rightmove_ref);
$listPropertiesRM->network->network_id = $rm_network_id;

$rightmoveMsg = ListPropertyRightMove(json_encode($listPropertiesRM));
$cnt = 0;

//print_r($rightmoveMsg);


    foreach($rightmoveMsg["property"] as $key => $value) {

    	$cnt++;
        echo  "<a target='_blank' href='". $value["portal_id"] ."'>" . $value["agent_ref"] . "</a><br>";
        if ($value["rightmove_id"] == 0) {
        	$rmArray[$value["agent_ref"]] = "value";
        } else {
        	$rmArray[$value["agent_ref"]] = $value["rightmove_id"];
        }
        
    }

//if ($returnMessage != '') { echo $returnMessage;} 

$prop = $mysqli->query("select * from property_listings order by referencenumber asc");
echo '<div class="form-submission-enabled tab-content-outer">';
echo '<div class="properties-list-admin">';
echo '<table id="prop-table-list-Enabled" class="list-table sorted_table1">';
echo '<tr class="table-headers">';
echo '<td><strong>Reference</strong></td>';
echo '<td><strong>Property Name</strong></td>';
echo '<td><strong>Zoopla</strong></td>';
echo '<td><strong>OTM</strong></td>';
echo '<td><strong>Boomin</strong></td>';
echo '<td><strong>RightMove</strong></td>';
echo '<td><strong>Enabled</strong></td>';
echo '<td><strong></strong></td>';
echo '<td><strong></strong></td>';
echo '<td></td>';
echo '</tr>';


foreach ($prop as $row) {


$ref = "";

if (!empty($row["referencene_ext"])){
	$ref = $row["referencenumber"] . "-" .$row["referencene_ext"];
} else{
	$ref = $row["referencenumber"];
}

$zooplaVal = $zooplaArray[$ref];
unset($zooplaArray[$ref]);
$otmVal = $otmArray[$ref];
unset($otmArray[$ref]);
$boominVal = $boominArray[$ref];
unset($boominArray[$ref]);
$rmVal = $rmArray[$ref];
unset($rmArray[$ref]);

echo '<tr>';

echo '<td><p>'.$ref.'</p></td>';

echo '<td><p>'.$row["propertyname"].'</p></td>';




if (!empty($zooplaVal)){
	echo '<td><p><a target="_blank" href="'.$zooplaVal.'"><img class="feeder-img" style="margin:0 auto;" alt="Zoopla" title="Zoopla" src="images/icons/zoopla-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="Zoopla" title="Zoopla" src="images/icons/zoopla-icon.jpg"></p></td>';
}

if (!empty($otmVal)){
	echo '<td><p><a target="_blank" href="https://www.onthemarket.com/details/'.$otmVal.'"><img class="feeder-img" style="margin:0 auto;" alt="OnTheMarket" title="OnTheMarket" src="images/icons/OTM-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="OnTheMarket" title="OnTheMarket" src="images/icons/OTM-icon.jpg"></p></td>';
}

if (!empty($boominVal)){
	echo '<td><p><a target="_blank" href="'.$boominVal.'"><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></p></td>';
}

if (!empty($rmVal)){
	echo '<td><p><a target="_blank" href="'.$rmVal.'"><img class="feeder-img" style="margin:0 auto;" alt="RightMove" title="RightMove" src="images/icons/rightmove-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="RightMove" title="RightMove" src="images/icons/rightmove-icon.jpg"></p></td>';
}

if ($row['p_enabled'] == 0) { echo "<td><p><img class='tick-cross' style='margin:0 auto;' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
else { echo "<td><p><img class='tick-cross' style='margin:0 auto;' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
echo '<td><p></p></td>';
echo '<td><a class="edit-btn-eye" href="/naylius/property-listings/'.$row["item_url"].'" target="_blank"><img title="View" src="/naylius/admin/images/icons/view-eye.png"></a></td>';
echo '<td><p><a class="edit-btn" target="_blank" href="property.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></p></td>';
echo '</tr>';

}


foreach($zooplaArray as $key => $value) {

$ref = $key;


echo '<tr>';
echo '<td><p id="error">'.$ref.'</p></td>';
echo '<td><p id="error">NO PROPERTY</p></td>';

$zooplaVal = $zooplaArray[$ref];
//unset($zooplaArray[$ref]);
$otmVal = $otmArray[$ref];
$boominVal = $boominArray[$ref];
$rmVal = $rmArray[$ref];

unset($otmArray[$ref]);
unset($boominArray[$ref]);
unset($rmArray[$ref]);

if (!empty($zooplaVal)){
	echo '<td><p><a target="_blank" href="'.$zooplaVal.'"><img class="feeder-img" style="margin:0 auto;" alt="Zoopla" title="Zoopla" src="images/icons/zoopla-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="Zoopla" title="Zoopla" src="images/icons/zoopla-icon.jpg"></p></td>';
}

if (!empty($otmVal)){
	echo '<td><p><a target="_blank" href="https://www.onthemarket.com/details/'.$otmVal.'"><img class="feeder-img" style="margin:0 auto;" alt="OnTheMarket" title="OnTheMarket" src="images/icons/OTM-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="OnTheMarket" title="OnTheMarket" src="images/icons/OTM-icon.jpg"></p></td>';
}

if (!empty($boominVal)){
	echo '<td><p><a target="_blank" href="'.$boominVal.'"><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></p></td>';
}

if (!empty($rmVal)){
	echo '<td><p><a target="_blank" href="'.$rmVal.'"><img class="feeder-img" style="margin:0 auto;" alt="RightMove" title="RightMove" src="images/icons/rightmove-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="RightMove" title="RightMove" src="images/icons/rightmove-icon.jpg"></p></td>';
}

echo "<td><p><img class='tick-cross' style='margin:0 auto;' src='/naylius/admin/images/icons/cross.png' /></p></td>"; 

echo '<td><p></p></td>';
echo '<td colspan="2"><form  action="';
echo esc_url($_SERVER['REQUEST_URI']);
echo '"  method="post" enctype="multipart/form-data" id="property-form">';
$e_zoopla = 0;
if (!empty($zooplaVal)){ $e_zoopla = 1; }
echo '<input type="hidden" name="p_zoopla" value="'.$e_zoopla.'"/>';
$e_otm = 0;
if (!empty($otmVal)){ $e_otm = 1; }
echo '<input type="hidden" name="p_otm" value="'.$e_otm.'"/>';
$e_boomin = 0;
if (!empty($boominVal)){ $e_boomin = 1; }
echo '<input type="hidden" name="p_boomin" value="'.$e_boomin.'"/>';
$e_rightmove = 0;
if (!empty($rmVal)){ $e_rightmove = 1; }
echo '<input type="hidden" name="p_rightmove" value="'.$e_rightmove.'"/>';

echo '<input type="hidden" name="refno" value="'.$ref.'"/><input type="submit" name="remove" class="button" id="update-btn" value="Remove"></form></td>';
//echo '<td></td>';
echo '</tr>';

}

foreach($otmArray as $key => $value) {

$ref = $key;


echo '<tr>';
echo '<td><p id="error">'.$ref.'</p></td>';
echo '<td><p id="error">NO PROPERTY</p></td>';

$zooplaVal = "";
$otmVal = $otmArray[$ref];
$boominVal = $boominArray[$ref];
$rmVal = $rmArray[$ref];
//unset($otmArray[$ref]);
unset($boominArray[$ref]);
unset($rmArray[$ref]);

if (!empty($zooplaVal)){
	echo '<td><p><a target="_blank" href="'.$zooplaVal.'"><img class="feeder-img" style="margin:0 auto;" alt="Zoopla" title="Zoopla" src="images/icons/zoopla-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="Zoopla" title="Zoopla" src="images/icons/zoopla-icon.jpg"></p></td>';
}

if (!empty($otmVal)){
	echo '<td><p><a target="_blank" href="https://www.onthemarket.com/details/'.$otmVal.'"><img class="feeder-img" style="margin:0 auto;" alt="OnTheMarket" title="OnTheMarket" src="images/icons/OTM-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="OnTheMarket" title="OnTheMarket" src="images/icons/OTM-icon.jpg"></p></td>';
}

if (!empty($boominVal)){
	echo '<td><p><a target="_blank" href="'.$boominVal.'"><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></p></td>';
}

if (!empty($rmVal)){
	echo '<td><p><a target="_blank" href="'.$rmVal.'"><img class="feeder-img" style="margin:0 auto;" alt="RightMove" title="RightMove" src="images/icons/rightmove-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="RightMove" title="RightMove" src="images/icons/rightmove-icon.jpg"></p></td>';
}

echo "<td><p><img class='tick-cross' style='margin:0 auto;' src='/naylius/admin/images/icons/cross.png' /></p></td>"; 

echo '<td><p></p></td>';
echo '<td colspan="2"><form  action="';
echo esc_url($_SERVER['REQUEST_URI']);
echo '"  method="post" enctype="multipart/form-data" id="property-form">';
$e_zoopla = 0;
if (!empty($zooplaVal)){ $e_zoopla = 1; }
echo '<input type="hidden" name="p_zoopla" value="'.$e_zoopla.'"/>';
$e_otm = 0;
if (!empty($otmVal)){ $e_otm = 1; }
echo '<input type="hidden" name="p_otm" value="'.$e_otm.'"/>';
$e_boomin = 0;
if (!empty($boominVal)){ $e_boomin = 1; }
echo '<input type="hidden" name="p_boomin" value="'.$e_boomin.'"/>';
$e_rightmove = 0;
if (!empty($rmVal)){ $e_rightmove = 1; }
echo '<input type="hidden" name="p_rightmove" value="'.$e_rightmove.'"/>';

echo '<input type="hidden" name="refno" value="'.$ref.'"/><input type="submit" name="remove" class="button" id="update-btn" value="Remove"></form></td>';
//echo '<td></td>';
echo '</tr>';

}

foreach($boominArray as $key => $value) {

$ref = $key;


echo '<tr>';
echo '<td><p id="error">'.$ref.'</p></td>';
echo '<td><p id="error">NO PROPERTY</p></td>';

$zooplaVal = "";
$otmVal = "";
$boominVal = $boominArray[$ref];
$rmVal = $rmArray[$ref];
//unset($otmArray[$ref]);
//unset($boominArray[$ref]);
unset($rmArray[$ref]);

if (!empty($zooplaVal)){
	echo '<td><p><a target="_blank" href="'.$zooplaVal.'"><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></p></td>';
}

if (!empty($otmVal)){
	echo '<td><p><a target="_blank" href="https://www.onthemarket.com/details/'.$otmVal.'"><img class="feeder-img" style="margin:0 auto;" alt="OnTheMarket" title="OnTheMarket" src="images/icons/OTM-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="OnTheMarket" title="OnTheMarket" src="images/icons/OTM-icon.jpg"></p></td>';
}

if (!empty($boominVal)){
	echo '<td><p><a target="_blank" href="'.$boominVal.'"><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></p></td>';
}

if (!empty($rmVal)){
	echo '<td><p><a target="_blank" href="'.$rmVal.'"><img class="feeder-img" style="margin:0 auto;" alt="RightMove" title="RightMove" src="images/icons/rightmove-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="RightMove" title="RightMove" src="images/icons/rightmove-icon.jpg"></p></td>';
}


echo "<td><p><img class='tick-cross' style='margin:0 auto;' src='/naylius/admin/images/icons/cross.png' /></p></td>"; 

echo '<td><p></p></td>';
echo '<td colspan="2"><form  action="';
echo esc_url($_SERVER['REQUEST_URI']);
echo '"  method="post" enctype="multipart/form-data" id="property-form">';
$e_zoopla = 0;
if (!empty($zooplaVal)){ $e_zoopla = 1; }
echo '<input type="hidden" name="p_zoopla" value="'.$e_zoopla.'"/>';
$e_otm = 0;
if (!empty($otmVal)){ $e_otm = 1; }
echo '<input type="hidden" name="p_otm" value="'.$e_otm.'"/>';
$e_boomin = 0;
if (!empty($boominVal)){ $e_boomin = 1; }
echo '<input type="hidden" name="p_boomin" value="'.$e_boomin.'"/>';
$e_rightmove = 0;
if (!empty($rmVal)){ $e_rightmove = 1; }
echo '<input type="hidden" name="p_rightmove" value="'.$e_rightmove.'"/>';

echo '<input type="hidden" name="refno" value="'.$ref.'"/><input type="submit" name="remove" class="button" id="update-btn" value="Remove"></form></td>';
//echo '<td></td>';
echo '</tr>';

}

foreach($rmArray as $key => $value) {

$ref = $key;


echo '<tr>';
echo '<td><p id="error">'.$ref.'</p></td>';
echo '<td><p id="error">NO PROPERTY</p></td>';

$zooplaVal = "";
$otmVal = "";
$boominVal = "";
$rmVal = $rmArray[$ref];
//unset($otmArray[$ref]);
//unset($boominArray[$ref]);
//unset($rmArray[$ref]);

if (!empty($zooplaVal)){
	echo '<td><p><a target="_blank" href="'.$zooplaVal.'"><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></p></td>';
}

if (!empty($otmVal)){
	echo '<td><p><a target="_blank" href="https://www.onthemarket.com/details/'.$otmVal.'"><img class="feeder-img" style="margin:0 auto;" alt="OnTheMarket" title="OnTheMarket" src="images/icons/OTM-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="OnTheMarket" title="OnTheMarket" src="images/icons/OTM-icon.jpg"></p></td>';
}

if (!empty($boominVal)){
	echo '<td><p><a target="_blank" href="'.$boominVal.'"><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="Boomin" title="Boomin" src="images/icons/boomin-icon.png"></p></td>';
}

if (!empty($rmVal)){
	echo '<td><p><a target="_blank" href="'.$rmVal.'"><img class="feeder-img" style="margin:0 auto;" alt="RightMove" title="RightMove" src="images/icons/rightmove-icon.jpg"></a></p></td>';
} else{
	echo '<td class="grey-tr"><p><img class="feeder-img" style="margin:0 auto;" alt="RightMove" title="RightMove" src="images/icons/rightmove-icon.jpg"></p></td>';
}


echo "<td><p><img class='tick-cross' style='margin:0 auto;' src='/naylius/admin/images/icons/cross.png' /></p></td>"; 

echo '<td><p></p></td>';
echo '<td colspan="2"><form  action="';
echo esc_url($_SERVER['REQUEST_URI']);
echo '"  method="post" enctype="multipart/form-data" id="property-form">';
$e_zoopla = 0;
if (!empty($zooplaVal)){ $e_zoopla = 1; }
echo '<input type="hidden" name="p_zoopla" value="'.$e_zoopla.'"/>';
$e_otm = 0;
if (!empty($otmVal)){ $e_otm = 1; }
echo '<input type="hidden" name="p_otm" value="'.$e_otm.'"/>';
$e_boomin = 0;
if (!empty($boominVal)){ $e_boomin = 1; }
echo '<input type="hidden" name="p_boomin" value="'.$e_boomin.'"/>';
$e_rightmove = 0;
if (!empty($rmVal)){ $e_rightmove = 1; }
echo '<input type="hidden" name="p_rightmove" value="'.$e_rightmove.'"/>';

echo '<input type="hidden" name="refno" value="'.$ref.'"/><input type="submit" name="remove" class="button" id="update-btn" value="Remove"></form></td>';
//echo '<td></td>';
echo '</tr>';

}

echo '</table>';
echo '</div>';
echo '</div>';
/*
echo count($zooplaArray);
echo "<BR><BR>";
echo count($otmArray);
*/


?>



</div>

<script>

</script>


<?php if ($script != ""){
 	echo $script;
}


echo '
            
            <div class="form-submit-buttons">
            <table class="form-submit-buttons1"><tr>

            ';
            if ($returnMessage != '') { echo $returnMessage;}        

        		echo '</tr></table></div>
            ';

?>


    
<?php include 'includes/footer.php';?>
    
           






