<?php


        $sec = "";

        if(strpos($_SERVER['PHP_SELF'], 'admin') !== false)
        {
          $sec = "/admin";
        }        
        if(strpos($_SERVER['PHP_SELF'], 'author') !== false)
        {
          $sec = "/author";
        }
        if(strpos($_SERVER['PHP_SELF'], 'printer') !== false)
        {
          $sec = "/printer";
        }
        if(strpos($_SERVER['PHP_SELF'], 'customer') !== false)
        {
          $sec = "/customer";
        }


        if ( basename($_SERVER['PHP_SELF']) == "index.php" ){
                                echo "<span>Dashboard</span>";
                        }
        if (basename($_SERVER['PHP_SELF']) == "page-management.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span>Page Management</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "web-page.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span><a href='$sec/page-management.php'>Page Management</a></span> <span>&nbsp;>&nbsp;</span> <span>Web Page</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "user-management.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span>User Management</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "memberships.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span><a href='$sec/user-management.php'>User Management</a></span> <span>&nbsp;>&nbsp;</span> <span>Author Memberships</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "user.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span><a href='$sec/user-management.php'>User Management</a></span> <span>&nbsp;>&nbsp;</span> <span>User</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "properties.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span>Properties</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "property.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span><a href='$sec/properties.php'>Properties</a></span> <span>&nbsp;>&nbsp;</span> <span>Property</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "genre-management.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span>Genre Management</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "genre-page.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span><a href='$sec/genre-management.php'>Genre Management</a></span> <span>&nbsp;>&nbsp;</span> <span>Genre</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "order-management.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span>Order Management</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "order.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span><a href='$sec/order-management.php'>Order Management</a></span> <span>&nbsp;>&nbsp;</span> <span>Order</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "price-management.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span>Price Management</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "account-settings.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span>Account Settings</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "delivery-address.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span><a href='$sec/account-settings.php'>Account Settings</a></span> <span>&nbsp;>&nbsp;</span> <span>Delivery Address</span>";
        }
        if (basename($_SERVER['PHP_SELF']) == "membership-settings.php"){
                echo "<span><a href='$sec'>Dashboard</a></span> <span>&nbsp;>&nbsp;</span> <span>Membership</span>";
        }
?>