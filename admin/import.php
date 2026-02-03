<?php include 'includes/header.php';?>

<head>
        <title>Admin: Import CSV</title>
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

<h1>Imported CSV</h1>



<?php 
$file = fopen('vebraproperties_edited_v1_utd.csv', 'r');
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


    $name_cnt = $mysqli->query("SELECT Count(*) as count FROM property_listings WHERE item_url = '".$edited_link."'");


    $n_cnt = mysqli_fetch_array($name_cnt);

    if($n_cnt){
      if ($n_cnt['count'] > 0){
        $edited_link = $edited_link ."-".$n_cnt['count'];
      }
    }

$bedroomVal = trim(addslashes($line[11])) == 1 ? trim(addslashes($line[11])).' Bedroom' : trim(addslashes($line[11])).' Bedrooms';


$receptionVal = trim(addslashes($line[12])) == 1 ? trim(addslashes($line[12])).' Reception' : trim(addslashes($line[12])).' Receptions';

$pricePM = "";

echo "<h3>".trim(addslashes($line[8]))."</h3>";

if (trim(addslashes($line[8])) == "Lettings"){
  $pricePM = intval(floatval(trim(addslashes($line[7]))) * 52 / 12);

  $pricePM = number_format(intval($pricePM), 2);
}

$propStatus = "Available"; //typeofoffer

if (trim(addslashes($line[8])) == "Lettings"){
  $propStatus = "To Let";
}


$price = number_format(intval(trim(addslashes($line[7]))), 2);


if ($lllacn == 1){

  $lllacn = $lllacn +1;

$LLA = "<h2>INSERT into property_listings (propertyname, roadname, area, city, postcode, price, displayprice, listing_type, propertytype, bedrooms, receptions, full_description, feature_1, feature_2, feature_3, feature_4, feature_5, feature_6, feature_7, feature_8, lng, lat, item_url, p_enabled, displaypricemonth)  VALUES ('".trim(addslashes($line[0])).", ".trim(addslashes($line[1]))."', '".trim(addslashes($line[3]))."', '".trim(addslashes($line[4]))."', '".trim(addslashes($line[5]))."', '".trim(addslashes($line[6]))."', ".$price.", '£".$price."', '".trim(addslashes($line[8]))."',  '".trim(addslashes($line[9]))."',  '".$bedroomVal."', '".$receptionVal."', '".trim(addslashes($line[13]))."', '".trim(addslashes($line[14]))."', '".trim(addslashes($line[15]))."', '".trim(addslashes($line[16]))."', '".trim(addslashes($line[17]))."', '".trim(addslashes($line[18]))."', '".trim(addslashes($line[19]))."', '".trim(addslashes($line[20]))."', '".trim(addslashes($line[21]))."', ".trim(addslashes($line[22])).", ".trim(addslashes($line[23])).", '$edited_link', 1, '$pricePM')</h2>";


//$LLA = "<h2>INSERT into property_listings (propertyname = " .trim(addslashes($line[0])).", ".trim(addslashes($line[2]));

echo $LLA;
}

$img_1 = "";
$img_2 = "";
$img_3 = "";
$img_4 = "";
$img_5 = "";
$img_6 = "";
$img_7 = "";
$img_8 = "";
$img_9 = "";
$img_10 = "";
$img_11 = "";
$img_12 = "";
$img_13 = "";
$img_14 = "";
$img_15 = "";
$img_16 = "";



$file1 = fopen('files.csv', 'r');

$row1 = 1;

