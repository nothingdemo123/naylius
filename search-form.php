<?php
$newauth = 0;

if (basename($_SERVER['PHP_SELF']) == "newly-established-authors.php"){
	$newauth = 1;
}
?>
<style>
.star{
    background-image: url(/naylius/images/icons/star_strip.png);
    background-position: left -40px;
    display: block;
    width: 20px;
    height: 20px;
    line-height: 40px;
    float: left;
    cursor: pointer;
    zoom: 1;
    background-size: 20px;
}

.fullStar{
    background-position:left 0px;
}

.stars{
overflow: hidden;
    padding: 0em 0.5em;
    margin-top: 0.3em;
}

.star:first-child{
    background-image: url(/naylius/images/icons/no_star.png);
    background-position: left -40px;
    display: block;
    width: 20px;
    height: 20px;
    line-height: 40px;
    float: left;
    cursor: pointer;
    zoom: 1;
    background-size: 20px;
}

.tmp_es{
    background-position:left -40px;
}

.tmp_fs{
    background-position:left 0px;
}
</style>
<script type="text/javascript" src="/naylius/rating/rating.js"></script>

<div class="search-categories-outer">
<div id="search-menu" class="search-expander">
            <table class="search-table">
                <tbody><tr class="search-open">
                    <td>
                        <a href="#" class="search-box" id="search-info" title="View Search"><img src="/naylius/images/icons/search.png">
                       </a>
                     </td>
                 </tr>
                 <tr class="search-close" style="display:none;">
                     <td>
                        <a href="#" class="search-box" id="search-info1" title="View Cart">
                            <img class="basket-close-btn1" src="/naylius/images/icons/menu-close-wt.png">
                        </a>
                     </td>
                 </tr>
             </tbody></table>
            </div>
<div class="search-holder-box">
<input type="hidden" name="newauth" value="<?php echo $newauth; ?>">
<input type="hidden" name="category_id_val" value="">
<input type="hidden" name="genre_id_val" value="">
<input type="hidden" name="rating_val" value="">
<form class="search-form">
<div class="search-box-outer">

<input type="submit" name="search" class="search-button" value="">
<input maxlength="160" type="text" name="searchtxt" value="" placeholder="ISBN, Author, Title"  <?php echo $newauth == 0 ? "style='display:none;'" : "";  ?> />
<input maxlength="160" type="text" name="searchkeyword" value="" placeholder="Keyword"  <?php echo $newauth == 1 ? "style='display:none;'" : "";  ?> />

</div>
<img class="pub-random" alt="Search random" title="Search random" src="/naylius/images/icons/random.png" <?php echo $newauth == 1 ? "style='display:none;'" : "";  ?>>
<div class="star-rating-outer" style="display:none;">

 <div id="star-rating">
 	<input type="radio" name="rating" class="rating" value="0" />
    <input type="radio" name="rating" class="rating" value="1" />
    <input type="radio" name="rating" class="rating" value="2" />
    <input type="radio" name="rating" class="rating" value="3" />
    <input type="radio" name="rating" class="rating" value="4" />
    <input type="radio" name="rating" class="rating" value="5" />
</div>
</div>

<?php 

//$category_list = $mysqli->query("select categories.id, categories.name from categories inner join genres on genres.category_id = categories.id inner join publications on publications.genre_id = genres.id left join genre_children on genre_children.child_id = genres.id inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 group by category_id");


$pubfilter = "";

if ($newauth == 1){

	$pubfilter = " and (select count(publication_id) from order_items inner join orders on orders.id = order_items.order_id where paid = 1 and author_id = users.id) <= 3";

} else{
	$pubfilter = " and (select count(publication_id) from order_items inner join orders on orders.id = order_items.order_id where paid = 1 and author_id = users.id) > 3";
}


//$pub_list = $mysqli->query("select distinct genre_id from publications inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 ".$pubfilter."");// group by genre_id");

$pub_list = $mysqli->query("select distinct genre_id, genre_id_1, genre_id_2, genre_id_3 from publications inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 ".$pubfilter."");// group by genre_id");








