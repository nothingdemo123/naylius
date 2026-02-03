$(document).ready(function () {


function bannerHeight(){
    if ($(window).height() < 650){
        $(".home-header, .bannerimg, .banner-back").css("height", $(window).height() + "px");
    } else{
        $(".home-header, .bannerimg, .banner-back").css("height","650" + "px");
    }
}

bannerHeight();

if ($(".contact-content").length <= 0 && $(".about-p").length <= 0 && $(".property-list").length <= 0 && $(".property-detail").length <= 0){

    $(".site-wrap").addClass("full-content");

    //$(".page-content, .header-text h1").css("max-width", "900px");
}


$(".back-btn").attr("onclick", "javascript:history.go(-1)");


if ($(".property-list").length > 0){
    $(".header-text h1").attr("id", "h1-max-900");
}


$(".faq-toggles li").click(function(){

    var clNm = this.className;
    if (clNm == "faq-toggles-active"){
        $(this).removeClass("faq-toggles-active");
    } else{
        $(this).addClass("faq-toggles-active");
    }
    
    $(this).children("div").slideToggle();
});


$(".post-code-split").each(function(){
    var text = $(this).html();

    $(this).html(text.split(' ')[0]);
});

    
    var home = false;
    //$("header").css("background", "rgba(30, 85, 159, 0.6)");
    
    if ($(".home-header").length > 0){
        home = true;
        
    }
    
        function testheight(){
            $(".testimonals-outer li").css("height","");
            
        var thig = 0;
        
        $(".testimonals-outer li").each(function(){
        
            if ($(this).height() > thig){
                thig = $(this).height();
            }
            
        });
        
        $(".testimonals-outer li").height(thig);
    }
    
    $(".meme").click(function(e){
        var scrollTop     = $(window).scrollTop(),
            elementOffset = $('#about-section').offset().top,
            distance      = (elementOffset - scrollTop);
        
        var cur = $("header").height();
        
        var la = distance;
    });
    
    if ($(".upcoming-events").length > 0 || $(".event-page").length > 0){
        $("body").css("background", "#fff");
    }
    
    
    //$(".event-date span").css({"margin-left":"-" + $(".event-date span").width() / 2 + "px", "margin-top":"-" +$(".event-date span").height() / 2 + "px"});
    
    $(".read-more").click(function(e){
        
        var hidden = $(this).prev(".read-hidden").is(":hidden");
        $(this).prev(".read-hidden").slideToggle();
        if (hidden) {$(this).val("View Less");}
        else{
            $(this).val("Read More");
        }
        
    });
    
    if ($(".banner-back").length > 0){
        
        $(".flexslider").flexslider({
            pauseOnHover: !1,
            controlNav: 1,
            directionNav: 1
        });

            $(".flexslider-test").flexslider({
        pauseOnHover: !1,
        controlNav: !0,
        directionNav: !1
    });
    }
    
    
    $(".services-nav a").click(function(e){
        
        var loc = $(this).attr('id');
        
        $('html, body').animate({
            scrollTop: $('[name="' + loc + '"]').offset().top - 100
        }, 2000);

    });

	if( $(".img-section-list").length ){

	$(".img-section-list a").removeAttr("onclick").removeAttr("rel").click(function(e){
	        e.preventDefault();
	    });
	    
	    // now run fancybox
	    $(".img-section-list a").attr("rel", "gallery01").fancybox({
	             'margin': 0,
	            'padding': 0,
	            'arrows': true,
	            'nextClick': true,
	            'closeBtn': false
	        });
	}
    
    
    $("#services-menu").click(function(e){
        
        if ($(".services-nav").css("display") == "none")
        {
            this.className = "services-expand-close";
        }
        else{
            this.className = "services-expand-open";
        }
        
        $(".services-nav").animate({'width': 'toggle'});
        
    });
    
    function headScrollTrans(){
        
        var el;


        var hhightMax;
        var hhightMin;

        //if ($(window).width() <= 1000)
        //{
			hhightMax = 100;
			hhightMin = 70;
        //}
        //else{
			//hhightMax = 125;
			//hhightMin = 100;
        //}
        
        if (home){
            
            el = "#about-section";
        }
        else{
            
            if ($(".page-content").length > 0){
                
                el = ".page-content";
            }
            else{
                
                el = ".pageContent";
                
            }
        }
        
        
        var scrollTop     = $(window).scrollTop(),
            elementOffset = $(el).offset().top,
            distance      = (elementOffset - scrollTop);
        
        if ($(".scroll-down").length > 0){
            if (distance <= 170){
                $(".scroll-down").fadeOut();
            }
            else if (distance > 170){
                $(".scroll-down").fadeIn();
                
            }
        }
        
        
        
        if($("header").height() > hhightMin && distance <= hhightMax)
        {
            var cur = $("header").height();
            
            var gap = $("header").height() - distance;
            var tot = cur - gap;
            
            if (tot >= hhightMin){
                $("header").css("height", cur - gap + "px");
            }
            else{
                $("header").css("height", hhightMin + "px");
            }
        }
        if ($("header").height() < hhightMax && distance > hhightMin)
        {
            var cur = $("header").height();
            
            var gap = $("header").height() - distance;
            var tot = cur - gap;
            
            if (tot <= hhightMax){
                $("header").css("height", cur - gap + "px");
            }
            else{
                $("header").css("height", hhightMax + "px");
            }
        }
        
        
        if (distance > hhightMin){
            $("header").css("background", "rgba(30, 85, 159, 0.6)");
            
            /*if($(window).width() < 450) {
                $(".logo").css("margin-top", "");
            }*/
        }
        else{
            $("header").css("background", "rgba(30, 85, 159, 0.85)");

            /*if($(window).width() < 450) {
                $(".logo").css("margin-top", "5px");
            }*/
        }


        
        if($(window).width() < 1150) {
            
            $("nav").css("top", $("header").height() + "px");
        }
        else{
            $("nav").css("top", "");
        }


        //$("nav").css("top", $("header").height() + "px");
    }

        var width = $(window).width();
    var height = $(window).height();
    
    $(window).resize(function(){
        
        $("nav").css("top", "");

        textHeight();

        bannerHeight();
        
        if ($(".testimonals-outer").length > 0){
        	//testheight();
        }

        
        if($(this).width() != width){
            $(".services-nav").css("display", "");
            if($(window).width() > 700) {
                $('nav').css('display', '');
                $("body").removeClass("freeze");
                $(".menu").attr("src", "/images/icons/menu.png");
            }
            
            
            $(".parent > ul").css('display', '');
            
            $(".opened").removeClass("opened");
        }
        
        if($(this).height() <= 500){
            $(".home-header").css("height", $(window).height());
            $(".bannerimg").css("height", $(window).height());
            $(".banner-back").css("height", $(window).height());
        }

        if ($(".gallery-item").length > 0){
        	galleryText();
   		}

	if ($(".property-desc-top").length > 0)
    {
        //prodListText();

    }
        
        //backlineHeaders();
    });
    
    /* To avoid FOUC (flash of unstyled content), js class is being added by the code in head. Remove this class from html element now document is ready */
    $('html').removeClass('js'); 
    
    $(".fancybox").fancybox({
        'margin': 0,
        'padding': 0,
        'arrows': true,
        'closeBtn': false,
        'closeClick': true
    });
    
    $(function() {
        FastClick.attach(document.body);
    });
    
    if ($(".studios-outer").length > 0){
        
        
        
        $('#carousel').flexslider({
            animation: "slide",
            controlNav: false,
            animationLoop: false,
            slideshow: false,
            itemWidth: 80,
            itemMargin: 10,
            asNavFor: '#slider'
        });
        
        $('.flexslider1').flexslider({
            animation: "slide",
            controlNav: false,
            animationLoop: false,
            slideshow: false,
            sync: "#carousel"
        });  
        
        $('#carousel2').flexslider({
            animation: "slide",
            controlNav: false,
            animationLoop: false,
            slideshow: false,
            itemWidth: 80,
            itemMargin: 10,
            asNavFor: '#slider2'
        });
        
        $('.flexslider2').flexslider({
            animation: "slide",
            controlNav: false,
            animationLoop: false,
            slideshow: false,
            sync: "#carousel2"
        });  
        
        
        
        
    }
    
    $(".studio-tab").click(function(e){
        
        var loc = $(this).attr('id');
        $(".studio-tab").removeClass("studio-tab-active");
        
        $('.studio').css("display", "none");
        
        $(this).addClass("studio-tab-active");
        $('[name="' + loc + '"]').css("display", "block");
        
    });

    if ($("#properties-outer1").length > 0){
        var $grid = $('#properties-outer').imagesLoaded( function() {
            // init Masonry after all images have loaded
            $grid.masonry({
                itemSelector: '.property-list'
            });
        });
    }
    
    
    if ($('.blog').length > 0)
    {
        /* initialize masonry layout for blog listings page*/
        var $grid = $('#catblogoutput').imagesLoaded( function() {
            // init Masonry after all images have loaded
            $grid.masonry({
                itemSelector: '.post-preview',
                columnWidth: '.blog-post-preview.grid-sizer',
                gutter: '.blog-post-preview.gutter-sizer'
            });
        });
        
        /* initialize masonry layout for stories */
        var $storyGrid = $('.stories-container').imagesLoaded( function() {
            // init Masonry after all images have loaded
            $storyGrid.masonry({
                itemSelector: '.story',
                columnWidth: '.grid-sizer',
                gutter: '.gutter-sizer'
            });
        });   
    }
    

        

    if ($('.testimonals-outer').length > 0)
    {
        
        //testheight();
        	
        
        /* initialize masonry layout for blog listings page*/
       /* var $grid = $('.testimonals-outer').imagesLoaded( function() {
            // init Masonry after all images have loaded
            $grid.masonry({
                itemSelector: '.testimonals-outer li'
            });
        });
        }
*/
}
    
    
    /*****************   NAV   *****************/
    
    $(".menu").click(function(){
        
        var shown = $("nav").is(":hidden");
        
        $("nav").slideToggle();
        
        var img = "/images/icons/menu.png";
        
        if (shown)
        {
            img = "/images/icons/menu-close.png";
        }
        
        $(".menu").attr("src", img);
        if($(window).width() < 700) {
            $("body").toggleClass("freeze");
        }
    });
    
    //$(".home-header").css("height", $(window).height() - $("footer").height());
    //$(".bannerimg").css("height", $(window).height() - $("footer").height());
    
    $(".map-header").css("height", $(window).height() - 200 + "px");
    $(".scroll-down").click(function(e){
        
        var pos;
        
        if ($("#about-section").length > 0){pos = $("#about-section").offset().top;}
        else if ($("#contact-section").length > 0){pos = $("#contact-section").offset().top;}
        var head = $("header").height();
        
        $("html, body").animate({
            scrollTop: pos - head
        },500);
    });
    
    
    $(".map-overlay").click(function(e){
        
        var pos = $("#contact-section").offset().top;
        var head = $("header").height();
        
        $("html, body").animate({
            scrollTop: pos - head
        },500);
    });
    
    
    $(".parent").click(function(e){
        e.stopPropagation();
        
        $(this).children("ul").slideToggle();
        
        
        var backgroundImage = $(this).css("backgroundImage");
        var submenuOpenImage = "submenu.png";
        
        if(backgroundImage.indexOf(submenuOpenImage) != -1) {
            $(this).css("backgroundImage", "url(/naylius/images/icons/submenu-close.png)");
        } else {
            $(this).css("backgroundImage", "url(/naylius/images/icons/submenu.png)");
        }
    });
    
    
    $(".parent").each(function() {
        $(this).append(
            "<div class='toggle-submenu'></div>"
        )
        
    });
    

    
    
    $(window).scroll(function() {
        
        
        //headScrollTrans();	
        
        
        if($(window).scrollTop() == 0) {
            $(".back-to-top").fadeOut();
        }else{
            $(".back-to-top").fadeIn();
        }
        
        
        if ($(".services-nav-outer").length > 0)
        {
            var scrollTop     = $(window).scrollTop(),
                elementOffset = $(".services-nav-outer").offset().top,
                distance      = (elementOffset - scrollTop);
            
            
            if (distance <= 70 && $(window).width() < 700){
                $(".services-nav-outer").css({"position":"fixed", "top":"70px"});
            }
            
            if (scrollTop <= 230){
                $(".services-nav-outer").css({"position":"", "top":""});
                
            }
            
            
        }
    });
    
    
    function backlineHeaders()
    {   
        $( ".backline-section a span" ).each(function() {
            $(this).css({"margin-top":"-" + $(this).height() / 2 + "px", "margin-left":"-" + $(this).width() / 2 + "px"});
        });

        $( ".backline-button" ).each(function() {
            $(this).css({"margin-bottom":"-" + parseFloat($(this).css("height")) / 2 + "px"});
        });
    }
    
    //backlineHeaders();
    
    
    $(".back-to-top").click(function(){
        $("html, body").animate({
            scrollTop: 0
        },500);
    });
    
    
    $(".toggle-submenu").click(function(event){
        if($(window).width() < 850) {
            
            
            
            var la = $(this)[0];
            
            if (la.className == "toggle-submenu"){
                
                $(".opened").each(function() {
                    $(this).removeClass("opened").prev("ul").css("display", '');
                });
                
                $(this).toggleClass("opened").prev("ul").slideToggle().parent("li");
                event.stopPropagation();
            }
            else{
                $(this).toggleClass("opened").prev("ul").slideToggle().parent("li");
                event.stopPropagation();
            }
        }
        
    });
    
    /* To prevent the click event propogating to the parent li, and starting to drop down the child menu
    just before the link is navigated to - you need to stop propogation/bubbling when that link is clicked */
    $(".parent a").click(function(e) {
        e.stopPropagation();
    })
    
    /* Make it so you can single tap on touch device to open dropdown menu without automatically navigating to page */
    /* Adapted from source:   https://snippets.webaware.com.au/snippets/make-css-drop-down-menus-work-on-touch-devices/   */
    var hasTouch = ("ontouchstart" in window);
    
    if (hasTouch && document.querySelectorAll) {
        var i, len, element,
            dropdowns;// = document.querySelectorAll("#myMenu1 li.parent > a, .services-home-section a, .backline-section a");


            var select = "";

            if ($(window).width() >= 700){
                select += "#myMenu1 li.parent > a, ";
            }

            select += ".services-home-section a, .backline-section a";

            dropdowns = document.querySelectorAll(select);
        
        function menuTouch(event) {
            // toggle flag for preventing click for this link
            var i, len, noclick = !(this.dataNoclick);
            
            // reset flag on all links
            for (i = 0, len = dropdowns.length; i < len; ++i) {
                dropdowns[i].dataNoclick = false;
            }
            
            // set new flag value and focus on dropdown menu
            this.dataNoclick = noclick;
            this.focus();
        }
        
        function menuClick(event) {
            // if click isn't wanted, prevent it
            if (this.dataNoclick) {
                event.preventDefault();
            }
        }
        
        for (i = 0, len = dropdowns.length; i < len; ++i) {
            element = dropdowns[i];
            element.dataNoclick = false;
            element.addEventListener("touchstart", menuTouch, false);
            element.addEventListener("click", menuClick, false);
        }
    }	
    
    
   setTimeout(function(){ $("#studio2").css("display", "none");}, 500);
    
    //setTimeout(function(){ backlineHeaders(); }, 500);
    
    
    if($(".home-contact-form").length > 0)
    {
     	$(".cta-outer").css("display", "none");   
    }

    if( $(".property-image-sliders").length ){ // if you're on the current developments page

           


      /*  $('#carousel').flexslider({
            animation: "slide",
            controlNav: false,
            animationLoop: false,
            slideshow: false,
            itemWidth: 120,
            itemMargin: 10,
            asNavFor: '#slider',
            useCSS: false
        });
        
        $('.flexslider').flexslider({
            animation: "fade",
            controlNav: false,
            animationLoop: false,
            slideshow: false,
            sync: "#carousel",
            useCSS: false
        });*/
    }
    
/*
    if($(".number-tag").length > 0)
    {
    	$(".number-tag").each(function(){


    		var le = $(this).html();

    		$(this).html($(this).html().split(" ")[0]);

    	});
    }
*/

    $("#streetViewMapButton").click(function(){
    $("#map_canvas").css("z-index",0);
    $("#standardMapButton").removeClass("active").addClass("inactive");
    $(this).addClass("active").removeClass("inactive");
});
        
    
$("#standardMapButton").click(function(){
    $("#map_canvas").css("z-index",10);
    $("#standardMapButton").addClass("active").removeClass("inactive");
    $("#streetViewMapButton").removeClass("active").addClass("inactive");
});


    $(".head-enquiry").click(function(e){
        if ($(window).width() > 700){
            e.preventDefault();

            $("#overlay").css("display", "");
            $(".register-form-head").css("display", "");
        }
    });

    $(".register-close-head").click(function(){
        
        $("#overlay").css("display", "none");
        $(".register-form-head").css("display", "none");
        
    });



function showViewingForm(){
            $("#overlay").css("display", "");
        $(".register-form").css("display", "");
}


    $(".viewing-btn").click(function(){
        showViewingForm();

        
    });
    
    $(".register-close").click(function(){
        
        $("#overlay").css("display", "none");
        $(".register-form").css("display", "none");
        
    });

    function hideViewingForm(){
        $("#overlay").css("display", "none");
        $(".register-form").css("display", "none");
    }

$(".get-valuation-btn").click(function(){
            $("#overlay").css("display", "");
        $(".valuation-form").css("display", "");
    
     });

    $(".valuation-close").click(function(){
        
        $("#overlay").css("display", "none");
        $(".valuation-form").css("display", "none");
        
    });

function textHeight(){

    if ($('.home-latest-properties .property-desc h2').length > 0)
    {

        $('.home-latest-properties .property-desc h2').css("height", "auto");

        var tallest = 0;

        $('.home-latest-properties .property-desc h2').each(function(){

                var height = $(this).height();

            if ($(this).height() > tallest){
                tallest = $(this).height();
            }
        });

        $('.home-latest-properties .property-desc h2').css("height", tallest);
    }
}

textHeight();

    $(".description-resize-btn").click(function(){



        var hidden = $(".resize-hidden-text").is(":hidden");
        $(".resize-hidden-text").slideToggle();
        if (hidden) {$(this).html("View Less - ");}
        else{
            $(this).html("Read More + ");
        }



    });



if ($(".property-list").length > 0){
        
       /* $(".property-desc > p").each(function(){
            $(this).text($(this).text().substr(0, 175)+'...');
        });

        var lee = $(".property");
        var loo = $(".property-list.grid-sizer");

        /*var $grid1 = $('#property-outer').imagesLoaded( function() {
            // init Masonry after all images have loaded
            $grid1.masonry({
                itemSelector: '.property-list',
                columnWidth: '.property-list.grid-sizer'
            });
        });*/

     /*   var $grid1 = $('#properties-outer').imagesLoaded( function() {
        // init Masonry after all images have loaded
        $grid1.masonry({
            itemSelector: '.property',
            columnWidth: '.property.grid-sizer'
        });
    });*/
    }   

    /*    if ($(".property-features").length > 0){
        

        $(".property-features").each(function(){
            var cnt = 4;
            $(this).children(".number-tag").each(function(){
                if ($(this).html() == "OSP" || $(this).html().toLowerCase() == "no" || $(this).html() == "0"){
                    $(this).parent().remove();

                    cnt = cnt - 1;
                }

            })

            if (cnt < 4)
            {
                 $(".property-features table tr td").css("cssText", "float: none; width: auto !important;");
            }
            
        })

*/




if ($('.floorplan-lnk').attr("href") == ""){
	$('.floorplan-lnk').css('display', 'none');
}

    if ($(".property-features").length > 0){
        var cnt = 4;

        $(".number-tag").each(function(){
            if ($(this).html() == "" || $(this).html().toLowerCase() == "no" || $(this).html() == "0"){
                $(this).parent().remove();

                cnt = cnt - 1;
            }
        })

        if (cnt < 4)
        {
            //
            //$(".property-features table tr td").css("cssText", "float: none; width: auto !important;");
        }
    }



    function galleryText(){
			$(".gallery-item p").css("height", "");

	    		var gheight= 0;

	    	$(".gallery-item p").each(function(){
	    		if ($(this).height() > gheight){
	    			gheight = $(this).height();
	    		}
	    	});

	    	$(".gallery-item p").css("height", gheight + "px");
    	}

    
    if ($(".gallery-item").length > 0)
    {

    	$(".gallery-item a").attr("rel", "gallery01").fancybox({
            'margin': 0,
            'padding': 0,
            'arrows': true,
            'nextClick': true,
            'closeBtn': false
        });

        galleryText();

    	
    }


    function prodListText(){
			
$('.properties-outer').imagesLoaded( function() {

			$(".property").css("height", "");

	    		var pdheight= 0;

	    	$(".property").each(function(){
	    		if ($(this).height() > pdheight){
	    			pdheight = $(this).height();
	    		}
	    	});


	    	pdheight = Math.round(pdheight) + 2;

	    	$(".property").css("height", pdheight + "px");
    	}
    	);
    }

    if ($(".property-desc-top").length > 0)
    {
        //prodListText();

    }


    if ($(".map-wrapper").length > 0){

		var topOfDiv = $('.map').offset().top;
		var bottomOfVisibleWindow = $(window).height();
		$('.map').css('height', bottomOfVisibleWindow - topOfDiv - $("footer").height());

    	
    }


    if ($(".featured-property").length > 0){
    	$(".featured-property").each(function(){

    		if ($(this).html() == "New Instruction"){
    			$(this).css("background", "#523788");
                

    		}
    		else if ($(this).html() == "SSTC"){
                $(this).html("Sold STC");
    			$(this).css("background", "#aa0d0d");
    		}
    		else if ($(this).html() == "Sold"){
    			$(this).css("background", "#aa0d0d");
    		}
    		else if ($(this).html() == "Under Offer"){
    			$(this).css("background", "#523788");
    		}
    		else if ($(this).html() == "Reserved"){
    			$(this).css("background", "#523788");
    		}
            else if ($(this).html() == "Price Amended"){
    			$(this).css("background", "#523788");
    		}
            else if ($(this).html() == "Let"){
                $(this).css("background", "#aa0d0d");
            }
            else if ($(this).html() == "To Let") {
                $(this).css("background", "#523788");
            }
            else if ($(this).html() == "New") {
                $(this).css("background", "#523788");
            }
    		else{
    			//$(this).css("display", "none");
                $(this).css("background", "#523788");

                if ($(window).width() <= 700){
                //$(".property-detail-outer").css("padding","0 1.5em");
                //$(".property-detail .property-desc").css("margin-top","1em");
            }
    		}
    		
    	});
    }
    
});




