<?php include 'includes/header.php';?>

<head>
        <title>Admin: Publication</title>
        <script src="/naylius/admin/javascript/tinymce/tinymce.min.js" type="text/javascript"></script>
         <script src="/naylius/admin/javascript/forms.js" type="text/javascript"></script>
         <script src="/naylius/admin/javascript/canvasCrop.js" type="text/javascript"></script>
    	<!--<link rel="stylesheet" href="/naylius/admin/javascript/canvasCrop.css">-->

        <style type="text/css">
        	.mce-label{
    			display: none !important;
			}
        </style>

        <style>
    
    .tools{
        margin-top: 20px;
        
    }
    .tools span{
        float: left;
        display: inline-block;
        padding: 5px 20px;
        background-color: #f40;
        color: #fff;
        cursor: pointer;
        margin-bottom: 5px;
        margin-right: 5px;
    }
    .clearfix {
        *zoom: 1;
    }
    .clearfix:before{
        content: " ";
        display: table;
    }
    .clearfix:after{
        content: " ";
        display: table;
        clear: both;
    }
    .cropPoint{
        position: absolute;
        height: 8px;
        width: 8px;
        background-color: rgba(255,255,255,0.7);
        cursor: pointer;
    }
    .upload-wapper{
        position: relative;
        float: left;
        height: 26px;
        line-height: 26px;
        width: 132px;
        background-color: #f40;
        color: #fff;
        text-align: center;
        overflow: hidden;
        cursor: pointer;
    }
    #upload-file{
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        filter: alpha(opacity=0);
        width: 132px;
        height: 26px;
        cursor: pointer;
    }

    .imageBox {
    position: relative;
    height: 500px;
    width: 400px;
    border: 1px solid #aaa;
    background: #fff;
    overflow: hidden;
    background-repeat: no-repeat;
    cursor: move;
    box-shadow: 4px 4px 12px #B0B0B0;
}

.thumbBox {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 260px;
    height: 400px;
    margin-top: -200px;
    margin-left: -130px;
    box-sizing: border-box;
    border: 1px solid rgb(102, 102, 102);
    box-shadow: 0 0 0 1000px rgba(0, 0, 0, 0.5);
    background: none repeat scroll 0% 0% transparent;
}
</style>
</head>



<div class="page-content">
<?php 
$errorMessage = "";
$returnMessage = "";
$returnChapMessage = "";

$returnSuccess = "";

$data1 = "";

$script = "";


$category_id = 0;
$publish_vis = 0;

$result_insert = '0';

$print_complete = false;


$p_convert = 0;
$p_convert_date = "";
$p_convert_done = 0;
$p_convert_done_date = "";

$p_convert_epub = "";
$p_convert_pdf = "";

$chap_count = 0;

$page_count = 0;
$word_count  = 0;


$gen_list_count = 0;
$gen_name_list = "";

$user_username = "";



$has_membership = false;
$can_submit = false;


if (isset($_GET['id']) && is_numeric($_GET['id']) && $_GET['id'] > 0){





// query db
	echo "<h1>Publication: Edit</h1>";


	$id = $_GET['id'];

	$result = $mysqli->query('select * FROM publications WHERE id = '. $id);

	$row = mysqli_fetch_array($result);

	if($row){
        $genreid = $row['genre_id'];
        if ($genreid > 0) {
            $gen_list_count = $gen_list_count + 1;

            $gen_name_query = $mysqli->query('SELECT title from genres where id = '. $genreid);
            $gen_name_result = mysqli_fetch_array($gen_name_query);
            $gen_name = $gen_name_result['title'];

            if ($gen_name_list == ""){
                $gen_name_list .= "<strong>Selected:</strong> " . $gen_name;
            }else{
                $gen_name_list .= ", " . $gen_name;
            }

        }
        $genreid1 = $row['genre_id_1'];
        if ($genreid1 > 0) {
            $gen_list_count = $gen_list_count + 1;

            $gen_name_query = $mysqli->query('SELECT title from genres where id = '. $genreid1);
            $gen_name_result = mysqli_fetch_array($gen_name_query);
            $gen_name = $gen_name_result['title'];

            if ($gen_name_list == ""){
                $gen_name_list .= "<strong>Selected:</strong> " . $gen_name;
            }else{
                $gen_name_list .= ", " . $gen_name;
            }

        }
        $genreid2 = $row['genre_id_2'];
        if ($genreid2 > 0) {
            $gen_list_count = $gen_list_count + 1;

            $gen_name_query = $mysqli->query('SELECT title from genres where id = '. $genreid2);
            $gen_name_result = mysqli_fetch_array($gen_name_query);
            $gen_name = $gen_name_result['title'];

            if ($gen_name_list == ""){
                $gen_name_list .= "<strong>Selected:</strong> " . $gen_name;
            }else{
                $gen_name_list .= ", " . $gen_name;
            }

        }
        $genreid3 = $row['genre_id_3'];
        if ($genreid3 > 0) {
            $gen_list_count = $gen_list_count + 1;

            $gen_name_query = $mysqli->query('SELECT title from genres where id = '. $genreid3);
            $gen_name_result = mysqli_fetch_array($gen_name_query);
            $gen_name = $gen_name_result['title'];

            if ($gen_name_list == ""){
                $gen_name_list .= "<strong>Selected:</strong> " . $gen_name;
            }else{
                $gen_name_list .= ", " . $gen_name;
            }

        }




        echo "<h1>".$gen_list_count . "</h1>";


		$title = $row['title'];
		$intro_description = $row['intro_description'];

        $intro_description = str_replace('\r\n','', $row['intro_description']);
        $intro_description = stripslashes($intro_description);

		$description = str_replace('\r\n','', $row['description']);
        $description = stripslashes($description);
		$published = $row['published'];
		$coverphoto = $row['cover_photo_large'];
		$coverphoto_sml = $row['cover_photo'];
        $file = $row['file'];
        $file_link = $row['file'];
        $ISBN = $row['ISBN'];
        $author_id = $row['user_id'];

        $paid_query = $mysqli->query('SELECT max_pub_count, membership_expiry, case when membership_expiry IS NULL OR membership_expiry < now() then 0 else 1 end as paid from users where id = '. $author_id);
        $paid_result = mysqli_fetch_array($paid_query);
        $paid_val = $paid_result['paid'];
        $max_pub_count = $paid_result['max_pub_count'];

        if ($paid_val == "1"){
            $has_membership = true;
        }

        $sub_convert_paid = $row["sub_convert_paid"];
        
        if ($sub_convert_paid){
            $can_submit = true;
        }



        $perm_auth_id = $row['user_id'];


        $p_convert = $row['p_convert'];
        $p_convert_date = $row['p_convert_date'];
        $p_convert_done = $row['p_convert_done'];
        $p_convert_done_date = $row['p_convert_done_date'];

        $p_convert_epub = $row['p_convert_epub'];
        $p_convert_pdf = $row['p_convert_pdf'];

        $page_count = $row['page_count'];
        $word_count = $row['word_count'];


        //if ($title != "" && $file != "" && $coverphoto != ""){
        if ($title != "" && $file != ""){
            $print_complete = true;
        }


        $usr_name_query = $mysqli->query('SELECT first_name, last_name from users where id = '. $author_id);
        $usr_name_result = mysqli_fetch_array($usr_name_query);
        $user_username = $usr_name_result['first_name'] . ' ' . $usr_name_result['last_name'];


    	$genre_list = $mysqli->query("select case when category_id > 0 then category_id else (select category_id from genres inner join genre_children on genre_children.parent_id = genres.id where genre_children.child_id = ".$genreid.") end as category_id from genres where genres.id = ".$genreid);
    	$g_row = mysqli_fetch_array($genre_list);
	    if ($g_row){
	        $category_id = $g_row['category_id'];
	    }


        $chap_count_query = $mysqli->query('SELECT Count(*) as count from pub_chapters where publication_id = '. $id);

        $chap_count_result = mysqli_fetch_array($chap_count_query);

        $chap_count = $chap_count_result['count'];

        
	}

}
else{
	echo "<h1>Publication: Add</h1>";

	$id = 0;
    $genreid = 0;
    $genreid1 = 0;
    $genreid2 = 0;
    $genreid3 = 0;
	$title = "";
	$intro_description = "";
	$description = "";
	$published = "";
    $coverphoto = "";
    $file = "";
    $ISBN = "";
    $author_id = 0;
    $file_link = "";

    $perm_auth_id = 0;
}



