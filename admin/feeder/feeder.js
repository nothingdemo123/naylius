var addUpdatePropertyObj = {
    
    "network":{
        "network_id": 9206
    },
    "branch":{
        "branch_id": 91324,
        "channel": 2,
        "overseas": false
    },
    "property":{
        "agent_ref": "PROP_1",
        "published": true,
        "property_type": 7,
        "status": 1,
        "address":{
            "house_name_number": "33",
            "address_2": "",
            "address_3": "",
            "address_4": "",
            "town": "",
            "postcode_1": "",
            "postcode_2": "",
            "display_address": "",
            "latitude": 0,
            "longitude": 0,
            "pov_latitude": 0,
            "pov_longitude": 0,
            "pov_pitch": 0,
            "pov_heading": 0,
            "pov_zoom": 0
        },
        "price_information":{
            "price": 0,
            "rent_frequency": 52
        },
        "details":{
            "summary": "",
            "description": "",
            "features": [],
            "bedrooms": 2,
            "bathrooms": 2,
            "reception_rooms": 1,
            "parking": [],
            "outside_space": [],
            "year_built": 0,
            "internal_area": 0,
            "internal_area_unit": 1,
            "land_area": 0,
            "land_area_unit": 1,
            "floors": 1,
            "entrance_floor": 1,
            "condition": 1,
            "accessibility": [],
            "heating": [],
            "furnished_type": 1,
            "pets_allowed": false,
            "smokers_considered": false,
            "housing_benefit_considered": false,
            "sharers_considered": false,
            "burglar_alarm": false,
            "washing_machine": false,
            "dishwasher": false,
            "all_bills_inc": false,
            "water_bill_inc": false,
            "gas_bill_inc": false,
            "electricity_bill_inc": false,
            "tv_licence_inc": false,
            "sat_cable_tv_bill_inc": false,
            "internet_bill_inc": false,
            "rooms": []
        },
        "media": [],
        "principal": {
            "principal_email_address": "principal@rightmove.co.uk",
            "auto_email_when_live": false,
            "auto_email_updates": false
        }
    }
};

/*** STANDARD JAVASCRIPT ***/
//var button = document.getElementById("ctl00_cp_btnSubmit");
//var content = document.getElementById("content");
//button.addEventListener("click", function() {
//  console.log(greeting + "I will now send this update to Rightmove.");
//}, false);


/*** NOTES ***/
// property type - defaulting to 0 (unspecified) for property types that aren't available from Rightmove
// type of offer - not sure what the rightmove equivalent is




/*** JQUERY VERSION ***/

var network_id = 4062;
var branch_id = 91324;
var channel = 2;