while (($line1 = fgetcsv($file1)) !== FALSE) {

  if (trim(addslashes($line1[0])) == trim(addslashes($line[24])) && (strpos(trim(addslashes($line1[1])), '.jpg') !== false || strpos(trim(addslashes($line1[1])), '.png'))){
      //echo "FILE".trim(addslashes($line1[0]))." : PROPERTY".trim(addslashes($line[24]));

      if (!is_dir(getcwd().'/downloaded')) {
        mkdir(getcwd().'/downloaded', 0777, true);
        echo "no";
      } else{
        echo "yes";
      }

      $url = trim(addslashes($line1[1]));

      $arr = explode("/",$url);

      $img = getcwd()."/downloaded" . "/" . end($arr);
      //file_put_contents($img, file_get_contents($url));



      if ($row1 == 1){$img_1 = '/naylius/images/property/".end($arr);}
      if ($row1 == 2){$img_2 = '/naylius/images/property/".end($arr);}
      if ($row1 == 3){$img_3 = '/naylius/images/property/".end($arr);}
      if ($row1 == 4){$img_4 = '/naylius/images/property/".end($arr);}
      if ($row1 == 5){$img_5 = '/naylius/images/property/".end($arr);}
      if ($row1 == 6){$img_6 = '/naylius/images/property/".end($arr);}
      if ($row1 == 7){$img_7 = '/naylius/images/property/".end($arr);}
      if ($row1 == 8){$img_8 = '/naylius/images/property/".end($arr);}
      if ($row1 == 9){$img_9 = '/naylius/images/property/".end($arr);}
      if ($row1 == 10){$img_10 = '/naylius/images/property/".end($arr);}
      if ($row1 == 11){$img_11 = '/naylius/images/property/".end($arr);}
      if ($row1 == 12){$img_12 = '/naylius/images/property/".end($arr);}
      if ($row1 == 13){$img_13 = '/naylius/images/property/".end($arr);}
      if ($row1 == 14){$img_14 = '/naylius/images/property/".end($arr);}
      if ($row1 == 15){$img_15 = '/naylius/images/property/".end($arr);}
      if ($row1 == 16){$img_16 = '/naylius/images/property/".end($arr);}


      $row1++;
  }

}

fclose($file1);



$result = $mysqli->query("INSERT into property_listings (propertyname, roadname, area, city, postcode, price, displayprice, listing_type, propertytype, bedrooms, receptions, full_description, feature_1, feature_2, feature_3, feature_4, feature_5, feature_6, feature_7, feature_8, lng, lat, item_url, p_enabled, displaypricemonth, typeofoffer, image_1, image_2, image_3, image_4, image_5, image_6, image_7, image_8, image_9, image_10, image_11, image_12, image_13, image_14, image_15, image_16)  VALUES ('".trim(addslashes($line[0])).", ".trim(addslashes($line[1]))."', '".trim(addslashes($line[3]))."', '".trim(addslashes($line[4]))."', '".trim(addslashes($line[5]))."', '".trim(addslashes($line[6]))."', ".trim(addslashes($line[7])).", '£".$price."', '".trim(addslashes($line[8]))."',  '".trim(addslashes($line[9]))."',  '".$bedroomVal."', '".$receptionVal."', '".trim(addslashes($line[13]))."', '".trim(addslashes($line[14]))."', '".trim(addslashes($line[15]))."', '".trim(addslashes($line[16]))."', '".trim(addslashes($line[17]))."', '".trim(addslashes($line[18]))."', '".trim(addslashes($line[19]))."', '".trim(addslashes($line[20]))."', '".trim(addslashes($line[21]))."', ".trim(addslashes($line[22])).", ".trim(addslashes($line[23])).", '$edited_link', 1, '£".$pricePM."', '$propStatus', '$img_1', '$img_2', '$img_3', '$img_4', '$img_5', '$img_6', '$img_7', '$img_8', '$img_9', '$img_10', '$img_11', '$img_12', '$img_13', '$img_14', '$img_15', '$img_16')");


//[2] was 20
 
/*
 	$result = $mysqli->query("INSERT into property_listings (referencenumber, 
    headline, 
    propertyname, 
    price, 
    displayprice, 
    displaypricemonth,
    roadname, 
    address, 
    area, 
    city, 
    postcode, 
    bedrooms, 
    bathrooms, 
    receptions, 
    diningrooms,  
    garden, 
    garage, 
    permitparking, 
    propertytype, 
    typeofoffer, 
    intro_description, 
    full_description, 
    feature_1, 
    feature_2, 
    feature_3, 
    feature_4, 
    feature_5, 
    image_1, 
    image_2, 
    image_3, 
    image_4, 
    image_5, 
    image_6, 
    image_7, 
    image_8, 
    image_9, 
    image_10, 
    image_11, 
    image_12,
    image_13,
    image_14,
    image_15,
    image_16,
    floor_plan, 
    listing_type,
    lat, 
    lng, 
    p_enabled, 
    item_url) 
    values ('".trim(addslashes($line[16]))."', '".trim(addslashes($line[19]))."', '".trim(addslashes($line[1]))."', ".trim(addslashes($line[21])).", '".trim(addslashes($line[22]))."', '".trim(addslashes($line[23]))."', '".trim(addslashes($line[24]))."', '".trim(addslashes($line[25]))."', '".trim(addslashes($line[26]))."', '".trim(addslashes($line[27]))."', '".trim(addslashes($line[28]))."', '".trim(addslashes($line[29]))."', '".trim(addslashes($line[30]))."', '".trim(addslashes($line[31]))."', '".trim(addslashes($line[32]))."', '".trim(addslashes($line[33]))."', '".trim(addslashes($line[34]))."', '".trim(addslashes($line[35]))."', '".trim(addslashes($line[17]))."', '".trim(addslashes($line[18]))."', '".trim(addslashes($line[36]))."', '".trim(addslashes($line[37]))."', '".trim(addslashes($line[38]))."', '".trim(addslashes($line[39]))."', '".trim(addslashes($line[40]))."', '".trim(addslashes($line[41]))."', '".trim(addslashes($line[42]))."', '/naylius/images/property/".trim(addslashes($line[43]))."', '/naylius/images/property/".trim(addslashes($line[44]))."', '/naylius/images/property/".trim(addslashes($line[45]))."', '/naylius/images/property/".trim(addslashes($line[46]))."', '/naylius/images/property/".trim(addslashes($line[47]))."', '/naylius/images/property/".trim(addslashes($line[48]))."', '/naylius/images/property/".trim(addslashes($line[49]))."', '/naylius/images/property/".trim(addslashes($line[50]))."', '/naylius/images/property/".trim(addslashes($line[51]))."', '/naylius/images/property/".trim(addslashes($line[52]))."', '/naylius/images/property/".trim(addslashes($line[53]))."', '/naylius/images/property/".trim(addslashes($line[54]))."', '/naylius/images/property/".trim(addslashes($line[55]))."', '/naylius/images/property/".trim(addslashes($line[56]))."', '/naylius/images/property/".trim(addslashes($line[57]))."', '/naylius/images/property/".trim(addslashes($line[58]))."', '/naylius/images/property/".trim(addslashes($line[59]))."', 'Lettings', ".$lat.", ".$long.", ".$enabled.", '". $edited_link . "')");
*/
//print_r("<h1>" . "INSERT into property_listings (referencenumber, headline, propertyname, price, displayprice, roadname, address, area, city, postcode, propertytype, typeofoffer, bedrooms, bathrooms, receptions, diningrooms,  garden, garage, permitparking, intro_description, full_description, feature_1, feature_2, feature_3, feature_4, feature_5, feature_6, feature_7, feature_8, image_1, image_2, image_3, image_4, image_5, image_6, image_7, image_8, image_9, image_10, image_11, floor_plan, lat, lng, p_enabled, item_url) values ('".trim(addslashes($line[17]))."', '".trim(addslashes($line[20]))."', '".trim(addslashes($line[21]))."', ".trim(addslashes($line[22])).", '".trim(addslashes($line[23]))."', '".trim(addslashes($line[24]))."', '".trim(addslashes($line[25]))."', '".trim(addslashes($line[26]))."', '".trim(addslashes($line[27]))."', '".trim(addslashes($line[28]))."', '".trim(addslashes($line[18]))."', '".trim(addslashes($line[19]))."', '".trim(addslashes($line[29]))."', '".trim(addslashes($line[30]))."', '".trim(addslashes($line[31]))."', '".trim(addslashes($line[32]))."', '".trim(addslashes($line[33]))."', '".trim(addslashes($line[34]))."', '".trim(addslashes($line[35]))."', '".trim(addslashes($line[36]))."', '".trim(addslashes($line[37]))."', '".trim(addslashes($line[38]))."', '".trim(addslashes($line[39]))."', '".trim(addslashes($line[40]))."', '".trim(addslashes($line[41]))."', '".trim(addslashes($line[42]))."', '".trim(addslashes($line[43]))."', '".trim(addslashes($line[44]))."', '".trim(addslashes($line[45]))."', '".trim(addslashes($line[46]))."', '".trim(addslashes($line[47]))."', '".trim(addslashes($line[48]))."', '".trim(addslashes($line[49]))."', '".trim(addslashes($line[50]))."', '".trim(addslashes($line[51]))."', '".trim(addslashes($line[52]))."', '".trim(addslashes($line[53]))."', '".trim(addslashes($line[54]))."', '".trim(addslashes($line[55]))."', '".trim(addslashes($line[56]))."', '".trim(addslashes($line[57]))."', ".$lat.", ".$long.", ".$enabled.", ". $edited_link . ")" . "</h1>");
 

 	printf("error: %s\n", $mysqli->error);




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
    
           






