<?php

include_once 'psl-config.php';

function send_email($to, $subject, $message){

	$actual_link = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]";

	//$to = "elliott@streeten.com";
    //$to = "elliott.g@live.co.uk";
	//$from = "elliott@streeten.com";

    //$to = "christeenburke@gmail.com";
    $from = "info@ppc.com";


	$subject = $subject .= " - Pay Per Chapter";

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
            strong {
                font-weight: 400;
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
            <a href="' . SITE_URL . '" target="_blank"><img alt="Pay Per Chapter Logo" src="' . SITE_URL . '/images/logo.png"> </a>
        </div>
        <div class="page-content">';

       $html .= $message;
       
       $html .= '</div>


        <div class="upper-footer">
            <p><a href="'.(isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]".'" target="_blank">Visit our website</a></p>
            <p>Pay Per Chapter | <a href="mailto:info@payperchapter.co.uk">info@payperchapter.co.uk</a> | <a href="'.(isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]".'" target="_blank">'.(isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]".'</a></p>
        </div>

        <footer>
            <div class="footer-inner">
                <div class="social-icons">
                    <a class="facebook" href="/naylius/" target="_blank"></a>
                    <a class="twitter" href="/naylius/" target="_blank"> </a>
                </div>
                <p class="copyright">© Pay Per Chapter 2018</p> <a class="ourwebsite" href="http://www.streeten.co.uk" target="_blank" title="Website design by streeten" style="display: block; margin-top: 1em; font-size: 0.9em; color:#fff; text-decoration:none;">site by streeten</a>        </div>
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

	mail($to, $subject, $html, $headers);

}