if ($pub_list->num_rows > 0){




	$cat = array();

	foreach ($pub_list as $pub) {
		//$gen_list = $mysqli->query("SELECT CASE WHEN category_id = 0 THEN (SELECT category_id from genre_children inner join genres on genre_children.parent_id = genres.id where genre_children.child_id = ".$pub["genre_id"].") ELSE category_id end as category_id FROM genres where genres.id = ".$pub["genre_id"]."");
		$gen_list = $mysqli->query("SELECT CASE WHEN category_id = 0 THEN (SELECT category_id from genre_children inner join genres on genre_children.parent_id = genres.id where genre_children.child_id = ".$pub["genre_id"].") ELSE category_id end as category_id FROM genres where genres.id = ".$pub["genre_id"]." OR genres.id = ".$pub["genre_id_1"]." OR genres.id = ".$pub["genre_id_2"]." OR genres.id = ".$pub["genre_id_3"]);
		$gen = mysqli_fetch_array($gen_list);

		if (!empty($gen["category_id"]) && !in_array($gen["category_id"], $cat)){
			array_push($cat, $gen["category_id"]);
		}
	}

	if (count($cat) > 0){

		$extra = "";

		$cnt = 0;

		foreach ($cat as $row) {

			if ($cnt == 0){ $extra .= "id = " . $row . " "; }
				else{ $extra .= "or id = " . $row . " "; }

			$cnt = $cnt + 1;

		}

		//echo $extra;

		$category_list = $mysqli->query("SELECT id, name from categories where " . $extra);

		//echo "SELECT id, name from categories where " . $extra;

		if ($category_list->num_rows > 0){
			echo "<div class='search-categories'>";
			//echo "<ul class='catego-drop'><li class='main-cate-open'><a><strong>Categories</strong></a><div class='cate-sub-drop'></div></li></ul>";
			echo "<ul class='cats-drop'>";
			echo "<li>";
			echo "<a class='category-slct' style='padding-left: 1em; padding-right: 1em;' id=''><strong>All</strong></a>";
			echo "<div class='cate-sub-drop cate-open' style='visibility:hidden;'></div>";
			echo "</li>";
			foreach ($category_list as $row) {
				echo "<li class='mobile-genres'>";
				echo "<a class='category-slct' id='".$row["id"]."'><strong>".$row["name"]."</strong></a>";
				echo "<div class='cate-sub-drop cate-open'></div>";
					generate_genre_list_pub_front_list_mobile($mysqli, $row["id"], $newauth);
				echo "</li>";

				
				echo "<li class='desktop-genres'>";
				echo "<a class='category-slct' id='".$row["id"]."'><strong>".$row["name"]."</strong></a>";
				echo "<div class='cate-sub-drop cate-open'></div>";
					generate_genre_list_pub_front_list_new($mysqli, $row["id"], $newauth);
				echo "</li>";


				
			}
			echo "</ul>";
			echo "</div>";
		}

		
	}
}



?>
<div class="end"></div>
</form>
</div>
</div>