if ($genreid > 0 && $title != "" && $intro_description != "" && $description != "" && $coverphoto != "" && $file != "" && $author_id > 0 && $category_id > 0 && $p_convert > 0 && $p_convert_date != "" && $p_convert_done > 0 && $p_convert_done != "" && $p_convert_epub != "" && $p_convert_pdf != "" && $chap_count >= 7){
	$publish_vis = 1;
}else{
	$published = 0;
}

if (isset($_GET['success'])){
	$returnSuccess = '<td><p class="success">SUCCESS: Genre successfully inserted.</p></td>';
}


// Chapter

if (isset($_POST['deletechapter'])){

	$returnSuccess = "";

	if (is_numeric($_POST['cid'])){

		$cid = $_POST['cid'];

		$result = $mysqli->query("DELETE FROM pub_chapters WHERE id='".$cid."'");

			
		if ($result == '1'){
			$returnChapMessage .= '<td><p class="success">SUCCESS: Chapter successfully deleted.</p></td>';
		}
		else{
			$returnChapMessage .= '<td><p class="error">ERROR: Chapter unable to be deleted.</p></td>';
		}
	}

}

if (isset($_POST['updatechapter'])){

	$returnSuccess = "";

	$id = $_GET['id'];

	if (is_numeric($_POST['cid'])){

		// get form data, making sure it is valid

		$cid = $_POST['cid'];

	}
		$ctitle = $_POST['ctitle'];
		$cfile = $_FILES["cfile"]["name"];

		// check that fields are filled in

		if ($ctitle == ''){

			// generate error message

			$returnChapMessage = '<tr><td><p class="error">ERROR: Please fill in all required fields!</p></td></tr>';

			//renderForm($id, $firstname, $lastname, $error);
		}
		else{

			// save the data to the database

			$extra = "";
			if ($cfile != ""){
				$extra = ", file = '".$cfile."'";
			}

			if ($cid > 0){
				$result = $mysqli->query("UPDATE pub_chapters SET title='".$ctitle."'".$extra." WHERE id='".$cid."'");

			
				if ($result == '1'){
					$returnChapMessage .= '<td><p class="success">SUCCESS: Chapter successfully updated.</p></td>';
				}
				else{
					$returnChapMessage .= '<td><p class="error">ERROR: Chapter unable to be updated.</p></td>';
				}
			}
			else{

				$fields = "";
				$value = "";
				if ($cfile != ""){
					$fields = ", file";
					$value = ", '".$cfile."'";
				}

				$result = $mysqli->query("INSERT into pub_chapters (title, publication_id".$fields.") VALUES ('".$ctitle."',".$id."".$value.")");

				
				if ($result == '1'){
					$returnChapMessage .= '<td><p class="success">SUCCESS: Chapter successfully saved.</p></td>';
				}
				else{
					$returnChapMessage .= '<td><p class="error">ERROR: Chapter unable to be saved.</p></td>';
				}
				
			}


			

		}
	
}



//Update

