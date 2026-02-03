<?php include 'includes/header.php';?>

<head>
        <title>Admin: Genre Page</title>
        <script src="/naylius/admin/javascript/tinymce/tinymce.min.js" type="text/javascript"></script>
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
	echo "<h1>Genre Page: Edit</h1>";


	$id = $_GET['id'];

	$result = $mysqli->query('select genres.*, parent_id, case when parent_id > 0 then (select category_id from genres where genres.id = parent_id) else category_id end as category_id FROM genres left join genre_children on genres.id = genre_children.child_id WHERE genres.id = '. $id);

	$row = mysqli_fetch_array($result);

	if($row){
		$title = $row['title'];
		$parent_id = $row['parent_id'];
		$category_id = $row['category_id'];
		//renderForm($id, $title, $meta_title, $content)
	}
}
else{
	echo "<h1>Web Page: Add</h1>";

	$id = 0;
	$title = "";
	$parent_id = 0;
	$category_id = 0;
}


if (isset($_GET['success'])){
	$returnMessage = '<td><p class="success">SUCCESS: Genre successfully inserted.</p></td>';
}

//Update

if (isset($_POST['update'])){

	if (is_numeric($_POST['id'])){


		$parent_id_new = "";

		$id = $_POST['id'];

		$title = $_POST['title'];
		$parent_id_new = $_POST['parent_id'];
		$category_id_new = $_POST['category_id'];

		//$meta_title = mysqli_real_escape_string(htmlspecialchars($_POST['meta_title']));


		// check that fields are filled in

		if ($title == '' || $category_id_new == ''){

			// generate error message

			$returnMessage = '<td><p class="error">ERROR: Please fill in all required fields!</p></td>';

			//renderForm($id, $firstname, $lastname, $error);
		}
		else{

			$category_id_gen = 0;

			if ($parent_id_new == 0){
				$category_id_gen = $category_id_new;
			} 

			if ($id > 0){

				// save the data to the database




				$result = $mysqli->query("UPDATE genres SET title='".addslashes($title)."', category_id = ".$category_id_gen." WHERE id=".$id."");

				
				if ($result == '1'){
					$returnMessage = '<td><p class="success">SUCCESS: Genre successfully updated.</p></td>';

					$result = $mysqli->query("DELETE FROM genre_children WHERE child_id = ".$id."");

					if ($parent_id_new != ""){
						$result = $mysqli->query("INSERT INTO genre_children (parent_id, child_id) VALUES (".$parent_id_new.", ".$id.")");

						 
					}

					$parent_id = $parent_id_new;

					$category_id = $category_id_new;
				}
				else{
					$returnMessage = '<td><p class="error">ERROR: Page unable to be updated.</p></td>';
				}

			}
			else{
				// save the data to the database

				$result = $mysqli->query("INSERT INTO genres (title, category_id) VALUES ('".addslashes($title)."', ".$category_id_gen.")");

				if ($result == '1'){
					$returnMessage = '<td><p class="success">SUCCESS: Genre successfully inserted.</p></td>';

					$child_id = mysqli_insert_id($mysqli);

					if ($parent_id_new != ""){
						$result = $mysqli->query("INSERT INTO genre_children (parent_id, child_id) VALUES (".$parent_id_new.", ".$child_id.")");

						
					}
					$id = $child_id;

					$parent_id = $parent_id_new;
					$category_id = $category_id_new;

					header('Location: /admin/genre-page.php?id='.$id.'&success');
				}
				else{
					$returnMessage = '<td><p class="error">ERROR: Page unable to be updated.</p></td>';
				}
			}

		}
	}
}

if (isset($_POST['save'])){

}



?>


<form action="" method="post">
	<input type="hidden" name="id" value="<?php echo $id; ?>"/>
	<table class="form-table">
		<tr>
			<td>
				<p><strong>Category:</strong></p>
				<input type="hidden" name="id_hid" value="<?php echo $id; ?>">
				<input type="hidden" name="category_hid" value="<?php echo $category_id; ?>">
				<input type="hidden" name="parent_hid" value="<?php echo $parent_id; ?>">
			</td>
		</tr>
		<tr>
			<td>
				<select onchange="categoryChanage()" name="category_id">
				<option value="">-- Please select --</option>
				<?php 
					generate_category_list($mysqli, $category_id, $parent_id);
				?>
                </select>
			</td>
		</tr>
		<tr class="genre_ddl">
			<td>
				<p><strong>Parent:</strong></p>
			</td>
		</tr>
		<tr class="genre_ddl">
			<td>
				<select name="parent_id">


				<!--<option value="">-- Please select --</option>-->
				<?php 
					//echo generate_genre_list($mysqli, $parent_id, $id, $category_id);
				?>
                </select>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Genre Title:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input maxlength="160" type="text" name="title" value="<?php echo $title; ?>"/>
			</td>
		</tr>
		<?php //if ($returnMessage != '') { echo $returnMessage;} ?>
		<!--<tr>
			<td>
				<?php /*
					if ($id > 0){ echo '<input type="submit" name="update" class="button" value="Update">'; }
					else { echo '<input type="submit" name="update" class="button" value="Save">'; }*/
				?>
			</td>
		</tr>-->
	</table>

	<?php 

        
            echo '
            
            <div class="form-submit-buttons">
            <table class="form-submit-buttons1"><tr>

            ';



            if ($returnMessage != '') { echo $returnMessage;} 
            //if ($returnSuccess != '') { echo $returnSuccess;} 


            if ($id > 0){ echo '
                    <td><input type="submit" name="update" class="button" value="Update"></td>
                '; }
                    else { echo '
                    <td><input type="submit" name="update" class="button" value="Save"></td>
                '; }
        

        echo '</tr></table></div>
            ';

        ?>
</form>



</div>


<script>
tinymce.init({
  selector: 'textarea',  // change this value according to your HTML
  resize: false,
  setup: function(editor) {
    editor.on('click', function(e) {
      console.log('Editor was clicked');
    });
  }
});




function categoryChanage(load){

	var cate_val = $('[name="category_id"]').val();

	if (load){
		if ($('[name="id_hid"]').val() > 0){
			cate_val = $('[name="category_hid"]').val();
		} else{
			cate_val = $('[name="category_id"]').val();
		}
	}

	if ($('[name="category_id"]').val() != ""){
		$('[name="parent_id"]').load( "/admin/genre-page-code.php", {"load_genres": "1", "category_id": cate_val, "parent_id":$('[name="parent_hid"]').val(), "id": $('[name="id_hid"]').val() });
		$('.genre_ddl').css("display", "table-row");
	}
	else{
		$('[name="parent_id"]').html('<option value="">-- Please select --</option>');
		$('.genre_ddl').css("display", "none");
	}


//generate_category_list($mysqli, $category_id, $parent_id);
}

categoryChanage(true);
</script>
    
<?php include 'includes/footer.php';?>
    
           