<script type="text/javascript">
$(document).ready(function(){   

	var v_cat = "";
	var v_catid = "";
	var v_pgen = "";


	function breadCrumb(type, el, id){

		var bcr = "";

		if (type == "cat"){

			if ($(el).find("strong").html() != "All"){
				bcr = "<span>"+$(el).find("strong").html()+"</span>";

				if (bcr == undefined){
					bcr = "<span>"+$(el).html()+"</span>";;
				}
			}

		}else{

			v_cat = $(el).parent().parent().parent().find(".category-slct strong").html();
			v_catid = $(el).parent().parent().parent().find(".category-slct").attr("id");
			v_pgen = $(el).find("option:selected").prevAll("option.option-p:first").text();
			var v_genid = $(el).find("option:selected").prevAll("option.option-p:first").val();

			bcr += "<a class='category-slct' id='"+v_catid+"'>"+v_cat+"</a>" + "&nbsp;&nbsp;&nbsp;>&nbsp;&nbsp;&nbsp;";
			//bcr += $(el).parent().parent().parent().find(".category-slct strong").html() + "&nbsp;&nbsp;&nbsp;>&nbsp;&nbsp;&nbsp;";

			if ($(el).find("option:selected").hasClass("option-p")){
				//bcr += "<a class='category-slct-bc' id='"+id+"'>"+$(el).find("option:selected").text()+"</a>";
				bcr += "<span>"+$(el).find("option:selected").text()+"</span>";
			}
			else{

				bcr += "<a class='category-gen-selct-bc genre-slct-parent' id='"+v_genid+"'>"+ v_pgen + "</a>&nbsp;&nbsp;&nbsp;>";
				bcr += "<span>"+$(el).find("option:selected").text()+"</span>";
				
			}

			//bcr = $(el).find("option:selected").text();
			//bcr + " - " + $(el).find("option:selected").prev("option.option-p").text();
		}

		if (bcr != ""){$(".breadcrumbs").html(bcr); $(".breadcrumbs").css("display", "block");}
			else{$(".breadcrumbs").html("");$(".breadcrumbs").css("display", "none");}

		

	}

	$(document).on("click", ".category-gen-selct-bc, .genre-slct", function(el){

		//var elem = $(".category-gen-selct").find("option:selected").prevAll("option.option-p:first").text();


		var bcr = "";


		if ($(this).hasClass("genre-slct-parent")){

			var lelele = $(this).parent().parent().parent().find(".category-slct strong").html();

			v_cat = $(this).parent().parent().parent().find(".category-slct strong").html();
			v_catid = $(this).parent().parent().parent().find(".category-slct").attr("id");
			v_pgen = $(this).find("strong").html();


			bcr = "<a class='category-slct' id='"+v_catid+"'>"+v_cat+"</a>" + "&nbsp;&nbsp;&nbsp;>&nbsp;&nbsp;&nbsp;" + "<span>"+ v_pgen + "</span>";
		}

		if ($(this).hasClass("genre-slct-child")){
			bcr = "<a class='category-slct' id='"+v_catid+"'>"+v_cat+"</a>" + "&nbsp;&nbsp;&nbsp;>&nbsp;&nbsp;&nbsp;" + "<span>"+ v_pgen + "</span>";
		}

		v_cat = $(el).parent().parent().parent().find(".category-slct strong").html();
		v_catid = $(el).parent().parent().parent().find(".category-slct").attr("id");
		v_pgen = $(el).find("option:selected").prevAll("option.option-p:first").text();


		$("[name='category_id_val']").val("");
		$("[name='genre_id_val']").val($(this).attr("id"));


		$(".category-gen-selct").val("");
		//$(this).attr("id", $("[name='genre_id_val']").val());


		
		//var bcr = "<a class='category-slct' id='"+v_catid+"'>"+v_cat+"</a>" + "&nbsp;&nbsp;&nbsp;>&nbsp;&nbsp;&nbsp;" + "<span>"+ v_pgen + "</span>";

		$(".breadcrumbs").html(bcr); $(".breadcrumbs").css("display", "block");

		//breadCrumb("gen", elem, $(this).attr("id"));

		$.ajax({ 
	        url: "/search.php",
	        type: "POST",
	        dataType: "json", //expect json value from server
	        data: "genreid="+$(this).attr("id")+"&searchtxt="+$("[name='searchtxt']").val()+"&searchkeyword="+$("[name='searchkeyword']").val()+"&rating="+$("[name='rating_val']").val()+"&newauth="+$("[name='newauth']").val()
	    }).done(function(data){ //on Ajax success
	        $("#publications-outer").html(data); 

	        $(".publication-item").flip({
		      axis: 'y',
		      trigger: 'hover'
		    });
	        
	    })
	    //e.preventDefault();
	});

	$(document).on("click", ".category-slct", function(e){

		$(".category-gen-selct").val("");
		$("[name='genre_id_val']").val("");
		$("[name='category_id_val']").val($(this).attr("id"));


		var bcr = "<span>"+v_cat+"</span>";
		$(".breadcrumbs").html(bcr); $(".breadcrumbs").css("display", "block");


		$.ajax({ 
	        url: "/search.php",
	        type: "POST",
	        dataType: "json", //expect json value from server
	        data: "categoryid="+$(this).attr("id")+"&searchtxt="+$("[name='searchtxt']").val()+"&searchkeyword="+$("[name='searchkeyword']").val()+"&rating="+$("[name='rating_val']").val()+"&newauth="+$("[name='newauth']").val()
	    }).done(function(data){ //on Ajax success
	        $("#publications-outer").html(data); 

	        $(".publication-item").flip({
		      axis: 'y',
		      trigger: 'hover'
		    });
	        
	    })
	    e.preventDefault();


	});





		$('.pub-random').click(function(e){

		var lele = "categoryid="+$("[name='category_id_val']").val()+"&searchtxt="+$("[name='searchtxt']").val()+"&searchkeyword="+$("[name='searchkeyword']").val()+"&rating="+$("[name='rating_val']").val()+"&newauth="+$("[name='newauth']").val()+"&random=1";

		$.ajax({ 
	        url: "/search.php",
	        type: "POST",
	        dataType: "json", //expect json value from server
	        data: "categoryid="+$("[name='category_id_val']").val()+"&genreid="+$("[name='genre_id_val']").val()+"&searchtxt="+$("[name='searchtxt']").val()+"&searchkeyword="+$("[name='searchkeyword']").val()+"&rating="+$("[name='rating_val']").val()+"&newauth="+$("[name='newauth']").val()+"&random=1"
	    }).done(function(data){ //on Ajax success
	        $("#publications-outer").html(data); 

	        $(".publication-item").flip({
		      axis: 'y',
		      trigger: 'hover'
		    });
	        
	    })
	    e.preventDefault();
	});


	$(".genre-slct111").click(function(e){


		//$("[name='category_id_val']").val("");
		$("[name='genre_id_val']").val($(this).attr("id"));


		$(".category-gen-selct").val("");
		//$(this).val($("[name='genre_id_val']").val());


		breadCrumb("gen", this, $(this).val());

		$.ajax({ 
	        url: "/search.php",
	        type: "POST",
	        dataType: "json", //expect json value from server
	        data: "genreid="+$(this).val()+"&searchtxt="+$("[name='searchtxt']").val()+"&searchkeyword="+$("[name='searchkeyword']").val()+"&rating="+$("[name='rating_val']").val()+"&newauth="+$("[name='newauth']").val()
	    }).done(function(data){ //on Ajax success
	        $("#publications-outer").html(data); 

	        $(".publication-item").flip({
		      axis: 'y',
		      trigger: 'hover'
		    });
	        
	    })
	    //e.preventDefault();
	});


	$(".category-gen-selct").change(function(e){


		//$("[name='category_id_val']").val("");
		$("[name='genre_id_val']").val($(this).val());


		$(".category-gen-selct").val("");
		$(this).val($("[name='genre_id_val']").val());


		breadCrumb("gen", this, $(this).val());

		$.ajax({ 
	        url: "/search.php",
	        type: "POST",
	        dataType: "json", //expect json value from server
	        data: "genreid="+$(this).val()+"&searchtxt="+$("[name='searchtxt']").val()+"&searchkeyword="+$("[name='searchkeyword']").val()+"&rating="+$("[name='rating_val']").val()+"&newauth="+$("[name='newauth']").val()
	    }).done(function(data){ //on Ajax success
	        $("#publications-outer").html(data); 

	        $(".publication-item").flip({
		      axis: 'y',
		      trigger: 'hover'
		    });
	        
	    })
	    //e.preventDefault();
	});


	$('#star-rating').rating(function(vote, e){

		$("[name='rating_val']").val(vote);
		
		var extra = "";

		if ($("[name='category_id_val']").val() != ""){
			extra = "&categoryid="+$("[name='category_id_val']").val();
		}

		if ($("[name='genre_id_val']").val() != ""){
			extra = "&genreid="+$("[name='genre_id_val']").val();
		}

		if ($("[name='searchtxt']").val() != ""){
			extra += "&searchtxt=" + $("[name='searchtxt']").val();
		}
		if ($("[name='searchkeyword']").val() != ""){
			extra += "&searchkeyword=" + $("[name='searchkeyword']").val();
		}



		$.ajax({ 
	        url: "/search.php",
	        type: "POST",
	        dataType: "json", //expect json value from server
	        data: "rating="+vote+extra+"&newauth="+$("[name='newauth']").val()
	    }).done(function(data){ //on Ajax success
	        $("#publications-outer").html(data); 

	        $(".publication-item").flip({
		      axis: 'y',
		      trigger: 'hover'
		    });
	        
	    })
	    e.preventDefault();
	});



	
	

	$(".search-form").submit(function(e){
		

		var extra = "";

		if ($("[name='category_id_val']").val() != ""){
			extra = "&categoryid="+$("[name='category_id_val']").val();
		}

		if ($("[name='genre_id_val']").val() != ""){
			extra = "&genreid="+$("[name='genre_id_val']").val();
		}

		if ($("[name='searchkeyword']").val() != ""){
			extra += "&searchkeyword=" + $("[name='searchkeyword']").val();
		}


	    var form_data = $(this).serialize();
	    $.ajax({ 
	        url: "/search.php",
	        type: "POST",
	        dataType: "json", //expect json value from server
	        data: $(this).serialize()+extra+"&newauth="+$("[name='newauth']").val()
	    }).done(function(data){ //on Ajax success
	        $("#publications-outer").html(data); 

	        $(".publication-item").flip({
		      axis: 'y',
		      trigger: 'hover'
		    });
	        
	    })
	    e.preventDefault();
	});


	

	 

	 //$("#page-outer").html('<div id="loader"></div>'); 

	    $.ajax({ 
	        url: "/search.php",
	        type: "POST",
	        dataType: "json", //expect json value from server
	        data: "newauth="+$("[name='newauth']").val()
	    }).done(function(data){ //on Ajax success
	        $("#publications-outer").html(data); 

	        $(".publication-item").flip({
		      axis: 'y',
		      trigger: 'hover'
		    });
	        
	    });
	




});

</script>