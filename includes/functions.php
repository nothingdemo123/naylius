<?php

include_once 'psl-config.php';
include_once 'send_mail_smtp.php';


function send_email($to, $subject, $message){

    //$to = "elliott@streeten.com";

    $arr = send_smtp_mail_fun($to, "No-Reply @ ".$subject, $message, $message);

    return $arr;

}


function send_email1($to, $subject, $message){



	$actual_link = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]";

	//$to = "elliott@streeten.com";
    //$to = "elliott.g@live.co.uk";


    $from = "enquiries@naylius-mckenzie.co.uk";


	$subject = $subject .= " - Naylius McKenzie";

	$headers = "From: " . $from . "\r\n";
	$headers .= "Reply-To: ". $from . "\r\n";
	//$headers .= "CC: susan@example.com\r\n";
	$headers .= "MIME-Version: 1.0\r\n";
	$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

    //$message = nl2br($message);
    //$stringWithPs = str_replace("<br /><br />", "</p>&nbsp;<p>", $message);
    //$message = "*" . $stringWithPs . "*";
    //$message = implode('</p><p>',explode('<br /><br />', nl2br($message)));

    $message = preg_replace("/\r|\n/", "", $message);

    $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
            <html xmlns="http://www.w3.org/1999/xhtml">
    
        <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>'.$subject.'</title>
        <link href="https://fonts.googleapis.com/css?family=Kanit:100,200,300" rel="stylesheet">
        <style type="text/css">

            .wrapper{
                max-width:900px;
                margin:0 auto;
            }
            * {
                font-family: "Kanit", sans-serif;
                font-weight: 100;
            }
            strong, b {
                font-weight: 700;
            }
            h3 {
                font-weight: 600;
            }
            .logo-container {
                background: rgba(0, 0, 0, 0.75);
            }
            .logo-container img {
                max-width: 350px;
                margin: 0 auto;
                display: block;
            }
            .page-content {
                padding: 2em 1.5em;
                background: #f8f7f5;
            }
            p {
                font-size: 1.1em;
                line-height: 1.4em;
                color: #888;
                width: 100%;
                margin: 0 auto;
                margin-bottom:1em;
            }
            .offer-outer p,
            .offer-outer h3,
            .offer-outer ul li {
                color: #69bd27 !important;
            }
            
            footer, .upper-footer{
                font-size: 1rem;
                background: #3a3a3a;
                padding: 2%;
            }

            .upper-footer{
                font-size:0.8em !important;
            }
            
            footer {
                font-size: 1rem;
                background: #3a3a3a;
                padding: 2%;
            }
            footer img {
                width: auto;
                height: auto;
                margin: 0 auto;
                display: block;
                margin-bottom: 1em;
            }
            .footer-inner {
                width: 100%;
                max-width: 1280px;
                margin: 0 auto;
                position: relative;
            }
            footer a:active,
            footer a:link,
            footer a:visited {
                color: #ffffff;
            }
            footer a:hover {
                color: #7eabc9;
            }
            .copyright {
                font-size: .8em;
                color: #fff;
                text-align: center;
                clear: both;
            }
            .footer-tel {
                font-size: 1.7em;
                text-align: center;
                display: block;
                margin: 0 auto;
            }
            .footer-email {
                font-size: 1.1em;
                text-align: center;
                display: block;
                margin: 0 auto;
            }
            .ourwebsite {
                text-align: center;
                display: block;
                margin: 0 auto;
            }
            .footer-nav {
                text-align: center;
            }
            .footer-nav li {
                list-style: none;
                display: inline-block;
                padding: 0.5em 1em 0.5em 1em;
            }
            footer .social-icons {
                text-align: center;
                margin-bottom: 1em;
            }
            footer .social-icons:after,
            footer .social-icons:before {
                content: "";
                display: table;
            }
            footer .social-icons:after {
                clear: both;
            }
            footer .social-icons a {
                width: 35px;
                height: 35px;
                display: inline-block;
                padding: 0 .4em;
                margin: 0;
                text-align: Center;
                margin-right: 0.7em;
            }
            footer .social-icons a:last-child {
                margin-right: 0;
            }
            
            /**************************************************************
            ***************         SOCIAL ICONS          *****************
            **************************************************************/
            .facebook {
                background: url(' . SITE_URL . '/images/icons/facebook-white.png);
                background-position: center;
                background-repeat: no-repeat;
                background-size: contain;
            }
            .facebook:hover {
                background: url(' . SITE_URL . '/images/icons/facebook.png);
                background-position: center;
                background-repeat: no-repeat;
                background-size: contain;
            }
            .twitter {
                background: url(' . SITE_URL . '/images/icons/twitter-white.png);
                background-position: center;
                background-repeat: no-repeat;
                background-size: contain;
            }
            .twitter:hover {
                background: url(' . SITE_URL . '/images/icons/twitter.png);
                background-position: center;
                background-repeat: no-repeat;
                background-size: contain;
            }


            .upper-footer{
                background:#595959;
                text-align:center;
            }

            .upper-footer p, .upper-footer a{
                color:#fff !important;
            }
        </style>
    </head>
    
    <body leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0">
    <div class="wrapper">
        <div class="logo-container">
            <a href="' . SITE_URL . '" target="_blank"><img alt="Naylius McKenzie Logo" src="' . SITE_URL . '/images/logo.png"> </a>
        </div>
        <div class="page-content">';

       $html .= $message;
       
       $html .= '</div>


        <div class="upper-footer">
            <p><a href="'.(isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]".'" target="_blank">Visit our website</a></p>
            <p>Naylius McKenzie | <a href="mailto:enquiries@naylius-mckenzie.co.uk">enquiries@naylius-mckenzie.co.uk</a> | <a href="'.(isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]".'" target="_blank">'.(isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]".'</a></p>
        </div>

        <footer>
            <div class="footer-inner">
                <div class="social-icons">
                    <a class="facebook" href="/naylius/" target="_blank"></a>
                    <a class="twitter" href="/naylius/" target="_blank"> </a>
                </div>
                <p class="copyright">Copyright © 2019 Naylius McKenzie</p> <a class="ourwebsite" href="http://www.streeten.co.uk" target="_blank" title="Website design by streeten" style="display: block; margin-top: 1em; font-size: 0.9em; color:#fff; text-decoration:none;">site by streeten</a>        </div>
        </footer>
        </div>
    </body>
    
</html>';


	
	
	/*$html .= '<footer style="font-size: 1rem; background: #3a3a3a; padding: 2%;">
    <div class="footer-inner" style="width: 100%; max-width: 1280px; margin: 0 auto; position: relative;">
        <div class="social-icons" style=" text-align: center; margin-bottom: 1em;"> 
            <a class="facebook" style="width: 35px; height: 35px; display: inline-block; padding: 0 .4em; margin: 0; text-align: Center; margin-right: 0.7em; background: url('.(isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]".'/images/icons/facebook-white.png); background-position: center; background-repeat: no-repeat; background-size: contain;" href="/naylius/" target="_blank"></a> 
            <a class="twitter" style="width: 35px; height: 35px; display: inline-block; padding: 0 .4em; margin: 0; text-align: Center; margin-right: 0.7em; background: url('.(isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]".'/images/icons/twitter-white.png); background-position: center; background-repeat: no-repeat; background-size: contain;" href="/naylius/" target="_blank"> </a> 
            <a class="linkedin" style="width: 35px; height: 35px; display: inline-block; padding: 0 .4em; margin: 0; text-align: Center; margin-right: 0.7em; background: url('.(isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]".'/images/icons/linkedin-white.png); background-position: center; background-repeat: no-repeat; background-size: contain;" href="/naylius/" target="_blank"> </a> 
            <a class="youtube" style="width: 35px; height: 35px; display: inline-block; padding: 0 .4em; margin: 0; text-align: Center; margin-right: 0.7em; background: url('.(isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]".'/images/icons/youtube-white.png); background-position: center; background-repeat: no-repeat; background-size: contain;" href="/naylius/" target="_blank"> </a>
        </div>
        <p class="copyright" style="font-size: .8em; color: #fff; text-align: center; clear: both;">© PPC - Pay Per Chapter 2017</p> 
        <a class="ourwebsite" style="text-align: center; display: block; margin: 0 auto;" href="http://www.streeten.co.uk" target="_blank" title="Website design by streeten" style="display: block; margin-top: 1em; font-size: 0.9em;">site by streeten</a> 
    </div>
</footer>';
	$html .= "</body></html>";*/

    send_smtp_mail($to, $subject, $html, $message);

    return "Your contact request have submitted successfully.";
	
   /* if (mail($to, $subject, $html, $headers)) {
        return "Your contact request have submitted successfully.";
    } else {
        return "Message delivery failed...";
    } */

}

