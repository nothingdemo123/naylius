<?php

include_once '../includes/psl-config.php';

function generate_page_management(){
    echo "string";
/*$mysqli
    $menu = $mysqli->query("select web_pages.*, count(web_page_children.parent_id) as parent_count, count(wpc.child_id) as child_count from web_pages left join web_page_children on web_pages.id = web_page_children.parent_id left join web_page_children as wpc on web_pages.id = wpc.child_id group by web_pages.title order by sort_order asc");

    //echo $menu->num_rows;

    foreach ($menu as $row) {

        if ($row['parent_count'] > 0){
            $sub_menu = $mysqli->query("select web_pages.* FROM web_pages INNER JOIN web_page_children ON web_pages.id = web_page_children.child_id WHERE web_page_children.parent_id = " . $row['id'] . " order by sort_order asc");

            echo "<tr>";
            echo "<td>".$row['title']."</td>";
            echo '<td><a href="web-page.php?id=' . $row['id'] . '">Edit</a></td>';
            echo "</tr>";

            if ($sub_menu->num_rows > 0){
                echo '<tr>';
                echo '<td colspan="2">';
                echo '<table class="sub-page">';
                foreach ($sub_menu as $row_1) {
                    echo "<tr>";
                    echo "<td>".$row_1['title']."</td>";
                    echo '<td><a href="web-page.php?id=' . $row_1['id'] . '">Edit</a></td>';
                    echo "</tr>";
                }
                echo '</table>';
                echo '</td>';
                echo '</tr>';
            }
            echo '</li>';
        }
        elseif ($row['child_count'] == 0) {
            echo "<tr>";
            echo "<td>".$row['title']."</td>";
            echo '<td><a href="web-page.php?id=' . $row['id'] . '">Edit</a></td>';
            echo "</tr>";
        }
        



        

    }
    */
}


?>