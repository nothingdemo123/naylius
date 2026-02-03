$(document).ready(function () {

	$('[name=listing_type]').change(function (){
		listingTypeChange();
	})


	function listingTypeChange() {

		var ddl = $('[name=listing_type] option:selected').val();
	
		if (ddl == "Sales"){
			$(".lettings-typeofoffer").css("display", "none");
			$(".sales-typeofoffer").css("display", "");
		} else if (ddl == "Lettings"){
			$(".lettings-typeofoffer").css("display", "");
			$(".sales-typeofoffer").css("display", "none");
		} else{
			$(".lettings-typeofoffer").css("display", "none");
			$(".sales-typeofoffer").css("display", "none");
		}
	}

});