if (isset($_POST['update'])){

	$returnSuccess = "";

	if (is_numeric($_POST['id'])){

		$fields = "";
		$value = "";

		// get form data, making sure it is valid

        $published = "";
        $coverdata = "";

        //$userid = 7;



		$id = $_POST['id'];

		$category_id = $_POST['category_id'];

        $genreid = 0;
        $genreid1 = 0;
        $genreid2 = 0;
        $genreid3 = 0;


        /*if(isset($_POST['parent_id'])){ // select_name will be replaced with your input filed name
            $getInput = $_POST['parent_id']; // select_name will be replaced with your input filed name
            $selectedOption = "";
            foreach ($getInput as $option => $value) {
                $selectedOption .= $value.','; // I am separating Values with a comma (,) so that I can extract data using explode()
            }
            echo $selectedOption; 
        }*/

        if (isset($_POST['id_genre'])){
            $genreid = $_POST['id_genre'];
        }
        if (isset($_POST['id_genre_1'])){
            $genreid1 = $_POST['id_genre_1'];
        }
        if (isset($_POST['id_genre_2'])){
            $genreid2 = $_POST['id_genre_2'];
        }
        if (isset($_POST['id_genre_3'])){
            $genreid3 = $_POST['id_genre_3'];
        }
        $gen_list_count = 0;
        $gen_name_list = "";
        if ($genreid > 0) {
            $gen_list_count = $gen_list_count + 1;

            $gen_name_query = $mysqli->query('SELECT title from genres where id = '. $genreid);
            $gen_name_result = mysqli_fetch_array($gen_name_query);
            $gen_name = $gen_name_result['title'];

            if ($gen_name_list == ""){
                $gen_name_list .= "<strong>Selected:</strong> " . $gen_name;
            }else{
                $gen_name_list .= ", " . $gen_name;
            }

        }
        if ($genreid1 > 0) {
            $gen_list_count = $gen_list_count + 1;

            $gen_name_query = $mysqli->query('SELECT title from genres where id = '. $genreid1);
            $gen_name_result = mysqli_fetch_array($gen_name_query);
            $gen_name = $gen_name_result['title'];

            if ($gen_name_list == ""){
                $gen_name_list .= "<strong>Selected:</strong> " . $gen_name;
            }else{
                $gen_name_list .= ", " . $gen_name;
            }

        }
        if ($genreid2 > 0) {
            $gen_list_count = $gen_list_count + 1;

            $gen_name_query = $mysqli->query('SELECT title from genres where id = '. $genreid2);
            $gen_name_result = mysqli_fetch_array($gen_name_query);
            $gen_name = $gen_name_result['title'];

            if ($gen_name_list == ""){
                $gen_name_list .= "<strong>Selected:</strong> " . $gen_name;
            }else{
                $gen_name_list .= ", " . $gen_name;
            }

        }
        if ($genreid3 > 0) {
            $gen_list_count = $gen_list_count + 1;

            $gen_name_query = $mysqli->query('SELECT title from genres where id = '. $genreid3);
            $gen_name_result = mysqli_fetch_array($gen_name_query);
            $gen_name = $gen_name_result['title'];

            if ($gen_name_list == ""){
                $gen_name_list .= "<strong>Selected:</strong> " . $gen_name;
            }else{
                $gen_name_list .= ", " . $gen_name;
            }

        }



		$title = $_POST['title'];
		$description = $_POST['description'];
		$description_edit = mysqli_real_escape_string($mysqli, $_POST['description']);
		$intro_description = $_POST['intro_description'];
		//$published = $_POST['published'];
		$file = $_FILES["file"]["name"];
        $ISBN = $_POST['ISBN'];

        if ($id == 0){

        	if (!empty($_POST['author_id'])){
		        $author_id = $_POST['author_id'];

				$userid = $author_id;
			}
        }else{
        	$userid = $perm_auth_id;
        }

        


        
		//$meta_title = mysqli_real_escape_string(htmlspecialchars($_POST['meta_title']));


		//if ($published == "on"){
       /* if (isset($_POST['published'])) {
			$published = 1;
		}
		else{
			$published = 0;
		}*/

        if (isset($_POST['cover-data']) && $_POST['cover-data'] != ""){
            $coverdata = $_POST["cover-data"];
        }


        
		// check that fields are filled in

		if ($genreid == 0 || $title == ''|| $intro_description == '' || $description == '' || $author_id == ''){

			// generate error message

			$returnMessage = '<td><p class="error">ERROR: Please fill in all required fields!</p></td>';

			//renderForm($id, $firstname, $lastname, $error);
		}
		else{

            $coverextra = "";

            if ($coverdata != ""){
            	$data1 = $coverdata;
                $data = str_replace('data:image/jpeg;base64,', '', $coverdata);
                $data = str_replace(' ', '+', $data);
                $data = base64_decode($data);
                $coverfile = 'covers/'.$_SESSION['user_id'].$id.'_'.rand() . '.jpg';
                $source_img = imagecreatefromstring($data);
                //$imageSave = imagejpeg($source_img, '../'.$coverfile, 10);
                $imageSave = imagejpeg($source_img, $_SERVER['DOCUMENT_ROOT']."/".$coverfile);
                imagedestroy($source_img);

                $coverdata = $coverfile;
                //echo "image save ".$imageSave;

                if ($imageSave == 1){
                    $coverextra = ", cover_photo ='".$coverdata."'";

					$fields .= ", cover_photo";
					$value .= ", '".$coverdata."'";

                    $coverphoto = $coverdata;
                }
                else{
                    $errorMessage .= '<td><p class="error">ERROR: Unable to upload cover photo.</p></td>';
                }
            }

$coverUploadOk = 1;
if ($_FILES["coverphotolarge"]["name"] != ""){
    $target_dir = "../covers/large/";
    $target_file = $target_dir . "large_" .basename($_FILES["coverphotolarge"]["name"]);
    //$uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    echo "target_file: ". $target_file;
    echo "imageFileType: ". $imageFileType;
    // Check if file already exists
    if (file_exists($target_file)) {
        $errorMessage .= '<td><p class="error">ERROR: Unable to upload cover image - image already exists.</p></td>';
        $coverUploadOk = 0;
    }
    // Check file size
    if ($_FILES["coverphotolarge"]["size"] > 500000) {
        $errorMessage .= '<td><p class="error">ERROR: Unable to upload cover image - image is too large.</p></td>';
        //echo "Sorry, your file is too large.";
        $coverUploadOk = 0;
    }
    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png") {
        $errorMessage .= '<td><p class="error">ERROR: Unable to upload cover image - only JPG & PNG files are allowed.</p></td>';
        $coverUploadOk = 0;
    }
    // Check if $uploadOk is set to 0 by an error
    if ($coverUploadOk == 0) {
        //echo "Sorry, your file was not uploaded.";
        $errorMessage .= '<td><p class="error">ERROR: Unable to upload cover image.</p></td>';
    // if everything is ok, try to upload file
    } else {

    	
        if (move_uploaded_file($_FILES["coverphotolarge"]["tmp_name"], $target_file)) {
            //echo "The file ". basename( $_FILES["file"]["name"]). " has been uploaded.";
        } else {
            $errorMessage .= '<td><p class="error">ERROR: Unable to upload cover image.</p></td>';
            $coverUploadOk == 0;
        }

        
    }
}

$extra = "";

if (basename($_FILES["coverphotolarge"]["name"]) != "" && $coverUploadOk == 1){
	$extra .= ", cover_photo_large ='covers/large/"."large_".basename($_FILES["coverphotolarge"]["name"])."'";
    $coverphoto = "covers/large/large_".basename($_FILES["coverphotolarge"]["name"]);
}else{
	//$coverphoto = $file_link;
}

	
$uploadOk = 1;
///////////////
if ($_FILES["file"]["name"] != ""){
    $target_dir = "../publications-fls/";
    $target_file = $target_dir . basename($_FILES["file"]["name"]);
    //$uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
    // Check if image file is a actual image or fake image
    if(isset($_POST["update"])) {
 /*       $check = getimagesize($_FILES["file"]["tmp_name"]);
        if($check !== false) {
            echo "File is an image - " . $check["mime"] . ".";
            $uploadOk = 1;
        } else {
            echo "File is not an image.";
            $uploadOk = 0;
        }

        */
    }
    // Check if file already exists
    if (file_exists($target_file)) {
        $errorMessage .= '<td><p class="error">ERROR: Unable to upload publication file - file already exists.</p></td>';
        $uploadOk = 0;
    }
    // Check file size
    if ($_FILES["file"]["size"] > 500000) {
        $errorMessage .= '<td><p class="error">ERROR: Unable to upload publication file - file is too large.</p></td>';
        //echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }
    // Allow certain file formats
    if($imageFileType != "pdf" && $imageFileType != "epub") {
        $errorMessage .= '<td><p class="error">ERROR: Unable to upload publication file - only EPUB & PDF files are allowed.</p></td>';
        $uploadOk = 0;
    }
    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        //echo "Sorry, your file was not uploaded.";
        $errorMessage .= '<td><p class="error">ERROR: Unable to upload publication file.</p></td>';
    // if everything is ok, try to upload file
    } else {

    	
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
            //echo "The file ". basename( $_FILES["file"]["name"]). " has been uploaded.";
        } else {
            $errorMessage .= '<td><p class="error">ERROR: Unable to upload publication file.</p></td>';
            $uploadOk == 0;
        }

        
    }
}

//////////////


			if (basename($_FILES["file"]["name"]) != "" && $uploadOk == 1){
				$extra .= ", file ='".basename($_FILES["file"]["name"])."'";
                $file = basename($_FILES["file"]["name"]);
			}else{
				$file = $file_link;
			}

        	$edited_link = str_replace(" ", "-", $title);

        	$has_file = "";

        	if ($file_link != "" || $file != ""){
        		$has_file = "yes";
        	}


            //$descriptionStrip = str_replace('\r\n','', $description_edit);

            //$introDescStrip = str_replace('\r\n','', $intro_description);

            $unpub = "";
                                                                                                                                        

        	$edited_link = strtolower(str_replace(['<', '&', '=', '@', ':', '?', '/', ']', '[', '~', '^', '>', '|', '}', '{', '%', '#', '\\', '*', '`', '^', '%', '', '','\'', '.', ','], '', $edited_link));

        	if ($genreid > 0 && $title != "" && $intro_description != "" && $description_edit != "" && $coverphoto != "" && $has_file != "" && $userid > 0 && $category_id > 0 && $p_convert > 0 && $p_convert_date != "" && $p_convert_done > 0 && $p_convert_done != "" && $p_convert_epub != "" && $p_convert_pdf != "" && $chap_count >= 7){
				$publish_vis = 1;
			}else{
				$published = 0;
				$publish_vis = 0;

                $unpub = ", published = 0";
			}



/*
			echo "<p>genre_id = $genreid</p>";
			echo "<p>title = $title</p>";
			echo "<p>intro_description = $intro_description</p>";
			echo "<p>description_edit = $description_edit</p>";
			echo "<p>coverphoto = $coverphoto</p>";
			echo "<p>file = $file</p>";
			echo "<p>author_id = $userid</p>";
			echo "<p>category_id = $category_id</p>";
*/




			if ($id > 0){

				$name_cnt = $mysqli->query("SELECT Count(*) as count FROM publications WHERE url_link = '".$edited_link."' AND id != $id");


				$n_cnt = mysqli_fetch_array($name_cnt);

				if($n_cnt){
        			if ($n_cnt['count'] > 0){
        				$edited_link = $edited_link ."-".$n_cnt['count'];
        			}
        		}

				$result = $mysqli->query("UPDATE publications SET title='".addslashes($title)."', url_link = '".$edited_link."', intro_description='".addslashes($intro_description)."', description='".addslashes($description_edit)."'".$unpub.", genre_id = ".$genreid.", genre_id_1 = ".$genreid1.", genre_id_2 = ".$genreid2.", genre_id_3 = ".$genreid3.", ISBN = '".$ISBN."'".$extra.$coverextra." WHERE id='".$id."'");

	            
				
				if ($result == '1'){
					$returnMessage .= '<td><p class="success">SUCCESS: Publication successfully updated.</p></td>';


					//if ($title != "" && $file != "" && $coverphoto != ""){
                    if ($title != "" && $file != ""){
                        $print_complete = true;
                    }
				}
				else{
					$returnMessage .= '<td><p class="error">ERROR: Publication unable to be updated.</p></td>';
				}

	            $returnMessage .= $errorMessage;

                //$returnMessage .= "UPDATE publications SET title='".addslashes($title)."', url_link = '".$edited_link."', intro_description='".addslashes($intro_description)."', description='".addslashes($description_edit)."', published=".$published.", genre_id = ".$genreid.", ISBN = '".$ISBN."'".$extra.$coverextra." WHERE id='".$id."'";

                //echo "UPDATE publications SET title='".$title."', url_link = '".$edited_link."', intro_description='".$intro_description."', description='".$description_edit."', published=".$published.", genre_id = ".$genreid.", ISBN = ".$ISBN.$extra.$coverextra." WHERE id='".$id."'";
			}
			else{
				if ($uploadOk == 1){

					$name_cnt = $mysqli->query("SELECT Count(*) as count FROM publications WHERE url_link = '".$edited_link."'");


					$n_cnt = mysqli_fetch_array($name_cnt);

					if($n_cnt){
	        			if ($n_cnt['count'] > 0){
	        				$edited_link = $edited_link ."-".$n_cnt['count'];
	        			}
	        		}
				
					if (basename($_FILES["file"]["name"]) != "" && $uploadOk == 1){
						$fields .= ", file";
						$value .= ", '".basename($_FILES["file"]["name"])."'";
					}



					$result_insert = $mysqli->query("INSERT into publications (title, url_link, intro_description, description, published, user_id, genre_id, genre_id_1, genre_id_2, genre_id_3, ISBN".$fields.") VALUES ('".addslashes($title)."', '".$edited_link."','".addslashes($intro_description)."','".addslashes($description_edit)."',".$published.",".$userid.",".$genreid.",".$genreid1.",".$genreid2.",".$genreid3.",'".$ISBN."'".$value.")");

					
					//$author_id_val = $author_id;
					

					//echo $result;
					
					if ($result_insert == '1'){

						$data1 = "";
						$returnMessage .= '<td><p class="success">SUCCESS: Publication successfully saved.</p></td>';

						$id = mysqli_insert_id($mysqli);
						//if ($title != "" && $file != "" && $coverphoto != ""){
                        if ($title != "" && $file != ""){
                            $print_complete = true;
                        }


						$new_id = $id;

						$script = "<script>window.location.href = '/admin/publication.php?id=$id&success';</script>";


						//header('Location:/admin/publication.php?id='.$id);
						//header('Location: /admin/publication.php?id='.$id.'&success');

					}
					else{
						$returnMessage .= '<td><p class="error">ERROR: Publication unable to be saved.</p></td>';

                        //$returnMessage .= "INSERT into publications (title, url_link, intro_description, description, published, user_id, genre_id, ISBN".$fields.") VALUES ('".addslashes($title)."', '".$edited_link."','".addslashes($intro_description)."','".addslashes($description_edit)."',".$published.",".$userid.",".$genreid.",".$ISBN.$value.")";
					}

					$returnMessage .= $errorMessage;


					if ($result_insert == '1'){
						//header('Location: /admin/publication.php?id='.$id.'&success');
					}
				}

	            

	            //echo "INSERT into publications (title, description, published, user_id".$fields.") VALUES ('".$title."','".$description."',".$published.",".$userid.$value.")";
				
			}



			// save the data to the database

			

		}
	}
}

