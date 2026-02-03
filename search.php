<?php 
include_once 'includes/db_connect.php';

$extra = "";

$pubfilter = "";

$newauth = "";



if (isset($_POST["searchtxt"]) || isset($_POST["genreid"]) || isset($_POST["categoryid"]) || isset($_POST["rating"]) || isset($_POST["newauth"]) || isset($_POST["random"]) || isset($_POST["searchkeyword"])){


    $rand = " order by publications.title asc";

    if (isset($_POST["random"]) && $_POST["random"] == "1"){
        $rand = " ORDER BY RAND()";
    }



    if (isset($_POST["newauth"])){

        $newauth = $_POST["newauth"];

        if ($_POST["newauth"] == "1"){

            $pubfilter = " and (select count(order_items.publication_id) from order_items inner join orders on orders.id = order_items.order_id where paid = 1 and author_id = users.id) <= 3";

        } else{
            $pubfilter = " and (select count(order_items.publication_id) from order_items inner join orders on orders.id = order_items.order_id where paid = 1 and author_id = users.id) > 3";
        }

    }


    if (isset($_POST["searchtxt"]) && $_POST["searchtxt"] != ""){
        $searchtxt = $_POST["searchtxt"];
    	$extra = " AND (publications.title like '%".$searchtxt."%' OR ISBN like '%".$searchtxt."%' OR first_name like '%".$searchtxt."%' OR last_name like '%".$searchtxt."%') ";
    }

    if (isset($_POST["searchkeyword"]) && $_POST["searchkeyword"] != ""){
        $searchkey = $_POST["searchkeyword"];
        $extra = " AND (publications.title like '%".$searchkey."%') ";
    }
    
    

    

    if (isset($_POST["genreid"]) && $_POST["genreid"] != ""){

        
    	$genreid = $_POST["genreid"];



        $genre_list = "";

        //$genre_list = " AND (genre_id = " . $genreid;
        $genre_list = " AND (genre_id = " . $genreid . " OR genre_id_1 = " . $genreid . " OR genre_id_2 = " . $genreid . " OR genre_id_3 = " . $genreid;

        $gl = $mysqli->query("select child_id from genre_children where parent_id = " . $genreid);

        if ($gl->num_rows > 0){
            foreach ($gl as $row) {

                //$genre_list .= " OR genre_id = ". $row["child_id"];
                $genre_list .= " OR genre_id = " . $row["child_id"] . " OR genre_id_1 = " . $row["child_id"] . " OR genre_id_2 = " . $row["child_id"] . " OR genre_id_3 = " . $row["child_id"];

                $gl1 = $mysqli->query("select child_id from genre_children where parent_id = " . $row["child_id"]);

                if ($gl1->num_rows > 0){
                    foreach ($gl1 as $row1) {
                        //$genre_list .= " OR genre_id = ". $row1["child_id"];
                        $genre_list .= " OR genre_id = " . $row1["child_id"] . " OR genre_id_1 = " . $row1["child_id"] . " OR genre_id_2 = " . $row1["child_id"] . " OR genre_id_3 = " . $row1["child_id"];
                    }
                }
            }
        }


        $extra .= $genre_list . ")";

        
    }

    if (isset($_POST["categoryid"]) && $_POST["categoryid"] != ""){

        $categoryid = $_POST["categoryid"];

        $cl = $mysqli->query("select id from genres where category_id = " . $categoryid);

        $genre_list = "";

        if ($cl->num_rows > 0){

            $cnt = 0;

            foreach ($cl as $row) {

                if ($cnt == 0){
                    //$genre_list = " AND (genre_id = " . $row["id"];
                    $genre_list = " AND (genre_id = " . $row["id"] . " OR genre_id_1 = " . $row["id"] . " OR genre_id_2 = " . $row["id"] . " OR genre_id_3 = " . $row["id"];
                }
                else{
                    //$genre_list .= " OR genre_id = " . $row["id"];
                    $genre_list .= " OR genre_id = " . $row["id"] . " OR genre_id_1 = " . $row["id"] . " OR genre_id_2 = " . $row["id"] . " OR genre_id_3 = " . $row["id"];
                }

                $gl1 = $mysqli->query("select child_id from genre_children where parent_id = " . $row["id"]);

                if ($gl1->num_rows > 0){
                    foreach ($gl1 as $row1) {
                        //$genre_list .= " OR genre_id = ". $row1["child_id"];
                        $genre_list .= " OR genre_id = " . $row1["child_id"] . " OR genre_id_1 = " . $row1["child_id"] . " OR genre_id_2 = " . $row1["child_id"] . " OR genre_id_3 = " . $row1["child_id"];
                    }
                }

                $cnt = $cnt + 1;
            }

            $extra .= $genre_list . ")";
        }

    }


    if (isset($_POST["rating"]) && $_POST["rating"] != "" && $_POST["rating"] != "0"){

        $rating = $_POST["rating"];
        $extra .= " AND (SELECT ROUND(AVG(rating) ,0) from star_rating where publication_id = publications.id) = " . $rating;
    }
    
}
else{

}



    $publications = $mysqli->query("select (SELECT ROUND(AVG(rating) ,0) from star_rating where publication_id = publications.id) as rating, publications.*, CONCAT(first_name, ' ', last_name) as username, count(pub_chapters.publication_id) as chapter_count, case when membership_expiry IS NULL OR membership_expiry < now() then 1 else 0 end as disabled from publications left join pub_chapters on publications.id = pub_chapters.publication_id inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 ". $pubfilter . $extra ." group by publications.title " .$rand. "");

