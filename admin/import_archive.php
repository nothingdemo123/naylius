<?php include 'includes/header.php';?>

<head>
        <title>Admin: Import Archive CSV</title>
        <script src="/naylius/admin/javascript/tinymce/tinymce.min.js" type="text/javascript"></script>
        <script type="text/JavaScript" src="/naylius/admin/javascript/sha512.js"></script>
        <script src="/naylius/admin/javascript/forms.js" type="text/javascript"></script>
        <style type="text/css">
        	.mce-label{
    			display: none !important;
			}
        </style>
</head>



<div class="page-content">

<h1>Imported Archive CSV</h1>



<?php 
$file = fopen('ARCHIVED_property.csv', 'r');
$row = 0;
$lllacn = 1;

while (($line = fgetcsv($file)) !== FALSE) {
  //$line is an array of the csv elements


  $enabled = 1;

  /*if ($line[7] == "N"){
  	$enabled = 0;
  }*/

  $lat = 0;
  $long = 0;

  if (trim(addslashes($line[62])) != ""){
  	$lat = trim(addslashes($line[62]));
  }
  if (trim(addslashes($line[63])) != ""){
  	$long = trim(addslashes($line[63]));
  }




  if ($row > 0){
  	//print_r("<h2>".$line[2]." - [".$enabled."] (".$row.")</h2>" );


    $edited_link = str_replace(" ", "-", trim(addslashes($line[0]))."-".addslashes($line[1]));
    $edited_link = strtolower(str_replace(['<', '&', '=', '@', ':', '?', '/', ']', '[', '~', '^', '>', '|', '}', '{', '%', '#', '\\', '*', '`', '^', '%', '', '','\'', '.', ','], '', $edited_link));


    $name_cnt = $mysqli->query("SELECT Count(*) as count FROM property_listings_archive WHERE item_url = '".$edited_link."'");


    $n_cnt = mysqli_fetch_array($name_cnt);

    if($n_cnt){
      if ($n_cnt['count'] > 0){
        $edited_link = $edited_link ."-".$n_cnt['count'];
      }
    }


$pricePM = "";


if (trim(addslashes($line[3])) == "Lettings"){
  $pricePM = intval(floatval(trim(addslashes($line[4]))) * 52 / 12);

  $pricePM = number_format(intval($pricePM), 2);
}

$propStatus = "Available"; //typeofoffer

if (trim(addslashes($line[3])) == "Lettings"){
  $propStatus = "To Let";
}


$price = 0;
if (trim(addslashes($line[4])) != ""){
  $price = intval(trim(addslashes($line[4])));
}
 $lllacn = $lllacn +1;

  $bed = trim(addslashes($line[0]));
  if ($bed != ""){
    if (intval($bed) > 1){ $bed = $bed . " Bedrooms";} 
    else { $bed = $bed . " Bedroom";}
  }
  $recep = trim(addslashes($line[1]));
  if ($recep != ""){
    if (intval($recep) > 1){ $recep = $recep . " Receptions";} 
    else { $recep = $recep . " Reception";}
  }
  $bath = trim(addslashes($line[2]));
  if ($bath != ""){
    if (intval($bath) > 1){ $bath = $bath . " Bathrooms";} 
    else { $bath = $bath . " Bathroom";}
  }
  $pcode = trim(addslashes($line[5]));
  $propname = "";
  $roadname = "";
  $area = trim(addslashes($line[10]));
  $city = "";
  //$price = trim(addslashes($line[4]));


    


  if (trim(addslashes($line[7])) != ""){
      $propname = trim(addslashes($line[7]));
  }
  if (trim(addslashes($line[6])) != ""){
      if ($propname != "") {$propname .= ", ";}
      $propname .= trim(addslashes($line[6]));
  }
  if (trim(addslashes($line[8])) != ""){
      if ($propname != "") {$propname .= ", ";}
      $propname .= trim(addslashes($line[8]));
      $roadname = trim(addslashes($line[8]));
  }
  if (trim(addslashes($line[9])) != ""){
      if ($propname != "") {$propname .= ", ";}
      $propname .= trim(addslashes($line[9]));
      $city = trim(addslashes($line[9]));
  }


  $des = trim(addslashes($line[11]));

  $arr = explode("\n", trim(addslashes($line[12])));
  $feat_1 = $arr[0];
  $feat_2 = $arr[1];
  $feat_3 = $arr[2];
  $feat_4 = $arr[3];
  $feat_5 = $arr[4];
  $feat_6 = $arr[5];
  $feat_7 = $arr[6];
  $feat_8 = $arr[7];

  $edited_link = str_replace(" ", "-", $propname);
  $edited_link = strtolower(str_replace(['<', '&', '=', '@', ':', '?', '/', ']', '[', '~', '^', '>', '|', '}', '{', '%', '#', '\\', '*', '`', '^', '%', '', '','\'', '.', ','], '', $edited_link));




if ($row == 2){



  $lllacn = $lllacn +1;

$LLA = "<h2>INSERT into property_listings_archive (propertyname, roadname, area, city, postcode, price, displayprice, displaypricemonth, listing_type, propertytype, bedrooms, receptions, bathrooms, full_description, feature_1, feature_2, feature_3, feature_4, feature_5, feature_6, feature_7, feature_8, item_url) VALUES ('".$propname."', '".$roadname."', '".$area."', '".$city."', '".$pcode."', ".$price.", '£".$price."', '£".$pricePM."', '".trim(addslashes($line[3]))."', '', '".$bed."', '".$recep."', '".$bath."', '".$des."', '".$feat_1."', '".$feat_2."', '".$feat_3."', '".$feat_4."', '".$feat_5."', '".$feat_6."', '".$feat_7."', '".$feat_8."', '".$edited_link."')</h2>";


//$LLA = "<h2>INSERT into property_listings (propertyname = " .trim(addslashes($line[0])).", ".trim(addslashes($line[2]));

echo $LLA;
}




$result = $mysqli->query("INSERT into property_listings_archive (propertyname, roadname, area, city, postcode, price, displayprice, displaypricemonth, listing_type, propertytype, bedrooms, receptions, bathrooms, full_description, feature_1, feature_2, feature_3, feature_4, feature_5, feature_6, feature_7, feature_8, item_url) VALUES ('".$propname."', '".$roadname."', '".$area."', '".$city."', '".$pcode."', ".$price.", '£".number_format($price, 2)."', '£".$pricePM."', '".trim(addslashes($line[3]))."', '', '".$bed."', '".$recep."', '".$bath."', '".$des."', '".$feat_1."', '".$feat_2."', '".$feat_3."', '".$feat_4."', '".$feat_5."', '".$feat_6."', '".$feat_7."', '".$feat_8."', '".$edited_link."')");


 

 	printf("error: %s\n", "<h3>" . $mysqli->error . "</h3>");

  if ($mysqli->error != ""){
      echo "INSERT into property_listings_archive (propertyname, roadname, area, city, postcode, price, displayprice, displaypricemonth, listing_type, propertytype, bedrooms, receptions, bathrooms, full_description, feature_1, feature_2, feature_3, feature_4, feature_5, feature_6, feature_7, feature_8, item_url) VALUES ('".$propname."', '".$roadname."', '".$area."', '".$city."', '".$pcode."', ".$price.", '£".$price."', '£".$pricePM."', '".trim(addslashes($line[3]))."', '', '".$bed."', '".$recep."', '".$bath."', '".$des."', '".$feat_1."', '".$feat_2."', '".$feat_3."', '".$feat_4."', '".$feat_5."', '".$feat_6."', '".$feat_7."', '".$feat_8."', '".$edited_link."')";
  }


  }else{
  		print_r($line);


  }

	$row++;

	
}
echo "CSV File has been successfully Imported. <br>";
echo $row . " Properties have been added";

fclose($file);
?>


</div>



    
<?php include 'includes/footer.php';?>
    
           






