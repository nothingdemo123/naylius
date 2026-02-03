 <?php
include_once '../includes/db_connect.php';
include_once '../includes/functions.php';
 
sec_session_start();

if(login_check_super_admin($mysqli) == true) {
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


    
    <body class="config">
<div class="loader-outer" style="display: none;">
    
    <div class="loader">
        &nbsp;
    </div>

</div>



 
        <div id="fouc">
            <nav>
                <div class="navigation">
                <table class="user-header-icon">
                    <tr>
                       <!-- <td>
                        <img src="/naylius/images/icons/user-icon.png"/>
                        </td>
                        <td>
                            Admin
                        </td>
                        <td class="admin-logout">
                             -&nbsp;&nbsp;<a href="/naylius/logout"> Logout </a>
                        </td>-->
                        <td>
                                <a target="_blank" href="/naylius/">
                                    <img class="logo" src="/naylius/images/logo-super-admin.png" />
                                </a>
                        </td>
                    </tr>
                </table>
                <ul>
                    <li><a <?php echo ( basename($_SERVER['PHP_SELF']) == "index.php" ) ? 'class="dashboard-a selected"' : 'class="dashboard-a"'; ?> href="/naylius/config">Dashboard</a></li>
                    <li class="parent"><a <?php echo ( basename($_SERVER['PHP_SELF']) == "account-settings.php" ) ? 'class="acc-settings-a selected"' : 'class="acc-settings-a"'; ?> href="/naylius/config/account-settings.php">Account Settings</a>

                    </li>
                </ul>
                <div class="navCover"></div>
                </div>
            </nav>
            <header class="fixed">
                <img class="menu" src="/naylius/images/icons/menu-admin.png" />
                               <!--             <a href="/naylius/">
                                    <img class="logo" src="/naylius/images/logo-admin.png" />
                                </a>-->
                                <h1></h1>

            <div class="breadcrumb">
                <?php 

                    include_once '../includes/admin-breadcrumb.php';

                ?>
            </div>
            </header>

            <div class="site-wrap">

