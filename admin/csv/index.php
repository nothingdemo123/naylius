<?php 
$file = fopen('vebraproperties_WH.csv', 'r');

$cnt = 1;
while (($line = fgetcsv($file)) !== FALSE) {
  //$line is an array of the csv elements
  if ($cnt == 1){print_r($line); $cnt == 0;}
}
fclose($file);
?>