if (isset($_POST['save'])){

}

if (isset($_POST['pub_unpublish'])){

     $result = $mysqli->query("UPDATE publications SET published = 0 WHERE id='".$id."'");

                
                
    if ($result == '1'){
        $returnMessage .= '<td><p class="success">SUCCESS: Publication successfully unpublished.</p></td>';

        $published = 0;
    }
    else{
        $returnMessage .= '<td><p class="error">ERROR: Publication unable to be unpublished.</p></td>';
    }

}

if (isset($_POST['pub_publish'])){

    $result = $mysqli->query("UPDATE publications SET published = 1 WHERE id='".$id."'");

                
                
    if ($result == '1'){
        $returnMessage .= '<td><p class="success">SUCCESS: Publication successfully published.</p></td>';

        $published = 1;
    }
    else{
        $returnMessage .= '<td><p class="error">ERROR: Publication unable to be published.</p></td>';
    }


}

if (isset($_POST['send_printer'])){


    $p_title = $_POST["title"];
    
    $p_cover = $coverphoto;
    $p_document = $file;

    $p_author = $user_username;

	//if ($p_title != "" && $p_cover != "" && $p_document != "" && isset($_POST['print-format'])){
    if ($p_title != "" && $p_document != "" && isset($_POST['print-format'])){

    	$format_sel = "";
    	if ($_POST['print-format'] == "Option 1"){
    		$p_cover = $coverphoto;
    	} else if ($_POST['print-format'] == "Option 2"){
    		$p_cover = "/admin/images/template-example.jpg";
    	} else if ($_POST['print-format'] == "Option 3"){
			$p_cover = "/admin/images/template-example_2.jpg";
    	}

        //recipient
        $to = 'christeenburke@gmail.com';

        //sender
        $from = 'christeenburke@gmail.com';
        $fromName = 'System - PPC';

        //email subject
        $subject = 'Publication Conversion Request - PPC'; 

        //attachment file path
        //$file = "publications-fls/" . $p_document;
        $file = "../".$p_cover;
        $file1 = "../publications-fls/" . $p_document;

        //email body content
        $htmlContent = '<h1>Publication Conversion Email with Attachment by PPC</h1>
            <p>Please find attached files for conversion.</p>
            <table><tr><td>Publication Title:</td><td>'.$p_title.'</td></tr><tr><td>Author:</td><td>'.$p_author.'</td></tr>
                <tr><td colspan="2">Please login to PPC <a href="'.(isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]".'/login" target="_blank">here</a> to upload the new files once converted.</td></tr>
            </table>';

        //header for sender info
        $headers = "From: $fromName"." <".$from.">";

        //boundary 
        $semi_rand = md5(time()); 
        $mime_boundary = "==Multipart_Boundary_x{$semi_rand}x"; 

        //headers for attachment 
        $headers .= "\nMIME-Version: 1.0\n" . "Content-Type: multipart/mixed;\n" . " boundary=\"{$mime_boundary}\""; 

        //multipart boundary 
        $message = "--{$mime_boundary}\n" . "Content-Type: text/html; charset=\"UTF-8\"\n" .
        "Content-Transfer-Encoding: 7bit\n\n" . $htmlContent . "\n\n"; 

        //preparing attachment
        if(!empty($file) > 0){
            if(is_file($file)){
                $message .= "--{$mime_boundary}\n";
                $fp =    @fopen($file,"rb");
                $data =  @fread($fp,filesize($file));

                @fclose($fp);
                $data = chunk_split(base64_encode($data));
                $message .= "Content-Type: application/octet-stream; name=\"".basename($file)."\"\n" . 
                //"Content-Description: ".basename($files[$i])."\n" .
                "Content-Disposition: attachment;\n" . " filename=\"".basename($file)."\"; size=".filesize($file).";\n" . 
                "Content-Transfer-Encoding: base64\n\n" . $data . "\n\n";
            }
        }
        if(!empty($file1) > 0){
            if(is_file($file1)){
                $message .= "--{$mime_boundary}\n";
                $fp =    @fopen($file1,"rb");
                $data =  @fread($fp,filesize($file1));

                @fclose($fp);
                $data = chunk_split(base64_encode($data));
                $message .= "Content-Type: application/octet-stream; name=\"".basename($file1)."\"\n" . 
                //"Content-Description: ".basename($files[$i])."\n" .
                "Content-Disposition: attachment;\n" . " filename=\"".basename($file1)."\"; size=".filesize($file1).";\n" . 
                "Content-Transfer-Encoding: base64\n\n" . $data . "\n\n";
            }
        }
        $message .= "--{$mime_boundary}--";
        $returnpath = "-f" . $from;

        //send email
        $mail = @mail($to, $subject, $message, $headers, $returnpath); 

        //email sending status
        //echo $mail?"<h1>Mail sent.</h1>":"<h1>Mail sending failed.</h1>";


        if ($mail){
            $result = $mysqli->query("UPDATE publications SET p_convert = 1, p_convert_date = now() WHERE id='".$id."'");

                
                
                if ($result == '1'){
                    $returnMessage .= '<td><p class="success">SUCCESS: Publication files successfully submitted.</p></td>';

                    if ($title != "" && $file != ""){
                        $print_complete = true;
                    }
                }
                else{
                    $returnMessage .= '<td><p class="error">ERROR: Publication files unable to be submitted.</p></td>';
                }
        }

    }

}



