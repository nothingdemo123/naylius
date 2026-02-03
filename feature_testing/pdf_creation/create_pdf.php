

<?php

ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);


require('fpdf.php');


include_once '../../includes/db_connect.php';
include_once '../../includes/functions.php';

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

class PDF extends FPDF
{
// Page header
function Header()
{
    // Logo
    $this->Image('../../images/logo.png',10,6,50);
    // Arial bold 15
    $this->SetFont('Arial','B',15);
    // Move to the right
    $this->Cell(80);
    // Title
    //$this->Cell(30,10,''.$propertyname.'',1,0,'C');
    // Line break
    $this->Ln(20);
}

// Page footer
function Footer()
{
    // Position at 1.5 cm from bottom
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // Page number
    $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
}

}




// Instanciation of inherited class
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

//Images
$pdf->Image('../..'.$image_1,5,30,130);
$pdf->Image('../..'.$image_2,140,30,64);
$pdf->Image('../..'.$image_3,140,79,64);

$pdf->Ln(100);

$postcode_split = explode(" ",$postcode);

$prop_title = $headline.', '.$postcode_split[0];
//Title
$pdf->Cell(0,10,$prop_title,0,2);
$pdf->Cell(0,10,"£".$displayprice,0,2);

$pdf->SetFont('Arial','',11);

$pdf->SetFillColor(255, 255, 200);

// set color for text
$pdf->SetTextColor(0, 63, 127);

$pdf->MultiCell(100, 5, $intro_description, 0, L, false);
$pdf->MultiCell(100,5,'John Deo', 0, L, false); // Second column of row 1 

// testing

$y1=$pdf->GetY();
$pdf->MultiCell(135,6,$intro_description,1);
$y2=$pdf->GetY();

$height =- $y2 - $y1;

$pdf->SetXY(145,$YAxis1);

$pdf->MultiCell(10,$height,$intro_description,1);


$file_name = str_replace(", ", "-", $prop_title);
$file_name = str_replace(" ", "-", $file_name);

$pdf->Output($file_name.'.pdf', 'I');
?>