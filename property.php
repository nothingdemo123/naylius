x<?php include 'includes/header.php';?>


<?php


$cname = "";
$cemail = "";
$cphone = "";
$cmessage = "";

    if (isset($_GET['product_name'])){

    $publication_name = mysqli_real_escape_string($mysqli, $_GET['product_name']);

    $result = $mysqli->query("select * FROM property_listings WHERE item_url = '".$publication_name."'");

    $row = mysqli_fetch_array($result);

    if($row){


        $item_url = $row['item_url'];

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

        $has_features = true;

        if ($feature_1 == "" && $feature_2 == "" && $feature_3 == "" && $feature_4 == "" && $feature_5 == "" && $feature_6 == "" && $feature_7 == "" && $feature_8 == ""){
            $has_features = false;
        }

        $epc_cur = $row['epc_cur'];
        $epc_pot = $row['epc_pot'];

        $has_epc = false;

        if ($epc_cur > 0 && $epc_pot > 0){
            $has_epc = true;
        }

        $co2_cur = $row['co2_cur'];
        $co2_pot = $row['co2_pot'];

        $has_co2 = false;

        if ($co2_cur > 0 && $co2_pot > 0){
            $has_co2 = true;
        }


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



        $utilities = $row['utilities'];
        $term = $row['term'];
        $available_from = $row['available_from'];
        $construction = $row['construction'];
        $furnished = $row['furnished'];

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
    header('Location: ../publications');
}


?>

<head>
        <title><?php echo $propertyname . " | " . SITE_NAME; ?></title>
        <meta name="description" content="<?php echo $meta_description; ?>">


</head>
<script type="text/javascript" src="/naylius/javascript/jquery.flexslider-min.js"></script>
<link href="/naylius/javascript/fotorama.css" rel="stylesheet">
<script src="/naylius/javascript/fotorama.js"></script>
<link rel="stylesheet" href="/naylius/stylesheets/flexslider.css" type="text/css">
<link media="print" type="text/css" href="/naylius/stylesheets/print.css" rel="stylesheet">




<div class="page-content" style="margin-top:110px; padding-top:0;">

    <a value="Back" href="javascript:history.go(-1)"><button class="mapButtons" style="margin-top:0; margin-bottom:5px; float: right;
padding: 5px;
font-size: 0.8em;">&#8629; Back</button></a>
    <div class="property property-detail">
        <div class="featured-property  featured-visible-<?php echo $typeofoffer; ?>"><?php echo $typeofoffer; ?></div>
        <div class="property-detail-outer">
            <div class="property-images">
                <div class="property-image-sliders">
                    
                    
                    <div class="fotorama" data-nav="thumbs" data-allowfullscreen="true" data-thumbwidth="120" data-thumbheight="80">
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_1; ?>"><img  alt="<?php echo $propertyname . " - " . "Image 1"; ?>" title="<?php echo $propertyname . " - " . "Image 1"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_1; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_2; ?>"><img alt="<?php echo $propertyname . " - " . "Image 2"; ?>" title="<?php echo $propertyname . " - " . "Image 2"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_2; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_3; ?>"><img alt="<?php echo $propertyname . " - " . "Image 3"; ?>" title="<?php echo $propertyname . " - " . "Image 3"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_3; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_4; ?>"><img alt="<?php echo $propertyname . " - " . "Image 4"; ?>" title="<?php echo $propertyname . " - " . "Image 4"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_4; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_5; ?>"><img alt="<?php echo $propertyname . " - " . "Image 5"; ?>" title="<?php echo $propertyname . " - " . "Image 5"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_5; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_6; ?>"><img alt="<?php echo $propertyname . " - " . "Image 6"; ?>" title="<?php echo $propertyname . " - " . "Image 6"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_6; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_7; ?>"><img alt="<?php echo $propertyname . " - " . "Image 7"; ?>" title="<?php echo $propertyname . " - " . "Image 7"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_7; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_8; ?>"><img alt="<?php echo $propertyname . " - " . "Image 8"; ?>" title="<?php echo $propertyname . " - " . "Image 8"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_8; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_9; ?>"><img alt="<?php echo $propertyname . " - " . "Image 9"; ?>" title="<?php echo $propertyname . " - " . "Image 9"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_9; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_10; ?>"><img alt="<?php echo $propertyname . " - " . "Image 10"; ?>" title="<?php echo $propertyname . " - " . "Image 10"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_10; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_11; ?>"><img alt="<?php echo $propertyname . " - " . "Image 11"; ?>" title="<?php echo $propertyname . " - " . "Image 11"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_11; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_12; ?>"><img alt="<?php echo $propertyname . " - " . "Image 12"; ?>" title="<?php echo $propertyname . " - " . "Image 12"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_12; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_13; ?>"><img alt="<?php echo $propertyname . " - " . "Image 13"; ?>" title="<?php echo $propertyname . " - " . "Image 13"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_13; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_14; ?>"><img alt="<?php echo $propertyname . " - " . "Image 14"; ?>" title="<?php echo $propertyname . " - " . "Image 14"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_14; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_15; ?>"><img alt="<?php echo $propertyname . " - " . "Image 15"; ?>" title="<?php echo $propertyname . " - " . "Image 15"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_15; ?>" width="auto" height="80" /></a>
                        <a rel="gallery1" class="fancybox" href="<?php echo $image_16; ?>"><img alt="<?php echo $propertyname . " - " . "Image 16"; ?>" title="<?php echo $propertyname . " - " . "Image 16"; ?>" onerror="$(this).parent().remove()" src="<?php echo $image_16; ?>" width="auto" height="80" /></a>

                    </div>
                    
                </div>
                
            </div>
            <div class="property-desc">
                <h2 style="margin:0;"><span style="font-weight: 400; margin-bottom:0.3em; display:inline-block;"><?php echo $roadname; ?></span><br />
                    <span><?php echo $area; ?>, <span class="post-code-split"><?php echo $postcode; ?></span></span></h2>
                <p style="margin-top:1em;"><?php echo $headline; ?></p>
                <div class="property-lst-prices-detailed">
                
                <?php if ($listing_type == "Lettings"){ ?><h3 style="margin:0; font-weight:400;"><?php echo $displayprice; ?> pw</h3><h3 style="margin:0; font-weight:400; font-size: 14pt !important;"><?php echo $displaypricemonth; ?> pcm</h3><br><a class="fees-a" target="_blank" href="/naylius/tenancy-information">Tenancy Information</a><?php } else { ?> <h3 style="margin:0; font-weight:400;"><?php echo $displayprice; ?></h3> 

                    <?php } ?>
                
                </div>
            </div>
            
            
            
            <div class="property-features-outer">
                
                <div class="property-features features-detailed propery-icons-tbl">
                    <table style="display:table; width:auto; margin:0;">
                        <tbody>
                            <tr>
                            <td style="width: auto; clear:both;"><img alt="Bedrooms" title="Bedrooms" style="display:inline-block;" src="/naylius/images/property-icons/bed.png" /><p class="number-tag" style="display: inline-block; padding-bottom: 8px; vertical-align: text-bottom; margin-left: 15px;    font-size: 1em !important;"><?php echo $bedrooms; ?></p></td>
                                <td style="width: auto; clear:both;"><img alt="Receptions" title="Receptions" style="display:inline-block;" src="/naylius/images/property-icons/house.png" /><p class="number-tag" style="display: inline-block; padding-bottom: 8px; vertical-align: text-bottom; margin-left: 15px;    font-size: 1em !important;"><?php echo $receptions; ?></p></td>
                                
                                <td style="width: auto; clear:both;"><img alt="Bathrooms" title="Bathrooms" style="display:inline-block;" src="/naylius/images/property-icons/bathtub.png" /><p class="number-tag" style="display: inline-block; padding-bottom: 8px; vertical-align: text-bottom; margin-left: 15px;    font-size: 1em !important;"><?php echo $bathrooms; ?></p></td>
                                <td style="width: auto; clear:both;"><img alt="Garages" title="Garages" style="display:inline-block;" src="/naylius/images/property-icons/garage.png" /><p class="number-tag" style="display: inline-block; padding-bottom: 8px; vertical-align: text-bottom; margin-left: 15px;    font-size: 1em !important;"><?php echo $garage; ?></p></td>
                                <td style="width: auto; clear:both;"><img alt="Garden" title="Garden" style="display:inline-block;" src="/naylius/images/property-icons/garden.png" /><p class="number-tag" style="display: inline-block; padding-bottom: 8px; vertical-align: text-bottom; margin-left: 15px;    font-size: 1em !important;"><?php echo $garden; ?></p></td>
                            </tr>
                            
                        </tbody>
                    </table>
                    <span class="end"></span>
                    <br>
                    <ul class="features-list1">
                        <?php 
                            if (!empty($tenure)){
                                echo '<li><strong>Tenure:</strong> ' . $tenure . '</li>';
                            }
                            if (!empty($council_tax_band)){
                                echo '<li><strong>Council Tax Band:</strong> ' . $council_tax_band . '</li>';
                            }
                            if (!empty($service_charge) && $service_charge != 0){
                                echo '<li><strong>Service Charge:</strong> £' . $service_charge . '</li>';
                            }
                            if (!empty($years_remaining) && $years_remaining != 0){
                                echo '<li><strong>Time remaining on lease:</strong> ' . $years_remaining . ' years</li>';
                            }
                            if (!empty($deposit) && $deposit != 0){
                                echo '<li><strong>Deposit:</strong> £' . $deposit . '</li>';
                            }
                            if (!empty($ground_rent) && $ground_rent != 0){
                                echo '<li><strong>Ground Rent:</strong> £' . $ground_rent . '</li>';
                            }
                            if (!empty($review_period) && $review_period != 0){
                                echo '<li><strong>Ground Rent Review Period:</strong> ' . $review_period . ' years</li>';
                            }
                            if (!empty($percentage_increase) && $percentage_increase != 0){
                                echo '<li><strong>Ground Rent Percentage Increase:</strong> ' . $percentage_increase . '%</li>';
                            }
                            if (!empty($utilities)){
                                echo '<li><strong>Utilities:</strong> ' . $utilities . '</li>';
                            }
                            if (!empty($term)){
                                echo '<li><strong>Term:</strong> ' . $term . '</li>';
                            }
                            if (!empty($available_from)){
                                echo '<li><strong>Available from:</strong> ' . $available_from . '</li>';
                            }
                            if (!empty($construction)){
                                echo '<li><strong>Construction:</strong> ' . $construction . '</li>';
                            }
                            if (!empty($furnished)){
                                echo '<li><strong>Furnished:</strong> ' . $furnished . '</li>';
                            } 


                            if (!empty($heating)){
                                echo '<li><strong>Heating:</strong> ' . $heating . '</li>';
                            } 
                            if (!empty($sewerage)){
                                echo '<li><strong>Sewerage:</strong> ' . $sewerage . '</li>';
                            } 
                            if (!empty($water)){
                                echo '<li><strong>Water:</strong> ' . $water . '</li>';
                            } 
                            if (!empty($electricity)){
                                echo '<li><strong>Electricity:</strong> ' . $electricity . '</li>';
                            } 
                            if (!empty($broadband)){
                                echo '<li><strong>Broadband:</strong> ' . $broadband . '</li>';
                            } 
                            if (!empty($flooded) && $flooded == 1){
                                echo '<li><strong>Flooded:</strong> ' . 'Yes' . '</li>';
                            } 
                            if (!empty($sources_of_flooding)){
                                echo '<li><strong>Sources of Flooding:</strong> ' . $sources_of_flooding . '</li>';
                            } 
                            if (!empty($flood_defences) && $flood_defences == 1){
                                echo '<li><strong>Flood Defences:</strong> ' . 'Yes' . '</li>';
                            } 
                            if (!empty($listed) && $listed == 1){
                                echo '<li><strong>Listed:</strong> ' . 'Yes' . '</li>';
                            } 
                            if (!empty($restrictions) && $restrictions == 1){
                                echo '<li><strong>Restrictions:</strong> ' . 'Yes' . '</li>';
                            } 
                            if (!empty($required_access) && $required_access == 1){
                                echo '<li><strong>Required Access:</strong> ' . 'Yes' . '</li>';
                            } 
                            if (!empty($rights_of_way) && $rights_of_way == 1){
                                echo '<li><strong>Rights of Way:</strong> ' . 'Yes' . '</li>';
                            } 


                   


                            //$review_period = $row['review_period'];
                            //$percentage_increase = $row['percentage_increase'];
                            //$shared_ownership = $row['shared_ownership'];
                            //$deposit = $row['deposit'];
                            //$years_remaining = $row['years_remaining'];






                        ?>
                    </ul>
                </div>
                
                <span class="end"></span>
                <?php if ($has_features){ ?>
                <h3>Features</h3>
                <ul class="features-list">
                    <li><?php echo $feature_1; ?></li>
                    <li><?php echo $feature_2; ?></li>
                    <li><?php echo $feature_3; ?></li>
                    <li><?php echo $feature_4; ?></li>
                    <li><?php echo $feature_5; ?></li>
                    <li><?php echo $feature_6; ?></li>
                    <li><?php echo $feature_7; ?></li>
                    <li><?php echo $feature_8; ?></li>
                    <li><?php echo $feature_9; ?></li>
                    <li><?php echo $feature_10; ?></li>
                    <li><?php echo $feature_11; ?></li>
                    <li><?php echo $feature_12; ?></li>
                    <li><?php echo $feature_13; ?></li>
                    <li><?php echo $feature_14; ?></li>
                </ul>
                <?php } ?>
                <!--<h3>Description</h3>-->
                <div class="property-btns-desktop">
                    <div class="property-buttons-top">
                        <button class="mapButtons viewing-btn">Arrange Viewing</button>
                    </div>
                    
                    <div class="property-buttons-top pro-action-btns">

                        <?php if ($virtual_tour != "") { ?>

                        	<link href="/naylius/javascript/lity.min.css" rel="stylesheet">
							<script src="/naylius/javascript/lity.min.js"></script>

                        <a href="<?php echo $virtual_tour; ?>" target="_blank" data-lity><button style="padding-left: 50px; background-image: url(/naylius/images/cube-v1.png) !important; background-repeat: no-repeat !important; background-size: 25px !important; background-position: 10px !important;" class="mapButtons">Virtual Tour</button></a>
                        <?php } ?>
                        <?php if ($material_info != "") { ?>
                        <a href="<?php echo $material_info; ?>" target="_blank" data-lity><button class="mapButtons">Material Information</button></a>
                        <?php } ?>
                        <a href="<?php echo $floor_plan; ?>" target="_blank" class="floorplan-lnk"><button class="mapButtons">Floor Plan</button></a>
                        
                        <a href="/naylius/property-pdf/<?php echo $item_url; ?>" target="_blank"><button class="mapButtons">View PDF</button></a>
                        
                        <a value="Back" href="javascript:history.go(-1)"><button class="mapButtons">&#8629; Back</button></a>
                    </div>
                </div>

                <?php if ($has_epc || $has_co2){ ?>

                <div class="property-buttons-top pro-action-btns" >

                 <?php if ($has_epc){ ?>

                   
                        <a href="/naylius/property-epc/<?php echo $item_url; ?>" target="_blank"><button class="mapButtons">View EPC</button></a>
                    

                    <!-- <img src="/naylius/property-epc/<?php echo $item_url; ?>" /> -->

                <?php } ?>

                 <?php if ($has_co2){ ?>

                
                        <a href="/naylius/property-co2/<?php echo $item_url; ?>" target="_blank"><button class="mapButtons">View C02</button></a>
                  

                    <!-- <img src="/naylius/property-epc/<?php echo $item_url; ?>" /> -->

                <?php } ?>

                </div>

                <?php } ?>

                
            </div>

            <div class="description-resize">
                
                
               <!-- <div class="resize-hidden-text" style="display:none; max-width:900px; margin:0 auto;">-->
               <p><?php echo $full_description; ?></p>
                   <!-- <div class="property-buttons-top" style="margin-bottom:2em;"><button class="mapButtons viewing-btn">Arrange Viewing</button></div> 
                </div> 
                
                <button class="mapButtons description-resize-btn readmore-btn">Read More + </button> -->
            </div>

            <div class="property-btns-mobile">
                    <div class="property-buttons-top">
                        <button class="mapButtons viewing-btn">Arrange Viewing</button>
                    </div>
                    
                    <div class="property-buttons-top pro-action-btns">

                        <?php if ($virtual_tour != "") { ?>
                        <a href="<?php echo $virtual_tour; ?>" target="_blank"><button style="padding-left: 50px; background-image: url(/naylius/images/cube-v1.png) !important; background-repeat: no-repeat !important; background-size: 25px !important; background-position: 10px !important;" class="mapButtons">Virtual Tour</button></a>
                        <?php } ?>

                        <a href="<?php echo $floor_plan; ?>" target="_blank" class="floorplan-lnk"><button class="mapButtons">Floor Plan</button></a>
                        
                        <a href="/naylius/property-pdf/<?php echo $item_url; ?>" target="_blank"><button class="mapButtons">View PDF</button></a>
                        
                        <a value="Back" href="javascript:history.go(-1)"><button class="mapButtons">&#8629; Back</button></a>
                    </div>
            </div>
            
            <?php if ($lat != "0" && $lng != "0"){ ?>
            
            <div class="map-section-outer">
                <div class="mapButtonsSection">
                    <button class="mapButtons active" id="standardMapButton">Map</button>
                    <button class="mapButtons inactive" id="streetViewMapButton">Street View</button>
                </div>
                
                <div class="maps">
                    <div id="map_canvas">&nbsp;</div>
                    <div id="streetmap-canvas">&nbsp;</div>
                </div>
            </div>

            <?php } ?>
            
         
            
            
            

            
            
            
        </div>
        
        
        
        
        
        
        
        <div class="lat"><?php echo $lat; ?></div>
        <div class="long"><?php echo $lng; ?></div>
        
        
        
    </div>
</div>

<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAvMmVnSQ_pHF0pLkOgRIJmvxNi5rIE5O8"></script>
<script type="text/javascript">
    $(document).ready(function() {
        
        var latt= $(".lat").html();
        var long = $(".long").html() 
        
        
        if (latt != "" && long != ""){
            
            latt = parseFloat(latt);
            long = parseFloat(long);
            
            $(".map-section-outer").css("display", "block");
            
            var latlng = {
                lat: latt,
                lng: long
            };
            
            
            // create new geocoder
            var geocoder = new google.maps.Geocoder();
            var map;
            var panorama;
            
            // go off to google with the latlng variable you created
            geocoder.geocode({
                'location': latlng
            }, function(results, status) {
                if (status == google.maps.GeocoderStatus.OK) {
                    
                    var mapOptions = {
                        center: {
                            lat: latt,
                            lng: long
                        },
                        zoom: 15,
                        zoomControl: true,
                        /*styles: [
                        {
                        "featureType": "administrative.locality",
                        "elementType": "labels.text",
                        "stylers": [
                        {
                        "color": "#877670"
                        },
                        {
                        "saturation": "-24"
                        },
                        {
                        "lightness": "-71"
                        },
                        {
                        "gamma": "1.53"
                        },
                        {
                        "weight": "0.86"
                        }
                        ]
                        },
                        {
                        "featureType": "administrative.neighborhood",
                        "elementType": "labels.text",
                        "stylers": [
                        {
                        "color": "#a39595"
                        },
                        {
                        "gamma": "1.29"
                        },
                        {
                        "weight": "0.56"
                        },
                        {
                        "lightness": "-34"
                        }
                        ]
                        },
                        {
                        "featureType": "landscape.man_made",
                        "elementType": "geometry",
                        "stylers": [
                        {
                        "visibility": "on"
                        }
                        ]
                        },
                        {
                        "featureType": "landscape.man_made",
                        "elementType": "geometry.fill",
                        "stylers": [
                        {
                        "saturation": "-44"
                        },
                        {
                        "lightness": "25"
                        },
                        {
                        "gamma": "0.49"
                        },
                        {
                        "weight": "1.45"
                        }
                        ]
                        },
                        {
                        "featureType": "landscape.man_made",
                        "elementType": "geometry.stroke",
                        "stylers": [
                        {
                        "gamma": "1.00"
                        },
                        {
                        "weight": "3.50"
                        }
                        ]
                        },
                        {
                        "featureType": "landscape.natural",
                        "elementType": "geometry",
                        "stylers": [
                        {
                        "weight": "1.25"
                        },
                        {
                        "gamma": "2.12"
                        }
                        ]
                        },
                        {
                        "featureType": "poi",
                        "elementType": "all",
                        "stylers": [
                        {
                        "visibility": "simplified"
                        }
                        ]
                        },
                        {
                        "featureType": "poi",
                        "elementType": "geometry",
                        "stylers": [
                        {
                        "color": "#53a842"
                        },
                        {
                        "gamma": "1.73"
                        }
                        ]
                        },
                        {
                        "featureType": "poi",
                        "elementType": "labels.icon",
                        "stylers": [
                        {
                        "visibility": "simplified"
                        }
                        ]
                        },
                        {
                        "featureType": "poi.business",
                        "elementType": "labels.text",
                        "stylers": [
                        {
                        "visibility": "off"
                        }
                        ]
                        },
                        {
                        "featureType": "poi.business",
                        "elementType": "labels.icon",
                        "stylers": [
                        {
                        "visibility": "off"
                        }
                        ]
                        },
                        {
                        "featureType": "road",
                        "elementType": "labels.icon",
                        "stylers": [
                        {
                        "visibility": "off"
                        }
                        ]
                        },
                        {
                        "featureType": "road.highway",
                        "elementType": "geometry",
                        "stylers": [
                        {
                        "color": "#ffffff"
                        },
                        {
                        "weight": "1.00"
                        },
                        {
                        "saturation": "0"
                        },
                        {
                        "lightness": "27"
                        },
                        {
                        "gamma": "4.61"
                        }
                        ]
                        },
                        {
                        "featureType": "road.highway",
                        "elementType": "labels.icon",
                        "stylers": [
                        {
                        "visibility": "off"
                        }
                        ]
                        },
                        {
                        "featureType": "road.highway.controlled_access",
                        "elementType": "geometry.fill",
                        "stylers": [
                        {
                        "color": "#ffffff"
                        },
                        {
                        "saturation": "55"
                        },
                        {
                        "lightness": "76"
                        },
                        {
                        "gamma": "2.18"
                        },
                        {
                        "weight": "2.52"
                        }
                        ]
                        },
                        {
                        "featureType": "road.highway.controlled_access",
                        "elementType": "geometry.stroke",
                        "stylers": [
                        {
                        "color": "#fffafa"
                        },
                        {
                        "weight": "1.88"
                        }
                        ]
                        },
                        {
                        "featureType": "road.highway.controlled_access",
                        "elementType": "labels.icon",
                        "stylers": [
                        {
                        "visibility": "off"
                        },
                        {
                        "color": "#da2525"
                        }
                        ]
                        },
                        {
                        "featureType": "road.arterial",
                        "elementType": "geometry.fill",
                        "stylers": [
                        {
                        "weight": "2.13"
                        },
                        {
                        "color": "#ffffff"
                        },
                        {
                        "saturation": "-34"
                        },
                        {
                        "lightness": "33"
                        },
                        {
                        "gamma": "2.52"
                        }
                        ]
                        },
                        {
                        "featureType": "road.arterial",
                        "elementType": "geometry.stroke",
                        "stylers": [
                        {
                        "color": "#f9fffa"
                        },
                        {
                        "weight": "1.84"
                        },
                        {
                        "saturation": "-18"
                        },
                        {
                        "lightness": "52"
                        },
                        {
                        "gamma": "1.05"
                        }
                        ]
                        },
                        {
                        "featureType": "road.arterial",
                        "elementType": "labels.icon",
                        "stylers": [
                        {
                        "visibility": "off"
                        }
                        ]
                        },
                        {
                        "featureType": "road.local",
                        "elementType": "geometry",
                        "stylers": [
                        {
                        "saturation": "29"
                        },
                        {
                        "lightness": "39"
                        },
                        {
                        "gamma": "2.61"
                        }
                        ]
                        },
                        {
                        "featureType": "road.local",
                        "elementType": "geometry.fill",
                        "stylers": [
                        {
                        "color": "#ffffff"
                        },
                        {
                        "weight": "1.49"
                        },
                        {
                        "gamma": "4.28"
                        },
                        {
                        "lightness": "-5"
                        }
                        ]
                        },
                        {
                        "featureType": "road.local",
                        "elementType": "geometry.stroke",
                        "stylers": [
                        {
                        "weight": "3.80"
                        },
                        {
                        "saturation": "-18"
                        },
                        {
                        "lightness": "25"
                        },
                        {
                        "gamma": "5.46"
                        }
                        ]
                        },
                        {
                        "featureType": "transit.station",
                        "elementType": "labels.icon",
                        "stylers": [
                        {
                        "visibility": "off"
                        }
                        ]
                        }
                        ]*/
                    };
                    
                    map = new google.maps.Map(document.getElementById('map_canvas'), mapOptions);
                    
                    var myLatlng = new google.maps.LatLng(latt, long);
                    
                    var marker = new google.maps.Marker({
                        position: myLatlng,
                        icon: "/images/icons/map-pin.png",
                        map: map,
                        title: '{tag_property name}'
                    })
                    
                    var panoramaOptions = {
                        position: {
                            lat: latt,
                            lng: long
                        }
                    };
                    
                    panorama = new google.maps.StreetViewPanorama(document.getElementById('streetmap-canvas'), panoramaOptions);
                    
                    panorama.setVisible(true);
                    
                    
                } else {
                    
                }
            });
        }
        
    });
</script>
<style type="text/css">
    
    .lat, .long, .map-section-outer{
        display:none;
    }
    
    .maps{
        height:300px;
    }
    
    #map_canvas, #streetmap-canvas{
        height:100%;
    }
    
    #mapInfoManual {
        float: left;
        color: #fff;
        font: bold 11px Helvitica, Arial, sans-serif;
        width: 100%;
    }
    #googMap,
    #street_view {
        float: right;
        width: 100%;
        height: 250px;
        border: solid thin #fff;
        color: #000;
    }
    #googMap a {
        color: #0000ff;
        text-decoration: none;
    }
    #googMap IMG {
        border: none;
    }
    #street_view {
        /**/
        
        height: 250px;
        display: none;
    }
    #imStreetViewClose {
        display: none!important;
        float: right;
        width: 650px;
        height: 18px;
        text-align: right;
        display: none;
        padding-right: 3px;
    }
    .googControls {
        float: left;
        width: 100%;
        display: none;
        height: 30px;
        background-color: #000;
        margin-bottom: 2px;
        border: solid thin #fff;
    }
    .googControls ul {
        margin: 3px 0 0 3px;
        padding-left: 0;
        float: left;
        display: block;
        width: 200px;
        list-style: none;
    }
    .googControls li {
        display: inline;
        margin: 0 10px 0 0;
    }
    .googControls a {
        text-decoration: none;
        margin-left: 5px;
        line-height: 26px;
        color: #fff;
    }
    .googPrint {
        float: right;
        text-align: right;
    }
    p.infoWindowStreetAddress {
        color: #000;
        font-size: 21px;
    }
    span.imBusinessName {
        color: #ff6600;
        font: bold 16px Helvitica, Arial, sans-serif;
    }
    span.imDescription {
        color: #6699CC;
        font: bold 11px Helvitica, Arial, sans-serif;
        font-style: italic;
    }