?>



<form action="" method="post"  enctype="multipart/form-data">
	<input type="hidden" name="id" value="<?php echo $id; ?>"/>
	<table class="form-table">

        </tr>   
            <tr>
            <td>
                <p><strong>Author:</strong></p>
            </td>
        </tr>
        <tr>
            <td>
            <select name="author_id">
            <option value=''>Please Select..</option>
                <?php

					$auths = $mysqli->query("select id, concat(first_name, ' ', last_name) as name from users where user_level = 2 AND (membership_expiry IS NOT NULL AND membership_expiry > now())");

					    if ($auths->num_rows > 0){

					    	$disabled = "";

					    	if ($author_id > 0){
					    		$disabled = " disabled";
					    	}

					        foreach ($auths as $row) {
					            $selected = "";
					            if ($row["id"] == $author_id){
					                $selected = " selected";
					            }


					            echo "<option ".$disabled." ".$selected." value='".$row["id"]."'>".$row["name"]."</option>";
					        }

					    }

                ?>
            </select>

            </td>
        </tr>
        <tr>
        	<td>
                <p style="font-size: 0.8em;"><i><strong>Note:</strong> Once a title, your publication document, cover photo and/or style format has been selected you will be able to process the documents for EPUB and PDF creation. Please ensure that the documents you submit are correct as you only have two submissions included within your subscription.</i></p>
        	</td>
        </tr>
        <tr>
            <td>
                <p><strong>Title:</strong></p>
            </td>
        </tr>
        <tr>
            <td>
                <input maxlength="160" type="text" name="title" value="<?php echo $title; ?>"/>
            </td>
        </tr>
		<tr>
			<td>
				<p><strong>Cover:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
                <input type="file" name="coverphotolarge" id="file_large">

                <?php if ($coverphoto != "") { ?>
                <a href='/naylius/<?php echo $coverphoto; ?>' target='_blank'>View File</a>

                <?php } ?>
			</td>
		</tr>
        <tr>
            <td>
                <p><strong>Publication:</strong></p>
                
            </td>
        </tr>
        <tr>
            <td>
                
                <input type="file" name="file" id="file">

                <?php if ($file != "") { ?>
                <a href='/naylius/admin/download.php?file=<?php echo $file; ?>' target='_blank'>View File</a>

                <?php } ?>
            </td>



        <tr>
			<td>
				<p><strong>Category:</strong></p>
				<input type="hidden" name="author_id_val" value="<?php echo $author_id_val; ?>">
				<input type="hidden" name="id_genre" value="<?php echo $genreid; ?>">
                <input type="hidden" name="id_genre_1" value="<?php echo $genreid1; ?>">
                <input type="hidden" name="id_genre_2" value="<?php echo $genreid2; ?>">
                <input type="hidden" name="id_genre_3" value="<?php echo $genreid3; ?>">
				<input type="hidden" name="category_hid" value="<?php echo $category_id; ?>">
				<input type="hidden" name="parent_hid" value="0">
			</td>
		</tr>
		<tr>
			<td>
				<select onchange="categoryChanage()" name="category_id">
				<option value="">-- Please select --</option>
				<?php 
					generate_category_list($mysqli, $category_id, 0);
				?>
                </select>
			</td>
		</tr>
		<tr class="genre_ddl">
			<td>
				<p><strong>Sub Genre:</strong> (<span class="gen-numb-selected"><?php echo $gen_list_count; ?></span> of 4 selected)</p>
			</td>
		</tr>
		<tr class="genre_ddl">
			<td>
				<select name="parent_id"  id="parent_id" multiple="multiple" style="height: 300px !important;">

                </select>

                <p style="margin-top:1.5em;"><span class="gen-text-selected"><?php echo $gen_name_list; ?></span></p>
			</td>
		</tr>



		<!--
		<tr>
			<td>
				<p><strong>Upload Cover:</strong></p>
				<br>
				<p style="font-size: 0.8em;"><i><strong>Note:</strong> Please use the controls below to select an image, position the image to fill the canvas (white space) then once completed click 'crop' to capture the cover and view the preview before saving this publication.</i></p>
			</td>
		</tr>
		<tr>
			<td>
