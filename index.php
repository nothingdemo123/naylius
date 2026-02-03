<?php include 'includes/header.php';?>

<?php
	$page_name = "/" . basename($_SERVER['PHP_SELF']);
	$result = $mysqli->query("select * FROM web_pages WHERE link = '" . $page_name . "'");
	$page = mysqli_fetch_array($result);

	if($page){
		$title = $page['title'];
		$meta_description = $page['meta_description'];
		$content = $page['content'];

        if ($page['meta_title'] != ""){
            $title = $page['meta_title'];
        }

        $social_title = $page['social_title'];
        $social_description = $page['social_description'];
        $social_image = $page['social_image'];
	}
?>

<head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title><?php echo $title . " | " . SITE_NAME; ?></title>
        <meta name="description" content="<?php echo $meta_description; ?>">

    
        <meta name="og:locale" content="en_GB" />
        <meta name="og:type" content="article" />
        <meta name="og:title" content="<?php echo $social_title; ?>" />
        <meta name="og:url" content="<?php echo $_SERVER['REQUEST_URI']; ?>" />
        <meta name="og:site_name" content="<?php echo SITE_NAME; ?>" />
        <meta name="og:image" content="<?php echo SITE_URL .  $social_image; ?>" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="<?php echo $social_title; ?>" />
        <meta name="twitter:description" content="<?php echo $social_description; ?>" />
        <meta name="twitter:image" content="<?php echo SITE_URL .  $social_image; ?>" />

       
</head>


<div class="banner-back" style="">

        <div class="banner-container">

            <div class="flexslider banner slider1">
                <ul class="slides">
                    
<li class="bannerimg" style="background:url(/naylius/images/slideshow/banner-1.jpg); background-size:cover; background-position:center; position: relative;">
    <div class="banner-text">
        <div class="home-header-text">
        <h3>Specialists in Residential Sales and Lettings within Belsize Park</h3>
<h2>Naylius McKenzie is a leading estate agent providing a comprehensive service to our customers</h2>
<p class="cta">

<input class="home-btn index-btn-middle" value="Sales" id="catwebformbutton" onclick="window.location.href='/naylius/property-for-sale'" style="display: inline-block;" type="submit">
<input class="home-btn index-btn-middle" value="Lettings" id="catwebformbutton" onclick="window.location.href='/naylius/property-to-let'" style="display: inline-block;" type="submit">
</p>
        </div>
    </div>
</li>

<li class="bannerimg" style="background:url(/naylius/images/slideshow/banner-2.jpg); background-size:cover; background-position:center; position: relative;">
    <div class="banner-text">
        <div class="home-header-text">
        <h3>Specialists in Residential Sales and Lettings within Belsize Park</h3>
<h2>Naylius McKenzie is a leading estate agent providing a comprehensive service to our customers</h2>
<p class="cta">

<input class="home-btn index-btn-middle" value="Sales" id="catwebformbutton" onclick="window.location.href='/naylius/property-for-sale'" style="display: inline-block;" type="submit">
<input class="home-btn index-btn-middle" value="Lettings" id="catwebformbutton" onclick="window.location.href='/naylius/property-to-let'" style="display: inline-block;" type="submit">
</p>
        </div>
    </div>
</li>

<li class="bannerimg" style="background:url(/naylius/images/slideshow/banner-3.jpg); background-size:cover; background-position:center; position: relative;">
    <div class="banner-text">
        <div class="home-header-text">
        <h3>Specialists in Residential Sales and Lettings within Belsize Park</h3>
<h2>Naylius McKenzie is a leading estate agent providing a comprehensive service to our customers</h2>
<p class="cta">

<input class="home-btn index-btn-middle" value="Sales" id="catwebformbutton" onclick="window.location.href='/naylius/property-for-sale'" style="display: inline-block;" type="submit">
<input class="home-btn index-btn-middle" value="Lettings" id="catwebformbutton" onclick="window.location.href='/naylius/property-to-let'" style="display: inline-block;" type="submit">
</p>
        </div>
    </div>
</li>

<li class="bannerimg" style="background:url(/naylius/images/slideshow/banner-4.jpg); background-size:cover; background-position:center; position: relative;">
    <div class="banner-text">
        <div class="home-header-text">
        <h3>Specialists in Residential Sales and Lettings within Belsize Park</h3>
<h2>Naylius McKenzie is a leading estate agent providing a comprehensive service to our customers</h2>
<p class="cta">

<input class="home-btn index-btn-middle" value="Sales" id="catwebformbutton" onclick="window.location.href='/naylius/property-for-sale'" style="display: inline-block;" type="submit">
<input class="home-btn index-btn-middle" value="Lettings" id="catwebformbutton" onclick="window.location.href='/naylius/property-to-let'" style="display: inline-block;" type="submit">
</p>
        </div>
    </div>
</li>

<li class="bannerimg" style="background:url(/naylius/images/slideshow/banner-5.jpg); background-size:cover; background-position:center; position: relative;">
    <div class="banner-text">
        <div class="home-header-text">
        <h3>Specialists in Residential Sales and Lettings within Belsize Park</h3>
