<?php include 'includes/header.php';?>

<head>
        <title>Admin: Property Order</title>
         <script src="/naylius/admin/javascript/sortable.js"></script>
         <script src="/naylius/admin/javascript/jquery.simpleTableSort.js"></script>
         <style type="text/css">
         	
         	.properties-list-admin table tr > td:last-of-type{
         		display: none;
         	}

         </style>
</head>

<div class="page-content">
	<h1>Admin: Property Order</h1>

<div class="properties-list-admin">
<?php 



		$location = "";

		//echo '<table class="list-table sorted_table">';
		echo generate_properties_management($mysqli, " WHERE p_enabled = 1 ");
		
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
      /*check if the two rows should switch place,
      based on the direction, asc or desc:*/
      if (dir == "asc") {
        if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch= true;
          break;
        }
      } else if (dir == "desc") {
        if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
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
      /*check if the two rows should switch place,
      based on the direction, asc or desc:*/

      var xVal = x.innerHTML.toLowerCase().replace("£", "").replace(",", "").replace(",", "");

      var yVal = y.innerHTML.toLowerCase().replace("£", "").replace(",", "").replace(",", "");

      if (dir == "asc") {
        if (xVal > yVal) {
          //if so, mark as a switch and break the loop:
          shouldSwitch= true;
          break;
        }
      } else if (dir == "desc") {
        if (xVal < yVal) {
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
		$('[name=new-tab]').removeClass("tab-selected");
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
    
           






