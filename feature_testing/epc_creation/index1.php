<?php
  header('Content-type: image/png');

  $png_image = imagecreatefromjpeg("EPC-EIR.jpg");
  $white = imagecolorallocate($png_image, 255, 255, 255);

  $font = './Arial-Bold_4265.ttf';



include_once '../../includes/db_connect.php';
include_once '../../includes/functions.php';

if (isset($_GET['product_name'])){

// Get Property Data
$publication_name = mysqli_real_escape_string($mysqli, $_GET['product_name']);

$result = $mysqli->query("select * FROM property_listings WHERE item_url = '".$publication_name."'");

$row = mysqli_fetch_array($result);

if($row){

  $v_current = $row['co2_cur'];
  $v_potential = $row['co2_pot'];

}

}



  $c_col = "";
  $p_col = "";


  $c_top = 0;
  $c_bottom = 0;
  $c_left = 480;
  $c_right = 548;

  $p_top = 0;
  $p_bottom = 0;
  $p_left = 595;
  $p_right = 663;


  if ($v_current >= 92){
    $number = range(92,100);
    $key = array_search($v_current, $number);
  	$c_col = imagecolorallocate($png_image, 205, 226, 255);
    $c_top = 177.5;
    $c_bottom = 226.5;

    $c_v_gap = 9;

    if ($v_current > 92){
        $c_a_gap = 49 / $c_v_gap;
        $c_a_gap = $c_a_gap * ($key + 1);
        $c_top = $c_top - $c_a_gap;
        $c_bottom = $c_bottom - $c_a_gap;
    } 
  } else if ($v_current >= 81 && $v_current <= 91){
    $number = range(81,91);
    $key = array_search($v_current, $number);
  	$c_col = imagecolorallocate($png_image, 151, 192, 238);
    $c_top = 235.5;
    $c_bottom = 284.5;

    $c_v_gap = 11;

    if ($v_current > 81){
        $c_a_gap = 49 / $c_v_gap;
        $c_a_gap = $c_a_gap * ($key + 1);
        $c_top = $c_top - $c_a_gap;
        $c_bottom = $c_bottom - $c_a_gap;
    } 
  } else if ($v_current >= 69 && $v_current <= 80){
    $number = range(69,80);
    $key = array_search($v_current, $number);
  	$c_col = imagecolorallocate($png_image, 115, 162, 214);
    $c_top = 292.5;
    $c_bottom = 341.5;

    $c_v_gap = 12;

    if ($v_current > 69){
        $c_a_gap = 49 / $c_v_gap;
        $c_a_gap = $c_a_gap * ($key + 1);
        $c_top = $c_top - $c_a_gap;
        $c_bottom = $c_bottom - $c_a_gap;
    } 
  } else if ($v_current >= 55 && $v_current <= 68){
    $number = range(55,68);
    $key = array_search($v_current, $number);
  	$c_col = imagecolorallocate($png_image, 81, 132, 197);
    $c_top = 350.5;
    $c_bottom = 400.5;

    $c_v_gap = 14;

    if ($v_current > 55){
        $c_a_gap = 49 / $c_v_gap;
        $c_a_gap = $c_a_gap * ($key + 1);
        $c_top = $c_top - $c_a_gap;
        $c_bottom = $c_bottom - $c_a_gap;
    }

  } else if ($v_current >= 39 && $v_current <= 54){
    $number = range(39,54);
    $key = array_search($v_current, $number);
  	$c_col = imagecolorallocate($png_image, 193, 193, 193);
    $c_top = 407.5;
    $c_bottom = 455.5;

    $c_v_gap = 15;

    if ($v_current > 39){
        $c_a_gap = 49 / $c_v_gap;
        $c_a_gap = $c_a_gap * ($key + 1);
        $c_top = $c_top - $c_a_gap;
        $c_bottom = $c_bottom - $c_a_gap;
    }

  } else if ($v_current >= 21 && $v_current <= 38){
    $number = range(21,38);
    $key = array_search($v_current, $number);
  	$c_col = imagecolorallocate($png_image, 165, 165, 165);
    $c_top = 463.5;
    $c_bottom = 513.5;

    $c_v_gap = 18;

    if ($v_current > 21){
        $c_a_gap = 49 / $c_v_gap;
        $c_a_gap = $c_a_gap * ($key + 1);
        $c_top = $c_top - $c_a_gap;
        $c_bottom = $c_bottom - $c_a_gap;
    }

  } else if ($v_current >= 1 && $v_current <= 20){
    $number = range(1,20);
    $key = array_search($v_current, $number);
  	$c_col = imagecolorallocate($png_image, 139, 139, 139);
    $c_top = 521.5;
    $c_bottom = 570.5;

    $c_v_gap = 20;

    if ($v_current > 1){
        $c_a_gap = 49 / $c_v_gap;
        $c_a_gap = $c_a_gap * ($key + 1);
        $c_top = $c_top - $c_a_gap;
        $c_bottom = $c_bottom - $c_a_gap;
    }

  }


    $c_poly_points = array( 
    $c_left, $c_bottom - 25, // Point 1 (x, y) 
    $c_left+25, $c_top, // Point 2 (x, y) 
    $c_right, $c_top, // Point 3 (x, y) 
    $c_right, $c_bottom, // Point 4 (x, y) 
    $c_left+25, $c_bottom  // Point 5 (x, y) 
    );


    //////////////////////////////////////////////////////////////

  if ($v_potential >= 92){
    $number = range(92,100);
    $key = array_search($v_potential, $number);
    $p_col = imagecolorallocate($png_image, 205, 226, 255);
    $p_top = 177.5;
    $p_bottom = 226.5;

    $p_v_gap = 9;

    if ($v_potential > 92){
        $p_a_gap = 49 / $p_v_gap;
        $p_a_gap = $p_a_gap * ($key + 1);
        $p_top = $p_top - $p_a_gap;
        $p_bottom = $p_bottom - $p_a_gap;
    } 
  } else if ($v_potential >= 81 && $v_potential <= 91){
    $number = range(81,91);
    $key = array_search($v_potential, $number);
    $p_col = imagecolorallocate($png_image, 151, 192, 238);
    $p_top = 235.5;
    $p_bottom = 284.5;

    $p_v_gap = 11;

    if ($v_potential > 81){
        $p_a_gap = 49 / $p_v_gap;
        $p_a_gap = $p_a_gap * ($key + 1);
        $p_top = $p_top - $p_a_gap;
        $p_bottom = $p_bottom - $p_a_gap;
    } 
  } else if ($v_potential >= 69 && $v_potential <= 80){
    $number = range(69,80);
    $key = array_search($v_potential, $number);
    $p_col = imagecolorallocate($png_image, 115, 162, 214);
    $p_top = 292.5;
    $p_bottom = 341.5;

    $p_v_gap = 12;

    if ($v_potential > 69){
        $p_a_gap = 49 / $p_v_gap;
        $p_a_gap = $p_a_gap * ($key + 1);
        $p_top = $p_top - $p_a_gap;
        $p_bottom = $p_bottom - $p_a_gap;
    } 
  } else if ($v_potential >= 55 && $v_potential <= 68){
    $number = range(55,68);
    $key = array_search($v_potential, $number);
    $p_col = imagecolorallocate($png_image, 81, 132, 197);
    $p_top = 350.5;
    $p_bottom = 400.5;

    $p_v_gap = 14;

    if ($v_potential > 55){
        $p_a_gap = 49 / $p_v_gap;
        $p_a_gap = $p_a_gap * ($key + 1);
        $p_top = $p_top - $p_a_gap;
        $p_bottom = $p_bottom - $p_a_gap;
    }

  } else if ($v_potential >= 39 && $v_potential <= 54){
    $number = range(39,54);
    $key = array_search($v_potential, $number);
    $p_col = imagecolorallocate($png_image, 193, 193, 193);
    $p_top = 407.5;
    $p_bottom = 455.5;

    $p_v_gap = 15;

    if ($v_potential > 39){
        $p_a_gap = 49 / $p_v_gap;
        $p_a_gap = $p_a_gap * ($key + 1);
        $p_top = $p_top - $p_a_gap;
        $p_bottom = $p_bottom - $p_a_gap;
    }

  } else if ($v_potential >= 21 && $v_potential <= 38){
    $number = range(21,38);
    $key = array_search($v_potential, $number);
    $p_col = imagecolorallocate($png_image, 165, 165, 165);
    $p_top = 463.5;
    $p_bottom = 513.5;

    $p_v_gap = 18;

    if ($v_potential > 21){
        $p_a_gap = 49 / $p_v_gap;
        $p_a_gap = $p_a_gap * ($key + 1);
        $p_top = $p_top - $p_a_gap;
        $p_bottom = $p_bottom - $p_a_gap;
    }

  } else if ($v_potential >= 1 && $v_potential <= 20){
    $number = range(1,20);
    $key = array_search($v_potential, $number);
    $p_col = imagecolorallocate($png_image, 139, 139, 139);
    $p_top = 521.5;
    $p_bottom = 570.5;

    $p_v_gap = 20;

    if ($v_potential > 1){
        $p_a_gap = 49 / $p_v_gap;
        $p_a_gap = $p_a_gap * ($key + 1);
        $p_top = $p_top - $p_a_gap;
        $p_bottom = $p_bottom - $p_a_gap;
    }

  }


    $p_poly_points = array( 
        $p_left, $p_bottom - 25, // Point 1 (x, y) 
        $p_left+25, $p_top, // Point 2 (x, y) 
        $p_right, $p_top, // Point 3 (x, y) 
        $p_right, $p_bottom, // Point 4 (x, y) 
        $p_left+25, $p_bottom  // Point 5 (x, y) 
    );


  //imagefilltoborder($png_image, 0, 0, $white, $white);

  //imagefilledrectangle($png_image, 460, 120, 570, 575, $c_col);

  //imagefilledrectangle($png_image, 460, $c_top, 568, $c_bottom, $c_col);  // Current   // SQUARE

  //imagefilledrectangle($png_image, $c_left, $c_top, $c_right, $c_bottom, $c_col);

  //imagefilledrectangle($png_image, $p_left, $p_top, $p_right, $p_bottom, $p_col); // Potential


  imagefilledpolygon($png_image, $c_poly_points, 5, $c_col); // Current 
  imagefilledpolygon($png_image, $p_poly_points, 5, $p_col); // Current 

  
  //imagettftext($png_image, 20, 20, 80, 80, $white, $font, $v_current); 


  $c_txt_left = 18;

  if ($v_current < 100){
    $c_txt_left = 30;
  }
  if ($v_current < 10){
    $c_txt_left = 38;
  }

  $p_txt_left = 18;

  if ($v_potential < 100){
    $p_txt_left = 30;
  }
  if ($v_potential < 10){
    $p_txt_left = 38;
  }

  imagettftext($png_image, 20, 0, $c_left + $c_txt_left, $c_top + 35, $white, $font, $v_current);

  imagettftext($png_image, 20, 0, $p_left + $p_txt_left, $p_top + 35, $white, $font, $v_potential);


  //imagefilledpolygon($png_image, $poly_points, 5, $p_col);      // POLYGON

  imagepng($png_image);
  imagedestroy($png_image);
?>