<h2>Naylius McKenzie is a leading estate agent providing a comprehensive service to our customers</h2>
<p class="cta">

<input class="home-btn index-btn-middle" value="Sales" id="catwebformbutton" onclick="window.location.href='/naylius/property-for-sale'" style="display: inline-block;" type="submit">
<input class="home-btn index-btn-middle" value="Lettings" id="catwebformbutton" onclick="window.location.href='/naylius/property-to-let'" style="display: inline-block;" type="submit">
</p>
        </div>
    </div>
</li>

<li class="bannerimg" style="background:url(/naylius/images/slideshow/banner-6.jpg); background-size:cover; background-position:center; position: relative;">
    <div class="banner-text">
        <div class="home-header-text">
        <h3>Specialists in Residential Sales and Lettings within Belsize Park</h3>
<h2>Naylius McKenzie is a leading estate agent providing a comprehensive service to our customers</h2>
<p class="cta">

<input class="home-btn index-btn-middle" value="Sales" id="catwebformbutton" onclick="window.location.href='/naylius/property-for-sale'" style="display: inline-block;" type="submit">
<input class="home-btn index-btn-middle" value="Lettings" id="catwebformbutton" onclick="window.location.href='/naylius/property-to-let'" style="display: inline-block;" type="submit">
</p>
        </div>
    </div>
</li>

<li class="bannerimg" style="background:url(/naylius/images/slideshow/banner-7.jpg); background-size:cover; background-position:center; position: relative;">
    <div class="banner-text">
        <div class="home-header-text">
        <h3>Specialists in Residential Sales and Lettings within Belsize Park</h3>
<h2>Naylius McKenzie is a leading estate agent providing a comprehensive service to our customers</h2>
<p class="cta">

<input class="home-btn index-btn-middle" value="Sales" id="catwebformbutton" onclick="window.location.href='/naylius/property-for-sale'" style="display: inline-block;" type="submit">
<input class="home-btn index-btn-middle" value="Lettings" id="catwebformbutton" onclick="window.location.href='/naylius/property-to-let'" style="display: inline-block;" type="submit">
</p>
        </div>
    </div>
</li>


                    
                </ul>
            </div>
                
        </div>
<img class="scroll-down" src="/naylius/images/icons/scroll-down.png">
</div>



<script type="text/javascript" src="/naylius/javascript/jquery.fancybox.pack.js"></script>
<script src="https://npmcdn.com/imagesloaded@4.1/imagesloaded.pkgd.min.js"></script>
<script src="https://npmcdn.com/masonry-layout@4.0/dist/masonry.pkgd.min.js"></script>
<script src="/naylius/javascript/jquery.flexslider-min.js"></script>

 

</div>

<div class="home-property-sec">

<a href="/naylius/property-for-sale">
    <img src="/naylius/images/home-for-sale.jpg">
    <div class="home-prop-text">
        <table>
            <tr>
                <td>
                    <h3>Sales</h3>
                </td>
                <td>
                    <input class="home-btn index-btn-middle" value="View" id="catwebformbutton" onclick="window.location.href='/naylius/property-for-sale'" type="submit">
                </td>
            </tr>
        </table>
    </div>
</a>

<a href="/naylius/property-to-let">
    <img src="/naylius/images/home-for-rent.jpg">
    <div class="home-prop-text">
            <table>
            <tr>
                <td>
                    <h3>Lettings</h3>
                </td>
                <td>
        <input class="home-btn index-btn-middle" value="View" id="catwebformbutton" onclick="window.location.href='/naylius/property-to-let'" type="submit">
                        </td>
            </tr>
        </table>
    </div>
</a>

</div>


<div class="page-content home-content">



	<?php echo $content; ?> 
</div>


<img src="/naylius/images/BPA_Landscape_Large.png" style="max-width: 700px; width: 90%; margin:0 auto; display: block; margin-bottom: 4em;" />


<div class="home-test-sec">

<div class="hm-test-itm">
    <img src="/naylius/images/icons/test-icon.png">
    <p><strong>Great Service</strong><p>
    <p>We have used Naylius McKenzie to let and manage our property and they provide a great service. The agency is extremely prompt and deal with issues in a seamless manner. They are highly recommended.<p>
    <p>By G</p>
</div>

<div class="hm-test-itm">
    <img src="/naylius/images/icons/test-icon.png">
    <p><strong>Simply Outstanding</strong><p>
    <p>My late mother-in-law had a small flat in Belsize Park that was let to numerous tenants over a 10 year period through Frank at Naylius McKenzie. Thanks to Frank’s efficiency not a single days’ rent was lost during that period and each tenancy changeover was seamless.<p>
    <p>By Colin Potter</p>
</div>

<div class="hm-test-itm">
    <img src="/naylius/images/icons/test-icon.png">
    <p><strong>Very Happy</strong><p>
    <p>I am very happy with Naylius Mckenzie because nothing seems too much trouble to their staff – not just in finding suitable tenants and checking references; but with a smile they attend to the small matters too; getting a locksmith or a cleaner etc.<p>
    <p>By Rita</p>
</div>

</div>




    
<?php include 'includes/footer.php';?>
    
           






