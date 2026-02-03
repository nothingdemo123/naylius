<?php 


if (!is_dir(getcwd().'/downloaded')) {
    mkdir(getcwd().'/downloaded', 0777, true);
     echo "no";
} else{
	echo "yes";
}

$url = 'https://www.paulleeco.com/images/temp/logo.png';

$arr = explode("/",$url);

$img = getcwd()."/downloaded" . "/" . end($arr);
file_put_contents($img, file_get_contents($url));

?>