</style>

<div id="overlay" style="display:none;">&nbsp;</div>
<div class="register-form" style="display:none;">
    
<form method="POST" action="" class="contact-form">
<h3>Arrange Viewing</h3>

<img class="register-close" src="/naylius/images/icons/menu-close-white.png" click="hideViewingForm()" alt="Close Popup" title="Close Popup">
    <div id="name_row" class="form-row">
        <div class="form-label"><label for="cname">Your name *</label></div>
        <div class="form-field"><input id="cname" name="cname" type="text" placeholder="Name *" value="<?php echo $cname ?>" data-required="1">
        <i class="fm fm-user"><img alt="Contact Icon" title="Contact Icon" src="/naylius/images/icons/contact.png"></i></div>
        <div id="name_state" class="form-state"></div>
    </div>
    <div id="email_row" class="form-row">
        <div class="form-label"><label for="cemail">Email *</label></div>
        <div class="form-field"><input id="cemail" name="cemail" type="email" placeholder="Email *" value="<?php echo $cemail ?>" data-required="1">
        <i class="fm fm-envelope"><img alt="Contact Icon" title="Contact Icon" src="/naylius/images/icons/email.png"></i></div>
        <div id="email_state" class="form-state"></div>
    </div>
    <div id="email_row" class="form-row">
            <div class="form-label"><label for="cphone">Phone</label></div>
            <div class="form-field">
                <input type="text" name="cphone" id="cphone" maxlength="255" placeholder="Phone Number *"  value="<?php echo $cphone ?>">
                <i class="fm fm-user"><img alt="Contact Icon" title="Contact Icon" src="/naylius/images/icons/phone-contact.png"></i></div>
    </div>
    <div id="message_row" class="form-row">
        <div class="form-label"><label for="cmessage">Message *</label></div>
        <div class="form-field"><textarea id="cmessage" style="margin-top: 0px; margin-bottom: 0px; height: 150px !important;" cols="30" name="cmessage" rows="10" placeholder="Message *" data-required="1"><?php echo $cmessage ?></textarea>
        <i class="fm fm-pencil"><img alt="Contact Icon" title="Contact Icon" src="/naylius/images/icons/message.png"></i></div>
        <div id="message_state" class="w-form-state"></div>
    </div>
    <div id="message_row" class="form-row">
            <div class="form-label"><label for="cname">Prove you're not a robot</label></div>
                        <div class="form-field">
                <div class="captcha-area">
    <div class="g-recaptcha" data-sitekey="6Ld2mGAUAAAAAPniMDML_IPLDlr9hxEcz87h5d0o"></div>
    <img class="captcha-img" alt="Contact Icon" title="Contact Icon" src="/naylius/images/icons/captcha.jpg">
    <input type="hidden" name="page" id="page" value="Property">
    <input type="hidden" name="propertyname" value="<?php echo $propertyname; ?>">
    </div>
    </div>
    </div>
    <input class="button home-btn" type="submit" name="submit" value="SUBMIT">
    <div class="contact-output" style="display: none;"></div>

<script type="text/javascript">
$(document).ready(function(){   
    //$('#star-rating').rating();


$(".contact-form").submit(function(e){
       $.ajax({
           type: "POST",
           //url: "/includes/send_mail_smtp.php",
           url: "/contact_functions.php",
           data: $(this).serialize(), // serializes the form's elements.
           success: function(data){
               data = JSON.parse(data);
               if(data.send != 'success'){
                   alert("Error: " + data.msg);
               }else{
                    $("#cname").val('');
                    $("#cemail").val('');
                    $("#cphone").val('');
                    $("#cmessage").val('');
                    
                    alert("Success: Message has been sent.");
               }
           }
         });

    e.preventDefault();
});



});

</script>

</form>
    
    
</div>
    
<?php include 'includes/footer.php';?>
    
           






