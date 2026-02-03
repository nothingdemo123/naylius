<?php include 'includes/header.php';?>

<head>
        <title>Admin: Valuation Form Submissions</title>
</head>

<div class="page-content">
	<h1>Admin: User Valuation Form Submissions</h1>

<div class="tab-outer">
	<div name="new-tab" class="tab-btn tab-selected">New</div>
	<div name="read-tab" class="tab-btn">Read</div>
</div>

<div class="form-submission-new tab-content-outer">
<?php 

	$new_items = generate_form_new_submissions_management_valuation($mysqli);

	if ($new_items != ""){
		echo $new_items;
	}
?>
</div>

<div class="form-submission-read tab-content-outer" style="display: none;">
<?php 

	$new_items1 = generate_form_read_submissions_management_valuation($mysqli);
	if ($new_items1 != ""){
		echo $new_items1;
	}
?>
</div>

<!--<tr>
	<td colspan="5">
		<input class="button" onclick="window.location.href='/naylius/admin/user.php'" type="submit" value="Add New">
	</td>
</tr> -->
</div>

<script>

$(document).ready(function () {

	$('[name=markread]').change(function (){

		$('.form-submission-new').load( "/admin/valuations-submissions-code.php", {"mark_read": this.id});
	});

	$('[name=read-tab]').click(function (){
		$('.form-submission-read').load( "/admin/valuations-submissions-code.php", {"load_read": "1"});
		$('[name=new-tab]').removeClass("tab-selected");
		$('[name=read-tab]').addClass("tab-selected");
		$('.form-submission-read').css("display", "");
		$('.form-submission-new').css("display", "none");
	});

	$('[name=new-tab]').click(function (){
		$('[name=new-tab]').addClass("tab-selected");
		$('[name=read-tab]').removeClass("tab-selected");
		$('.form-submission-read').css("display", "none");
		$('.form-submission-new').css("display", "block");
	});


	

});



</script>
    
<?php include 'includes/footer.php';?>
    
           






