<?php include 'includes/header.php';?>

<head>
        <title>Admin: Web Page</title>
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
	echo "<h1>Web Page: Edit</h1>";


	$id = $_GET['id'];

	$result = $mysqli->query('select * FROM web_pages WHERE id = '. $id);

	$row = mysqli_fetch_array($result);

	if($row){
		$title = $row['title'];

		$meta_title = $row['meta_title'];
		$meta_description = $row['meta_description'];
		$content = $row['content'];
		$enabled = $row['enabled'];

		$social_title = $row['social_title'];
		$social_description = $row['social_description'];
		$social_image = $row['social_image'];
		$in_menu = $row['in_menu'];
		$menu_title = $row['menu_title'];

		//renderForm($id, $title, $meta_title, $content)
	}
}
else{
	echo "<h1>Web Page: Add</h1>";

	$id = 0;
	$title = "";
	$meta_description = "";
	$content = "";
	$enabled = 0;

	$social_title = "";
	$social_description = "";
	$social_image = "";

	$in_menu = 0;
	$menu_title = "";
}

//Update

	function generateRandomString($length = 5) {
	    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
	    $charactersLength = strlen($characters);
	    $randomString = '';
	    for ($i = 0; $i < $length; $i++) {
	        $randomString .= $characters[rand(0, $charactersLength - 1)];
	    }
	    return $randomString;
	}

if (isset($_POST['update'])){

	if (is_numeric($_POST['id'])){

		// get form data, making sure it is valid

		$id = $_POST['id'];

		$title = $_POST['title'];
		$meta_title = $_POST['meta_title'];
		$meta_description = $_POST['meta_description'];
		$content = $_POST['content'];

		$enabled = 0;

		$social_title = $_POST['social_title'];
		$social_description = $_POST['social_description'];
		$social_image = $_POST['social_image_link'];



		$menu_title = $_POST['menu_title'];

        if (isset($_POST['in_menu'])) {
			$in_menu = 1;
		}
		else{
			$in_menu = 0;
		}


        if (isset($_POST['enabled'])) {
			$enabled = 1;
		}
		else{
			$enabled = 0;
		}

		$extra = "";

		$errorMessage = "";
		$coverUploadOk = 1;
		if ($_FILES["social_image"]["name"] != ""){
		    $target_dir = "../images/social/";
		    $file_name = "social_" . generateRandomString() . "_" .basename($_FILES["social_image"]["name"]);
		    $target_file = $target_dir . $file_name;
		    //$uploadOk = 1;
		    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

		    //echo "target_file: ". $target_file;
		    //echo "imageFileType: ". $imageFileType;
		    // Check if file already exists
		    if (file_exists($target_file)) {
		        $errorMessage .= '<td><p class="error">ERROR: Unable to upload social image - image already exists.</p></td>';
		        $coverUploadOk = 0;
		    }
		    // Check file size
		    if ($_FILES["social_image"]["size"] > 500000) {
		        $errorMessage .= '<td><p class="error">ERROR: Unable to upload social image - image is too large.</p></td>';
		        //echo "Sorry, your file is too large.";
		        $coverUploadOk = 0;
		    }
		    // Allow certain file formats
		    if($imageFileType != "jpg" && $imageFileType != "png") {
		        $errorMessage .= '<td><p class="error">ERROR: Unable to upload social image - only JPG & PNG files are allowed.</p></td>';
		        $coverUploadOk = 0;
		    }
		    // Check if $uploadOk is set to 0 by an error
		    if ($coverUploadOk == 0) {
		        //echo "Sorry, your file was not uploaded.";
		        $errorMessage .= '<td><p class="error">ERROR: Unable to upload social image.</p></td>';
		    // if everything is ok, try to upload file
		    } else {

		    	
		        if (move_uploaded_file($_FILES["social_image"]["tmp_name"], $target_file)) {
		            //echo "The file ". basename( $_FILES["file"]["name"]). " has been uploaded.";
		        } else {
		            $errorMessage .= '<td><p class="error">ERROR: Unable to upload social image.</p></td>';
		            $coverUploadOk == 0;
		        }

		        
		    }

    		if (basename($_FILES["social_image"]["name"]) != "" && $coverUploadOk == 1){
    			$social_image = "/images/social/".$file_name;
				$extra = ", social_image = '/images/social/".$file_name."'";
			}
		}

		//$meta_title = mysqli_real_escape_string(htmlspecialchars($_POST['meta_title']));




		// check that fields are filled in

		if ($title == '' || $coverUploadOk == 0){

			// generate error message
			if ($coverUploadOk == 0){
				$returnMessage = $errorMessage;
			}
			else{
				$returnMessage = '<td><p class="error">ERROR: Please fill in all required fields!</p></td>';
			}

			//renderForm($id, $firstname, $lastname, $error);
		}
		else{

			// save the data to the database

			$result = $mysqli->query("UPDATE web_pages SET menu_title='".mysqli_real_escape_string($mysqli, $menu_title)."', title='".mysqli_real_escape_string($mysqli, $title)."', meta_title = '".mysqli_real_escape_string($mysqli, $meta_title)."', meta_description='".$meta_description."', content='".mysqli_real_escape_string($mysqli, $content)."', social_title='".mysqli_real_escape_string($mysqli, $social_title)."', social_description='".mysqli_real_escape_string($mysqli, $social_description)."'".$extra.", enabled = ".$enabled.", in_menu = ".$in_menu." WHERE id='".$id."'");

			
			if ($result == '1'){
				$returnMessage = '<td><p class="success">SUCCESS: Page successfully updated.</p></td>';
			}
			else{
				$returnMessage = '<td><p class="error">ERROR: Page unable to be updated.</p></td>';
				//$returnMessage .= "UPDATE web_pages SET title='".$title."', meta_description='".$meta_description."', content='".mysqli_real_escape_string($mysqli, $content)."' WHERE id='".$id."'";
			}

		}
	}
}

