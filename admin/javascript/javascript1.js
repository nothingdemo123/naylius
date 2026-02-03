var abc = 0; 
var abcd = 0; 

var prop_list;
//var re_list;

$(document).ready(function () {

    if ($("#search").length > 0){
        prop_list = $("#" + $("#search").attr("data-link") + " tr");
        //re_list = $("#" + $("#search").attr("data-link") + " tr");
    }

    $("#search").keyup(function(){

        var re_list = prop_list;

        var search_term = $(this).val().toLowerCase().trim();

        if (search_term.length > 0){

            var edList = [];

            $.each(re_list, function( i, l ){
                if (i > 0){
                    var la = re_list[i].children[2].children[1].innerHTML.toLowerCase();
                    var ijx = la.indexOf(search_term);

                    if (la.indexOf(search_term) >= 0){
                        //delete re_list[i];
                        edList.push(re_list[i]);
                    }
                } else{
                    edList.push(re_list[i]);
                }
            });
            $("#" + $("#search").attr("data-link") + " tbody").html(edList);
        } else{
            var old = "<tbody>" + prop_list + "</tbody>";

            $("#" + $("#search").attr("data-link") + " tbody").html(prop_list);
        }

    });


    if ($(".parentmenuInactive .selected").parent().parent().hasClass("parentmenuInactive")){
        
        $(".parentmenuInactive .selected").parent().parent().addClass("parentmenuActive");

        $(".parentmenuInactive .selected").parent().parent().parent().children("img").attr("src","/images/icons/submenu-close.png");
        $(".parentmenuInactive .selected").parent().parent().removeClass("parentmenuInactive");
    }

    $(".show-side-menu").click(function(){
        $(".side-menu").attr("style","width:300px !important; box-shadow: 1px 1px 20px 6px #adadad;");
        $(".show-side-menu").css("display", "none");
    });
    $(".side-menu-close").click(function(){
        $(".side-menu").attr("style","");
        $(".show-side-menu").css("display", "");
    });

$("input[name = 'update']").click(function(){
    $(".loader-outer").css("display", "");
});


function disableSortable(){
    if ($(window).width() <= 750 && $('.sorted_table').length > 0){
        $(".tr-sortable").addClass("tr-sortable1");
        $(".tr-sortable").removeClass("tr-sortable");
    }
}

disableSortable();

$(window).resize(function(){
    
    disableSortable();

});


if ($('.sorted_table').length > 0){
    // Sortable rows



var group = $(".sorted_table").sortable({
          containerSelector: 'table',
      itemPath: '> tbody',
      itemSelector: '.tr-sortable',
      placeholder: '<tr class="placeholder"></tr>',
      group: 'sorted_table',
      delay: 0,
      onDrop: function ($item, container, _super) {
        var data = group.sortable("serialize").get();

        var jsonString = JSON.stringify(data);

        $('.ajax-output').load( "/admin/properties-code.php", {"save_order": "1", "prop_items": data});


        console.log(jsonString);
        _super($item, container);
      }
});


}

if ($('.pictures').length > 0){
var group = $("ol.pictures").sortable({
  placeholder: '<li class="placeholder"></li>',
  group: 'pictures',
  delay: 0,
  onDrop: function ($item, container, _super) {
    var data = group.sortable("serialize").get();

    var jsonString = JSON.stringify(data, null, ' ');

    $('#serialize_output2').text(jsonString);
    _super($item, container);

    orderPictures();
  }
});
}


//To add new input file field dynamically, on click of "Add More Files" button below function will be executed
    $('#add_more').click(function() {
        $(this).before($("<div/>", {id: 'filediv'}).fadeIn('slow').append(
                $("<input/>", {name: 'file[]', type: 'file', id: 'file'}),        
                $("")
                ));
    });

//following function will executes on change event of file input to select different file   
$('body').on('change', '#file', function(){
            if (this.files && this.files[0]) {
                 abc += 1; //increementing global variable by 1
                
                var z = abc - 1;
                var x = $(this).parent().find('#previewimg' + z).remove();
                $(this).before("<div id='abcd"+ abc +"' class='abcd'><img id='previewimg" + abc + "' src=''/></div>");
               
                var reader1 = new FileReader();
                reader1.onload = imageIsLoaded;
                reader1.readAsDataURL(this.files[0]);
               
                $(this).hide();
                $("#abcd"+ abc).append($("<img/>", {id: 'img', src: '/admin/images/icons/cross.png', alt: 'delete', class: 'delete-cross'}).click(function() {
                $(this).parent().parent().remove();
                }));
            }
        });

//To preview image     
    function imageIsLoaded(e) {
        $('#previewimg' + abc).attr('src', e.target.result);
    };

$('body').on('change', '#file1234', function(){
    if (this.files.length > 0) {
         var i; 
         for (i = 0; i < this.files.length; i++){
            abc += 1;
            //if (!file.type.match('image')) continue;

            var z = abc - 1;
            //var x = $(this).parent().find('#previewimg' + z).remove();
            $(".pictures").append("<div id='abcd"+ abc +"' class='abcd'><img id='previewimg" + abc + "' src=''/></div>");
            
            var reader = new FileReader();
                //reader.onload = imageIsLoaded;
                reader.onload = function (ev) {
                    $('#previewimg' + abc).attr('src', ev.target.result);
                }
                reader.readAsDataURL(this.files[i]);

/*

            $("#abcd"+ abc).append($("<img/>", {id: 'img', src: '/admin/images/icons/cross.png', alt: 'delete', class: 'delete-cross'}).click(function() {
                $(this).parent().remove();
            }));

            */
         }
    }
});




$('body').on('change', '#file-fp', function(event){
    //Check File API support
    if (window.File && window.FileList && window.FileReader) {

        if (this.files.length > 0) {
            var files = event.target.files; //FileList object
            var output = document.getElementById("floorplan");

            for (var i = 0; i < files.length; i++) {
                abc += 1;
                var file = files[i];
                //Only pics
                if (!file.type.match('image')) continue;

                var picReader = new FileReader();
                picReader.addEventListener("load", function (event) {
                    var picFile = event.target;
                    var div = document.createElement("li");
                    div.id = "abcde1";
                    div.className = "abcde";

                    var cross = document.createElement("img");
                    cross.id = "img";
                    cross.src = "/admin/images/icons/cross.png";
                    cross.alt = "delete";
                    cross.title = "delete";
                    cross.className = "delete-cross";


                    var input = document.createElement("input");
                    input.type = "hidden";
                    input.className = "image-text";
                    input.name = "floor_plan";
                    //input.value = picFile.result;


                    /* NEW RESIZE CODE */

                    var width = 1024;
                    var height = 683;

                    const img = new Image();
                    img.src = picFile.result;

                    var url = event.target.result;

                    img.onload = () => {
                        //const elem = document.createElement('canvas');
                        //const ctx = elem.getContext('2d');

                        //width = img.width;
                        //height = img.height;

                        //ctx.drawImage(img, 0, 0, width, height);
                        //url = ctx.canvas.toDataURL('image/jpeg');
                        div.innerHTML = "<img class='thumbnail' src='" + url + "'" + "title='" + file.name + "'/>";

                        input.value = url;

                        $(div).append(cross);

                        $("#floorplan").html("");

                        $(div).append(input);

                        output.insertBefore(div, null);

                       
                    },
                    picReader.onerror = error => console.log(error);

                });
                //Read the image
                picReader.readAsDataURL(file);
            }
            /*var divd = document.createElement("li");
            divd.className = "placeholder";
            output.insertBefore(divd, null);*/

        } else{
            console.log("Please select one or more images");
        }
    } else {
        console.log("Your browser does not support File API");
    }
});


$('body').on('change', '#window-fp', function(event){
    //Check File API support
    if (window.File && window.FileList && window.FileReader) {

        if (this.files.length > 0) {
            var files = event.target.files; //FileList object
            var output = document.getElementById("windowcard");

            for (var i = 0; i < files.length; i++) {
                abc += 1;
                var file = files[i];
                //Only pics
                if (!file.type.match('image')) continue;

                var picReader = new FileReader();
                picReader.addEventListener("load", function (event) {
                    var picFile = event.target;
                    var div = document.createElement("li");
                    div.id = "abcdee1";
                    div.className = "abcdee";

                    var cross = document.createElement("img");
                    cross.id = "img";
                    cross.src = "/admin/images/icons/cross.png";
                    cross.alt = "delete";
                    cross.title = "delete";
                    cross.className = "delete-cross";


                    var input = document.createElement("input");
                    input.type = "hidden";
                    input.className = "image-text";
                    input.name = "window_card";
                    //input.value = picFile.result;


                    /* NEW RESIZE CODE */

                    var width = 2500;
                    var height = 1518;

                    const img = new Image();
                    img.src = picFile.result;

                    var url = event.target.result;

                    img.onload = () => {
                      const elem = document.createElement('canvas');
                      elem.width = width;
                        elem.height = height;
                        const ctx = elem.getContext('2d');
                        var xStart   = 0,
                          yStart   = 0,
                          aspectRadio,
                          newWidth,
                          newHeight;


                        


                        aspectRadio = img.height / img.width;

                          if(img.height < img.width) {
                             //horizontal
                             aspectRadio = img.width / img.height;
                             newHeight   = height,
                             newWidth    = aspectRadio * height;
                             xStart      = -(newWidth - width) / 2;
                          } else {
                             //vertical
                             newWidth  = width,
                             newHeight = aspectRadio * width;
                             yStart    = -(newHeight - height) / 2;
                          }
                        
                        // img.width and img.height will give the original dimensions
                        //ctx.drawImage(img, 0, 0, width, height);
                        //ctx.drawImage(img, 0, 0, img.width, img.height, 0, 0, width, height);

                        var quality = 1;

                        var hRatio = elem.width / img.width;
                        var vRatio = elem.height / img.height;
                        var ratio  = Math.min ( hRatio, vRatio );

                        //ctx.drawImage(img, xStart, yStart, newWidth, newHeight);

                        //ctx.drawImage(img, 0,0, img.width, img.height, 0,0,img.width*ratio, img.height*ratio);

                        var canvas = ctx.canvas ;
                        var hRatio = canvas.width  / img.width    ;
                        var vRatio =  canvas.height / img.height  ;
                        var ratio  = Math.max ( hRatio, vRatio );
                        var centerShift_x = ( canvas.width - img.width*ratio ) / 2;
                        var centerShift_y = ( canvas.height - img.height*ratio ) / 2;  
                        ctx.clearRect(0,0,canvas.width, canvas.height);
                        ctx.drawImage(img, 0,0, img.width, img.height,
                                          centerShift_x,centerShift_y,img.width*ratio, img.height*ratio);

                        url = ctx.canvas.toDataURL('image/jpeg', quality);
                        div.innerHTML = "<img class='thumbnail' src='" + url + "'" + "title='" + file.name + "'/>";

                        input.value = url;

                        $(div).append(cross);

                        $("#windowcard").html("");

                        $(div).append(input);

                        output.insertBefore(div, null);

                       
                    },
                    picReader.onerror = error => console.log(error);

                });
                //Read the image
                picReader.readAsDataURL(file);
            }
            /*var divd = document.createElement("li");
            divd.className = "placeholder";
            output.insertBefore(divd, null);*/

        } else{
            console.log("Please select one or more images");
        }
    } else {
        console.log("Your browser does not support File API");
    }
});


function orderPictures(){

	var cnt = 0;

	$(".abcd").each(function(){
		cnt += 1;
		$(this).attr("id", "abcd" + cnt);
		$(this).attr("data-order", cnt);

        if ($(this).has( "input" )){
            $(this).children( "input" ).attr("name", "image_" + cnt);
        }
	});
}

$('body').on('click', '.delete-cross', function(event){
    $(this).parent().remove();
    orderPictures();
});

$('body').on('change', '#file123', function(event){
    //Check File API support
    if (window.File && window.FileList && window.FileReader) {

    	if (this.files.length > 0) {
	        var files = event.target.files; //FileList object
	        var output = document.getElementById("pictures");

	        for (var i = 0; i < files.length; i++) {
	        	abc += 1;
	            var file = files[i];

                var FileSize = file.size;




                
	            //Only pics
	            if (!file.type.match('image')) continue;

	            var picReader = new FileReader();
	            picReader.addEventListener("load", function (event) {
	                var picFile = event.target;
	                var div = document.createElement("li");
	                div.id = "abcd" + abc;
	                div.className = "abcd";

                    var cross = document.createElement("img");
                    cross.id = "img";
                    cross.src = "/admin/images/icons/cross.png";
                    cross.alt = "delete";
                    cross.title = "delete";
                    cross.className = "delete-cross";


                    var input = document.createElement("input");
                    input.type = "hidden";
                    input.className = "image-text";
                    //input.value = picFile.result;


                    var sizeErr = document.createElement("div");
                    sizeErr.className = "img-upload-error";
                    


                    /* NEW RESIZE CODE */

                    const width = 1024;
                    const height = 683;

                    const img = new Image();
                    img.src = picFile.result;

                    var url = "";

                    img.onload = () => {
                        const elem = document.createElement('canvas');
                        const ctx = elem.getContext('2d');
                        var xStart   = 0,
                          yStart   = 0,
                          aspectRadio,
                          newWidth,
                          newHeight;


                        elem.width = width;
                        elem.height = height;


                        aspectRadio = img.height / img.width;

                          if(img.height < img.width) {
                             //horizontal
                             aspectRadio = img.width / img.height;
                             newHeight   = height,
                             newWidth    = aspectRadio * height;
                             xStart      = -(newWidth - width) / 2;
                          } else {
                             //vertical
                             newWidth  = width,
                             newHeight = aspectRadio * width;
                             yStart    = -(newHeight - height) / 2;
                          }
                        
                        // img.width and img.height will give the original dimensions
                        //ctx.drawImage(img, 0, 0, width, height);
                        //ctx.drawImage(img, 0, 0, img.width, img.height, 0, 0, width, height);

                        var quality = 0.7;

                        ctx.drawImage(img, xStart, yStart, newWidth, newHeight);
                        url = ctx.canvas.toDataURL('image/jpeg', quality);
                        div.innerHTML = "<img class='thumbnail' src='" + url + "'" + "title='" + file.name + "'/>";

                        var passSize = false;

                        //if (event.loaded <= 256000){
                            passSize = true;
                        //} 

                        var itmCnt = $(".abcd").length;

                        if (!passSize || itmCnt > 16){

                            var errHTML = "<h2>ERROR</h2>";

                            if (!passSize) {
                                errHTML += "<p>This image file size is too large. Please remove and upload a new image.</p>";
                            }

                            if (itmCnt > 16){
                                errHTML += "<p>Maximum number of images been uploaded.</p>";
                            }

                            sizeErr.innerHTML = errHTML;
                            div.append(sizeErr);
                        } 

                        $(div).append(cross);

                        if (passSize && itmCnt <= 16) {
                            input.value = url;
                            $(div).append(input);
                        }

                        output.insertBefore(div, null);

                        orderPictures();
                    },
                    picReader.onerror = error => console.log(error);

	            });
	            //Read the image
	            picReader.readAsDataURL(file);
	        }
	        /*var divd = document.createElement("li");
			divd.className = "placeholder";
			output.insertBefore(divd, null);*/

    	} else{
    		console.log("Please select one or more images");
    	}
    } else {
        console.log("Your browser does not support File API");
    }
});


    $('#upload').click(function(e) {
        var name = $(":file").val();
        if (!name)
        {
            alert("First Image Must Be Selected");
            e.preventDefault();
        }
    });



    if ($(".success").length > 0 || $(".error").length > 0){

            var rtnMsgSuc = $(".success").parent("td").html();
            var rtnMsgErr = $(".error").parent("td").html();

            $(".success").parent("td").css("display", "none");
            $(".error").parent("td").css("display", "none");


            var rtnHtml = "<div class='msg-pop-up'>";

            var closeclass= "";


            if(rtnMsgErr != undefined){
                rtnHtml += "" + rtnMsgErr.replace("ERROR: ", "<span>Error</span>") + "";

                closeclass= "close-error";
            }
            if(rtnMsgErr == undefined && rtnMsgSuc != undefined){
                rtnHtml += "" + rtnMsgSuc.replace("SUCCESS: ", "<span>Success</span>") + "";

                closeclass= "close-success";
            }


            rtnHtml += "<a class='close-msg-pop-up "+ closeclass +"'>OK</a>";

            rtnHtml += "</div>";

            

            $("body").prepend("<div class='page-overlay'></div>");
            $("body").prepend(rtnHtml);

    }


 $(".close-msg-pop-up").click(function(){

    $(".msg-pop-up").remove();
    $(".page-overlay").remove();

 });



    var ic = "";

    var lalala = $(".selected").css("background-image");
    if ($(".selected").css("background-image") != undefined){
        ic = $(".selected").css("background-image").replace("url(", "").replace(")", "");


        ic  = '<img src='+ic+' class="header-icon" />';
    }

    $("header h1").html(ic + $(".page-content h1").html().replace("Admin: ", "").replace("Author: ", "").replace("Customer: ", "").replace("Printer: ", "") + "<a class='logout' title='Logout' href='/naylius/logout'></a>");


    $('html').removeClass('js');



    

    $(".add-new-chapter").click(function(e){
        e.preventDefault();
        $(".edit-chapter").css("display", "none");
        $(".view-chapter").css("display", "block");
        
        $(".add-chapter-btn").css("display", "none");
        $(".add-chapter").css("display", "table-row");
    });

    $(".edit-chapter-btn").click(function(e){
        e.preventDefault();
        $(".edit-chapter").css("display", "none");
        $(".view-chapter").css("display", "block");
        //$(this).closest("form").css("border", "2px solid pink");
        $(this).closest("form").find(".edit-chapter").css("display", "block");
        $(this).closest("form").find(".view-chapter").css("display", "none");

        $(".add-chapter-btn").css("display", "table-row");
        $(".add-chapter").css("display", "none");
    });

    $(".close-chapter-btn").click(function(e){
        e.preventDefault();
        //$(this).closest("form").css("border", "2px solid pink");
        $(".edit-chapter").css("display", "none");
        $(".view-chapter").css("display", "block");

                $(".add-chapter-btn").css("display", "table-row");
        $(".add-chapter").css("display", "none");
    });






    function e() {
        $(".backToTop").toggleClass(
            "slideRightForBackToTop"), $(
            ".site-wrap, header").toggleClass(
            "slideRight"), $(".navCover").toggleClass(
            "slideRight"), $("#logo").toggleClass(
            "slideLeft"), $("body, #fouc").toggleClass(
            "preventScroll"), $("#fouc").addClass(
            "fullScreen"), $(".navigation").toggleClass(
            "allowScroll"), window.setTimeout(
            function() {
                $("header button").toggleClass(
                    "slideLeft")
            }, 250), o = 1 == o ? !1 : !0
    }

    $(".menu").click(e);
    var o = !1;


    $(".forwardArrow, .forwardArrowText").click(function(e) {

            e.preventDefault();
        //e.preventDefault(), 
            var cla = $(this).siblings("ul").first();
            
            var cl = cla[0].className;
            
            $(this).siblings("ul").first().removeClass(cl);

            $(".forwardArrow").parent().removeClass("ad-open");
            
            if (cl == "parentmenuInactive"){
                
                $(".parentmenuActive").each(function() {
                    $(this).removeClass("parentmenuActive");
                    $(this).addClass("parentmenuInactive");
                    $(this).parent().children(".forwardArrow").attr("src", "/images/icons/submenu.png");
                });
        
                $(".forwardArrow").parent().removeClass("ad-open");
                $(this).parent().addClass("ad-open");
                $(this).parent().children("img").attr("src", "/images/icons/submenu-close.png");
                $(this).siblings("ul").first().addClass("parentmenuActive");
            }
            else {$(this).siblings("ul").first().addClass("parentmenuInactive"); $(this).parent().children("img").attr("src", "/images/icons/submenu.png");}
        
        
    });
     $(".backArrow").click(function(e) {
        

            
            
    });
    $(".parentmenuInactive").each(function() {
                
        var pi = $(this).children(".selected");
                
        if (pi.length == 1){
            $(this).removeClass("parentmenuInactive");
            $(this).addClass("parentmenuActive");
            return;
        }
                
    });


    $(".drop-down-btn").click(function(){
        $(".drop-down-btn").children("img").attr("src", "/admin/images/icons/drop-down-thk.png"); 



        if($(this).parent().parent().parent().find(".sub-page").css('display') == 'none'){
            $(".drop-down-btn").parent().parent().parent().find(".sub-page").css("display", "none");
            $(this).children("img").attr("src", "/admin/images/icons/drop-down-thk-up.png");
            $(this).parent().parent().parent().find(".sub-page").slideToggle();
        }else{
            $(".drop-down-btn").parent().parent().parent().find(".sub-page").css("display", "none");
            $(this).children("img").attr("src", "/admin/images/icons/drop-down-thk.png"); 
        }

        


        
        
    });


});