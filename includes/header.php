<?php
$cookie_name = "user";
$cookie_value = "John Doe";
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
$_COOKIE['cookie_name'] = $cookie_value;
?>

<?php 
    include_once 'includes/db_connect.php';
    include_once 'includes/functions.php';

    //session_start(); //start session

    sec_session_start();

    /*$_SESSION['user_id'] = 
    $_COOKIE["user_id"];
    $_SESSION['login_string'] = $_COOKIE["login_string"];
    $_SESSION['username'] = $_COOKIE["username"];*/
    //$_SESSION['products'] = $_COOKIE["products"];

?>

<?php
    $title = "";
    $meta_description = "";
    $content = "";

    $social_title = "";
    $social_description = "";
    $social_image = "";


    $page_name = "/" . basename($_SERVER['PHP_SELF']);


    if (isset($_GET['product_name'])){
        $publication_name = mysqli_real_escape_string($mysqli, $_GET['product_name']);

        $result = $mysqli->query("select * FROM property_listings WHERE item_url = '".$publication_name."'");
    } else{
        $result = $mysqli->query("select * FROM web_pages WHERE link = '" . $page_name . "'");
    }
    $page = mysqli_fetch_array($result);

    if($page){

        $listing_type = "";


        $page_url = $_SERVER['REQUEST_URI'];

        if (isset($_GET['product_name'])){

            $title = $page['propertyname'];
            $meta_description = $page['intro_description'];
            //$content = $page['content'];

            if ($page['meta_title'] != ""){
                $title = $page['meta_title'];
            }

            $social_title = $title;
            $social_description = $page['intro_description'];
            $social_image = $page['image_1'];

            $listing_type = $page['listing_type'];

            $page_url = "property-listings/" . $publication_name;

        } else{

            $title = $page['title'];
            $meta_description = $page['meta_description'];
            $content = $page['content'];

            $meta_title = $page['meta_title'];

            $social_title = $page['social_title'];
            $social_description = $page['social_description'];
            $social_image = $page['social_image'];


            $page_url = str_replace("/", "", $page_url);

        }

        /*if ($title == ""){
            $title = SITE_TITLE;
        }  
        if ($meta_description == ""){
            $meta_description = SITE_DESC;
        }
        if ($social_title == ""){
            $social_title = $title;
        }
        if ($social_description == ""){
            $social_description = $meta_description;
        }
        if ($social_image == ""){
            $social_image = SITE_IMG;
        }*/
    }

        if ($title == ""){
            $page_name = str_replace("/","",$page_name);
            $page_name = str_replace("-"," ",$page_name);
            $page_name = str_replace(".php","",$page_name);
            $title = ucwords(strtolower($page_name));
        }  
        if ($meta_description == ""){
            $meta_description = SITE_DESC;
        }
        if ($social_title == ""){
            $social_title = $title;
        }
        if ($social_description == ""){
            $social_description = $meta_description;
        }
        if ($social_image == ""){
            $social_image = SITE_IMG;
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

        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />

        <?php $cano =  SITE_URL . str_replace(".php","",basename($_SERVER['PHP_SELF']));
            $cano =  str_replace("index","",$cano);


            if ($listing_type != ""){
                $cano =  SITE_URL . "property-listings/" . $publication_name; 
            }

         ?>

        <link rel="canonical" href="<?php echo $cano; ?>" />

<?php if ($meta_title == "") { ?>
    <title><?php echo $title; ?></title>
<?php }  else { ?>
    <title><?php echo $meta_title; ?></title>
<?php } ?>

        
        <meta name="description" content="<?php echo $meta_description; ?>">
        <meta property="fb:app_id" content="1033375353520197" />
        <meta property="og:locale" content="en_GB" />
        <meta property="og:type" content="article" />
        <meta property="og:title" content="<?php echo $social_title; ?>" />
        <meta property="og:description" content="<?php echo $meta_description; ?>">
        <meta property="og:url" content="<?php echo SITE_URL .  $page_url; ?>" />
        <meta property="og:site_name" content="<?php echo SITE_NAME; ?>" />
        <meta property="og:image" content="<?php echo SITE_URL .  ltrim($social_image, "/"); ?>" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="<?php echo $social_title; ?>" />
        <meta name="twitter:description" content="<?php echo $social_description; ?>" />
        <meta name="twitter:image" content="<?php echo SITE_URL .  ltrim($social_image, "/"); ?>" />


       <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.0/jquery.min.js"></script>

<style type="text/css">
    .js #fouc {display: none;}
</style>
<script type="text/javascript">
      document.documentElement.className = 'js';
    console.log("Adding .js class to html element");
</script>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0 maximum-scale=1.0">
<!--<script src="https://use.typekit.net/dsz5fve.js"></script>-->
<script>try{Typekit.load({ async: true });}catch(e){}</script>
<link rel="icon" type="image/png" href="/naylius/images/icons/favicon-icon.png" />


<!--
<link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Mitr:600|Syncopate" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Damion" rel="stylesheet">
-->
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i" rel="stylesheet">
<link rel="stylesheet" href="/naylius/stylesheets/css-reset-min.css" type="text/css" />


<script type="text/JavaScript" src="/naylius/javascript/forms.js"></script>
<script type="text/JavaScript" src="/naylius/javascript/sha512.js"></script>


<!--<link rel="stylesheet/less" type="text/css" href="/naylius/stylesheets/style.less" />
<script src="//cdnjs.cloudflare.com/ajax/libs/less.js/2.5.0/less.min.js"></script>-->

 <link rel="stylesheet" type="text/css" href="/naylius/stylesheets/flexslider.css">

<link rel="stylesheet" href="/naylius/stylesheets/style1.css" type="text/css" />
<link rel="stylesheet" href="/naylius/stylesheets/jquery.fancybox.css" type="text/css" media="screen" />

<link href="https://fonts.googleapis.com/css?family=Alex+Brush" rel="stylesheet">
<script src='https://www.google.com/recaptcha/api.js'></script>

<script type="text/javascript" async="" src="https://www.google-analytics.com/analytics.js"></script><script type="text/javascript">
                                    (function (i, s, o, g, r, a, m) {
                                        i['GoogleAnalyticsObject'] = r; i[r] = i[r] || function () {
                                            (i[r].q = i[r].q || []).push(arguments)
                                        }, i[r].l = 1 * new Date(); a = s.createElement(o),
                                        m = s.getElementsByTagName(o)[0]; a.async = 1; a.src = g; m.parentNode.insertBefore(a, m)
                                    })(window, document, 'script', 'https://www.google-analytics.com/analytics.js', 'ga');

                                    ga('create', 'UA-113150840-1', 'auto');
                                    ga('send', 'pageview'); 
                                    </script>


    </head>
    <body>
        <div id="fouc">
            <div class="site-wrap">
                <header>
    <div class="head-inner">



        <a class="logo-a" href="/naylius/">
            <img alt="Naylius Mckenzie Logo" title="Naylius Mckenzie Logo" class="logo" src="/naylius/images/logo.png" />
        </a>
        <table class="phone-head" style="">
            <tbody>
            <tr>
                <td style="vertical-align: middle;">
                    <a href="tel:02072842266"><img alt="Phone Icon" title="Phone Icon" style="height:30px; width:30px;" src="/naylius/images/icons/phone.png"></a>
                </td>
                <td style="vertical-align: middle;">
                    <a href="tel:02072842266"><span style="font-size: 20pt;">0207 284 2266&nbsp;</span></a>
                </td>

                </tr>

                            <tr>
                <td style="vertical-align: middle;">
                    <a class="head-enquiry" href="mailto:enquiries@naylius-mckenzie.co.uk"><img alt="Email Icon" title="Email Icon" style="height:30px; width:30px;" src="/naylius/images/icons/email-white.png"></a>
                </td>
                <td style="vertical-align: middle;">
                    <a class="head-enquiry" href="mailto:enquiries@naylius-mckenzie.co.uk"><span style="font-size: 9pt;">enquiries@naylius-mckenzie.co.uk&nbsp;</span></a>
                </td>

                </tr>

            </tbody></table>
        
        <!--<img class="head-contact" onclick="window.location.href='/naylius/contact'" src="/naylius/images/icons/contact-img_1.png" />-->
        <img class="menu" alt="Menu Icon" title="Menu Icon" src="/naylius/images/icons/menu.png" />
        <nav>
            <div id="myMenu1">
                <ul id="myMenu1List">
           <?php generate_menu($mysqli); ?>
           </ul>
           </div>

        </nav>


    </div>
</header>


<?php if ($title != "Home" && !isset($_GET['product_name'])) { ?>
<div class="services-header">
    <div class="header-text">
            <h1><?php echo $title; ?></h1>
    </div>
</div>
<?php } ?>