function generate_orders_management($mysqli, $user_id, $type){

    $orders = "";

    //SELECT orders.*, (SELECT Count(*) FROM order_items WHERE order_items.order_id = orders.id) AS item_count, sum((SELECT Count(author_id) FROM order_items WHERE order_items.order_id = orders.id GROUP BY author_id)) AS author_count FROM orders 
 

   if ($type == "Admin"){
        $orders = $mysqli->query("SELECT orders.*, (SELECT Count(*) FROM order_items WHERE order_items.order_id = orders.id) AS item_count, CASE WHEN orders.order_handling_price > 0 THEN (SELECT Count(DISTINCT author_id) + 1 FROM order_items WHERE order_items.order_id = orders.id) ELSE (SELECT Count(DISTINCT author_id) FROM order_items WHERE order_items.order_id = orders.id) END AS author_count, (SELECT SUM(shipping_price + order_handling_price) FROM orders as sa where sa.id = orders.id) as order_total, (SELECT SUM(price + text_printing_price + print_binding_price) FROM order_items WHERE order_items.order_id = orders.id) AS order_item_total FROM orders");
    }
    else if ($type == "Author"){
        $orders = $mysqli->query("SELECT orders.order_ref, orders.order_date, orders.paid, orders.id, (SELECT Count(*) FROM order_items WHERE order_items.order_id = orders.id AND order_items.author_id = $user_id) as item_count, (SELECT SUM(price) FROM order_items WHERE order_items.order_id = orders.id AND order_items.author_id = $user_id) AS order_item_total FROM order_items INNER JOIN orders ON orders.id = order_items.order_id WHERE paid = 1 AND order_items.author_id = $user_id group by order_id");

 
    }
    else if ($type == "Customer"){
        $orders = $mysqli->query("SELECT orders.*, (SELECT Count(*) FROM order_items WHERE order_items.order_id = orders.id) AS item_count, CASE WHEN orders.order_handling_price > 0 THEN (SELECT Count(DISTINCT author_id) + 1 FROM order_items WHERE order_items.order_id = orders.id) ELSE (SELECT Count(DISTINCT author_id) FROM order_items WHERE order_items.order_id = orders.id) END AS author_count, (SELECT SUM(shipping_price + order_handling_price) FROM orders as sa where sa.id = orders.id) as order_total, (SELECT SUM(price + text_printing_price + print_binding_price) FROM order_items WHERE order_items.order_id = orders.id) AS order_item_total FROM orders WHERE paid = 1 AND orders.customer_id = ".$user_id);
    }

    //echo $menu->num_rows;

    if (!empty($orders)){

        if ($orders->num_rows > 0){

            

            echo "<tr class='table-headers'>";
                echo "<td><strong>Order Ref</strong></td>";
                echo "<td style='text-align:center;'><strong>Order Date</strong></td>";
                echo "<td style='text-align:center;'><strong>Items</strong></td>";
                if ($type == "Admin"){
                echo "<td style='text-align:center;'><strong>Payees</strong></td>";
                }
                echo "<td style='text-align:center;'><strong>Total</strong></td>";
                echo "<td style='text-align:center;'><strong>Paid</strong></td>";
                echo '<td></td>';
                echo "</tr>";

            foreach ($orders as $row) {
                $date=date_create($row['order_date']);
                echo "<tr>";
                echo "<td><p class='td-headers'><strong>Order Ref</strong></p><p>".$row['order_ref']."</p></td>";
                echo "<td style='text-align:center;'><p class='td-headers'><strong>Order Date</strong></p><p>".date_format($date, "d, M, Y")."</p></td>";
                echo "<td style='text-align:center;'><p class='td-headers'><strong>Items</strong></p><p>".$row['item_count']."</p></td>";
                if ($type == "Admin"){
                echo "<td style='text-align:center;'><p class='td-headers'><strong>Payees</strong></p><p>".$row['author_count']."</p></td>";
                }
                if ($type == "Admin" || $type == "Customer"){
                    echo "<td style='text-align:center;'><p class='td-headers'><strong>Total</strong></p><p>£".sprintf("%01.2f", $row['order_total'] + $row['order_item_total'])."</p></td>";
                }
                else{
                    echo "<td style='text-align:center;'><p class='td-headers'><strong>Total</strong></p><p>£".sprintf("%01.2f", $row['order_item_total'])."</p></td>";
                }
                if ($row['paid'] == 0) { echo "<td style='text-align:center;'><p class='td-headers'><strong>Paid</strong></p><p><img class='tick-cross' style='margin:0 auto;' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
                else { echo "<td style='text-align:center;'><p class='td-headers'><strong>Paid</strong></p><p><img class='tick-cross' style='margin:0 auto;' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
                echo '<td><p><a class="edit-btn" href="order.php?id=' . $row['id'] . '"><img title="View" src="/naylius/admin/images/icons/view.png"></a></p></td>';
                echo "</tr>";
            }
        }
        else{
            echo "<tr><td><p class='error'>No records</p></td></tr>";
        }
    }
    else{
        echo "<tr><td><p class='error'>No records</p></td></tr>";
    }

}

function generate_category_list($mysqli, $cat_id, $parent_id){
    $menu = $mysqli->query("select categories.* from categories");

    $disabled = "";


    if ($menu->num_rows > 0){

        foreach ($menu as $row) {
            $selected = "";
            if ($parent_id > 0){
                $disabled = " disabled";
            }
            if ($row["id"] == $cat_id){
                $selected = " selected";
                $disabled = "";
            }


            echo "<option".$selected." ". $disabled . " value='".$row["id"]."'>".$row["name"]."</option>";
        }

    }
}

function generate_genre_list($mysqli, $parent_id, $id, $cat_id){


    $menu = $mysqli->query("select genres.*, genre_children.parent_id, count(genre_children.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children on genres.id = genre_children.parent_id left join genre_children as wpc on genres.id = wpc.child_id where genres.category_id = ".$cat_id." group by genres.title");
    //echo $menu->num_rows;

    $sel = false;

    $html = "";

    if ($menu->num_rows > 0){

            $selected = "";
            $disabled = "";

        foreach ($menu as $row) {

            $selected = "";
            $disabled = "";

            if ($row["id"] == $parent_id){
                $selected = " selected";
                $sel = true;
            }

            if (($row["id"] == $id || $parent_id == 0) && $id > 0){
                $disabled = " disabled";
            }

            if ($row['parent_count'] > 0 && $row['child_count'] == 0){

             //   $sub_menu = $mysqli->query("select genres.*, genre_children.parent_id, count(wpp.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children as wpp on genres.id = wpp.parent_id left join genre_children as wpc on genres.id = wpc.child_id inner join genre_children on genres.id = genre_children.child_id where genre_children.parent_id = ". $row['id']  ." group by genres.title");

                $html .= "<option".$selected." ". $disabled . " value='".$row["id"]."'>".$row["title"]."</option>";

              /*  if ($sub_menu->num_rows > 0){

                    foreach ($sub_menu as $row_1) {

    	            	$selected = "";
            			$disabled = "";

                        if ($row_1["id"] == $parent_id){
                            $selected = " selected";
                        }

                        if ($row_1["id"] == $id){
                            $disabled = " disabled";
                        }

                        if ($row_1['parent_count'] > 0){

                            $sub_sub_menu = $mysqli->query("select genres.*, count(wpp.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children as wpp on genres.id = wpp.parent_id left join genre_children as wpc on genres.id = wpc.child_id inner join genre_children on genres.id = genre_children.child_id where genre_children.parent_id = ". $row_1['id']  ." group by genres.title");

                            echo "<option".$selected." ". $disabled . " value='".$row_1["id"]."'>&nbsp;&nbsp;&nbsp;".$row_1["title"]."</option>";

                            if ($sub_sub_menu->num_rows > 0){

                                foreach ($sub_sub_menu as $row_2) {
                                    echo "<option disabled value='".$row_2["id"]."'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row_2["title"]."</option>";
                                }
                            }

                        }
                        elseif ($row['child_count'] == 0) {
                            echo "<option".$selected." ". $disabled . " value='".$row_1["id"]."'>&nbsp;&nbsp;&nbsp;".$row_1["title"]."</option>";
                        }
                    }
                }*/
            }
            elseif ($row['child_count'] == 0) {
                $html .=  "<option".$selected." ". $disabled . " value='".$row["id"]."'>".$row["title"]."</option>";
            }
        }
    }
    else{
        $html .=  "<tr><td><p class='error'>No records</p></td></tr>";
    }


    return $html;

}

function generate_genre_list_pub_admin_pub($mysqli, $parent_id, $id, $id1, $id2, $id3, $cat_id){


    $menu = $mysqli->query("select genres.*, genre_children.parent_id, count(genre_children.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children on genres.id = genre_children.parent_id left join genre_children as wpc on genres.id = wpc.child_id where genres.category_id = ".$cat_id." group by genres.title");
    //echo $menu->num_rows;

    $sel = false;


    $html = "";

    if ($menu->num_rows > 0){

            $selected = "";
            $disabled = "";

        foreach ($menu as $row) {

            $selected = "";
            $disabled = "";

            if ($row["id"] == $id || $row["id"] == $id1 || $row["id"] == $id2 || $row["id"] == $id3){
                $selected = " selected";
                $sel = true;
            }

            if ($row['parent_count'] > 0 && $row['child_count'] == 0){

                $sub_menu = $mysqli->query("select genres.*, genre_children.parent_id, count(wpp.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children as wpp on genres.id = wpp.parent_id left join genre_children as wpc on genres.id = wpc.child_id inner join genre_children on genres.id = genre_children.child_id where genre_children.parent_id = ". $row['id']  ." group by genres.title");

                //value='".$row["id"]."'

                $html .= "<option".$selected." ". $disabled . " disabled style='font-size:1.2em; font-weight:bold; background:#efefef;'><strong>".$row["title"]."</strong></option>";

              if ($sub_menu->num_rows > 0){

                    foreach ($sub_menu as $row_1) {

                        $selected = "";
                        $disabled = "";

                        if ($row_1["id"] == $id || $row_1["id"] == $id1 || $row_1["id"] == $id2 || $row_1["id"] == $id3){
                            $selected = " selected";
                        }

                        if ($row_1['parent_count'] > 0){

                            $sub_sub_menu = $mysqli->query("select genres.*, count(wpp.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children as wpp on genres.id = wpp.parent_id left join genre_children as wpc on genres.id = wpc.child_id inner join genre_children on genres.id = genre_children.child_id where genre_children.parent_id = ". $row_1['id']  ." group by genres.title");

                            $html .= "<option".$selected." ". $disabled . " value='".$row_1["id"]."'>&nbsp;&nbsp;&nbsp;".$row_1["title"]."</option>";

                            if ($sub_sub_menu->num_rows > 0){
                              
                                foreach ($sub_sub_menu as $row_2) {
                                    $html .= "<option disabled value='".$row_2["id"]."'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row_2["title"]."</option>";
                                }
                            }

                        }
                        elseif ($row['child_count'] == 0) {
                            $html .= "<option".$selected." ". $disabled . " value='".$row_1["id"]."'>&nbsp;&nbsp;&nbsp;".$row_1["title"]."</option>";
                        }
                    }
                }
            }
            elseif ($row['child_count'] == 0) {
                //$html .=  "<option".$selected." ". $disabled . " disabled style='font-size:1.2em; font-weight:bold; background:#efefef;'><strong>".$row["title"]."</strong></option>";
            }
        }
    }
    else{
        $html .=  "<tr><td><p class='error'>No records</p></td></tr>";
    }


    return $html;

}

function generate_genre_list_pub_admin($mysqli, $parent_id, $id, $cat_id){


    $menu = $mysqli->query("select genres.*, genre_children.parent_id, count(genre_children.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children on genres.id = genre_children.parent_id left join genre_children as wpc on genres.id = wpc.child_id where genres.category_id = ".$cat_id." group by genres.title");
    //echo $menu->num_rows;

    $sel = false;

    $html = "";

    if ($menu->num_rows > 0){

            $selected = "";
            $disabled = "";

        foreach ($menu as $row) {

            $selected = "";
            $disabled = "";

            if ($row["id"] == $parent_id){
                $selected = " selected";
                $sel = true;
            }

            if (($row["id"] == $id || $parent_id == 0) && $id > 0){
                //$disabled = " disabled";
            }

            if ($row['parent_count'] > 0 && $row['child_count'] == 0){

                $sub_menu = $mysqli->query("select genres.*, genre_children.parent_id, count(wpp.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children as wpp on genres.id = wpp.parent_id left join genre_children as wpc on genres.id = wpc.child_id inner join genre_children on genres.id = genre_children.child_id where genre_children.parent_id = ". $row['id']  ." group by genres.title");

                $html .= "<option".$selected." ". $disabled . " value='".$row["id"]."'>".$row["title"]."</option>";

              if ($sub_menu->num_rows > 0){

                    foreach ($sub_menu as $row_1) {

                        $selected = "";
                        $disabled = "";

                        if ($row_1["id"] == $parent_id){
                            $selected = " selected";
                        }

                        if ($row_1["id"] == $id){
                            $disabled = " disabled";
                        }

                        if ($row_1['parent_count'] > 0){

                            $sub_sub_menu = $mysqli->query("select genres.*, count(wpp.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children as wpp on genres.id = wpp.parent_id left join genre_children as wpc on genres.id = wpc.child_id inner join genre_children on genres.id = genre_children.child_id where genre_children.parent_id = ". $row_1['id']  ." group by genres.title");

                            $html .= "<option".$selected." ". $disabled . " value='".$row_1["id"]."'>&nbsp;&nbsp;&nbsp;".$row_1["title"]."</option>";

                            if ($sub_sub_menu->num_rows > 0){

                                foreach ($sub_sub_menu as $row_2) {
                                    $html .= "<option disabled value='".$row_2["id"]."'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row_2["title"]."</option>";
                                }
                            }

                        }
                        elseif ($row['child_count'] == 0) {
                            $html .= "<option".$selected." ". $disabled . " value='".$row_1["id"]."'>&nbsp;&nbsp;&nbsp;".$row_1["title"]."</option>";
                        }
                    }
                }
            }
            elseif ($row['child_count'] == 0) {
                $html .=  "<option".$selected." ". $disabled . " value='".$row["id"]."'>".$row["title"]."</option>";
            }
        }
    }
    else{
        $html .=  "<tr><td><p class='error'>No records</p></td></tr>";
    }


    return $html;

}

function generate_genre_list_pub_admin_back($mysqli, $category_id){


    $ex = "";

    if ($category_id > 0){

        $ex = "and category_id = " . $category_id . "";

    }


    //$genre_list = $mysqli->query("select genres.*, parent_id from genres inner join publications on publications.genre_id = genres.id left join genre_children on genre_children.child_id = genres.id ".$ex." group by genres.title order by id, parent_id");

    $genre_list = $mysqli->query("select genres.*, parent_id from genres inner join publications on publications.genre_id = genres.id left join genre_children on genre_children.child_id = genres.id inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 ".$ex." group by genres.title order by id, parent_id");




    $parent_id = 0;

    if ($genre_list->num_rows > 0){
        foreach ($genre_list as $row) {

            if (is_null($row["parent_id"])){
                $parent_id = $row["id"];
                echo "<option value='".$row["id"]."'>".$row["title"]."</option>";
            }else{
                if ($parent_id != $row["parent_id"]){
                    $parent_details = $mysqli->query("select genres.* from genres where genres.id = ".$row["parent_id"]."");
                    $gen = mysqli_fetch_array($parent_details);
                    if ($gen){ echo "<option value='".$gen["id"]."'>".$gen["title"]."</option>"; }
                }
                echo "<option value='".$row["id"]."'>&nbsp;&nbsp;&nbsp;".$row["title"]."</option>";
            }

        }
    }
}


function generate_genre_list_pub_front($mysqli, $category_id){


    $ex = "";

    if ($category_id > 0){

        $ex = " and (case when category_id > 0 then category_id else (select category_id from genres where genres.id = parent_id) end) = " . $category_id . "";
 
    }


    //$genre_list = $mysqli->query("select genres.*, parent_id from genres inner join publications on publications.genre_id = genres.id left join genre_children on genre_children.child_id = genres.id ".$ex." group by genres.title order by id, parent_id");

    $genre_list = $mysqli->query("select genres.*, parent_id from genres inner join publications on publications.genre_id = genres.id left join genre_children on genre_children.child_id = genres.id inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 ".$ex." group by genres.title order by id, parent_id");




    $parent_id = 0;


    $html = "";

    if ($genre_list->num_rows > 0){
        echo "<ul>";
        foreach ($genre_list as $row) {

            if (is_null($row["parent_id"])){
                $parent_id = $row["id"];
                echo "<li><a class='genre-slct' id='".$row["id"]."'><strong>".$row["title"]."</strong></a></li>";
            }else{
                if ($parent_id != $row["parent_id"]){
                    $parent_details = $mysqli->query("select genres.* from genres where genres.id = ".$row["parent_id"]."");
                    $gen = mysqli_fetch_array($parent_details);
                    if ($gen){ echo "<li><a class='genre-slct' id='".$gen["id"]."'><strong>".$gen["title"]."</strong></a></li>"; }
                }
                echo "<li><a class='genre-slct' id='".$row["id"]."'>&nbsp;&nbsp;&nbsp;".$row["title"]."</a></li>";
                
            }

        }
        echo "</ul>";
    }

   
}

function generate_genre_list_pub_front_list_new($mysqli, $category_id, $newauth){

    $pubfilter = "";

    if ($newauth == 1){

        $pubfilter = " and (select count(publication_id) from order_items inner join orders on orders.id = order_items.order_id where paid = 1 and author_id = users.id) <= 3";

    } else{
        $pubfilter = " and (select count(publication_id) from order_items inner join orders on orders.id = order_items.order_id where paid = 1 and author_id = users.id) > 3";
    }


    $ex = "";

    if ($category_id > 0){

        $ex = " and (case when category_id > 0 then category_id else (select category_id from genres where genres.id = parent_id) end) = " . $category_id . "";
 
    }




    //$genre_list = $mysqli->query("select genres.*, parent_id from genres inner join publications on publications.genre_id = genres.id left join genre_children on genre_children.child_id = genres.id ".$ex." group by genres.title order by id, parent_id");

    //$genre_list = $mysqli->query("select genres.*, parent_id from genres inner join publications on publications.genre_id = genres.id left join genre_children on genre_children.child_id = genres.id inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 " . $pubfilter . " ".$ex." group by genres.title order by id, parent_id");

    $genre_id_list = array();

    $publ_list = $mysqli->query("select genre_id, genre_id_1, genre_id_2, genre_id_3 from publications inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 " . $pubfilter . "");

    //echo "select genre_id, genre_id_1, genre_id_2, genre_id_3 from publications inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 " . $pubfilter . " ".$ex."";

    if ($publ_list->num_rows > 0){
        foreach ($publ_list as $row) {

            if (!empty($row["genre_id"]) && $row["genre_id"] > 0 && !in_array($row["genre_id"], $genre_id_list)){
                array_push($genre_id_list, $row["genre_id"]);
            }
            if (!empty($row["genre_id_1"]) && $row["genre_id_1"] > 0 && !in_array($row["genre_id_1"], $genre_id_list)){
                array_push($genre_id_list, $row["genre_id_1"]);
            }
            if (!empty($row["genre_id_2"]) && $row["genre_id_2"] > 0 && !in_array($row["genre_id_2"], $genre_id_list)){
                array_push($genre_id_list, $row["genre_id_2"]);
            }
            if (!empty($row["genre_id_3"]) && $row["genre_id_3"] > 0 && !in_array($row["genre_id_3"], $genre_id_list)){
                array_push($genre_id_list, $row["genre_id_3"]);
            }

        }
    }

    $gen_ex = "";

    if (count($genre_id_list) > 0){

        $cnter = 0;

        foreach ($genre_id_list as $row) {

            if ($cnter == 0){
                 $gen_ex = "(genres.id = ".$row;

            } else{
                $gen_ex .= " or genres.id = ".$row;
            }

            $cnter = $cnter + 1;

        }
        $gen_ex .= ")";

        
        $genre_list = $mysqli->query("select genres.*, parent_id from genres left join genre_children on genre_children.child_id = genres.id where ".$gen_ex." ".$ex." group by genres.title order by parent_id");

//echo "select genres.*, parent_id from genres left join genre_children on genre_children.child_id = genres.id where ".$gen_ex." ".$ex." group by genres.title order by genres.id, parent_id";

        $parent_id = 0;


        $html = "";

        if ($genre_list->num_rows > 0){
            echo "<ul>";
            //echo "<li class='genre-parent'>";
            foreach ($genre_list as $row) {

                if (!is_null($row["parent_id"])){
                    if ($parent_id != $row["parent_id"]){
                        $parent_id = $row["parent_id"];
                        $parent_details = $mysqli->query("select genres.* from genres where genres.id = ".$row["parent_id"]."");
                        $gen = mysqli_fetch_array($parent_details);
                        if ($gen){ echo "<li class='genre-parent'><a class='genre-slct genre-slct-parent' id='".$gen["id"]."'><strong>".$gen["title"]."</strong></a></li>"; }
                    }
                    echo "<li><a class='genre-slct genre-slct-child' id='".$row["id"]."'>&nbsp;&nbsp;&nbsp;".$row["title"]."</a></li>";
                }

            }
            //echo "</li>";
            echo "</ul>";
        }

    }
   
}

function generate_genre_list_pub_front_list_mobile($mysqli, $category_id, $newauth){

    $pubfilter = "";

    if ($newauth == 1){

        $pubfilter = " and (select count(publication_id) from order_items inner join orders on orders.id = order_items.order_id where paid = 1 and author_id = users.id) <= 3";

    } else{
        $pubfilter = " and (select count(publication_id) from order_items inner join orders on orders.id = order_items.order_id where paid = 1 and author_id = users.id) > 3";
    }


    $ex = "";

    if ($category_id > 0){

        $ex = " and (case when category_id > 0 then category_id else (select category_id from genres where genres.id = parent_id) end) = " . $category_id . "";
 
    }


    //$genre_list = $mysqli->query("select genres.*, parent_id from genres inner join publications on publications.genre_id = genres.id left join genre_children on genre_children.child_id = genres.id ".$ex." group by genres.title order by id, parent_id");

    $genre_list = $mysqli->query("select genres.*, parent_id from genres inner join publications on publications.genre_id = genres.id left join genre_children on genre_children.child_id = genres.id inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 " . $pubfilter . " ".$ex." group by genres.title order by id, parent_id");




    $parent_id = 0;


    $html = "";

    if ($genre_list->num_rows > 0){
        echo "<ul>";
        echo "<li>";
        echo "<select class='category-gen-selct'>";
        echo "<option value=''>Please select...</option>";
        foreach ($genre_list as $row) {

            if (is_null($row["parent_id"])){
                $parent_id = $row["id"];
                //echo "<li><a class='genre-slct' id='".$row["id"]."'><strong>".$row["title"]."</strong></a></li>";
                echo "<option class='option-p' value='".$row["id"]."'>".$row["title"]."</option>";
            }else{
                if ($parent_id != $row["parent_id"]){
                    $parent_details = $mysqli->query("select genres.* from genres where genres.id = ".$row["parent_id"]."");
                    $gen = mysqli_fetch_array($parent_details);
                    if ($gen){ /*echo "<li><a class='genre-slct' id='".$gen["id"]."'><strong>".$gen["title"]."</strong></a></li>";*/ echo "<option class='option-p' value='".$gen["id"]."'>".$gen["title"]."</option>"; }
                }
                //echo "<li><a class='genre-slct' id='".$row["id"]."'>&nbsp;&nbsp;&nbsp;".$row["title"]."</a></li>";
                echo "<option value='".$row["id"]."'>&nbsp;&nbsp;&nbsp;".$row["title"]."</option>";
                
            }

        }
        echo "</select>";
        echo "</li>";
        echo "</ul>";
    }

   
}


function generate_genre_list_pub($mysqli, $id){


    $menu = $mysqli->query("select genres.*, genre_children.parent_id, count(genre_children.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children on genres.id = genre_children.parent_id left join genre_children as wpc on genres.id = wpc.child_id group by genres.title");
    //echo $menu->num_rows;

    $sel = false;

    if ($menu->num_rows > 0){

            $selected = "";
            $disabled = "";

        foreach ($menu as $row) {

            $selected = "";
            $disabled = "";

            /*if ($row["id"] == $parent_id){
                $selected = " selected";
                $sel = true;
            }*/

            if ($row["id"] == $id){
                $selected = " selected";
            }

            if ($row['parent_count'] > 0 && $row['child_count'] == 0){

                $sub_menu = $mysqli->query("select genres.*, genre_children.parent_id, count(wpp.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children as wpp on genres.id = wpp.parent_id left join genre_children as wpc on genres.id = wpc.child_id inner join genre_children on genres.id = genre_children.child_id where genre_children.parent_id = ". $row['id']  ." group by genres.title");

                echo "<option".$selected." value='".$row["id"]."'>".$row["title"]."</option>";

                if ($sub_menu->num_rows > 0){

                    foreach ($sub_menu as $row_1) {

                        $selected = "";
                        $disabled = "";

                        /*if ($row_1["id"] == $parent_id){
                            $selected = " selected";
                        }*/

                        if ($row_1["id"] == $id){
                            $selected = " selected";
                        }

                        if ($row_1['parent_count'] > 0){

                            $sub_sub_menu = $mysqli->query("select genres.*, count(wpp.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children as wpp on genres.id = wpp.parent_id left join genre_children as wpc on genres.id = wpc.child_id inner join genre_children on genres.id = genre_children.child_id where genre_children.parent_id = ". $row_1['id']  ." group by genres.title");

                            echo "<option".$selected." ". $disabled . " value='".$row_1["id"]."'>&nbsp;&nbsp;&nbsp;".$row_1["title"]."</option>";

                            if ($sub_sub_menu->num_rows > 0){

                                foreach ($sub_sub_menu as $row_2) {

                                    if ($row_2["id"] == $id){
                                        $selected = " selected";
                                    }

                                    echo "<option".$selected." value='".$row_2["id"]."'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row_2["title"]."</option>";
                                }
                            }

                        }
                        elseif ($row['child_count'] == 0) {
                            echo "<option".$selected." ". $disabled . " value='".$row_1["id"]."'>&nbsp;&nbsp;&nbsp;".$row_1["title"]."</option>";
                        }
                    }
                }
            }
            elseif ($row['child_count'] == 0) {
                echo "<option".$selected." ". $disabled . " value='".$row["id"]."'>".$row["title"]."</option>";
            }
        }
    }
    else{
        echo "<tr><td><p class='error'>No records</p></td></tr>";
    }

}

function generate_genre_management($mysqli){

    $categories = $mysqli->query("select * from categories");

    if ($categories->num_rows > 0){

        foreach ($categories as $cat) {


            $genres = $mysqli->query("select genres.*, count(genre_children.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children on genres.id = genre_children.parent_id left join genre_children as wpc on genres.id = wpc.child_id where category_id = ".$cat["id"]." group by genres.title");
            //echo $menu->num_rows;
            echo "<tr class='table-headers category-head'>";
            echo "<td><strong>".$cat["name"]."</strong></td>";
            echo '<td></td>';
            echo '<td></td>';
            echo "</tr>";
            if ($genres->num_rows > 0){

                foreach ($genres as $row) {

                    if ($row['parent_count'] > 0 && $row['child_count'] == 0){
                        //$sub_genres = $mysqli->query("select genres.* FROM genres INNER JOIN genre_children ON genres.id = genre_children.child_id WHERE genre_children.parent_id = " . $row['id'] . " ");
                        $sub_genres = $mysqli->query("select genres.*, count(wpp.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children as wpp on genres.id = wpp.parent_id left join genre_children as wpc on genres.id = wpc.child_id inner join genre_children on genres.id = genre_children.child_id where genre_children.parent_id = ". $row['id']  ." group by genres.title");
                            
                            echo "<tr>";
                            echo "<td colspan='3'>";
                            echo "<table class='main-genre'>";
                            echo "<tr>";

                            echo "<td>".$row['title']."</td>";
                            echo '<td style="width:30px;"><div class="drop-down-btn edit-btn"><img title="Edit" src="/naylius/admin/images/icons/drop-down-thk.png"></div></td>';
                            echo '<td style="width:30px;"><a class="edit-btn" href="genre-page.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></td>';
                            echo "</tr>";

                        if ($sub_genres->num_rows > 0){

                            foreach ($sub_genres as $row_1) {
                                echo "<tr class='sub-page'>";
                                echo "<td> - ".$row_1['title']. "</td>";
                                echo "<td style='width:30px;'></td>";
                                echo '<td style="width:30px;"><a class="edit-btn" href="genre-page.php?id=' . $row_1['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></td>';
                                echo "</tr>";


                             /*   if ($row_1['parent_count'] > 0){

                                    $sub_sub_menu = $mysqli->query("select genres.*, count(wpp.parent_id) as parent_count, count(wpc.child_id) as child_count from genres left join genre_children as wpp on genres.id = wpp.parent_id left join genre_children as wpc on genres.id = wpc.child_id inner join genre_children on genres.id = genre_children.child_id where genre_children.parent_id = ". $row_1['id']  ." group by genres.title");


                                    

                                    if ($sub_sub_menu->num_rows > 0){
                                        foreach ($sub_sub_menu as $row_2) {
                                            echo "<tr class='sub-sub-page'>";
                                            echo "<td> - ".$row_2['title']."</td>";
                                            echo '<td><a href="genre-page.php?id=' . $row_2['id'] . '">Edit</a></td>';
                                            echo "</tr>";
                                        }
                                    }


                                }
                                elseif ($row['child_count'] == 0) {
                                    //echo "<option".$selected." ". $disabled . " value='".$row_1["id"]."'>".$row_1["title"]."</option>";
                                }*/

                            }

                        }

                            echo "</table>";
                            echo "</td>";
                            echo "</tr>";

                        
                    }
                    elseif ($row['child_count'] == 0) {
                            echo "<tr>";
                            echo "<td colspan='3'>";
                            echo "<table class='main-genre'>";
                            echo "<tr>";

                            echo "<td>".$row['title']."</td>";
                            echo '<td style="width:30px;"></td>';
                            echo '<td style="width:30px;"><a class="edit-btn" href="genre-page.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></td>';
                            echo "</tr>";
                            echo "</table>";
                            echo "</td>";
                            echo "</tr>";
                    }
                }
            }

        }
    }       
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

function generate_printer_publications_management($mysqli){
    $publications = $mysqli->query("select publications.*, first_name, last_name, count(pub_chapters.publication_id) as chapter_count, case when membership_expiry IS NULL OR membership_expiry < now() then 1 else 0 end as disabled, p_convert, p_convert_date, p_convert_done from publications left join pub_chapters on publications.id = pub_chapters.publication_id inner join users on publications.user_id = users.id where p_convert = 1 and p_convert_done = 0 group by publications.title order by publications.title asc");

    //echo $menu->num_rows;

    if ($publications->num_rows > 0){
        echo "<tr class='table-headers'>";
            echo "<td><strong>Title</strong></td>";
            echo "<td><strong>Author</strong></td>";
            echo "<td><strong>Request Date</strong></td>";
            echo "<td><strong>Chapters</strong></td>";
            echo "<td><strong>Complete</strong></td>";
            echo "<td><strong>Enabled</strong></td>";
            echo '<td></td>';
            echo "</tr>";

        foreach ($publications as $row) {
            $date = date_create($row['p_convert_date']);
            echo "<tr>";
            echo "<td><p class='td-headers'><strong>Title</strong></p><p>".$row['title']."</p></td>";
            echo "<td><p class='td-headers'><strong>Author</strong></p><p>".$row['first_name']. " ".$row['last_name']."</p></td>";
            echo "<td><p class='td-headers'><p>".date_format($date, "d, M, Y")."</p></td>";
            echo "<td><p class='td-headers'><strong>Chapters</strong></p><p>".$row['chapter_count']."</p></td>";
            if ($row['p_convert_done'] == 0) { echo "<td><p class='td-headers'><strong>Complete</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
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

  function generate_memberships_management($mysqli){
    $publications = $mysqli->query("SELECT first_name, last_name, insert_date, membership_curr_exp_date, membership_exp_date, membership_ref, membership_text, membership_price, pub_convert_count, pub_convert_price  from memberships inner join users on users.id = memberships.user_id where paid = 1 order by insert_date asc");

    //echo $menu->num_rows;

    if ($publications->num_rows > 0){
        echo "<tr class='table-headers'>";
            echo "<td><strong>Author</strong></td>";
            echo "<td><strong>Transaction Date</strong></td>";
            echo "<td><strong>Pre Expiry Date</strong></td>";
            echo "<td><strong>New Expiry Date</strong></td>";
            echo "<td><strong>Ref</strong></td>";
            echo "<td><strong>Term</strong></td>";
            echo '<td><strong>Membership Price</strong></td>';
            echo '<td><strong>Coversion Pubs</strong></td>';
            echo '<td><strong>Coversion Total</strong></td>';
            echo "</tr>";

        foreach ($publications as $row) {

            $con_price = ($row['pub_convert_price'] * $row["pub_convert_count"]);

            echo "<tr>";
            echo "<td><p class='td-headers'><strong>Author</strong></p><p>".$row['first_name']. " ".$row['last_name']."</p></td>";
            echo "<td><p class='td-headers'><strong>Transaction Date</strong></p><p>".date_format(date_create($row['insert_date']), "d, M, Y")."</p></td>";
            echo "<td><p class='td-headers'><strong>Pre Expiry Date</strong></p><p>".(!empty($row['membership_curr_exp_date']) ? date_format(date_create($row['membership_curr_exp_date']), "d, M, Y") : '')."</p></td>";
            echo "<td><p class='td-headers'><strong>New Expiry Date</strong></p><p>".(!empty($row['membership_exp_date']) ? date_format(date_create($row['membership_exp_date']), "d, M, Y") : '')   ."</p></td>";
            echo "<td><p class='td-headers'><strong>Ref</strong></p><p>".$row['membership_ref']."</p></td>";
            echo "<td><p class='td-headers'><strong>Term</strong></p><p>".$row['membership_text']."</p></td>";
            echo "<td><p class='td-headers'><strong>Membership Price</strong></p><p>£".sprintf("%01.2f", $row['membership_price'])."</p></td>";
            echo "<td><p class='td-headers'><strong>Coversion Pubs</strong></p><p>".$row["pub_convert_count"]."</p></td>";
            echo "<td><p class='td-headers'><strong>Coversion Total</strong></p><p>£".sprintf("%01.2f", $con_price)."</p></td>";
            echo "</tr>";
        }



    }
    else{
        echo "<tr><td><p class='error'>No records</p></td></tr>";
    }
 }

 function generate_publications_management_author($mysqli, $author_id){
    $publications = $mysqli->query("select publications.*, first_name, last_name, count(pub_chapters.publication_id) as chapter_count, case when membership_expiry IS NULL OR membership_expiry < now() then 1 else 0 end as disabled from publications left join pub_chapters on publications.id = pub_chapters.publication_id inner join users on publications.user_id = users.id where users.id = $author_id group by publications.title order by publications.title asc");

    //echo $menu->num_rows;

    if ($publications->num_rows > 0){
        echo "<tr class='table-headers'>";
            echo "<td><strong>Publication Title</strong></td>";
            //echo "<td><strong>Description</strong></td>";
            
            echo "<td><strong>Chapters</strong></td>";
            
            echo "<td><strong>Enabled</strong></td>";
            echo "<td><strong>Paid</strong></td>";
            echo "<td><strong>Conversion Sent</strong></td>";
            echo "<td><strong>Conversion Done</strong></td>";
            echo "<td><strong>Published</strong></td>";
            echo '<td></td>';
            echo "</tr>";

        foreach ($publications as $row) {
            echo "<tr>";
            echo "<td><p class='td-headers'><strong>Publication Title</strong></p><p>".$row['title']."</p></td>";
            //echo "<td><p class='td-headers'><strong>Intro Description</strong></p><p>".stripslashes($row['intro_description'])."</p></td>";
            //echo "<td><p class='td-headers'><strong>Username</strong></p><p>".$row['first_name']. " ".$row['last_name']."</p></td>";
            echo "<td><p class='td-headers'><strong>Chapters</strong></p><p>".$row['chapter_count']."</p></td>";
            



            
            if ($row['disabled'] == 1) { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
            if ($row['sub_convert_paid'] == 0) { echo "<td><p class='td-headers'><strong>Paid</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p class='td-headers'><strong>Paid</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 


            if ($row['p_convert'] == 0) { echo "<td><p class='td-headers'><strong>Conversion Sent</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p class='td-headers'><strong>Conversion Sent</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 

            if ($row['p_convert_done'] == 0) { echo "<td><p class='td-headers'><strong>Conversion Done</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p class='td-headers'><strong>Conversion Done</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 

            if ($row['published'] == 0) { echo "<td><p class='td-headers'><strong>Published</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p class='td-headers'><strong>Published</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 

            echo '<td><p><a class="edit-btn" href="publication.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></p></td>';
            echo "</tr>";
        }
    }
    else{
        echo "<tr><td><p class='error'>No records</p></td></tr>";
    }
 }


function generate_publications_management($mysqli){
    $publications = $mysqli->query("select publications.*, first_name, last_name, count(pub_chapters.publication_id) as chapter_count, case when membership_expiry IS NULL OR membership_expiry < now() then 1 else 0 end as disabled from publications left join pub_chapters on publications.id = pub_chapters.publication_id inner join users on publications.user_id = users.id group by publications.title order by publications.title asc");

    //echo $menu->num_rows;

    if ($publications->num_rows > 0){
        echo "<tr class='table-headers'>";
            echo "<td><strong>Title</strong></td>";
            echo "<td><strong>Description</strong></td>";
            echo "<td><strong>Name</strong></td>";
            echo "<td><strong>Chapters</strong></td>";
            echo "<td><strong>Published</strong></td>";
            echo "<td><strong>Enabled</strong></td>";
            echo "<td><strong>Paid</strong></td>";
            echo '<td></td>';
            echo "</tr>";

        foreach ($publications as $row) {
            echo "<tr>";
            echo "<td><p class='td-headers'><strong>Title</strong></p><p>".$row['title']."</p></td>";
            echo "<td><p class='td-headers'><strong>Intro Description</strong></p><p>".stripslashes($row['intro_description'])."</p></td>";
            echo "<td><p class='td-headers'><strong>Username</strong></p><p>".$row['first_name']. " ".$row['last_name']."</p></td>";
            echo "<td><p class='td-headers'><strong>Chapters</strong></p><p>".$row['chapter_count']."</p></td>";
            if ($row['published'] == 0) { echo "<td><p class='td-headers'><strong>Published</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p class='td-headers'><strong>Published</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
            if ($row['disabled'] == 1) { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
            if ($row['sub_convert_paid'] == 0) { echo "<td><p class='td-headers'><strong>Paid</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p class='td-headers'><strong>Paid</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; }
            echo '<td><p><a class="edit-btn" href="publication.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></p></td>';
            echo "</tr>";
        }
    }
    else{
        echo "<tr><td><p class='error'>No records</p></td></tr>";
    }
 }

  function get_publication_chapters_printer($mysqli, $id){
    $chapters = $mysqli->query("select pub_chapters.* from pub_chapters where publication_id = ".$id);

    //echo $menu->num_rows;

    if ($chapters->num_rows > 0){
        foreach ($chapters as $row) {
            
            echo "<tr><td>";
            echo "<form action='".esc_url($_SERVER['REQUEST_URI'])."' method='post'>";
            echo "<table class='pub-chapters'><tr>";
            echo "<td><input type='hidden' name='cid' value='".$row['id']."'/><p class='td-headers'><strong>Title</strong></p><p class='view-chapter'>".$row['title']."</p><p class='edit-chapter'><input maxlength='160' type='text' name='ctitle' value='".$row['title']."'/></td>";
            echo "<td><p class='td-headers'><strong>File</strong></p><p class='view-chapter'><a href='/naylius/printer/download.php?file=".$row['file']."' target='_blank'>View File</a></p><p class='edit-chapter'><input type='file' name='cfile'></p><input type='hidden' name='cfilecurrent' value='".$row['file']."'/></td>";
            echo '<td><p class="view-chapter"><input class="edit-chapter-btn" type="submit" name="edit" title="Edit" value=""></p><p class="edit-chapter">
            <input type="submit" value="" name="deletechapter" class="delete-chapter-btn" title="Delete" onclick="return deleteItem()">
            <input type="submit" value="" name="updatechapter" class="save-chapter-btn" title="Save">
            <input class="close-chapter-btn" type="submit" name="close" title="Close" value=""></p></td>';
            echo "</table></tr>";
            echo "</form>";
            echo "</td></tr>";
            
        }
       
    }
    else{
        echo "<tr><td><p class='error'>No records</p></td></tr>";
    }
 }

 function get_publication_chapters($mysqli, $id){
    $chapters = $mysqli->query("select pub_chapters.* from pub_chapters where publication_id = ".$id);

    //echo $menu->num_rows;

    if ($chapters->num_rows > 0){
        foreach ($chapters as $row) {
            
            echo "<tr><td>";
            echo "<form action='".esc_url($_SERVER['REQUEST_URI'])."' method='post'>";
            echo "<table class='pub-chapters'><tr>";
            echo "<td><input type='hidden' name='cid' value='".$row['id']."'/><p class='td-headers'><strong>Title</strong></p><p class='view-chapter'>".$row['title']."</p></td>";
            echo "<td><p class='td-headers'><strong>File</strong></p><p class='view-chapter'><a href='/naylius/admin/download.php?file=".$row['file']."' target='_blank'>View File</a></p></td>";
            echo "</table></tr>";
            echo "</form>";
            echo "</td></tr>";
            
        }
       
    }
    else{
        echo "<tr><td><p class='error'>No records</p></td></tr>";
    }
 }

  function get_publication_chapters_old_working($mysqli, $id){
    $chapters = $mysqli->query("select pub_chapters.* from pub_chapters where publication_id = ".$id);

    //echo $menu->num_rows;

    if ($chapters->num_rows > 0){
        foreach ($chapters as $row) {
            
            echo "<tr><td>";
            echo "<form action='".esc_url($_SERVER['REQUEST_URI'])."' method='post'>";
            echo "<table class='pub-chapters'><tr>";
            echo "<td><input type='hidden' name='cid' value='".$row['id']."'/><p class='td-headers'><strong>Title</strong></p><p class='view-chapter'>".$row['title']."</p><p class='edit-chapter'><input maxlength='160' type='text' name='ctitle' value='".$row['title']."'/></td>";
            echo "<td><p class='td-headers'><strong>File</strong></p><p class='view-chapter'><a href='/naylius/admin/download.php?file=".$row['file']."' target='_blank'>View File</a></p><p class='edit-chapter'><input type='file' name='cfile'></p></td>";
            echo '<td><p class="view-chapter"><input class="edit-chapter-btn" type="submit" name="edit" title="Edit" value=""></p><p class="edit-chapter">
            <input type="submit" value="" name="deletechapter" class="delete-chapter-btn" title="Delete" onclick="return deleteItem()">
            <input type="submit" value="" name="updatechapter" class="save-chapter-btn" title="Save">
            <input class="close-chapter-btn" type="submit" name="close" title="Close" value=""></p></td>';
            echo "</table></tr>";
            echo "</form>";
            echo "</td></tr>";
            
        }
       
    }
    else{
        echo "<tr><td><p class='error'>No records</p></td></tr>";
    }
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
            echo "<td><strong>Page</strong></td>";
            echo "<td><strong>Enabled</strong></td>";
            echo '<td></td>';
            echo "</tr>";

        foreach ($menu as $row) {

            if ($row['parent_count'] > 0){
                $sub_menu = $mysqli->query("select web_pages.* FROM web_pages INNER JOIN web_page_children ON web_pages.id = web_page_children.child_id WHERE web_page_children.parent_id = " . $row['id'] . " order by sort_order asc");

                    echo "<tr>";
                    echo "<td>".$row['title']."</td>";
                    echo "<td><a target='_blank' href='".$row['link']."'>".$row['link']."</a></td>";
                    if ($row['enabled'] == 1) { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
                    else { echo "<td><p class='td-headers'><strong>Enabled</strong></p><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
                    echo '<td><a class="edit-btn" href="web-page.php?id=' . $row['id'] . '"><img title="Edit" src="/naylius/admin/images/icons/edit.png"></a></td>';
                    echo "</tr>";

                if ($sub_menu->num_rows > 0){

                    foreach ($sub_menu as $row_1) {
                        echo "<tr class='sub-page1'>";
                        echo "<td> - ".$row_1['title']."</td>";
                        echo "<td><a target='_blank' href='".$row_1['link']."'>".$row_1['link']."</a></td>";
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
                echo "<td><a target='_blank' href='".$row['link']."'>".$row['link']."</a></td>";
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

function check_valid_vote_front($mysqli, $userid, $id){

    if ($userid != "0" && $userid > 0){

        $uservalid = $mysqli->query("SELECT user_level from users where id = ".$userid);

        $usr = mysqli_fetch_array($uservalid);

        if ($usr["user_level"] == "2"){

            return "allowed";
            return "voted";

        }
        else{
            return "not-allowed";
        }




    }
    else{
        return "no";
    }

}


 function generate_pub_chapters_front($mysqli, $id){
    $chapters = $mysqli->query("select pub_chapters.* from pub_chapters where publication_id = ".$id);

    //echo $menu->num_rows;

    if ($chapters->num_rows > 0){

        echo "<table class='pub-chap-table'>";
        foreach ($chapters as $row) {
            echo "<tr>";
            echo "<td>";
            echo "<p>".$row["title"]."</p>";
            echo "</td>";
            echo "<td style='width:170px'>";
            echo '<form class="form-item">
                <div class="item-box">
                    <input name="product_code_chap" type="hidden" value="'.$row["id"].'">
                    <button class="add-to-cart cart-btn-new" type="submit">Add to Cart</button>
                </div>
            </form>';
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
       
    }
    else{
        echo "<tr><td><p class='error'></p></td></tr>";
    }
 }

 function generate_publications_front_homepage($mysqli, $type){

    $extra = "";

    if ($type ==  "Emerging"){
        $extra = " and (select count(order_items.publication_id) from order_items inner join orders on orders.id = order_items.order_id where paid = 1 and author_id = users.id) > 3";
    }
    if ($type == "Established"){
        $extra = " and (select count(order_items.publication_id) from order_items inner join orders on orders.id = order_items.order_id where paid = 1 and author_id = users.id) <= 3";
    }



    $publications = $mysqli->query("select (SELECT ROUND(AVG(rating) ,0) from star_rating where publication_id = publications.id) as rating, publications.*, CONCAT(first_name, ' ', last_name) as username, count(pub_chapters.publication_id) as chapter_count, case when membership_expiry IS NULL OR membership_expiry < now() then 1 else 0 end as disabled from publications left join pub_chapters on publications.id = pub_chapters.publication_id inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 ". $extra ." group by publications.title ORDER BY RAND() LIMIT 12");

    //echo $menu->num_rows;

    $html = "";

    if ($publications->num_rows > 0){

        $mltpl = false;
        $cnt = 0;

        $sbcnt = 0;

        foreach ($publications as $row) {

            if($cnt%6 == 0 || $cnt == 0) 
            { 
                $sbcnt = 0;
                $mltpl = true;
                $html .=  "<li>";
            }
            else{
                $sbcnt = $sbcnt + 1;
            }

            $cnt = $cnt + 1;

            $novella_txt = "";

            if ($row["word_count"] <= 10000){
                $nov = "novella-outer";
                $novella_txt = "<div class='novella-text'>Novella</div>";
            }
            else{
                $nov = "novel-outer";
                $novella_txt = "<div class='novel-text'>Novel</div>";
            }
            
            $html .=  "<div class='publication-item item $nov'>";
            $html .=  "<a href='/naylius/publication/".$row['url_link']."'>";
            $html .=  "<div class='publication-item-front front'>";
            $html .=  "<img title='".stripslashes($row['title'])."' alt='".stripslashes($row['title'])."' src='".$row['cover_photo']."' />";
            $html .=  "</div>";
            $html .=  "<div class='publication-item-back back'>";
            $html .=  "<img title='".stripslashes($row['title'])."' alt='".stripslashes($row['title'])."' src='".$row['cover_photo']."' />";

            $html .= "<div class='pub-item-outer'>";

            $html .=  "<div class='pub-item-title'>".stripslashes($row['title'])."</div>";
            $html .=  "<div class='pub-item-description'>".stripslashes($row['intro_description'])."</div>";
            $html .=  $novella_txt;
            $html .=  "<div class='pub-item-author'><span>Author:</span>".stripslashes($row['username'])."</div>";
            $html .=  "<div class='pub-item-rating'>";


            $rating = $row['rating'];

            if ($rating == "0" || is_null($rating)){
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
            }
            else if ($rating == "1"){
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
            }
            else if ($rating == "2"){
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
            }
            else if ($rating == "3"){
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
            }
            else if ($rating == "4"){
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
            }
            else if ($rating == "5"){
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
            }


            $html .= "</div>";
            $html .= "</div>";

            $html .=  "</div>";
            $html .=  "</a>";
            $html .=  "</div>";

            if ($mltpl == true && $sbcnt == 6){
                $mltpl = false;
                $html .=  "</li>";
            }
        }

        if ($mltpl == true){
                $html .=  "</li>";
        }

        $html .=  "<div class='end'></div>";
    }
    else{
        $html .=  "<p class='error'>No records</p>";
    }

    return $html;
 }


function generate_publications_front($mysqli, $searchtxt, $genreid){

    $extra = "";

    if ($searchtxt != ""){

    }
    if ($genreid != ""){

    }


    $publications = $mysqli->query("select (SELECT ROUND(AVG(rating) ,0) from star_rating where publication_id = publications.id) as rating, publications.*, CONCAT(first_name, ' ', last_name) as username, count(pub_chapters.publication_id) as chapter_count, case when membership_expiry IS NULL OR membership_expiry < now() then 1 else 0 end as disabled from publications left join pub_chapters on publications.id = pub_chapters.publication_id inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 ". $extra ." group by publications.title order by publications.title asc");

    //echo $menu->num_rows;

    $html = "";

    if ($publications->num_rows > 0){
        foreach ($publications as $row) {

        	//$edited_link = '<', '&', '=', '@', ':', '?', '/', ']', '[', '~', '^', '>', '|', '}', '{', '%', '#', '\\', '-'

        	//$edited_link = str_replace(" ", "-", $row['title']);


        	//$edited_link = strtolower(str_replace(['<', '&', '=', '@', ':', '?', '/', ']', '[', '~', '^', '>', '|', '}', '{', '%', '#', '\\', '*', '`'], '', $edited_link));

            $html .=  "<div class='publication-item'>";
            $html .=  "<a href='/naylius/publication/".$row['url_link']."'>";
            $html .=  "<div class='publication-item-front front'>";
            $html .=  "<img title='".stripslashes($row['title'])."' alt='".stripslashes($row['title'])."' src='".$row['cover_photo']."' />";
            $html .=  "</div>";
            $html .=  "<div class='publication-item-back back'>";
            $html .=  "<img title='".stripslashes($row['title'])."' alt='".stripslashes($row['title'])."' src='".$row['cover_photo']."' />";

            $html .= "<div class='pub-item-outer'>";

            $html .=  "<div class='pub-item-title'>".stripslashes($row['title'])."</div>";
            $html .=  "<div class='pub-item-description'>".stripslashes($row['intro_description'])."</div>";
            $html .=  "<div class='pub-item-author'><span>Author:</span>".stripslashes($row['username'])."</div>";
            $html .=  "<div class='pub-item-rating'>";


            $rating = $row['rating'];

            if ($rating == "0" || is_null($rating)){
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
            }
            else if ($rating == "1"){
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
            }
            else if ($rating == "2"){
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
            }
            else if ($rating == "3"){
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
            }
            else if ($rating == "4"){
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Grey Star" alt="Grey Star" src="/naylius/images/icons/star_grey.png" />';
            }
            else if ($rating == "5"){
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
                $html .= '<img title="Star" alt="Star" src="/naylius/images/icons/star.png" />';
            }


            $html .= "</div>";
            $html .= "</div>";

            $html .=  "</div>";
            $html .=  "</a>";
            $html .=  "</div>";
        }

        $html .=  "<div class='end'></div>";
    }
    else{
        $html .=  "<p class='error'>No records</p>";
    }

    return $html;
 }


function generate_publications($mysqli){
    $publications = $mysqli->query("select publications.*, username, count(pub_chapters.publication_id) as chapter_count, case when membership_expiry IS NULL OR membership_expiry < now() then 1 else 0 end as disabled from publications left join pub_chapters on publications.id = pub_chapters.publication_id inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 group by publications.title order by publications.title asc");

    //echo $menu->num_rows;

    if ($publications->num_rows > 0){
        echo "<tr class='table-headers'>";
            echo "<td><strong>Title</strong></td>";
            echo "<td><strong>Description</strong></td>";
            echo "<td><strong>Username</strong></td>";
            echo "<td><strong>Chapters</strong></td>";
            echo "<td><strong>Published</strong></td>";
            echo "<td><strong>Enabled</strong></td>";
            echo "</tr>";

        foreach ($publications as $row) {
            echo "<tr>";
            echo "<td><p>".$row['title']."</p></td>";
            echo "<td><p>".$row['description']."</p></td>";
            echo "<td><p>".$row['username']."</p></td>";
            echo "<td><p>".$row['chapter_count']."</p></td>";
            if ($row['published'] == 0) { echo "<td><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
            if ($row['disabled'] == 1) { echo "<td><p><img class='tick-cross' src='/naylius/admin/images/icons/cross.png' /></p></td>"; } 
            else { echo "<td><p><img class='tick-cross' src='/naylius/admin/images/icons/tick.png' /></p></td>"; } 
            echo "</tr>";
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


function generate_menu($mysqli){

    $page_name = "/" . basename($_SERVER['PHP_SELF']);
    

    $menu = $mysqli->query("select web_pages.*, count(web_page_children.parent_id) as parent_count, count(wpc.child_id) as child_count from web_pages left join web_page_children on web_pages.id = web_page_children.parent_id left join web_page_children as wpc on web_pages.id = wpc.child_id where web_pages.enabled = 1 group by web_pages.title order by sort_order asc");

    //echo $menu->num_rows;

    //str_replace(".php","",$row['link'])

    foreach ($menu as $row) {

        if ($row['parent_count'] > 0){
            $sub_menu = $mysqli->query("select * FROM web_pages INNER JOIN web_page_children ON web_pages.id = web_page_children.child_id WHERE web_page_children.parent_id = " . $row['id'] . " AND web_pages.enabled = 1 order by sort_order asc");


            $first_line = '<li class="parent"><a href="'.str_replace(".php","",$row['link']).'">'.$row['title'].'</a>';

            if ($page_name == $row['link']){

                $first_line = '<li class="parent selected"><a href="'.str_replace(".php","",$row['link']).'">'.$row['title'].'</a>';
            }

            if ($sub_menu->num_rows > 0){

                $second_line =  '<ul>';
                foreach ($sub_menu as $row_1) {

                    if ($page_name == $row_1['link']){
                        $first_line = '<li class="parent selected"><a href="'.str_replace(".php","",$row['link']).'">'.$row['title'].'</a>';
                        $second_line .= '<li class="selected"><a href="'.str_replace(".php","",$row_1['link']).'">'.$row_1['title'].'</a></li>';
                    }
                    else{
                        $second_line .= '<li><a href="'.str_replace(".php","",$row_1['link']).'">'.$row_1['title'].'</a></li>';
                    }
                }
                $second_line .= '</ul>';
                $second_line .= '<div class="toggle-submenu"></div>';
            }


            echo $first_line;

            echo $second_line;

            echo '</li>';

        }
        elseif ($row['child_count'] == 0) {
            if ($page_name == $row['link']){

                echo '<li class="selected"><a href="'.str_replace(".php","",$row['link']).'">'.$row['title'].'</a>';
            }
            else{
                echo '<li><a href="'.str_replace(".php","",$row['link']).'">'.$row['title'].'</a>';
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
    if ($stmt = $mysqli->prepare("SELECT id, first_name, last_name, password, user_level, disabled 
        FROM users
       WHERE email = ?
        LIMIT 1")) {
        $stmt->bind_param('s', $email);  // Bind "$email" to parameter.
        $stmt->execute();    // Execute the prepared query.
        $stmt->store_result();
 
        // get variables from result.
        $stmt->bind_result($user_id, $firstname, $lastname, $db_password, $user_level, $disabled);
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