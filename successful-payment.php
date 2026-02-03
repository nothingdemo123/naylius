<?php include 'includes/header.php';?>

<?php

$order_items = "";

	if (isset($_GET['ref'])) {
		$order_ref = $_GET['ref'];

		$pp_paid = $mysqli->query("UPDATE orders SET paid = TRUE WHERE order_ref = '" . $order_ref . "'");

        $result = $mysqli->query("SELECT * FROM orders WHERE order_ref = '" . $order_ref . "'");

        
        $order = mysqli_fetch_array($result);

        $order_id = 0;

        if($order){

        $order_id = $order['id'];
        $od_shipping = $order['shipping_price'];
        $od_shipping_desc = $order['shipping_desc'];
        $od_handling_price = $order['order_handling_price'];

        

        

$items = $mysqli->query("SELECT order_items.id, first_name + ' ' + last_name as author, publication_id, author_id, 
CASE WHEN ebook = 1 OR hardback = 1 THEN (SELECT title from publications where publications.id = order_items.publication_id) 
WHEN chapter = 1 THEN (SELECT title from pub_chapters where pub_chapters.id = order_items.publication_id)
ELSE ''
END AS title,
CASE WHEN chapter = 1 THEN (SELECT title from publications where publications.id = order_items.parent_id)
ELSE ''
END AS parent_title, ebook, hardback, chapter, price, text_printing_price, print_binding_price
 FROM order_items INNER JOIN users ON
order_items.author_id = users.id WHERE order_items.order_id = " . $order_id . " ORDER BY author_id, parent_title");



    if ($items->num_rows > 0){

        $total          = 0;
    $list_tax       = '';
    $shipping_cost = 0;
    $cart_box = '<div class="cart-products-outer">';
    $cart_box .= '<table class="cart-products-loaded" style="text-align:left;">';

    $ebook_sec = "";
    $hard_sec = "";
    $chapter_sec = "";

    $chapter_arr = array();

    foreach($items as $row){ //Print each item, quantity and price.

        $chapter_sec = "";

        $product_name = $row["title"];
        $product_parent_name = $row["parent_title"];
        $product_price = $row["price"];
        $product_code = $row["publication_id"];
        //$product_type = $row["product_type"];
        $text_printing_price = $row['text_printing_price'];
        $print_binding_price = $row['print_binding_price'];

        //$product_parent = $row["product_parent"];

        if ($row["ebook"] == 1){
            //if (empty($ebook_sec)) { $ebook_sec .= "<tr><td colspan='3'><strong>Ebook</strong></td></tr>";}

                $ebook_sec .=  "<tr><td><p>&nbsp;&nbsp;&nbsp;&nbsp; $product_name</p></td><td><p> £".sprintf("%01.2f", ($product_price)). "</p></td> <td> </td></tr>";
            $subtotal = ($product_price);
            $total = ($total + $subtotal);
        }
            else if ($row["hardback"] == 1){
                //if (empty($hard_sec)) { $hard_sec .= "<tr><td colspan='3'><strong>Hard Back</strong></td></tr>";}

                   $hard_sec .=  "<tr><td><p>&nbsp;&nbsp;&nbsp;&nbsp; $product_name</p></td><td><p> £".sprintf("%01.2f", ($product_price + $text_printing_price + $print_binding_price)). "</p></td> <td> </td></tr>";

               $subtotal = ($product_price + $text_printing_price + $print_binding_price);
                $total = ($total + $subtotal);
            }
             else if ($row["chapter"] == 1){

                    $containsVal = true;

                	if (!array_key_exists($product_parent_name, $chapter_arr)){
                        $containsVal = false;
                        $chapter_sec .= "<tr><td colspan='3'><p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>".$product_parent_name."</strong></p></td></tr>";
                	}

                    $chapter_sec .=  "<tr><td><p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; $product_name</p></td><td><p> £".sprintf("%01.2f", ($product_price)). "</p></td> <td></td></tr>";

                    if (!$containsVal){
                       //$chapter_arr = array($publi['title'] => $chapter_sec);

                        //array_push($chapter_arr, $publi['title'] => $chapter_sec);

                        $chapter_arr[$product_parent_name] = $chapter_sec;
                        
                    }else{
                        $chapter_arr[$product_parent_name] = $chapter_arr[$product_parent_name] .= $chapter_sec;
                        //$chapter_arr = array($publi['title'] => $chapter_sec);

                    }
            $subtotal = ($product_price);
            $total = ($total + $subtotal);
                } 
        

    }


    
    $grand_total = $total; //grand total
    
    $chapter_sec = "";

    foreach ($chapter_arr as $key => $value){
        $chapter_sec .= $value;
    }

     //$chapter_sec = count($chapter_arr);

    if ($hard_sec != ""){
        $cart_box .= "<tr><td colspan='3'><h3>Hard Back</h3></td></tr>";
        $cart_box .= $hard_sec;
        $cart_box .= '<tr><td class="cart-products-total"><p><strong>Order Handling inc Packaging :</strong></p></td><td><p><strong> £'.sprintf("%01.2f", $od_handling_price).'</strong></p></td></tr>';
       $total = $total + $od_handling_price;
       $grand_total = $total + $od_shipping;
    }
    if ($ebook_sec != ""){
        $cart_box .= "<tr><td colspan='3'><h3>Ebook</h3></td></tr>";
        $cart_box .= $ebook_sec;
    }
    if ($chapter_sec != ""){
        $cart_box .= "<tr><td colspan='3'><h3>Chapters</h3></td></tr>";
        $cart_box .= $chapter_sec;
    }

    $cart_box .= '<tr><td class="cart-products-total"><p><strong>Sub Total :</strong></p></td><td><p><strong> £'.sprintf("%01.2f",$total).'</strong></p></td><td></td></tr>';
    if ($hard_sec != ""){
        $cart_box .= '<tr><td class="cart-products-total"><p><strong>Shipping :</strong></p></td><td><p><strong>'.$od_shipping_desc.'</strong></p></td></tr>';
        $cart_box .= '<tr><td class="cart-products-total"><p><strong>Shipping Cost :</strong></p></td><td><p><strong> £'.sprintf("%01.2f",$od_shipping).'</strong></p></td></tr>';
    }else{
        $cart_box .= '<tr><td class="cart-products-total"><p><strong>Shipping Cost :</strong></p></td><td><p><strong>Free</strong></p></td><td></td></tr>';
    }
    
    $cart_box .= '<tr><td class="cart-products-total"><p><strong>Total :</strong></p></td><td><p><strong> £'.sprintf("%01.2f",$grand_total).'</strong></p></td><td></td></tr>';
    $cart_box .= "</table>";
    $cart_box .= "</div>";


    $order_items = $cart_box;
    }



		
	}

    }

?>

<head>
        <title><?php echo "Payment Success" . " | " . SITE_NAME; ?></title>
        <meta name="description" content="">
</head>
<style type="text/css">

</style>

<div class="page-content" style="text-align: center;">
	

<?php if (isset($_GET['ref'])) { ?>
    <h1>Payment Success</h1>
	<h2>Order Overview</h2>

	<div class="order-overview" id="<?php echo $order_ref; ?>">

       
		
	</div>
<?php } 
else {
?>
<h1>No Payment</h1>
<h2>No order made.</h2>

<?php } ?>

 <?php echo $order_items; ?>

<?php 
	if (login_check($mysqli) == true) {
    	
        if ($_SESSION['user_level'] == 1 || $_SESSION['user_level'] == 2 || $_SESSION['user_level'] == 3){ 
        	$html = ""; 
        }
        else if ($_SESSION['user_level'] == 4){ 
        	//$html = "<a class='checkout-btn' href='/naylius/pay'>Pay</a>"; 

            $html = "<p style='margin-top:1em;'>View your purchases.</p><a class='checkout-btn' href='/naylius/customer/order-management.php'>My Orders</a>";
        }

        
    }else{
    	$html = "<p style='margin-top:1em;'>Please login to view your purchases.</p><a class='checkout-btn' href='/naylius/login'>Login</a>"; 
    }


    echo $html;

?>
		
</div>

<script type="text/javascript">
	$(document).ready(function(){   
         $.ajax({ //make ajax request to cart_process.php
                url: "/cart_process.php",
                type: "POST",
                dataType: "json", //expect json value from server
                data: "delete_all_cart=1"
            }).done(function(data){ //on Ajax success
                $(".cart-box span").html(data);
            });

	});
</script>

    
<?php include 'includes/footer.php';?>
    
           






