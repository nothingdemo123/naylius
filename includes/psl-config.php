<?php
/**
 * These are the database login details
 */  


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
//ini_set('error_reporting', E_STRICT);

define("SITE_URL","http://localhost/naylius/");

define("SITE_DESC", ""); 
define("SITE_TITLE", ""); 

define("SITE_FOOTER", "Naylius McKenzie");

define("SITE_IMG", "/images/logo.png"); 

define("SITE_NAME", "Naylius McKenzie"); 
define("SITE_EMAIL", "enquiries@naylius-mckenzie.co.uk"); 

define("SMTP_EMAIL", "noreply@streeten.com"); 
define("SMTP_PASS", "LH4742xA"); 

define("HOST", "localhost");     // The host you want to connect to.
define("USER", "naylius_db_usr");    // The database username. 
define("PASSWORD", "LH4742xA");    // The database password. 
define("DATABASE", "naylius_db");    // The database name.
 
define("CAN_REGISTER", "any");
define("DEFAULT_ROLE", "member");
 
define("SECURE", FALSE);    // FOR DEVELOPMENT ONLY!!!!
?>