 <?php
include_once '../includes/db_connect.php';
include_once '../includes/functions.php';
 
sec_session_start();

if(login_check_admin($mysqli) == true) {
    // Add your protected page content here!

} else { 
        log_out_all();
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <style type="text/css">
            .js #fouc {display: none;}
        </style>
        <script type="text/javascript">
              document.documentElement.className = 'js';
            console.log("Adding .js class to html element");
        </script>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0 maximum-scale=1.0">
        <link rel="icon" type="image/png" href="/naylius/images/icons/favicon.png" />
        <link rel="shortcut icon" type="image/x-icon" href="/naylius/images/icons/favicon.ico" />
        <link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Mitr:600|Syncopate" rel="stylesheet">
        <link rel="stylesheet" href="/naylius/stylesheets/css-reset-min.css" type="text/css" />

        <link rel="stylesheet/less" type="text/css" href="/naylius/admin/stylesheets/style.less" />
        <script src="//cdnjs.cloudflare.com/ajax/libs/less.js/2.5.0/less.min.js"></script>
        <!--<link rel="stylesheet" href="/naylius/stylesheets/style.css" type="text/css" />-->
        <script src="https://code.jquery.com/jquery-3.0.0.min.js"></script>
    </head>
    
    <body>
 <!--       <div id="loader"></div>-->
        <div id="fouc">
            <nav>
                <div class="navigation">
                <ul>
                    <li><a <?php echo basename($_SERVER['PHP_SELF']);  echo ( basename($_SERVER['PHP_SELF']) == "index.php" ) ? 'class="selected"' : 'class="nonono"'; ?> href="/naylius/admin">Dashboard123</a></li>
                    <li><a href="/naylius/admin/page-management.php">Page Management</a></li>
                    <li><a href="/naylius/admin/user-management.php">User Management</a></li>
                    <li><a href="/naylius/admin/publications.php">Publications Management</a></li>
                    <li><a href="/naylius/admin/genre-management.php">Category / Genre Management</a></li>
                    <li><a href="/naylius/admin/order-management.php">Order Management</a></li>
                    <li><a href="/naylius/admin/price-management.php">Price Management</a></li>
                    <li class="parent"><a href="/naylius/admin/account-settings.php">Account Settings</a>
                    <img src="/naylius/images/icons/submenu.png" class="forwardArrow">
                        <ul class="parentmenuInactive">
                            <li><a href="/naylius/admin">Test</a></li>
                            <li><a href="/naylius/admin">Test</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="navCover"></div>
                </div>
            </nav>
            <header class="fixed">
                <img class="menu" src="/naylius/images/icons/menu.png" />
                                            <a href="/naylius/">
                                    <img class="logo" src="/naylius/images/logo.png" />
                                </a>
            </header>
            <div class="site-wrap">
