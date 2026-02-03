<?php

ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);


include_once '../../../includes/db_connect.php';
include_once '../../../includes/functions.php';

if (isset($_GET['product_name'])){

// Get Property Data
$publication_name = mysqli_real_escape_string($mysqli, $_GET['product_name']);

$result = $mysqli->query("select * FROM property_listings WHERE item_url = '".$publication_name."'");

$row = mysqli_fetch_array($result);

if($row){

    $title = ""; //meta title
    $meta_description = ""; // meta description;

    $id = $row['id'];

    $listing_type = $row['listing_type'];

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

$postcode_split = explode(" ",$postcode);

$prop_title = $roadname.', '.$area.', '.$postcode_split[0];


$feat_arr = [$feature_1, $feature_2, $feature_3, $feature_4, $feature_5, $feature_6, $feature_7, $feature_8];

$feature_lst = "";

$prop_arr = [$bedrooms, $receptions, $bathrooms, $garage, $garden];

$prop_lst = "";

foreach ($feat_arr as $value) {
	if ($value != ""){
    	$feature_lst .= '<tr><td style="width:20px;"><img style="width:14px; height:14px;" src="/naylius/../../images/icons/tick.png" /></td><td style="color:color: #888;">' . $value . '</td></tr>';
	}
}

$cnt = 0;

foreach ($prop_arr as $value) {

    $cnt = $cnt +1;

    if ($value != ""){

        $img = "";

        if ($cnt == 1){$img = "../../../images/property-icons/bed.png";}
        if ($cnt == 2){$img = "../../../images/property-icons/house.png";}
        if ($cnt == 3){$img = "../../../images/property-icons/bathtub.png";}
        if ($cnt == 4){$img = "../../../images/property-icons/garage.png";}
        if ($cnt == 5){$img = "../../../images/property-icons/garden.png";}
        

        $prop_lst .= '<td style="text-align:center;"><img style="width:auto; height:20px; display:inline-block;" src="'.$img.'" /><br><span style="color:color: #888; font-size:8pt;">' . $value . '</span></td>';
    }
}


$price_text = "";

if ($listing_type == "Lettings"){
    $price_text = '<h3 style="font-size:15pt; color:#4e4e4e;">'. $displayprice .' pw</h3>
            <h3 style="font-size:15pt; color:#4e4e4e;">'. $displaypricemonth .' pcm</h3>';
} else if ($listing_type == "Sales"){
    $price_text = '<h3 style="font-size:15pt; color:#4e4e4e;">'. $displayprice .'</h3>';
}


// Include the main TCPDF library (search for installation path).
require_once('tcpdf_include.php');

// create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Naylius Mckenzie');
$pdf->SetTitle($prop_title);
$pdf->SetSubject($prop_title);
$pdf->SetKeywords('');

// set default header data
//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, $prop_title, PDF_HEADER_STRING);
//$pdf->setFooterData();

// set header and footer fonts
//$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
//$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
//$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
//$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
    require_once(dirname(__FILE__).'/lang/eng.php');
    $pdf->setLanguageArray($l);
}

// ---------------------------------------------------------

// set default font subsetting mode
$pdf->setFontSubsetting(true);

// Set font
// dejavusans is a UTF-8 Unicode font, if you only need to
// print standard ASCII chars, you can use core fonts like
// helvetica or times to reduce file size.
$pdf->SetFont('dejavusans', '', 14, '', true);

$pdf->SetPrintHeader(false);
$pdf->SetPrintFooter(false);

// Add a page
// This method has several options, check the source code documentation for more information.
$pdf->AddPage();

// set text shadow effect
//$pdf->setTextShadow(array('enabled'=>true, 'depth_w'=>0.2, 'depth_h'=>0.2, 'color'=>array(196,196,196), 'opacity'=>1, 'blend_mode'=>'Normal'));

// Set some content to print






$html = '<table style="width:100%;" cellpadding="5">
    <tr>
        <td style="vertical-align:middle; font-size:12pt; width:220px">
            <img style="height: auto; width:200px; display:inline-block;" src="/naylius/../../images/logo_old.png" />
        </td>
        <td style="vertical-align:middle; font-size:12pt;">
            <div style="display:inline-block; color:#4e4e4e;">'.$prop_title.'</div>
        </td>
    </tr>
</table>
 <br>
<table style="width:100%;" cellpadding="5">
    <tr>
        <td style="text-align:center;">
            <img  style="height:300px; width:auto; display:inline-block;" src="/naylius/../..'.str_replace('..', '', $image_1).'" />
        </td>
        
    </tr>
    <tr>
        <td style="vertical-align: top; text-align:center;">
            <img style="height:100px; width:auto; margin:5px; display:inline-block;" src="/naylius/../..'.str_replace('..', '', $image_2).'" />

            <img  style="height:100px; width:auto; margin:5px; display:inline-block;" src="/naylius/../..'.str_replace('..', '', $image_3).'" />

            <img  style="height:100px; width:auto; margin:5px; display:inline-block;" src="/naylius/../..'.str_replace('..', '', $image_4).'" />
        </td>
    </tr>
</table>
    <br>
<table style="width:1000px;" cellpadding="10">
	<tr>
		<td colspan="2">
			<h1 style="margin:5px; 0 5px 0; color:#4e4e4e;">'.$prop_title.'</h1>
		</td>
	</tr>
	<tr>
		<td style="">
			<p style="font-size:10pt; color:#888;">'.$intro_description.'</p>
			<p style="font-size:10pt; color:#888;">'.$full_description.'</p>
            <div style="margin-top:50px;">
<table style="width:100%;" cellpadding="5">
 <tr>
 '.$prop_lst.'
 </tr>
</table>
</div>
		</td>
		<td style="">
		
			'.$price_text.'



		<h3 style="margin:5px; 0 5px 0; color:#4e4e4e;">Features</h3>
			<table  cellpadding="0" style="font-size:10pt; font-weight:normal;    list-style: none !important; width: 290px;">'.$feature_lst.'</table>
		</td>
	</tr>
</table>


';


// Print text using writeHTMLCell()
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

// ---------------------------------------------------------

// Close and output PDF document
// This method has several options, check the source code documentation for more information.
$file_name = str_replace(", ", "-", $prop_title);
$file_name = str_replace(" ", "-", $file_name);

$pdf->Output($file_name.'.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+
}