<div class="cover-container">
  <div class="imageBox" >
    <div class="mask"></div>
    <div class="thumbBox"></div>
    <div class="spinner" style="display: none">Loading...</div>
  </div>
  <div class="tools clearfix">
    <span id="rotateLeft" >rotateLeft</span>
    <span id="rotateRight" >rotateRight</span>
    <span id="zoomIn" >zoomIn</span>
    <span id="zoomOut" >zoomOut</span>
    <span id="crop" >Crop</span>
    <div class="upload-wapper">
               Select An Image
        <input type="file" id="upload-file" value="Upload" />
    </div>
  </div>
</div>

<div class="cropped-cover-outer">  

    <?php 

        if ($coverphoto != ""){
            echo "<img name='coverphoto' class='cropped-cover' src='/naylius/".$coverphoto."'/>";
        }

        if ($data1 != ""){
        	
        	echo "<img name='coverphoto' class='cropped-cover' src='".$data1."'/>";
        }

    ?>

    
</div>
<textarea style="display: none;" id="cover-data" name="cover-data"><?php echo $data1; ?></textarea> 

<script type="text/javascript">
    $(function(){
        var rot = 0,ratio = 1;

        

        $('#upload-file').on('change', function(){
            var reader = new FileReader();
            reader.onload = function(e) {
                CanvasCrop = $.CanvasCrop({
                    cropBox : ".imageBox",
                    imgSrc : e.target.result,
                    limitOver : 2,
                    enableRawDataOutput: true
                });
                rot =0 ;
                ratio = 1;
            }
            reader.readAsDataURL(this.files[0]);
            this.files = [];
        });
        
        $("#rotateLeft").on("click",function(){
            rot -= 90;
            rot = rot<0?270:rot;
            CanvasCrop.rotate(rot);
        });
        $("#rotateRight").on("click",function(){
            rot += 90;
            rot = rot>360?90:rot;
            CanvasCrop.rotate(rot);
        });
        $("#zoomOut").on("click",function(){
            ratio =ratio*0.98;
            CanvasCrop.scale(ratio);
        });
        $("#zoomIn").on("click",function(){
            ratio =ratio*1.02;
            CanvasCrop.scale(ratio);
        });
        
        $("#crop").on("click",function(){
            
            var src = CanvasCrop.getDataURL("jpeg");
            //$("body").append("<div style='word-break: break-all;'>"+src+"</div>");  
            $(".cropped-cover-outer").html("<img name='coverphoto' class='cropped-cover' src='"+src+"' />");

            $("#cover-data").val(src)   ;
        });
        
        console.log("ontouchend" in document);
    })