if (isset($_POST['save'])){

}



?>


<form action="" method="post" enctype="multipart/form-data">
	<input type="hidden" name="id" value="<?php echo $id; ?>"/>
	<table class="form-table">
		<tr>
			<td>
				<p><strong>Page Name:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input maxlength="160" type="text" name="title" value="<?php echo $title; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Menu Title:</strong><br><span style="font-size: 0.9em;"><i>Note: Please enter here if you would like the menu title to be different to the page title.</i></span></p>
			</td>
		</tr>
		<tr>
			<td>
				<input maxlength="160" type="text" name="menu_title" value="<?php echo $menu_title; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Meta Title:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input maxlength="160" type="text" name="meta_title" value="<?php echo $meta_title; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Meta Description:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input maxlength="160" type="text" name="meta_description" value="<?php echo $meta_description; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Social Title:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input maxlength="160" type="text" name="social_title" value="<?php echo $social_title; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Social Description:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input maxlength="160" type="text" name="social_description" value="<?php echo $social_description; ?>"/>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Social Image:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input type="file" name="social_image" accept="image/*">
				<input type="hidden" name="social_image_link" value="<?php echo $social_image; ?>">
				 <?php if ($social_image != "") { ?>
                <a href='<?php echo ".." . $social_image; ?>' target='_blank'>View File</a>

                <?php } ?>
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Page Enabled:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input name="enabled" <?php echo ( $enabled == 1 ) ? 'checked' : ''; ?> type="checkbox">
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Show in menu:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input name="in_menu" <?php echo ( $in_menu == 1 ) ? 'checked' : ''; ?> type="checkbox">
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Content:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<textarea name="content"><?php echo $content; ?></textarea> 
			</td>
		</tr>
		<?php //if ($returnMessage != '') { echo $returnMessage;} ?>
		<!--<tr>
			<td>
				<?php /*
					if ($id > 0){ echo '<input type="submit" name="update" class="button" value="Update">'; }
					else { echo '<input type="submit" name="save" class="button" value="Save">'; }*/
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
                    <td><input type="submit" name="save" class="button" value="Save"></td>
                '; }
        

        echo '</tr></table></div>
            ';

        ?>

</form>





</div>


<script>
tinymce.init({
  selector: 'textarea',  // change this value according to your HTML
  plugins: 'code',
  resize: true,
        plugins: [
            "advlist autolink lists link image charmap print preview anchor",
        "searchreplace visualblocks code fullscreen",
        "insertdatetime media table contextmenu paste imagetools wordcount"
        ],
        toolbar1: 'undo redo | insert | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | code',
        toolbar2: 'print preview media | forecolor backcolor emoticons | codesample',
        image_advtab: true,
        content_css: [
            '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
            '//www.tinymce.com/css/codepen.min.css'
        ],
  /*setup: function(editor) {
    editor.on('click', function(e) {
      console.log('Editor was clicked');
    });
  }*/
  toolbar2: 'imageupload',
			setup: function(editor) {
		 	   uploadImageToServer(editor);
	  }
});


function uploadImageToServer(editor){
		   // create input and insert in the DOM
		   var inp = $('<input id="tinymce-uploader" type="file" name="pic" accept="image/*" style="display:none">');
		   $(editor.getElement()).parent().append(inp);

		   // add the image upload button to the editor toolbar
		   editor.addButton('imageupload', {
		     text: 'Local',
		     icon: 'image',
		     onclick: function(e) { // when toolbar button is clicked, open file select modal
		       inp.trigger('click');
		     }
		   });

		   // when a file is selected, upload it to the server
		   inp.on("change", function(e){
			 uploadFile(this, editor);
		   });
	 }

	 function uploadFile(inp, editor) {
	   var file_data = $(inp).prop('files')[0];   
	   var data = new FormData();                  
	   data.append('file', file_data);
		 
	   $.ajax({
	     url: 'imageUpload.php',
	     type: 'POST',
	     data: data,
	     processData: false, // Don't process the files
	     contentType: false, // Set content type to false as jQuery will tell the server its a query string request
	     success: function(data, textStatus, jqXHR) {
		   data = JSON.parse(data);
	       editor.insertContent('<img class="content-img" src="' + data.url + '"/>');
	     },
	     error: function(jqXHR, textStatus, errorThrown) {
	       if(jqXHR.responseText) {
	         errors = JSON.parse(jqXHR.responseText).errors
	         alert('Error uploading image: ' + errors.join(", ") + '. Make sure the file is an image and has extension jpg/jpeg/png.');
	       }
	     }
	   });
	 }
</script>
    
<?php include 'includes/footer.php';?>
    
           






