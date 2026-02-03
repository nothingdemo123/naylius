<?php

ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);


include_once '../../../includes/db_connect.php';
include_once '../../../includes/functions.php';

// Get Property Data
$result = $mysqli->query("select * FROM property_listings WHERE id = 7");

$row = mysqli_fetch_array($result);

if($row){

    $title = ""; //meta title
    $meta_description = ""; // meta description;

    $id = $row['id'];


    $referencenumber = $row['referencenumber'];
    $headline = $row['headline'];
    $propertyname = $row['propertyname'];
    $price = $row['price'];
    $displayprice = $row['displayprice'];
    $displaypricemonth = $row['displaypricemonth'];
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
}
$html = '<table style="width:100%;">
    <tr>
        <td rowspan="2" style="width:66.666%;"><img src="/naylius/../..'.$image_1.'" /></td>
        <td style="width:33.333%;"><img src="/naylius/../../images/icons/tick.png" /></td>
    </tr>
    <tr>
        <td style="width:33.333%;"><img src="/naylius/../..'.$image_3.'" /></td>
    </tr>
</table>';

echo $html;

?>