$blabla= "select (SELECT ROUND(AVG(rating) ,0) from star_rating where publication_id = publications.id) as rating, publications.*, CONCAT(first_name, ' ', last_name) as username, count(pub_chapters.publication_id) as chapter_count, case when membership_expiry IS NULL OR membership_expiry < now() then 1 else 0 end as disabled from publications left join pub_chapters on publications.id = pub_chapters.publication_id inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 ". $pubfilter . $extra ." group by publications.title " .$rand. "";
    //$script = "select publications.*, CONCAT(first_name, ' ', last_name) as username, count(pub_chapters.publication_id) as chapter_count, case when membership_expiry IS NULL OR membership_expiry < now() then 1 else 0 end as disabled from publications left join pub_chapters on publications.id = pub_chapters.publication_id inner join users on publications.user_id = users.id where (membership_expiry IS NOT NULL AND membership_expiry > now()) and published = 1 ". $extra ." group by publications.title order by publications.title asc";

    $html = "";

    if ($publications->num_rows > 0){
        foreach ($publications as $row) {


            $novella_txt = "";

            if ($row["word_count"] <= 10000){
                $nov = "novella-outer";
                $novella_txt = "<div class='novella-text'>Novella</div>";
            }
            else{
                $nov = "novel-outer";
                $novella_txt = "<div class='novel-text'>Novel</div>";
            }
            

            
                
            
            
            $html .=  "<div class='publication-item $nov'>";
            $html .=  "<a href='/naylius/publication/".$row['url_link']."'>";
            $html .=  "<div class='publication-item-front front'>";
            $html .=  "<img src='".$row['cover_photo']."' />";
            $html .=  "</div>";
            $html .=  "<div class='publication-item-back back'>";
            $html .=  "<img src='".$row['cover_photo']."' />";

            $html .= "<div class='pub-item-outer'>";

            $html .=  "<div class='pub-item-title'>".stripslashes($row['title'])."</div>";
            $html .= $novella_txt;
            $html .=  "<div class='pub-item-description'>".stripslashes($row['intro_description'])."</div>";
            $html .=  "<div class='pub-item-author'><span>Author:</span>".stripslashes($row['username'])."</div>";

            if ($newauth == 1){
                $html .=  "<div class='pub-item-rating'>";


                $rating = $row['rating'];

                if ($rating == "0" || is_null($rating)){
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                }
                else if ($rating == "1"){
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                }
                else if ($rating == "2"){
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                }
                else if ($rating == "3"){
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                }
                else if ($rating == "4"){
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star_grey.png" />';
                }
                else if ($rating == "5"){
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                    $html .= '<img src="/naylius/images/icons/star.png" />';
                }


                $html .= "</div>";
            }
            $html .= "</div>";

            $html .=  "</div>";
            $html .=  "</a>";
            $html .=  "</div>";
        }

        $html .=  "<div class='end'></div>";
    }
    else{
        $html .=  "<p class='error'>No publications match your search criteria.</p>";
    }

    die(json_encode($html));
    //die(json_encode($script));

?>