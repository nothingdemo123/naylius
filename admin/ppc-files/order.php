
<?php include 'includes/header.php';
	setlocale(LC_MONETARY,"en_GB");
?>

<head>
        <title>Admin: Order</title>
        <script src="/naylius/admin/javascript/forms.js" type="text/javascript"></script>
        <style type="text/css">
        	.mce-label{
    			display: none !important;
			}
        </style>
</head>



<div class="page-content">
<?php 

$returnMessage = "";

if (isset($_GET['id']) && is_numeric($_GET['id']) && $_GET['id'] > 0){

// query db

	echo "<h1>Order: Overview</h1>";

	$id = $_GET['id'];

	$result = $mysqli->query('SELECT orders.*, users.first_name, users.last_name, users.email, (SELECT Count(*) FROM order_items WHERE order_items.order_id = orders.id) AS item_count, (SELECT Count(DISTINCT author_id) FROM order_items WHERE order_items.order_id = orders.id) AS author_count, (SELECT SUM(price) FROM order_items WHERE order_items.order_id = orders.id) AS order_total FROM orders INNER JOIN users ON orders.customer_id = users.id WHERE orders.id = '. $id);

	$row = mysqli_fetch_array($result);

	if($row){
		$order_ref = $row["order_ref"];
		$order_date = $row["order_date"];
		$status = $row["paid"];
		$items_count = $row["item_count"];
		$author_count = $row["author_count"];
		$order_total = $row["order_total"];

		$cust_first_name = $row["first_name"];
		$cust_last_name = $row["last_name"];
		$cust_email = $row["email"];

        $od_shipping = $row['shipping_price'];
        $od_shipping_desc = $row['shipping_desc'];
        $od_handling_price = $row['order_handling_price'];
	}


	$order_items = "";

	$items = $mysqli->query("SELECT order_items.id, CONCAT(first_name, ' ', last_name) as author, author_id, CASE WHEN ebook = 1 OR hardback = 1 THEN (SELECT title from publications where publications.id = order_items.publication_id) WHEN chapter = 1 THEN (SELECT title from pub_chapters where pub_chapters.id = order_items.publication_id) ELSE '' END AS title, CASE WHEN ebook = 1 OR hardback = 1 THEN (SELECT file from publications where publications.id = order_items.publication_id) WHEN chapter = 1 THEN (SELECT file from pub_chapters where pub_chapters.id = order_items.publication_id) ELSE '' END AS file, CASE WHEN chapter = 1 THEN (SELECT title from publications where publications.id = order_items.parent_id) ELSE '' END AS parent_title, ebook, hardback, chapter, price, text_printing_price, print_binding_price FROM order_items INNER JOIN users ON order_items.author_id = users.id WHERE order_items.order_id = " . $id . " ORDER BY author_id, parent_title");

	$has_hardback = false;

	if ($items->num_rows > 0){

		$order_items .= "<tr><td colspan='2'><p style='text-align:center; margin:1em 0 1em 0;'><strong>Order Items</strong></p><table style='width:100%; max-width: 700px; margin: 0 auto; margin-bottom:1em;'>";


			$author_id = 0;

			$ebook_items = "";
			$hardback_items = "";
			$chapter_items = "";

			$sub_total = 0;
			$total = 0;

			$count = 0;

			$ind_bk_price = 0;

			$printer_items = "";

            foreach ($items as $row) {



            	if ($author_id == 0 || $row["author_id"] != $author_id){
            		$order_items .= $ebook_items;
            		$order_items .= $hardback_items;
            		$order_items .= $chapter_items;
            		$ebook_items = "";
            		$hardback_items = "";
            		$chapter_items = "";
            		$count++;

            		if ($author_id > 0){
	            		$order_items .= "<tr><td style='text-align:right;'><p><strong> Sub Total:</strong></p></td><td><p>£" . sprintf("%01.2f", ($sub_total)) . "</p></td><td></td></tr>";

	            		$total = ($total + $sub_total);
            		}

            		$sub_total = 0;

            		$author_id = $row["author_id"];
            		$order_items .= "<tr><td colspan='3'><strong>Payee " . $count . " - (" . $row["author"] . ")</strong></td></tr>";
            	}

            	$sub_total = ($sub_total + $row["price"]);

            	if ($row["ebook"] == 1){
            		if ($ebook_items == "") { $ebook_items .= "<tr><td colspan='3'><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ebook</h3></strong></tr>"; }
            		$ebook_items .= "<tr><td><p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . $row["title"] . "</p></td><td><p>£" . sprintf("%01.2f", ($row["price"])) . "</p></td><td><p><a class='edit-btn' href='/naylius/admin/download.php?file=". $row["file"]."'><img title='Download' src='/naylius/admin/images/icons/download.png'></a></p></td></tr>";

            	} else if ($row["hardback"] == 1){
            		$has_hardback = true;
            		if ($hardback_items == "") { $hardback_items .= "<tr><td colspan='3'><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Hard Back</strong></td></tr>"; }
            		$hardback_items .= "<tr><td><p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . $row["title"] . "</p></td><td><p>£" . sprintf("%01.2f", ($row["price"])) . "</p></td><td><p><a class='edit-btn' href='/naylius/admin/download.php?file=". $row["file"]."'><img title='Download' src='/naylius/admin/images/icons/download.png'></a></p></td></tr>";

            		$printer_items .= "<tr><td colspan='3'><p style='text-align:center;'><strong>" . $row["title"] . "</strong></p></td></tr>";
            		$printer_items .= "<tr><td style='text-align:right;'><p>Text Printing :</p></td><td><p>£" . sprintf("%01.2f", ($row["text_printing_price"])) . "</p></td><td></td></tr>";
            		$printer_items .= "<tr><td style='text-align:right;'><p>Paperback Cover Print & Binding :</p></td><td><p>£" . sprintf("%01.2f", ($row["print_binding_price"])) . "</p></td><td></td></tr>";

            		$ind_bk_price = $ind_bk_price + $row["text_printing_price"] + $row["print_binding_price"];
            	}
            	else if ($row["chapter"] == 1){
            		if ($chapter_items == "") { $chapter_items .= "<tr><td colspan='3'><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Chapters</strong></td></tr>"; }
            		if (!strpos($chapter_items, $row["parent_title"])) { $chapter_items .= "<tr><td colspan='3'><p><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . $row["parent_title"] . "</strong></p></td></tr>"; }
            		$chapter_items .= "<tr><td><p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . $row["title"] . "</p></td><td><p>£" . sprintf("%01.2f", ($row["price"])) . "</p></td><td><p><a class='edit-btn' href='/naylius/admin/download.php?file=". $row["file"]."'><img title='Download' src='/naylius/admin/images/icons/download.png'></a></p></td></tr>";
            	}
            }

        $total = ($total + $sub_total);
     	$order_items .= $ebook_items;
		$order_items .= $hardback_items;
		$order_items .= $chapter_items;
		$order_items .= "<tr><td style='text-align:right;'><p><strong> Sub Total:</strong></p></td><td><p>£" . sprintf("%01.2f", ($sub_total)) . "</p></td><td></td></tr>";


		if ($has_hardback){

			
			$order_items .= "<tr><td colspan='3'><strong>Payee " . $count = $count + 1 . " - (Printer)</strong></td></tr>";
			$order_items .= $printer_items;
			$order_items .= '<tr><td class="cart-products-total"><p><strong>Order Handling, including packaging :</strong></p></td><td><p> £'.sprintf("%01.2f",$od_handling_price).'</p></td><td></td></tr>';
	        $order_items .= '<tr><td class="cart-products-total"><p><strong>Shipping :</strong></p></td><td><p>'.$od_shipping_desc.'</p></td><td></td></tr>';
        	$order_items .= '<tr><td class="cart-products-total"><p><strong>Shipping Cost :</strong></p></td><td><p> £'.sprintf("%01.2f",$od_shipping).'</p></td><td></td></tr>';
			
        	$order_items .= "<tr><td style='text-align:right;'><p><strong> Sub Total:</strong></p></td><td><p>£" . sprintf("%01.2f", ($od_shipping + $od_handling_price + $ind_bk_price)) . "</p></td><td></td></tr>";
        	$total = $total + $od_shipping + $od_handling_price + $ind_bk_price;
		}
		$order_items .= "<tr><td style='text-align:right;'><strong> Total:</strong></td><td><p>£" . sprintf("%01.2f", ($total)) . "</p></td><td></td></tr>";

        $order_items .= "</table></td></tr>";
    }
}
else{
	echo "<h1>Order: Overview</h1>";


	$id = 0;
	$order_ref = "";
	$order_date = "";
	$status = "";
	$items_count = "";
	$author_count = "";
	$order_total = "";

	$cust_first_name = "";
	$cust_last_name = "";
	$cust_email = "";
}


//Update

if (isset($_POST['update'])){

}





?>


<form action="" method="post">
	<input type="hidden" name="id" value="<?php echo $id; ?>"/>
	<table class="form-table">
		<tr>
			<td>
				<p><strong>Order Ref:</strong></p>
			</td>
			<td>
				<p><?php echo $order_ref; ?></p>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Order Date:</strong></p>
			</td>
			<td>
				<p><?php echo $order_date; ?></p>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Status:</strong></p>
			</td>
			<td>
				<p><?php  if ($status == 1) { echo '<img class="tick-cross" style="display:inline-block;" src="/naylius/admin/images/icons/tick.png"> Paid'; } else { echo '<img class="tick-cross" style="display:inline-block;" src="/naylius/admin/images/icons/cross.png"> Unpaid'; } ?></p>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Customer Name:</strong></p>
			</td>
			<td>
				<p><?php echo $cust_first_name . ' ' . $cust_last_name; ?></p>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Customer Email:</strong></p>
			</td>
			<td>
				<p><?php echo $cust_email; ?></p>
			</td>
		</tr>
		<?php echo $order_items; ?>

		<?php if ($returnMessage != '') { echo $returnMessage;} ?>
	</table>
</form>



</div>

    
<?php include 'includes/footer.php';?>
    
           