function generate_printer_history_publications_management($mysqli){
    $publications = $mysqli->query("select publications.*, first_name, last_name, count(pub_chapters.publication_id) as chapter_count, case when membership_expiry IS NULL OR membership_expiry < now() then 1 else 0 end as disabled, p_convert_date from publications left join pub_chapters on publications.id = pub_chapters.publication_id inner join users on publications.user_id = users.id where p_convert = 1 and p_convert_done = 1 group by publications.title order by publications.title asc");

    //echo $menu->num_rows;

    if ($publications->num_rows > 0){
        echo "<tr class='table-headers'>";
            echo "<td><strong>Title</strong></td>";
            echo "<td><strong>Request Date</strong></td>";
            echo "<td><strong>Name</strong></td>";
            echo "<td><strong>Chapters</strong></td>";
            echo "<td><strong>Published</strong></td>";
            echo "<td><strong>Enabled</strong></td>";
            echo '<td></td>';
            echo "</tr>";

        foreach ($publications as $row) {
            echo "<tr>";
            echo "<td><p class='td-headers'><strong>Title</strong></p><p>".$row['title']."</p></td>";
            echo "<td><p class='td-headers'>".$row['p_convert_date']."</td>";
            echo "<td><p class='td-headers'><strong>Username</strong></p><p>".$row['first_name']. " ".$row['last_name']."</p></td>";
            echo "<td><p class='td-headers'><strong>Chapters</strong></p><p>".$row['chapter_count']."</p></td>";
            if ($row['published'] == 0) { echo "<td><p class='td-headers'><strong>Published</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p class='td-headers'><strong>Published</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
            if ($row['disabled'] == 1) { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
            echo '<td><p><a class="edit-btn" href="publication.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></p></td>';
            echo "</tr>";
        }
    }
    else{
        echo "<tr><td><p class='error'>No records</p></td></tr>";
    }
 }

   function generate_properties_management_archive_lists($mysqli, $where, $tbl){
    $publications = $mysqli->query("select id, displayprice, typeofoffer, referencenumber, propertyname, image_1, p_enabled, sort_order
     from property_listings_archive where removed = 0 order by price");

    //echo $menu->num_rows;
    $rtn_txt = "";

    $rtn_txt .= '<table id="prop-table-list-'.$tbl.'" class="list-table sorted_table1">';

    if ($publications->num_rows > 0){
            $rtn_txt .= "<tr class='table-headers'>";
            $rtn_txt .= '<td><strong>Order</strong></td>';
            $rtn_txt .= "<td><strong>Image</strong></td>";
            $rtn_txt .= "<td class='sorting-header1' onclick='sortTable1".$tbl."(2)'><strong>Property Name</strong><!--<img src='/naylius/admin/images/icons/sort_icon.png' />--></td>";
            //echo "<td><strong>Reference Number</strong></td>";
            $rtn_txt .= "<td class='sorting-header1' onclick='sortTable1".$tbl."(3)'><strong>Type of Offer</strong><!--<img src='/naylius/admin/images/icons/sort_icon.png' />--></td>";
            $rtn_txt .= "<td class='sorting-header1' onclick='sortTable1".$tbl."(4)'><strong>Price</strong><!--<img src='/naylius/admin/images/icons/sort_icon.png' />--></td>";
            $rtn_txt .= "<td><strong>Enabled</strong></td>";
            $rtn_txt .= '<td></td>';
            $rtn_txt .= '<td></td>';
            $rtn_txt .= "</tr>";

        foreach ($publications as $row) {
            $rtn_txt .= "<tr class='tr-sortable' data-id='".$row['id']."'>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Sort</strong></p><p><img class='move-arrow' src='/naylius/admin/images/icons/move-arrow.png' /></p></td>";
            $rtn_txt .= '<td><p class="td-headers"><strong>Image</strong></p><p><a  href="property.php?id=' . $row['id'] . '"><img class="property-list-img" src="'.$row['image_1'].'" /></p></td></a>';
            $rtn_txt .= "<td><p class='td-headers'><strong>Property Name</strong></p><p>".$row['propertyname']."</p></td>";
            //echo "<td><p class='td-headers'><strong>Reference Number</strong></p><p>".$row['referencenumber']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Type of Offer</strong></p><p>".$row['typeofoffer']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Price</strong></p><p>".$row['displayprice']."</p></td>";
            if ($row['p_enabled'] == 0) { $rtn_txt .= "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { $rtn_txt .= "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
            $rtn_txt .= '<td><p><a class="edit-btn" href="archive-property.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></p></td>';
            $rtn_txt .= '<td><p><input type="submit" name="delete" class="button" id="'.$row['id'].'" value="Delete"></p></td>';
            
            $rtn_txt .= "</tr>";
        }
    }
    else{
        $rtn_txt .= "<tr><td><p class='error'>No records</p></td></tr>";
    }

    /*$rtn_txt .= '<tr>';
    $rtn_txt .= '<td colspan="8">';
    $rtn_txt .= '<input class="button" onclick="window.location.href=\'/admin/property.php\'" type="submit" value="Add New">';
    $rtn_txt .= '</td>';
    $rtn_txt .= '</tr>';*/
    $rtn_txt .= '</table>';
    $rtn_txt .= '';

    return $rtn_txt;
 }

  function generate_properties_management_lists($mysqli, $where, $tbl){
    $publications = $mysqli->query("select id, displayprice, typeofoffer, referencenumber, propertynumber, propertyname, image_1, p_enabled, sort_order
     from property_listings ". $where ." order by price");

    //echo $menu->num_rows;
    $rtn_txt = "";

    $rtn_txt .= '<table id="prop-table-list-'.$tbl.'" class="list-table sorted_table1">';

    if ($publications->num_rows > 0){
            $rtn_txt .= "<tr class='table-headers'>";
            $rtn_txt .= '<td><strong>Order</strong></td>';
            $rtn_txt .= "<td><strong>Image</strong></td>";
            $rtn_txt .= "<td class='sorting-header' onclick='sortTable".$tbl."(2)'><strong>Property Name</strong><img src='/naylius/admin/images/icons/sort_icon.png' /></td>";
            //echo "<td><strong>Reference Number</strong></td>";
            $rtn_txt .= "<td class='sorting-header' onclick='sortTable".$tbl."(3)'><strong>Type of Offer</strong><img src='/naylius/admin/images/icons/sort_icon.png' /></td>";
            $rtn_txt .= "<td class='sorting-header' onclick='sortTable".$tbl."(4)'><strong>Price</strong><img src='/naylius/admin/images/icons/sort_icon.png' /></td>";
            $rtn_txt .= "<td><strong>Enabled</strong></td>";
            $rtn_txt .= '<td></td>';
            $rtn_txt .= "</tr>";

        foreach ($publications as $row) {
            $rtn_txt .= "<tr class='tr-sortable' data-id='".$row['id']."'>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Sort</strong></p><p><img class='move-arrow' src='/naylius/admin/images/icons/move-arrow.png' /></p></td>";
            $rtn_txt .= '<td><p class="td-headers"><strong>Image</strong></p><p><a  href="property.php?id=' . $row['id'] . '"><img class="property-list-img" src="'.$row['image_1'].'" /></p></td></a>';
            $rtn_txt .= "<td><p class='td-headers'><strong>Property Name</strong></p><p>".$row['propertynumber'].", ".$row['propertyname']."</p></td>";
            //echo "<td><p class='td-headers'><strong>Reference Number</strong></p><p>".$row['referencenumber']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Type of Offer</strong></p><p>".$row['typeofoffer']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Price</strong></p><p>".$row['displayprice']."</p></td>";
            if ($row['p_enabled'] == 0) { $rtn_txt .= "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { $rtn_txt .= "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
            $rtn_txt .= '<td><p><a class="edit-btn" href="property.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></p></td>';
            
            $rtn_txt .= "</tr>";
        }
    }
    else{
        $rtn_txt .= "<tr><td><p class='error'>No records</p></td></tr>";
    }

    /*$rtn_txt .= '<tr>';
    $rtn_txt .= '<td colspan="8">';
    $rtn_txt .= '<input class="button" onclick="window.location.href=\'/admin/property.php\'" type="submit" value="Add New">';
    $rtn_txt .= '</td>';
    $rtn_txt .= '</tr>';*/
    $rtn_txt .= '</table>';
    $rtn_txt .= '';

    return $rtn_txt;
 }


 function generate_properties_management($mysqli, $where){
    $publications = $mysqli->query("select id, displayprice, typeofoffer, referencenumber, propertyname, image_1, p_enabled, sort_order
     from property_listings ". $where ." order by sort_order asc");

    //echo $menu->num_rows;
    $rtn_txt = "";

    $rtn_txt .= '<table id="prop-table-list-Enabled" class="list-table sorted_table">';

    if ($publications->num_rows > 0){
            //$rtn_txt .= "<thead>";
            $rtn_txt .= "<tr class='table-headers'>";
            $rtn_txt .= '<td><strong>Order</strong></td>';
            $rtn_txt .= "<td><strong>Image</strong></td>";
            $rtn_txt .= "<td><strong>Property Name</strong></td>";
            //echo "<td><strong>Reference Number</strong></td>";
            $rtn_txt .= "<td><strong>Type of Offer</strong></td>";
            //$rtn_txt .= "<td class='sorting-header1' onclick='sortTableEnabled(4)'><strong>Price</strong><img src='/naylius/admin/images/icons/sort_icon.png'></td>";
            $rtn_txt .= "<td class='sorting-header1'><strong>Price</strong></td>";
            $rtn_txt .= "<td><strong>Enabled</strong></td>";
            $rtn_txt .= "<td></td>";
            $rtn_txt .= "</tr>";
            //$rtn_txt .= "</thead>";

        foreach ($publications as $row) {
            $rtn_txt .= "<tr class='tr-sortable' data-id='".$row['id']."'>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Sort</strong></p><p><img class='move-arrow' src='/naylius/admin/images/icons/move-arrow.png' /></p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Image</strong></p><p><img class='property-list-img' src='/naylius".$row['image_1']."' /></p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Property Name</strong></p><p>".$row['propertyname']."</p></td>";
            //echo "<td><p class='td-headers'><strong>Reference Number</strong></p><p>".$row['referencenumber']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Type of Offer</strong></p><p>".$row['typeofoffer']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Price</strong></p><p>".$row['displayprice']."</p></td>";
            if ($row['p_enabled'] == 0) { $rtn_txt .= "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { $rtn_txt .= "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
            $rtn_txt .= '<td><p><a class="edit-btn" href="property.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></p></td>';
            
            $rtn_txt .= "</tr>";
        }
    }
    else{
        $rtn_txt .= "<tr><td><p class='error'>No records</p></td></tr>";
    }

    /*$rtn_txt .= '<tr>';
    $rtn_txt .= '<td colspan="8">';
    $rtn_txt .= '<input class="button" onclick="window.location.href=\'/admin/property.php\'" type="submit" value="Add New">';
    $rtn_txt .= '</td>';
    $rtn_txt .= '</tr>';*/
    $rtn_txt .= '</table>';
    $rtn_txt .= '';

    return $rtn_txt;
 }




 function generate_form_new_submissions_management($mysqli){

    $submissions = $mysqli->query("select * from contact_form where been_read = 0 order by date desc");

    $rtn_txt = "";

    if ($submissions->num_rows > 0){

        $rtn_txt .= '<table class="list-table">';
            $rtn_txt .= "<tr class='table-headers'>";
            $rtn_txt .= "<td><strong>Date</strong></td>";
            $rtn_txt .= "<td><strong>Name</strong></td>";
            $rtn_txt .= "<td><strong>Email</strong></td>";
            $rtn_txt .= "<td><strong>Phone</strong></td>";
            $rtn_txt .= "<td><strong>Subject / Message</strong></td>";
            $rtn_txt .= "<td><strong>Read?</strong></td>";
            $rtn_txt .= "</tr>";

        foreach ($submissions as $row) {
            $rtn_txt .= "<tr>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Date</strong></p><p>".$row['date']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Name</strong></p><p>".$row['name']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Email</strong></p><p>".$row['email']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Phone</strong></p><p>".$row['phone']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Subject / Message</strong></p><p><strong>".$row['subject']."</strong><br>".$row['message']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Read?</strong></p><p><strong><input name='markread' id='".$row['id']."' type='checkbox'></strong></p></td>";



            $rtn_txt .= "</tr>";
        }


        $rtn_txt .= '</table>';

    }



    return $rtn_txt;

 }

  function generate_form_read_submissions_management($mysqli){

    $submissions = $mysqli->query("select * from contact_form where been_read = 1");

    $rtn_txt = "";

    if ($submissions->num_rows > 0){

        $rtn_txt .= '<table class="list-table">';
            $rtn_txt .= "<tr class='table-headers'>";
            $rtn_txt .= "<td><strong>Date</strong></td>";
            $rtn_txt .= "<td><strong>Name</strong></td>";
            $rtn_txt .= "<td><strong>Email</strong></td>";
            $rtn_txt .= "<td><strong>Phone</strong></td>";
            $rtn_txt .= "<td><strong>Subject / Message</strong></td>";
            $rtn_txt .= "</tr>";

        foreach ($submissions as $row) {
            $rtn_txt .= "<tr>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Date</strong></p><p>".$row['date']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Name</strong></p><p>".$row['name']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Email</strong></p><p>".$row['email']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Phone</strong></p><p>".$row['phone']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Subject / Message</strong></p><p><strong>".$row['subject']."</strong><br>".$row['message']."</p></td>";
            $rtn_txt .= "</tr>";
        }


        $rtn_txt .= '</table>';

    }



    return $rtn_txt;

 }

 function generate_form_new_submissions_management_valuation($mysqli){

    $submissions = $mysqli->query("select * from valuation_form where been_read = 0 order by date desc");

    $rtn_txt = "";

    if ($submissions->num_rows > 0){

        $rtn_txt .= '<table class="list-table">';
            $rtn_txt .= "<tr class='table-headers'>";
            $rtn_txt .= "<td><strong>Date</strong></td>";
            $rtn_txt .= "<td><strong>Name</strong></td>";
            $rtn_txt .= "<td><strong>Email</strong></td>";
            $rtn_txt .= "<td><strong>Phone</strong></td>";
            $rtn_txt .= "<td><strong>Address</strong></td>";
            $rtn_txt .= "<td><strong>Message</strong></td>";
            $rtn_txt .= "<td><strong>Read?</strong></td>";
            $rtn_txt .= "</tr>";

        foreach ($submissions as $row) {
            $rtn_txt .= "<tr>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Date</strong></p><p>".$row['date']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Name</strong></p><p>".$row['name']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Email</strong></p><p>".$row['email']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Phone</strong></p><p>".$row['phone']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Address</strong></p><p>".$row['address']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Message</strong></p><p>".$row['message']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Read?</strong></p><p><strong><input name='markread' id='".$row['id']."' type='checkbox'></strong></p></td>";



            $rtn_txt .= "</tr>";
        }


        $rtn_txt .= '</table>';

    }



    return $rtn_txt;

 }

  function generate_form_read_submissions_management_valuation($mysqli){

    $submissions = $mysqli->query("select * from valuation_form where been_read = 1");

    $rtn_txt = "";

    if ($submissions->num_rows > 0){

        $rtn_txt .= '<table class="list-table">';
            $rtn_txt .= "<tr class='table-headers'>";
            $rtn_txt .= "<td><strong>Date</strong></td>";
            $rtn_txt .= "<td><strong>Name</strong></td>";
            $rtn_txt .= "<td><strong>Email</strong></td>";
            $rtn_txt .= "<td><strong>Phone</strong></td>";
            $rtn_txt .= "<td><strong>Address</strong></td>";
            $rtn_txt .= "<td><strong>Message</strong></td>";
            $rtn_txt .= "<td><strong>Read?</strong></td>";
            $rtn_txt .= "</tr>";

        foreach ($submissions as $row) {
            $rtn_txt .= "<tr>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Date</strong></p><p>".$row['date']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Name</strong></p><p>".$row['name']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Email</strong></p><p>".$row['email']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Phone</strong></p><p>".$row['phone']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Address</strong></p><p>".$row['address']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Message</strong></p><p>".$row['message']."</p></td>";
            $rtn_txt .= "<td><p class='td-headers'><strong>Read?</strong></p><p><strong><input name='markread' id='".$row['id']."' type='checkbox'></strong></p></td>";



            $rtn_txt .= "</tr>";
        }


        $rtn_txt .= '</table>';

    }



    return $rtn_txt;

 }

function generate_user_management($mysqli){
    $user = $mysqli->query("select *, case users.user_level
        when 1 then 'Admin'
        when 2 then 'Author'
        when 3 then 'Printer'
        when 4 then 'Customer'
        end as user_type
        from users");

    //echo $menu->num_rows;

    if ($user->num_rows > 0){
        echo "<tr class='table-headers'>";
            echo "<td><strong>Username</strong></td>";
            echo "<td><strong>Email</strong></td>";
            echo "<td><strong>User Type</strong></td>";
            echo "<td><strong>Access</strong></td>";
            echo '<td></td>';
            echo "</tr>";

        foreach ($user as $row) {
            echo "<tr>";
            echo "<td><p class='td-headers'><strong>Username</strong></p><p>".$row['first_name']. ' ' .$row['last_name']."</p></td>";
            echo "<td><p class='td-headers'><strong>Email</strong></p><p>".$row['email']."</p></td>";
            echo "<td><p class='td-headers'><strong>User Type</strong></p><p>".$row['user_type']."</p></td>";
            if ($row['disabled'] == 1) { echo "<td><p class='td-headers'><strong>Access</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p class='td-headers'><strong>Access</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
            echo '<td><p><a class="edit-btn" href="user.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></a></td>';
            echo "</tr>";
        }
    }
    else{
        echo "<tr><td><p class='error'>No records</p></td></tr>";
    }
 }

function generate_page_management($mysqli){
    $menu = $mysqli->query("select web_pages.*, count(web_page_children.parent_id) as parent_count, count(wpc.child_id) as child_count from web_pages left join web_page_children on web_pages.id = web_page_children.parent_id left join web_page_children as wpc on web_pages.id = wpc.child_id group by web_pages.title order by sort_order asc");
    //echo $menu->num_rows;

    if ($menu->num_rows > 0){
        echo "<tr class='table-headers'>";
            echo "<td><strong>Title</strong></td>";
            echo "<td><strong>View</strong></td>";
            echo "<td><strong>Enabled</strong></td>";
            echo '<td></td>';
            echo "</tr>";

        foreach ($menu as $row) {

            if ($row['parent_count'] > 0){
                $sub_menu = $mysqli->query("select web_pages.* FROM web_pages INNER JOIN web_page_children ON web_pages.id = web_page_children.child_id WHERE web_page_children.parent_id = " . $row['id'] . " order by sort_order asc");

                    echo "<tr>";
                    echo "<td>".$row['title']."</td>";
                    echo "<td><a  class='edit-btn' target='_blank' href='".$row['link']."'><img title='View' src='/naylius/admin/images/icons/ex-link.png'></a></td>";
                    if ($row['enabled'] == 1) { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
                    else { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
                    echo '<td><a class="edit-btn" href="web-page.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></td>';
                    echo "</tr>";

                if ($sub_menu->num_rows > 0){

                    foreach ($sub_menu as $row_1) {
                        echo "<tr class='sub-page1'>";
                        echo "<td> - ".$row_1['title']."</td>";
                        echo "<td><a  class='edit-btn' target='_blank' href='".$row_1['link']."'><img title='View' src='/naylius/admin/images/icons/ex-link.png'></a></td>";
                        if ($row_1['enabled'] == 1) { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
                        else { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
                        echo '<td><a class="edit-btn" href="web-page.php?id=' . $row_1['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></td>';
                        echo "</tr>";
                    }

                }
                
            }
            elseif ($row['child_count'] == 0) {
                echo "<tr>";
                echo "<td>".$row['title']."</td>";
                echo "<td><a  class='edit-btn' target='_blank' href='".$row['link']."'><img title='View' src='/naylius/admin/images/icons/ex-link.png'></a></td>";
                if ($row['enabled'] == 1) { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
                else { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
                echo '<td><a class="edit-btn" href="web-page.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></td>';
                echo "</tr>";
            }
        }
    }
    else{
        echo "<tr><td><p class='error'>No records</p></td></tr>";
    }

}

function upload_file($dir, $file){
    $target_dir = $dir; //"uploads/";
    $target_file = $target_dir . basename($file["name"]);
    $uploadOk = 1;
    $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
    // Check if image file is a actual image or fake image
    if(isset($_POST["submit"])) {
        $check = getimagesize($file["tmp_name"]);
        if($check !== false) {
            echo "File is an image - " . $check["mime"] . ".";
            $uploadOk = 1;
        } else {
            echo "File is not an image.";
            $uploadOk = 0;
        }
    }
    // Check if file already exists
    if (file_exists($target_file)) {
        echo "Sorry, file already exists.";
        $uploadOk = 0;
    }
    // Check file size
    if ($_FILES["fileToUpload"]["size"] > 500000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }
    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" ) {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }
    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            echo "The file ". basename( $file["name"]). " has been uploaded.";
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}

function generate_properties_front_resize($mysqli){
    $rtn = "";

    $menu = $mysqli->query("select * from property_listings where p_enabled = 1 order by sort_order asc");

    //echo $menu->num_rows;

    //str_replace(".php","",$row['link'])

    foreach ($menu as $row) {

        $p_bedrooms = explode(" ", $row['bedrooms']);

        if ($p_bedrooms[0] == "Studio"){
            $p_bedrooms = 1;
        } else{
            $p_bedrooms = intval($p_bedrooms[0]);
        }

        $p_bathrooms = explode(" ", $row['bathrooms']);
        $p_bathrooms = intval($p_bathrooms[0]);

        $p_receptions = explode(" ", $row['receptions']);
        $p_receptions = intval($p_receptions[0]);


            $rtn .= '<div id="property-inner" class="property-list property">
    <a href="/naylius/property-listings/'.$row['item_url'].'">
        <div class="featured-property  featured-visible-'.$row['typeofoffer'].'">'.$row['typeofoffer'].'</div>
        <div class="property-images">
            <img src="/naylius/'.ltrim(str_replace('../', '', $row['image_1']), '/').'" /> 
        </div>
        <div class="property-desc property-desc-top" style="">
            <div class="desc-p-tags">
                <p style="font-weight: 600;">'.$row['roadname'].'</p>
                <p>'.$row['area'].', <span class="post-code-split1">'.$row['postcode'].'</span></p>


            </div>

        <div class="property-lst-prices">
            <h3 style="font-weight: 400; margin:0 !important;">'.$row['displayprice'].'</h3>
            
        
        </div>

        <div class="property-desc1">
            <p>'.$row['intro_description'].'</p>
            <div class="property-features">
                <table>
                    <tr>
                        <td><img src="/naylius/images/property-icons/house.png" /><p class="number-tag">'.$p_receptions.'</p></td>
                        <td><img src="/naylius/images/property-icons/bed.png" /><p class="number-tag">'.$p_bedrooms.'</p></td>
                        <td><img src="/naylius/images/property-icons/bathtub.png" /><p class="number-tag">'.$p_bathrooms.'</p></td>
                        <td><img src="/naylius/images/property-icons/garage.png" /><p class="number-tag">'.$row['garage'].'</p></td>
                        <td><img src="/naylius/images/property-icons/garden.png" /><p class="number-tag">'.$row['garden'].'</p></td>
                    </tr>
                </table>


            </div>
            <div class="end"></div>
            </div>
        </div>

        <div class="end"></div>
    </a>
</div>';


    }


    return $rtn;

}

function generate_properties_front_lettings($mysqli){
    $rtn = "";

    $menu = $mysqli->query("select * from property_listings where p_enabled = 1 AND listing_type = 'Lettings' order by price asc");

    //echo $menu->num_rows;

    //str_replace(".php","",$row['link'])

    foreach ($menu as $row) {

        $p_bedrooms = explode(" ", $row['bedrooms']);

        if ($p_bedrooms[0] == "Studio"){
            $p_bedrooms = 1;
        } else{
            $p_bedrooms = intval($p_bedrooms[0]);
        }

        $p_propertyname = $row['propertyname'];

        $p_bathrooms = explode(" ", $row['bathrooms']);
        $p_bathrooms = intval($p_bathrooms[0]);

        $p_receptions = explode(" ", $row['receptions']);
        $p_receptions = intval($p_receptions[0]);

        $des = $row['intro_description'];

        if ($des == ""){
            $des = $row['full_description'];


            $html = html_entity_decode(strip_tags($row['full_description']));
                        
            $strArray = explode('.', $html);

            $paragraph = substr($html, 0, 250);

            $des = $strArray[0];
        }
        
        $parking = $row['garage'];

        if ($parking == "Residents car parking permit available to purchase from local authority"){
            $parking = "Yes";
        }
        if ($parking == "This flat is NOT entitled to purchase a residents car parking permit"){
            $parking = "No";
        }

            $rtn .= '<div id="property-inner" class="property-list property">
    <a href="/naylius/property-listings/'.$row['item_url'].'">
        <div class="featured-property  featured-visible-'.$row['typeofoffer'].'">'.$row['typeofoffer'].'</div>
        <div class="property-images">
            <img alt="'.$p_propertyname . ' -  Image 1" title="'.$p_propertyname . ' -  Image 1" src="/naylius/'.ltrim(str_replace('../', '', $row['image_1']), '/').'" />
        </div>
        <div class="property-desc property-desc-top" style="">
            <div class="desc-p-tags">
                <p style="font-weight: 600;">'.$row['roadname'].'</p>
                <p>'.$row['area'].', <span class="post-code-split">'.$row['postcode'].'</span></p>


            </div>

        <div class="property-lst-prices">
            <h3 style="font-weight: 400; margin:0 !important;">'.$row['displayprice'].' pw</h3>
            <h3 style="font-weight: 400; margin:0 !important; font-size: 14pt !important;">'.$row['displaypricemonth'].' pcm</h3><br>
            <a class="fees-a" target="_blank" href="/naylius/tenancy-information">Tenancy Information</a>    
        </div>

        <div class="property-desc1">
            <p>'.$des.'.</p>
            <div class="property-features">
                <table>
                    <tr>
                        <td><img alt="Bedrooms" title="Bedrooms" src="/naylius/images/property-icons/bed.png" /><p class="lst-bedrooms number-tag">'.$p_bedrooms.'</p></td>
                        <td><img alt="Receptions" title="Receptions" src="/naylius/images/property-icons/house.png" /><p class="number-tag">'.$p_receptions.'</p></td>
                        
                        <td><img alt="Bathrooms" title="Bathrooms" src="/naylius/images/property-icons/bathtub.png" /><p class="number-tag">'.$p_bathrooms.'</p></td>
                        <td><img alt="Garages" title="Garages" src="/naylius/images/property-icons/garage.png" /><p class="number-tag">'.$parking.'</p></td>
                        <td><img alt="Garden" title="Garden" src="/naylius/images/property-icons/garden.png" /><p class="number-tag" style="font-size: 9pt !important; line-height: 15px !important;">'.$row['garden'].'</p></td>
                    </tr>
                </table>


            </div>
            <div class="end"></div>
            </div>
        </div>

        <div class="end"></div>
    </a>
</div>';


    }


    return $rtn;

}

function generate_properties_front_sales($mysqli){
    $rtn = "";

    $menu = $mysqli->query("select * from property_listings where p_enabled = 1 AND listing_type = 'Sales' order by price desc");

    //echo $menu->num_rows;

    //str_replace(".php","",$row['link'])

    foreach ($menu as $row) {

        $p_bedrooms = explode(" ", $row['bedrooms']);

        if ($p_bedrooms[0] == "Studio"){
            $p_bedrooms = 1;
        } else{
            $p_bedrooms = intval($p_bedrooms[0]);
        }

        $p_propertyname = $row['propertyname'];

        $p_bathrooms = explode(" ", $row['bathrooms']);
        $p_bathrooms = intval($p_bathrooms[0]);

        $p_receptions = explode(" ", $row['receptions']);
        $p_receptions = intval($p_receptions[0]);

        $des = $row['intro_description'];

        if ($des == ""){
            $des = $row['full_description'];


            $html = html_entity_decode(strip_tags($row['full_description']));
                        
            $strArray = explode('.', $html);

            $paragraph = substr($html, 0, 250);

            $des = $strArray[0];
        }

        $parking = $row['garage'];

        if ($parking == "Residents car parking permit available to purchase from local authority"){
            $parking = "Yes";
        }
        if ($parking == "This flat is NOT entitled to purchase a residents car parking permit"){
            $parking = "No";
        }
        


            $rtn .= '<div id="property-inner" class="property-list property">
    <a href="/naylius/property-listings/'.$row['item_url'].'">
        <div class="featured-property  featured-visible-'.$row['typeofoffer'].'">'.$row['typeofoffer'].'</div>
        <div class="property-images">
            <img alt="'.$p_propertyname . ' -  Image 1" title="'.$p_propertyname . ' -  Image 1" src="/naylius/'.ltrim(str_replace('../', '', $row['image_1']), '/').'" />
        </div>
        <div class="property-desc property-desc-top" style="">
            <div class="desc-p-tags">
                <p style="font-weight: 600;">'.$row['roadname'].'</p>
                <p>'.$row['area'].', <span class="post-code-split">'.$row['postcode'].'</span></p>


            </div>

        <div class="property-lst-prices">
            <h3 style="font-weight: 400; margin:0 !important;">'.$row['displayprice'].'</h3>
            
           <!-- <span title="Click here to read about these fees"><a class="fees-a" href="/naylius/fees-apply">Tenant Fees Apply</a></span> -->
        </div>

        <div class="property-desc1">
            <p>'.$des.'.</p>
            <div class="property-features">
                <table>
                    <tr>
                        <td><img alt="Bedrooms" title="Bedrooms" src="/naylius/images/property-icons/bed.png" /><p class="lst-bedrooms number-tag">'.$p_bedrooms.'</p></td>
                        <td><img alt="Receptions" title="Receptions" src="/naylius/images/property-icons/house.png" /><p class="number-tag">'.$p_receptions.'</p></td>
                        
                        <td><img alt="Bathrooms" title="Bathrooms" src="/naylius/images/property-icons/bathtub.png" /><p class="number-tag">'.$p_bathrooms.'</p></td>
                        <td><img alt="Garages" title="Garages" src="/naylius/images/property-icons/garage.png" /><p class="number-tag">'.$parking.'</p></td>
                        <td><img alt="Garden" title="Garden" src="/naylius/images/property-icons/garden.png" /><p class="number-tag" style="font-size: 9pt !important; line-height: 15px !important;">'.$row['garden'].'</p></td>
                    </tr>
                </table>


            </div>
            <div class="end"></div>
            </div>
        </div>

        <div class="end"></div>
    </a>
</div>';


    }


    return $rtn;

}

function generate_properties_map_front_sales($mysqli){
    $rtn = "";

    $menu = $mysqli->query("select * from property_listings where p_enabled = 1 AND lat != 0 AND lng != 0 AND listing_type = 'Sales' order by sort_order asc");

    //echo $menu->num_rows;

    //str_replace(".php","",$row['link'])

    foreach ($menu as $row) {
        $rtn .= '<li data-long="'.$row['lng'].'" data-lat="'.$row['lat'].'" >
                     <div class="info-box">
                     <div style="min-height: 260px;">
                         <a href="/naylius/property-listings/'.$row['item_url'].'"><img alt="" style="max-width: 200px !important; width:100% !important; height: auto; margin: 0 auto;" src="'.$row['image_1'].'" onerror="ImageLoadFailed()" class="right" /></a><br />
                        <a href="/naylius/property-listings/'.$row['item_url'].'" style="color: #3f3f3f;">
                        <p><b>'.$row['roadname'].'</b><br/>'.$row['area'].', <span class="post-code-split">'.$row['postcode'].'</span></p>
                        <div class="featured-property  featured-visible-'.$row['typeofoffer'].'">'.$row['typeofoffer'].'</div>
                        <p><b>'.$row['displayprice'].'</b></p>
                        </a>
                        </div>
                      </div>
                </li>';
    }


    return $rtn;

}
function generate_properties_map_front_lettings($mysqli){
    $rtn = "";

    $menu = $mysqli->query("select * from property_listings where p_enabled = 1 AND lat != 0 AND lng != 0 AND listing_type = 'Lettings' order by sort_order asc");

    //echo $menu->num_rows;

    //str_replace(".php","",$row['link'])

    foreach ($menu as $row) {
        $rtn .= '<li data-long="'.$row['lng'].'" data-lat="'.$row['lat'].'" >
                     <div class="info-box">
                     <div style="min-height: 260px;">
                         <a href="/naylius/property-listings/'.$row['item_url'].'"><img alt="" style="max-width: 200px !important; width:100% !important; height: auto; margin: 0 auto;" src="'.$row['image_1'].'" onerror="ImageLoadFailed()" class="right" /></a><br />
                        <a href="/naylius/property-listings/'.$row['item_url'].'" style="color: #3f3f3f;">
                        <p><b>'.$row['roadname'].'</b><br/>'.$row['area'].', <span class="post-code-split">'.$row['postcode'].'</span></p>
                        <div class="featured-property  featured-visible-'.$row['typeofoffer'].'">'.$row['typeofoffer'].'</div>
                        <p><b>'.$row['displayprice'].'</b> per week<br/><b>'.$row['displaypricemonth'].'</b> per month</b></p>
                        </a>
                        </div>
                      </div>
                </li>';
    }


    return $rtn;

}

function generate_menu($mysqli){

    $page_name = "/" . basename($_SERVER['PHP_SELF']);
    

   $menu = $mysqli->query("select web_pages.*, case when menu_title IS NULL OR menu_title = '' then title else menu_title end as title, count(web_page_children.parent_id) as parent_count, count(wpc.child_id) as child_count from web_pages left join web_page_children on web_pages.id = web_page_children.parent_id left join web_page_children as wpc on web_pages.id = wpc.child_id where web_pages.enabled = 1 AND web_pages.in_menu = 1 group by web_pages.title order by sort_order asc");

   //$menu = $mysqli->query("select web_pages.*, case when menu_title IS NULL OR menu_title = '' then title else menu_title end as title, count(web_page_children.parent_id) as parent_count, count(select count(*) from web_page_children inner join web_pages on web_pages.child_id = web_pages.id where web_page_children.parent_id = web_pages.id) as child_count from web_pages left join web_page_children on web_pages.id = web_page_children.parent_id left join web_page_children as wpc on web_pages.id = wpc.child_id where web_pages.enabled = 1  AND web_pages.in_menu = 1 group by web_pages.title order by sort_order asc");



  

    //echo $menu->num_rows;

    //str_replace(".php","",$row['link'])



    foreach ($menu as $row) {

        if ($row['parent_count'] > 0){
            $sub_menu = $mysqli->query("select *, case when menu_title IS NULL OR menu_title = '' then title else menu_title end as title FROM web_pages INNER JOIN web_page_children ON web_pages.id = web_page_children.child_id WHERE web_page_children.parent_id = " . $row['id'] . " AND web_pages.enabled = 1 AND web_pages.in_menu = 1 order by sort_order asc");


            $is_p = "";

            if ($sub_menu->num_rows > 0){ $is_p = "parent";}


            $first_line = '<li class="'.$is_p.'"><a href="/naylius'.str_replace(".php","",$row['link']).'">'.$row['title'].'</a>';

            if ($page_name == $row['link']){

                $first_line = '<li class="'.$is_p.' selected"><a href="/naylius'.str_replace(".php","",$row['link']).'">'.$row['title'].'</a>';
            }


            $second_line = "";

            if ($sub_menu->num_rows > 0){

                $second_line =  '<ul>';
                foreach ($sub_menu as $row_1) {

                    if ($page_name == $row_1['link']){
                        $first_line = '<li class="parent selected"><a href="/naylius'.str_replace(".php","",$row['link']).'">'.$row['title'].'</a>';
                        $second_line .= '<li class="selected"><a href="/naylius'.str_replace(".php","",$row_1['link']).'">'.$row_1['title'].'</a></li>';
                    }
                    else{
                        $second_line .= '<li><a href="/naylius'.str_replace(".php","",$row_1['link']).'">'.$row_1['title'].'</a></li>';
                    }
                }
                $second_line .= '</ul>';
                //$second_line .= '<div class="toggle-submenu"></div>';
            }


            echo $first_line;

            echo $second_line;

            echo '</li>';

        }
        elseif ($row['child_count'] == 0) {
            if ($page_name == $row['link']){

                echo '<li class="selected"><a href="/naylius'.str_replace(".php","",str_replace("index","",$row['link'])).'">'.$row['title'].'</a>';
            }
            else{
                echo '<li><a href="/naylius'.str_replace(".php","",str_replace("index","",$row['link'])).'">'.$row['title'].'</a>';
            }
        }
    }

}


function generate_menu_sitemap($mysqli){

    $page_name = "/" . basename($_SERVER['PHP_SELF']);
    

   $menu = $mysqli->query("select web_pages.*, case when menu_title IS NULL OR menu_title = '' then title else menu_title end as title, count(web_page_children.parent_id) as parent_count, count(wpc.child_id) as child_count from web_pages left join web_page_children on web_pages.id = web_page_children.parent_id left join web_page_children as wpc on web_pages.id = wpc.child_id where web_pages.enabled = 1 group by web_pages.title order by sort_order asc");

   //$menu = $mysqli->query("select web_pages.*, case when menu_title IS NULL OR menu_title = '' then title else menu_title end as title, count(web_page_children.parent_id) as parent_count, count(select count(*) from web_page_children inner join web_pages on web_pages.child_id = web_pages.id where web_page_children.parent_id = web_pages.id) as child_count from web_pages left join web_page_children on web_pages.id = web_page_children.parent_id left join web_page_children as wpc on web_pages.id = wpc.child_id where web_pages.enabled = 1  AND web_pages.in_menu = 1 group by web_pages.title order by sort_order asc");



  

    //echo $menu->num_rows;

    //str_replace(".php","",$row['link'])



    foreach ($menu as $row) {

        if ($row['parent_count'] > 0){
            $sub_menu = $mysqli->query("select *, case when menu_title IS NULL OR menu_title = '' then title else menu_title end as title FROM web_pages INNER JOIN web_page_children ON web_pages.id = web_page_children.child_id WHERE web_page_children.parent_id = " . $row['id'] . " AND web_pages.enabled = 1 order by sort_order asc");


            $is_p = "";

            if ($sub_menu->num_rows > 0){ $is_p = "parent1";}


            $first_line = '<li class="'.$is_p.'"><a href="'.str_replace(".php","",$row['link']).'">'.$row['title'].'</a>';

            if ($page_name == $row['link']){

                $first_line = '<li class="'.$is_p.' selected1"><a href="'.str_replace(".php","",$row['link']).'">'.$row['title'].'</a>';
            }


            $second_line = "";

            if ($sub_menu->num_rows > 0){

                $second_line =  '<ul>';
                foreach ($sub_menu as $row_1) {

                    if ($page_name == $row_1['link']){
                        $first_line = '<li class="parent1 selected1"><a href="'.str_replace(".php","",$row['link']).'">'.$row['title'].'</a>';
                        $second_line .= '<li class="selected1"><a href="'.str_replace(".php","",$row_1['link']).'">'.$row_1['title'].'</a></li>';
                    }
                    else{
                        $second_line .= '<li><a href="'.str_replace(".php","",$row_1['link']).'">'.$row_1['title'].'</a></li>';
                    }
                }
                $second_line .= '</ul>';
                //$second_line .= '<div class="toggle-submenu"></div>';
            }


            echo $first_line;

            echo $second_line;

            echo '</li>';

        }
        elseif ($row['child_count'] == 0) {
            if ($page_name == $row['link']){

                echo '<li class="selected1"><a href="'.str_replace(".php","",str_replace("index","",$row['link'])).'">'.$row['title'].'</a>';
            }
            else{
                echo '<li><a href="'.str_replace(".php","",str_replace("index","",$row['link'])).'">'.$row['title'].'</a>';
            }
        }
    }

}
 
function sec_session_start() {
    $session_name = 'sec_session_id';   // Set a custom session name 
    $secure = SECURE;
    // This stops JavaScript being able to access the session id.
    $httponly = true;
    // Forces sessions to only use cookies.
    if (ini_set('session.use_only_cookies', 1) === FALSE) {
        header("Location: ../error?err=Could not initiate a safe session (ini_set)");
        exit();
    }
    // Gets current cookies params.
    $cookieParams = session_get_cookie_params();
    session_set_cookie_params($cookieParams["lifetime"], $cookieParams["path"], $cookieParams["domain"], $secure, $httponly);
    // Sets the session name to the one set above.
    session_name($session_name);
    session_start();            // Start the PHP session 
    //session_regenerate_id();    // regenerated the session, delete the old one. 
}

function log_out_all(){
    $session_name = 'sec_session_id'; 
    //sec_session_start();
     
    // Unset all session values 
    $_SESSION = array();
     
    // get session parameters 
    $params = session_get_cookie_params();
     
    // Delete the actual cookie. 
    setcookie(session_name($session_name),
            '', time() - 42000, 
            $params["path"], 
            $params["domain"], 
            $params["secure"], 
            $params["httponly"]);
     
    // Destroy session 
    session_destroy();
    header('Location: ../login');
}


function login($email, $password, $mysqli) {
    // Using prepared statements means that SQL injection is not possible. 
    if ($stmt = $mysqli->prepare("SELECT id, first_name, last_name, password, user_level, disabled, super_admin 
        FROM users
       WHERE email = ?
        LIMIT 1")) {
        $stmt->bind_param('s', $email);  // Bind "$email" to parameter.
        $stmt->execute();    // Execute the prepared query.
        $stmt->store_result();
 
        // get variables from result.
        $stmt->bind_result($user_id, $firstname, $lastname, $db_password, $user_level, $disabled, $super_admin);
        $stmt->fetch();
 
        if ($stmt->num_rows == 1) {
            // If the user exists we check if the account is locked
            // from too many login attempts 
 
            if (checkbrute($user_id, $mysqli) == true) {
                // Account is locked 
                // Send an email to user saying their account is locked
                return 0;
            } else {

                if (!$disabled){
                    // Check if the password in the database matches
                    // the password the user submitted. We are using
                    // the password_verify function to avoid timing attacks.
                    if (password_verify($password, $db_password)) {


                        if ($super_admin == 1){
                            $user_level = 99;
                        }

                        // Password is correct!
                        // Get the user-agent string of the user.
                        $user_browser = $_SERVER['HTTP_USER_AGENT'];
                        // XSS protection as we might print this value
                        $user_id = preg_replace("/[^0-9]+/", "", $user_id);
                        $_SESSION['user_id'] = $user_id;
                        // XSS protection as we might print this value
                        /*$firstname = preg_replace("/[^a-zA-Z0-9_\-]+/", 
                                                                    "", 
                                                                    $firstname . " " . $lastname);
                        $username = preg_replace("/[^a-zA-Z0-9_\-]+/", 
                                                                    "", 
                                                                    $firstname . " " . $lastname);*/
                        $_SESSION['username'] = $firstname . " " . $lastname;
                        //$_SESSION['lastname'] = $lastname;
                        $_SESSION['login_string'] = hash('sha512', 
                                  $db_password . $user_browser);
                        $_SESSION['user_level'] = $user_level;


                        setcookie("user_id", $user_id);
                        setcookie("login_string", hash('sha512', 
                                  $db_password . $user_browser));
                        setcookie("username", $firstname . " " . $lastname);
                        setcookie("user_level", $user_level);

                        // Login successful.
                        return $user_level;
                    } else {
                        // Password is not correct
                        // We record this attempt in the database
                        $now = time();
                        $mysqli->query("INSERT INTO login_attempts(user_id, time)
                                        VALUES ('$user_id', '$now')");
                        return 0;
                    }
                }
                else{
                    header('Location: ../login?disabled=1');
                }
            }
        } else {
            // No user exists.
            return 0;
        }
    }
}



function checkbrute($user_id, $mysqli) {
    // Get timestamp of current time 
    $now = time();
 
    // All login attempts are counted from the past 2 hours. 
    $valid_attempts = $now - (2 * 60 * 60);
 
    if ($stmt = $mysqli->prepare("SELECT time 
                             FROM login_attempts 
                             WHERE user_id = ? 
                            AND time > '$valid_attempts'")) {
        $stmt->bind_param('i', $user_id);
 
        // Execute the prepared query. 
        $stmt->execute();
        $stmt->store_result();
 
        // If there have been more than 5 failed logins 
        if ($stmt->num_rows > 5) {
            return true;
        } else {
            return false;
        }
    }
}


function login_check_admin($mysqli) {
    // Check if all session variables are set 
    if (isset($_SESSION['user_id'], 
                        $_SESSION['username'], 
                        $_SESSION['login_string'],$_SESSION['user_level'])) {
 
        $user_id = $_SESSION['user_id'];
        $login_string = $_SESSION['login_string'];
        $username = $_SESSION['username'];
 
        // Get the user-agent string of the user.
        $user_browser = $_SERVER['HTTP_USER_AGENT'];
 
        if ($stmt = $mysqli->prepare("SELECT password 
                                      FROM users 
                                      WHERE id = ? AND user_level = 1 AND disabled = 0 LIMIT 1")) {
            // Bind "$user_id" to parameter. 
            $stmt->bind_param('i', $user_id);
            $stmt->execute();   // Execute the prepared query.
            $stmt->store_result();
 
            if ($stmt->num_rows == 1) {
                // If the user exists get variables from result.
                $stmt->bind_result($password);
                $stmt->fetch();
                $login_check = hash('sha512', $password . $user_browser);
 
                if (hash_equals($login_check, $login_string) ){
                    // Logged In!!!! 
                    return true;
                } else {
                    // Not logged in 
                    return false;
                }
            } else {
                // Not logged in 
                return false;
            }
        } else {
            // Not logged in 
            return false;
        }
    } else {
        // Not logged in 
        return false;
    }
}


function login_check_super_admin($mysqli) {
    // Check if all session variables are set 
    if (isset($_SESSION['user_id'], 
                        $_SESSION['username'], 
                        $_SESSION['login_string'],$_SESSION['user_level'])) {
 
        $user_id = $_SESSION['user_id'];
        $login_string = $_SESSION['login_string'];
        $username = $_SESSION['username'];
 
        // Get the user-agent string of the user.
        $user_browser = $_SERVER['HTTP_USER_AGENT'];
 
        if ($stmt = $mysqli->prepare("SELECT password 
                                      FROM users 
                                      WHERE id = ? AND user_level = 1 AND disabled = 0 AND super_admin = 1 LIMIT 1")) {
            // Bind "$user_id" to parameter. 
            $stmt->bind_param('i', $user_id);
            $stmt->execute();   // Execute the prepared query.
            $stmt->store_result();
 
            if ($stmt->num_rows == 1) {
                // If the user exists get variables from result.
                $stmt->bind_result($password);
                $stmt->fetch();
                $login_check = hash('sha512', $password . $user_browser);
 
                if (hash_equals($login_check, $login_string) ){
                    // Logged In!!!! 
                    return true;
                } else {
                    // Not logged in 
                    return false;
                }
            } else {
                // Not logged in 
                return false;
            }
        } else {
            // Not logged in 
            return false;
        }
    } else {
        // Not logged in 
        return false;
    }
}

function login_check_author($mysqli) {
    // Check if all session variables are set 
    if (isset($_SESSION['user_id'], 
                        $_SESSION['username'], 
                        $_SESSION['login_string'],$_SESSION['user_level'])) {
 
        $user_id = $_SESSION['user_id'];
        $login_string = $_SESSION['login_string'];
        $username = $_SESSION['username'];
 
        // Get the user-agent string of the user.
        $user_browser = $_SERVER['HTTP_USER_AGENT'];
 
        if ($stmt = $mysqli->prepare("SELECT password 
                                      FROM users 
                                      WHERE id = ? AND user_level = 2 AND disabled = 0 LIMIT 1")) {
            // Bind "$user_id" to parameter. 
            $stmt->bind_param('i', $user_id);
            $stmt->execute();   // Execute the prepared query.
            $stmt->store_result();
 
            if ($stmt->num_rows == 1) {
                // If the user exists get variables from result.
                $stmt->bind_result($password);
                $stmt->fetch();
                $login_check = hash('sha512', $password . $user_browser);
 
                if (hash_equals($login_check, $login_string) ){
                    // Logged In!!!! 
                    return true;
                } else {
                    // Not logged in 
                    return false;
                }
            } else {
                // Not logged in 
                return false;
            }
        } else {
            // Not logged in 
            return false;
        }
    } else {
        // Not logged in 
        return false;
    }
}

function login_check_printer($mysqli) {
    // Check if all session variables are set 
    if (isset($_SESSION['user_id'], 
                        $_SESSION['username'], 
                        $_SESSION['login_string'],$_SESSION['user_level'])) {
 
        $user_id = $_SESSION['user_id'];
        $login_string = $_SESSION['login_string'];
        $username = $_SESSION['username'];
 
        // Get the user-agent string of the user.
        $user_browser = $_SERVER['HTTP_USER_AGENT'];
 
        if ($stmt = $mysqli->prepare("SELECT password 
                                      FROM users 
                                      WHERE id = ? AND user_level = 3 AND disabled = 0 LIMIT 1")) {
            // Bind "$user_id" to parameter. 
            $stmt->bind_param('i', $user_id);
            $stmt->execute();   // Execute the prepared query.
            $stmt->store_result();
 
            if ($stmt->num_rows == 1) {
                // If the user exists get variables from result.
                $stmt->bind_result($password);
                $stmt->fetch();
                $login_check = hash('sha512', $password . $user_browser);
 
                if (hash_equals($login_check, $login_string) ){
                    // Logged In!!!! 
                    return true;
                } else {
                    // Not logged in 
                    return false;
                }
            } else {
                // Not logged in 
                return false;
            }
        } else {
            // Not logged in 
            return false;
        }
    } else {
        // Not logged in 
        return false;
    }
}

function login_check_customer($mysqli) {
    // Check if all session variables are set 
    if (isset($_SESSION['user_id'], 
                        $_SESSION['username'], 
                        $_SESSION['login_string'],$_SESSION['user_level'])) {
 
        $user_id = $_SESSION['user_id'];
        $login_string = $_SESSION['login_string'];
        $username = $_SESSION['username'];
 
        // Get the user-agent string of the user.
        $user_browser = $_SERVER['HTTP_USER_AGENT'];
 
        if ($stmt = $mysqli->prepare("SELECT password 
                                      FROM users 
                                      WHERE id = ? AND user_level = 4 AND disabled = 0 LIMIT 1")) {
            // Bind "$user_id" to parameter. 
            $stmt->bind_param('i', $user_id);
            $stmt->execute();   // Execute the prepared query.
            $stmt->store_result();
 
            if ($stmt->num_rows == 1) {
                // If the user exists get variables from result.
                $stmt->bind_result($password);
                $stmt->fetch();
                $login_check = hash('sha512', $password . $user_browser);
 
                if (hash_equals($login_check, $login_string) ){
                    // Logged In!!!! 
                    return true;
                } else {
                    // Not logged in 
                    return false;
                }
            } else {
                // Not logged in 
                return false;
            }
        } else {
            // Not logged in 
            return false;
        }
    } else {
        // Not logged in 
        return false;
    }
}


function login_check($mysqli) {
    // Check if all session variables are set 
    if (isset($_SESSION['user_id'], 
                        $_SESSION['username'], 
                        $_SESSION['login_string'])) {
 
        $user_id = $_SESSION['user_id'];
        $login_string = $_SESSION['login_string'];
        $username = $_SESSION['username'];
 
        // Get the user-agent string of the user.
        $user_browser = $_SERVER['HTTP_USER_AGENT'];
 
        if ($stmt = $mysqli->prepare("SELECT password 
                                      FROM users 
                                      WHERE disabled = 0 AND id = ? LIMIT 1")) {
            // Bind "$user_id" to parameter. 
            $stmt->bind_param('i', $user_id);
            $stmt->execute();   // Execute the prepared query.
            $stmt->store_result();
 
            if ($stmt->num_rows == 1) {
                // If the user exists get variables from result.
                $stmt->bind_result($password);
                $stmt->fetch();
                $login_check = hash('sha512', $password . $user_browser);
 
                if (hash_equals($login_check, $login_string) ){
                    // Logged In!!!! 
                    return true;
                } else {
                    // Not logged in 
                    return false;
                }
            } else {
                // Not logged in 
                return false;
            }
        } else {
            // Not logged in 
            return false;
        }
    } else {
        // Not logged in 
        return false;
    }
}

function esc_url($url) {
 
    if ('' == $url) {
        return $url;
    }
 
    $url = preg_replace('|[^a-z0-9-~+_.?#=!&;,/:%@$\|*\'()\\x80-\\xff]|i', '', $url);
 
    $strip = array('%0d', '%0a', '%0D', '%0A');
    $url = (string) $url;
 
    $count = 1;
    while ($count) {
        $url = str_replace($strip, '', $url, $count);
    }
 
    $url = str_replace(';//', '://', $url);
 
    $url = htmlentities($url);
 
    $url = str_replace('&amp;', '&#038;', $url);
    $url = str_replace("'", '&#039;', $url);
 
    if ($url[0] !== '/') {
        // We're only interested in relative links from $_SERVER['PHP_SELF']
        return '';
    } else {
        return $url;
    }
}



?>