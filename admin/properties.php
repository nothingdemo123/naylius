<?php include 'includes/header.php';?>

<head>
        <title>Admin: Properties Management</title>
         <script src="/naylius/admin/javascript/sortable.js"></script>

          <style type="text/css">
         	
         	.properties-list-admin table tr > td:first-of-type{
         		display: none;
         	}

         </style>
</head>

<div class="page-content">
	<h1>Admin: Properties Management</h1>
<div class="tab-outer">
	<div name="enabled-tab" class="tab-btn tab-selected">Enabled</div>
	<div name="disabled-tab" class="tab-btn">Disabled</div>
</div>

<?php 

    $property_tp = "";
    $lst_tp = "";

    if (isset($_GET['type'])){

        $property_tp = " AND listing_type = '".$_GET['type']."'";
        $lst_tp = " ". $_GET['type'];
    } else{
      $lst_tp = "All";
    }

?>



<div class="form-submission-enabled tab-content-outer" style="display: block;">
<h2><strong><?php echo $lst_tp; ?> Properties</strong> - Enabled</h2>
<input class="home-btn button index-btn-middle" style="    margin-bottom: 2.5em;
    float: left;
    background: #3f51b4;
    color: #fff;
    border: 1px solid #0f207e;" value="Add New Property" id="catwebformbutton" onclick="window.location.href='/naylius/admin/property.php'" type="submit">
<div class="properties-list-admin">
<?php 



		$location = "";

		//echo '<table class="list-table sorted_table">';
		echo generate_properties_management_lists($mysqli, " WHERE p_enabled = 1 ".$property_tp, "Enabled");
		
		//echo '<tr>';
		//echo '<td colspan="8">';
		//echo '<input class="button" onclick="window.location.href=\'/admin/property.php\'" type="submit" value="Add New">';
		//echo '</td>';
		//echo '</tr>';
		//echo '</table>';
		//echo '';


?>
</div>

</div>

<div class="form-submission-disabled tab-content-outer" style="display: none;">
<h2><strong><?php echo $lst_tp; ?> Properties</strong> - Disabled</h2>
<input class="home-btn button index-btn-middle" style="    margin-bottom: 2.5em;
    float: left;
    background: #3f51b4;
    color: #fff;
    border: 1px solid #0f207e;" value="Add New Property" id="catwebformbutton" onclick="window.location.href='/naylius/admin/property.php'" type="submit">
<div class="properties-list-admin">
<?php 



		$location = "";

		//echo '<table class="list-table sorted_table">';
		echo generate_properties_management_lists($mysqli, " WHERE p_enabled = 0 ".$property_tp, "Disabled");
		
		//echo '<tr>';
		//echo '<td colspan="8">';
		//echo '<input class="button" onclick="window.location.href=\'/admin/property.php\'" type="submit" value="Add New">';
		//echo '</td>';
		//echo '</tr>';
		//echo '</table>';
		//echo '';


?>
</div>
	
</div>

</div>

<script>
function sortTableDisabled(n) {
  var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
  table = document.getElementById("prop-table-list-Disabled");
  switching = true;
  //Set the sorting direction to ascending:
  dir = "asc"; 
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/


      x = rows[i].getElementsByTagName("TD")[n].getElementsByTagName("p")[1];
      y = rows[i + 1].getElementsByTagName("TD")[n].getElementsByTagName("p")[1];

      $pri = false;

      if (x.innerHTML.toLowerCase().indexOf("£") >= 0 || y.innerHTML.toLowerCase().indexOf("£") >= 0){
        $pri = true;
      }

      x = x.innerHTML.toLowerCase().replace("£", "").replace(",", "").replace(",", "").replace(",", "");
      y = y.innerHTML.toLowerCase().replace("£", "").replace(",", "").replace(",", "").replace(",", "");

      if ($pri){
        x = parseInt(x);
        y = parseInt(y);
      }
      /*check if the two rows should switch place,
      based on the direction, asc or desc:*/
      if (dir == "asc") {
        if (x > y) {
          //if so, mark as a switch and break the loop:
          shouldSwitch= true;
          break;
        }
      } else if (dir == "desc") {
        if (x < y) {
          //if so, mark as a switch and break the loop:
          shouldSwitch = true;
          break;
        }
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
      //Each time a switch is done, increase this count by 1:
      switchcount ++;      
    } else {
      /*If no switching has been done AND the direction is "asc",
      set the direction to "desc" and run the while loop again.*/
      if (switchcount == 0 && dir == "asc") {
        dir = "desc";
        switching = true;
      }
    }
  }
}

function sortTableEnabled(n) {
  var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
  table = document.getElementById("prop-table-list-Enabled");
  switching = true;
  //Set the sorting direction to ascending:
  dir = "asc"; 
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/


      x = rows[i].getElementsByTagName("TD")[n].getElementsByTagName("p")[1];
      y = rows[i + 1].getElementsByTagName("TD")[n].getElementsByTagName("p")[1];

      $pri = false;

      if (x.innerHTML.toLowerCase().indexOf("£") >= 0 || y.innerHTML.toLowerCase().indexOf("£") >= 0){
        $pri = true;
      }

      x = x.innerHTML.toLowerCase().replace("£", "").replace(",", "").replace(",", "").replace(",", "");
      y = y.innerHTML.toLowerCase().replace("£", "").replace(",", "").replace(",", "").replace(",", "");

      if ($pri){
        x = parseInt(x);
        y = parseInt(y);
      }
      /*check if the two rows should switch place,
      based on the direction, asc or desc:*/
      if (dir == "asc") {
        if (x > y) {
          //if so, mark as a switch and break the loop:
          shouldSwitch= true;
          break;
        }
      } else if (dir == "desc") {
        if (x < y) {
          //if so, mark as a switch and break the loop:
          shouldSwitch = true;
          break;
        }
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
      //Each time a switch is done, increase this count by 1:
      switchcount ++;      
    } else {
      /*If no switching has been done AND the direction is "asc",
      set the direction to "desc" and run the while loop again.*/
      if (switchcount == 0 && dir == "asc") {
        dir = "desc";
        switching = true;
      }
    }
  }
}
</script>


<script>

	$('[name=enabled-tab]').click(function (){
		$('[name=disabled-tab]').removeClass("tab-selected");
		$('[name=enabled-tab]').addClass("tab-selected");
		$('.form-submission-enabled').css("display", "");
		$('.form-submission-disabled').css("display", "none");
	});

	$('[name=disabled-tab]').click(function (){
		$('[name=disabled-tab]').addClass("tab-selected");
		$('[name=enabled-tab]').removeClass("tab-selected");
		$('.form-submission-enabled').css("display", "none");
		$('.form-submission-disabled').css("display", "block");
	});

</script>
    
<?php include 'includes/footer.php';?>
    
           