</script>


			</td>
		</tr>

       <!--    <tr>
            <td>
                <p><strong>Genre:</strong></p>
            </td>
        </tr>
     <tr>
            <td>
                <select name="genreid">


                <option value="">-- Please select --</option>
                <?php 
                    //generate_genre_list_pub($mysqli, $genreid);
                ?>
                </select>
            </td>
        </tr>   -->
            <tr>
            <td>
                <p><strong>ISBN:</strong></p>
            </td>
        </tr>
        <tr>
            <td>
                <input maxlength="160" type="text" name="ISBN" value="<?php echo $ISBN; ?>"/>
            </td>
        </tr>
		<tr>
			<td>
				<p><strong>Intro Description:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<textarea maxlength="300"  rows="4" cols="50" name="intro_description"><?php echo $intro_description; ?></textarea> 
			</td>
		</tr>
		<tr>
			<td>
				<p><strong>Description:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<textarea class="description" name="description"><?php echo $description; ?></textarea> 
			</td>
		</tr>

		<!--<tr>
			<td>
				<p><strong>Published:</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<input name="published" <?php echo ( $publish_vis == 1 ) ? '' : 'disabled'; ?> <?php echo ( $published == 1 ) ? 'checked' : ''; ?> type="checkbox">

				<?php echo ( $publish_vis == 1 ) ? '' : '<p style="display: inline; font-size: 0.8em;">Fill in all required fields before you can publish this publication.</p>'; ?>
			</td>
		</tr>-->
		<?php // if ($returnMessage != '') { echo $returnMessage;} ?>
		<?php // if ($returnSuccess != '') { echo $returnSuccess;} ?>
		<!--<tr>
			<td>
				<?php 
					/*if ($id > 0){ echo '<input type="submit" name="update" class="button" value="Update">'; }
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
            if ($returnSuccess != '') { echo $returnSuccess;} 
            if ($print_complete){
                echo '<td>
                        <input type="submit" name="send_printer_open" class="button" onclick="return OpenConversionConfig()" value="Submit Files">                    
                    </td>
                    ';
            }

            if ($publish_vis == 1){
                if ($published == 1){
                    echo '<td>
                        <input type="submit" name="pub_unpublish" class="button" value="Unpublish">                    
                    </td>
                    ';

                }else{
                    echo '<td>
                        <input type="submit" name="pub_publish" class="button" value="Publish">                    
                    </td>
                    ';
                }
            }

            if ($id > 0){ echo '
                    <td><input type="submit" name="update" class="button" value="Update"></td>
                '; }
                    else { echo '
                    <td><input type="submit" name="update" class="button" value="Save"></td>
                '; }
        

        echo '</tr></table></div>
            ';

        ?>


        	<div class="screen-overlay" style="display: none;"></div>
	<div class="submit-pub-popup" style="display: none;">



<?php 

if ($has_membership && $can_submit){

?>


		<table>
			<tr>	
				<td style="text-align: center;" colspan="2"><h2>Submission of files for conversion</h2></td>
			</tr>
            <tr>
                <td><p><strong>Title:</strong></p></td> <td><p><?php echo $title; ?></p></td>
            </tr>
            <tr>
                <td><p><strong>Author:</strong></p></td> <td><p><?php echo $user_username; ?></p></td>

            </tr>
			<tr>
				<td><p><strong>Document:</strong></p></td>
				<td><p>
	                <?php if ($file != "") { ?>
                		<a href='/naylius/admin/download.php?file=<?php echo $file; ?>' target='_blank'>View File</a>

                	<?php } ?>
                    </p>
				</td>
			</tr>
			<tr>	
				<td colspan="2"><p><strong>Style Format:</strong></p></td>
			</tr>
			<tr>
				<td class="options-selct" colspan="2">
				<?php 
			        if ($coverphoto != ""){
	            		//echo "<img name='coverphoto' class='cropped-cover' src='/naylius/".$coverphoto."'/>";



	            		echo '<div class="temp-option">
				    <input type="radio" name="print-format" id="option1"  value="Option 1" />
				    <br>
			        <label for="option1"><img src="/naylius/'.$coverphoto.'" alt="Option 1" /></label>
		        </div>';
	        		}
	        		else{

	            		echo '<div class="temp-option">
				    	<p style="font-size:0.95em; position:absolute;">To use your own image please close this window and upload a cover image.</p>
		        		</div>';
	        		}
        		?>
				<!--<div class="temp-option">
				    <input type="radio" name="print-format" id="option1"  value="Option 1" />
				    <br>
			        <label for="option1"><img src="/naylius/admin/images/template-example.jpg" alt="Option 1" /></label>
		        </div>-->
		        <div class="temp-option">
			    	<input type="radio" name="print-format" id="option2" value="Option 2" />
			        <label for="option2"><img src="/naylius/admin/images/template-example.jpg" alt="Option 2" /></label>
			        </div>
			        <div class="temp-option">

			    	<input type="radio" name="print-format" id="option3" value="Option 3" />
			        <label for="option3"><img src="/naylius/admin/images/template-example_2.jpg" alt="Option 3" /></label>
			        </div>
				</td>
			</tr>
			<tr>	
				<td colspan="2"><p>&nbsp;</p></td>
			</tr>
			<tr>
				<td colspan="2" style="text-align: center;"><?php if ($print_complete){ echo '<input type="submit" style="display:inline-block;" name="send_printer" class="button" onclick="return sendConversion()" value="Submit">';
				} ?>&nbsp;&nbsp;
				<input type="submit" style="display:inline-block;" name="close_printer" class="button" onclick="return CloseConversionConfig()" value="Cancel"></td>
			</tr>
		</table>

<?php 
    }

else {

    echo "<table><tr><td>";

    if (!$has_membership && $can_submit){
        echo "<p>This author doesn't have a valid membership</p>";
    }
    else if ($has_membership && !$can_submit){
        echo "<p>This author hasn't paid for this publication to be converted.</p>";
    }
    else if (!$has_membership && !$can_submit){
        echo "<p>This author doesn't have a valid membership and hasn't paid for this publication to be converted</p>";
    }

    echo "</td></tr>";

    echo '<tr><td>

                <input type="submit" style="display:inline-block;" name="close_printer" class="button" onclick="return CloseConversionConfig()" value="Cancel"></td>
            </tr>
        </table>';
?>

<?php 
}
?>
	</div>
</form>

<?php if ($id > 0 && $publish_vis == 1) { ?>

    <table class="form-table form-table-chapter" style="margin-top: 1.5em;">
        <tr>
            <td colspan="2">
                <p><strong>Converted Files</strong></p>
            </td>
        </tr>
        <tr>
                <td>
                <table>
                    <tr>
                        <td style="padding:0.5em;"><p><strong>Cover Photo:</strong></p>
                        </td>
                        <td style="padding:0.5em;">                
                        <?php if ($coverphoto_sml != "") { ?>
                            <img style="max-width: 160px;" src="/naylius/<?php echo $coverphoto_sml; ?>">
                        <?php } ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0.5em;">
                        <p><strong>EPUB:</strong></p>
                        </td>
                        <td style="padding:0.5em;">
                            <a href='/naylius/printer/download.php?file=<?php echo $p_convert_epub; ?>' target='_blank'>View File</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0.5em;"> 
                        <p><strong>PDF:</strong></p>
                        </td>
                        <td style="padding:0.5em;">
                            <a href='/naylius/printer/download.php?file=<?php echo $p_convert_pdf; ?>' target='_blank'>View File</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0.5em;">
                        <p><strong>Page Count:</strong></p>
                        </td>
                        <td style="padding:0.5em;">
                            <p><?php echo $page_count; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0.5em;">
                        <p><strong>Word Count:</strong></p>
                        </td>
                        <td style="padding:0.5em;">
                            <p><?php echo $word_count; ?></p>
                        </td>
                    </tr>
                </table>
            </td>
            <td>
                <table>
                    <?php 
                        get_publication_chapters($mysqli, $id);
                    ?>
                </table>
            </td>

        </tr>
		<!--<tr class="add-chapter-btn">
			<td>
				<input name="update" class="button add-new-chapter" type="submit" value="Add Chapter">			
			</td>
		</tr>
		<tr class="add-chapter">
			<td>
				<p><strong>Add Chapter:</strong></p>
			</td>
		</tr>
		<tr class="add-chapter">
			<td>
				<table>
				        <tr><td>
			            <form action='<?php esc_url($_SERVER['REQUEST_URI'])?>' method='post'>
			            <table class='pub-chapters'><tr>
			            <td><input type="hidden" name="id" value="<?php echo $id; ?>"/><input type='hidden' name='cid' value='".$row['id']."'/><p class='td-headers'><strong>Title</strong></p><p><input maxlength='160' type='text' name='ctitle' value=''/></td>
			            <td><p class='td-headers'><strong>File</strong></p><p><input type='file' name='cfile'></p></td>
			            <td>
			            <input type="submit" value="" name="updatechapter" class="save-chapter-btn" title="Save">
			            <input class="close-chapter-btn" type="submit" name="close" title="Close" value=""></p>
			            </td>
			            </table></tr>
			            </form>
			            </td></tr>
				</table>
			</td>
		</tr>-->



		<?php if ($returnChapMessage != '') { echo $returnChapMessage;} ?>
		<!-- <tr>
			<td>
				<?php /*
					if ($id > 0){ echo '<input type="submit" name="update-chapters" class="button" value="Update">'; }
					else { echo '<input type="submit" name="save-chapters" class="button" value="Save">'; } */
				?>
			</td>
		</tr> -->
	</table>




