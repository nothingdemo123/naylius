<?php
//include_once 'functions.php';
unset($_COOKIE['user_id']);
unset($_COOKIE['login_string']);
unset($_COOKIE['username']);
unset($_COOKIE['user_level']);
   

session_name('sec_session_id');

session_regenerate_id();
session_start();
session_unset();
$_SESSION = array();
session_destroy();

header('Location: ../login.php');
?>