/** UPDATING AN EXISTING PROPERTY **/
$( "#content"  ).on( "click", "#ctl00_cp_btnSubmit", function( event ) {
    
    /* Reference Number */  
    //var agent_ref = 'PROP_4'; 
    var agent_ref =  $("#ctl00_cp_cat93523cat263388cat1").val();
    
    agent_ref =  agent_ref.toString(); 
    /* Enabled / Disabled */ 
    var published;
    if( $("#ctl00_cp_chkEnabled").prop('checked') ){
        published = true;
    } else {
        published = false;
    }
    
    /* Property Type */  
    var chosen_property_type = $("#ctl00_cp_cat93523cat268542cat5 option:selected").text();
    var property_type;
    switch (chosen_property_type) {
        case "Flat":
            property_type = 8;
            break;
        case "Triplex":
            property_type = 59;
            break;
        case "Duplex":
            property_type = 56;
            break;
        case "Maisonette":
            property_type = 11;
            break;
        case "Garden Flat":
            property_type = 0;
            break;
        case "House":
            property_type = 26;
            break;
        case "Town House":
            property_type = 22;
            break;
        case "Mews House":
            property_type = 5;
            break;
        case "Canal House Boat":
            property_type = 0;
            break;
        case "Studio":
            property_type = 9;
            break;
    }
    
    /* Property Type */  
    var chosen_status = $("#ctl00_cp_cat93523cat263395cat5 option:selected").text();
    var status;
    switch (chosen_status) {
        case "To Let":
            status = 1;
            break;
        case "New":
            status = 1;
            break;
        case "Under Offer":
            status = 4;
            break;
        case "Let":
            status = 6;
            break;
    }
    
    /* Address and Road Name */ 
    var road_name = $("#ctl00_cp_cat93523cat265721cat1").val();
    var address = $("#ctl00_cp_cat93523cat263387cat1").val();
    var prop_name = $("#ctl00_cp_cat93523cat263385cat1").val();
    var house_name_number = address + ", " + road_name;
    var features = [];

    /* Area */
    var town = $("#ctl00_cp_cat93523cat265719cat1").val();
    var feature1 = $("#ctl00_cp_cat93523cat268535cat1").val();
    var feature2 = $("#ctl00_cp_cat93523cat268536cat1").val();
    var feature3 = $("#ctl00_cp_cat93523cat268537cat1").val();
    var feature4 = $("#ctl00_cp_cat93523cat268538cat1").val();
    var feature5 = $("#ctl00_cp_cat93523cat268539cat1").val();
    if(feature1 && feature1 != ''){
        features.push(feature1);
    }
    if(feature2 && feature2 != ''){
        features.push(feature2);
    }
    if(feature3 && feature3 != ''){
        features.push(feature3);
    }
    if(feature4 && feature4 != ''){
        features.push(feature4);
    }
    if(feature5 && feature5 != ''){
        features.push(feature5);
    }
    /* Postcode */
    var price_per_month = $("#ctl00_cp_cat93523cat268550cat1").val();
    price_per_month = price_per_month.replace ( /[^\d.]/g, '' ); 
    price_per_month = parseInt(price_per_month);
    var full_postcode = $("#ctl00_cp_cat93523cat265720cat1").val();
    var headline = $("#ctl00_cp_cat93523cat263384cat1").val();
    headline = headline+','+full_postcode;
    var address_to_display = road_name+", "+town+", "+full_postcode;
    var postcode_split = full_postcode.split(" ", 2);
    var postcode_1 = postcode_split[0];
    var postcode_2 = postcode_split[1];
    // var administration_fee =  $("#ctl00_cp_cat153086cat41cat9").text();
    //var administration_fee =  $("#ctl00_cp_cat93523cat268543cat9").text();
    //console.log(administration_fee);
    var description =    $("#ctl00_cp_cat93523cat265726cat9").text();
    //var description =    $("#ctl00_cp_cat93523cat268553cat1").val();


    var summary =    $("#ctl00_cp_cat93523cat263390cat9").text();
    var bedrooms = $("#ctl00_cp_cat93523cat265759cat5").val().split(' ');
    if (bedrooms == "Studio") {bedrooms = "1";} 
    var bathrooms = $("#ctl00_cp_cat93523cat265760cat5").val().split(' ');
    var reception_rooms = $("#ctl00_cp_cat93523cat265762cat5").val().split(' ');
    var price = $("#ctl00_cp_cat93523cat267993cat2").val();
    var media = [];
    var lat = $("#ctl00_cp_cat93523cat268540cat1").val();
    var lng = $("#ctl00_cp_cat93523cat268541cat1").val();
    var furnished_type = $("#ctl00_cp_cat93523cat268551cat5").val();
    if(furnished_type == 'Unfurnished'){
        furnished_type = 2;
    }else if(furnished_type == 'Furnished'){
        furnished_type = 0;
    }else if(furnished_type == 'Part Furnished'){
        furnished_type = 1;
    }
    if($("#ctl00_cp_cat93523cat263399cat8").val() != ''){
         var media1 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat263399cat8").val(),
                "caption":"Image"
            };
        media.push(media1);    

    }
    if($("#ctl00_cp_cat93523cat263400cat8").val() != ''){
         var media2 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat263400cat8").val(),
                "caption":"image"
            };
        media.push(media2);    

    }
    if($("#ctl00_cp_cat93523cat263401cat8").val() != ''){
         var media3 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat263401cat8").val(),
                "caption":"image"
            };
        media.push(media3);    

    }
    if($("#ctl00_cp_cat93523cat263402cat8").val() != ''){
         var media4 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat263402cat8").val(),
                "caption":"image"
            };
        media.push(media4);    

    }
    if($("#ctl00_cp_cat93523cat263403cat8").val() != ''){
         var media5 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat263403cat8").val(),
                "caption":"image"
            };
        media.push(media5);    

    }
    if($("#ctl00_cp_cat93523cat263404cat8").val() != ''){
         var media6 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat263404cat8").val(),
                "caption":"image"
            };
        media.push(media6);    

    }
    if($("#ctl00_cp_cat93523cat263405cat8").val() != ''){
         var media7 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat263405cat8").val(),
                "caption":"image"
            };
        media.push(media7);    

    }
    if($("#ctl00_cp_cat93523cat263406cat8").val() != ''){
         var media8 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat263406cat8").val(),
                "caption":"image"
            };
        media.push(media8);    

    }
    if($("#ctl00_cp_cat93523cat263407cat8").val() != ''){
         var media9 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat263407cat8").val(),
                "caption":"image"
            };
        media.push(media9);    

    }
    if($("#ctl00_cp_cat93523cat263408cat8").val() != ''){
         var media10 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat263408cat8").val(),
                "caption":"image"
            };
        media.push(media10);    

    }
    if($("#ctl00_cp_cat93523cat263409cat8").val() != ''){
         var media11 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat263409cat8").val(),
                "caption":"image"
            };
        media.push(media11);    

    }



    if($("#ctl00_cp_cat93523cat268544cat8").val() != ''){
         var media12 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat268544cat8").val(),
                "caption":"image"
            };
        media.push(media12);    

    }
    if($("#ctl00_cp_cat93523cat268545cat8").val() != ''){
         var media13 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat268545cat8").val(),
                "caption":"image"
            };
        media.push(media13);    

    }
    if($("#ctl00_cp_cat93523cat268546cat8").val() != ''){
         var media14 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat268546cat8").val(),
                "caption":"image"
            };
        media.push(media14);    

    }
    if($("#ctl00_cp_cat93523cat268547cat8").val() != ''){
         var media15 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat268547cat8").val(),
                "caption":"image"
            };
        media.push(media15);    

    }
    if($("#ctl00_cp_cat93523cat268548cat8").val() != ''){
         var media16 = {
                "media_type":1,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat268548cat8").val(),
                "caption":"image"
            };
        media.push(media16);    

    }

    if($("#ctl00_cp_cat93523cat267028cat8").val() != ''){
         var Mfloorplan = {
                "media_type":2,
                "media_url":'http://www.paulleeco.com/images/property/'+$("#ctl00_cp_cat93523cat267028cat8").val(),
                "caption":"FloorPlan"
            };
        media.push(Mfloorplan);    

    }
    var prop_url = $("#ctl00_cp_SlugEditor1_FullUrlLabel").html();

    //! *   '   (         :            +                     


    //description = description.replace("!", "").replace("*", "").replace("'", "").replace("(", "").replace(")", "").replace(";", "").replace(":", "").replace("@", "")
    //.replace("&", "").replace("=", "").replace("+", "").replace("$", "").replace(",", "").replace("/", "").replace("?", "").replace("#", "").replace("[", "").replace("]", "");


    /* Set Network */
    addUpdatePropertyObj.network.network_id = network_id;
    
    /* Branch Details Setting */
    addUpdatePropertyObj.branch.branch_id = branch_id;
    addUpdatePropertyObj.branch.channel = channel;
    addUpdatePropertyObj.branch.overseas = false;
    /* Property Details Setting */
    addUpdatePropertyObj.property.agent_ref = agent_ref;
    addUpdatePropertyObj.property.published = published;
    addUpdatePropertyObj.property.property_type = property_type;
    addUpdatePropertyObj.property.status = status;
    addUpdatePropertyObj.property.address.house_name_number = address_to_display;
    addUpdatePropertyObj.property.address.town = town;
    addUpdatePropertyObj.property.address.postcode_1 = postcode_1;
    addUpdatePropertyObj.property.address.postcode_2 = postcode_2;
    addUpdatePropertyObj.property.address.latitude = lat;
    addUpdatePropertyObj.property.address.longitude = lng;
    addUpdatePropertyObj.property.address.display_address = address_to_display;
    addUpdatePropertyObj.property.details.summary = summary;
    addUpdatePropertyObj.property.details.description = description;
    addUpdatePropertyObj.property.details.furnished_type = furnished_type;
    addUpdatePropertyObj.property.details.features = features;
    addUpdatePropertyObj.property.details.bedrooms = parseInt(bedrooms[0]);
    addUpdatePropertyObj.property.details.bathrooms = parseInt(bathrooms[0]);
    addUpdatePropertyObj.property.details.reception_rooms = parseInt(reception_rooms[0]);
    //addUpdatePropertyObj.property.price_information.administration_fee = administration_fee;
    addUpdatePropertyObj.property.price_information.price = price;

    addUpdatePropertyObj.property.media = media;


    /** CREATE JSON FILE FROM THAT OBJECT **/
    var JSONFile = JSON.stringify(addUpdatePropertyObj);
    
    //console.log(JSONFile);
    var origin   = window.location.origin;

    $.ajax({
        url: origin + '/admin/feeder/feeder-send.php',
        type:"GET",
        data:{"data":JSONFile},
        crossDomain : true,
        contentType: "application/json; charset=utf-8",
        success:function(res){
            console.log(res);
            console.log("Success from serverfeed.");
        }
    });

});


/** ADDING A NEW PROPERTY **/
$( "#content" ).on( "click", "#ctl00_cp_btnSubmitAndAdd", function( event ) {
    
    console.log("Sending new property to Rightmove...");
    
});


/** DELETING A PROPERTY **/
$( "#content" ).on( "click", "#ctl00_cp_btnDeleteItem", function( event ) {
    
    console.log("Deleting property from Rightmove...");
    
});

