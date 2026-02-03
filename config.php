<?php 

require_once("mysql.php");


if(!strstr($_SERVER['REQUEST_URI'],"admin"))
{
    session_cache_limiter('private_no_expire'); // must go before session start
}
session_start();
//error_reporting(0);
error_reporting(E_ALL ^ E_NOTICE);


//ini_set('display_errors',1);
ini_set('display_errors', 'On');
ob_start();
define("SITE_URL","http://localhost/naylius/");
define("ADMIN_URL","http://localhost/naylius/admin/");

define("SITE_PATH",$_SERVER['DOCUMENT_ROOT']."/",true);
define("ADMIN_PATH",$_SERVER['DOCUMENT_ROOT']."/admin/",true);
 

define("SITE_NAME","Pay Per Chapter");



/*
$dbHost = "localhost"; 

$dbName = "ppc";

$dbUser = "streeten";

$dbPass = "zYqGVXAXa8C5Fs";



require_once(ADMIN_PATH."includes/db.class.php");
	//require_once(ADMIN_PATH."include/functions.php");
//require_once(SITE_PATH."include/functions.php");

$db = new Database();


*/
?>