<?php } ?>
</div>

<script>
tinymce.init({
  selector: '.description',  // change this value according to your HTML
  resize: false,
  setup: function(editor) {
    editor.on('click', function(e) {
      console.log('Editor was clicked');
    });
  }
});

  function genText(){
    var cnt = 0;
    var tx = "";

    $("#parent_id :selected").each(function (i,sel) {
        cnt++;
       if (cnt == 1){ tx += $(sel).text(); }
        else {tx += ", " + $(sel).text();}
     });

    $('.gen-numb-selected').html(cnt);

    if (cnt > 0){
        $('.gen-text-selected').html("<strong>Selected:</strong> " + tx);
    }else{
        $('.gen-text-selected').html("");
    }
  }



function categoryChanage(load){

    var cate_val = $('[name="category_id"]').val();

    if (load){
        if ($('[name="id_genre"]').val() > 0){
            cate_val = $('[name="category_hid"]').val();
        } else{
            cate_val = $('[name="category_id"]').val();
        }
    }
    else{
        $('[name="id_genre"]').val("");
        $('[name="id_genre_1"]').val("");
        $('[name="id_genre_2"]').val("");
        $('[name="id_genre_3"]').val("");
    }

    if ($('[name="category_id"]').val() != ""){
        $('[name="parent_id"]').load( "/admin/publication-page-code.php", {"load_genres": "1", "category_id": cate_val, "parent_id":$('[name="parent_hid"]').val(), "id": $('[name="id_genre"]').val(), "id1": $('[name="id_genre_1"]').val(), "id2": $('[name="id_genre_2"]').val(), "id3": $('[name="id_genre_3"]').val() });
        $('.genre_ddl').css("display", "table-row");
    }
    else{
        $('[name="parent_id"]').html('<option value="">-- Please select --</option>');
        $('.genre_ddl').css("display", "none");
    }


//generate_category_list($mysqli, $category_id, $parent_id);
    if (!load){
    genText();
    }
}






$(document).ready(function() {





  var last_valid_selection = null;

  $('#parent_id').change(function(event) {

    if ($(this).val().length > 4) {

      $(this).val(last_valid_selection);
    } else {
      last_valid_selection = $(this).val();

      if($(this).val()[0] != undefined){
        $('[name="id_genre"]').val($(this).val()[0]);
      } else{$('[name="id_genre"]').val("0");}
      if($(this).val()[1] != undefined){
        $('[name="id_genre_1"]').val($(this).val()[1]);
      } else{$('[name="id_genre_1"]').val("0");}
      if($(this).val()[2] != undefined){
        $('[name="id_genre_2"]').val($(this).val()[2]);
      } else{$('[name="id_genre_2"]').val("0");}
      if($(this).val()[3] != undefined){
        $('[name="id_genre_3"]').val($(this).val()[3]);
      } else{$('[name="id_genre_3"]').val("0");}

    }
    genText();
  });




//genText();

});


categoryChanage(true);


</script>

<?php if ($script != ""){
 	echo $script;
}
?>

    
<?php include 'includes/footer.php';?>
    
           






