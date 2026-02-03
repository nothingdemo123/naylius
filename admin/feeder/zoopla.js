var addUpdatePropertyObj = {

    "branch_reference": "35956",
    "category": "", //commercial / residential
    "detailed_description": [
        {
            "text": ""
        }
    ],
    "life_cycle_status": "", //available, under_offer, sold_subject_to_contract, sold, let_agreed, let
    "display_address": "",
    "listing_reference": "", 
    "location": {
        "property_number_or_name": "",
        "street_name": "",
        "town_or_city": "", // *
        "county": "",
        "postal_code": "",
        "country_code": "",
        "coordinates": {
            "latitude": 0,
            "longitude": 0
        }
    },
    "pricing": {
        "transaction_type": "sale", //rent, sale
        "currency_code": "GBP", 
        "price": 0, 
        //"rent_frequency": "per_week" //per_person_per_week, per_week, per_month, per_quarter, per_year
    },
    "property_type": "",
    "content" : [],
    "feature_list": [],
    "total_bedrooms": 0,
    "bathrooms": 0,
    "living_rooms": 0,
    //"shared_accommodation":true,
    "google_street_view" : {
        "coordinates" : {
            "longitude" : 0,
            "latitude" : 0
        },
        "pitch" : 0,
        "heading" : 0
    },

};

$("body").on( "click", "#update-btn", function(event) {


    var branch_reference = "42040";
    var category = "residential";
    var detailed_description = $("#full_description").text().trim();

    var life_cycle_status = "";
    var chosen_status = $("[name='typeofoffer'] option:selected").text();
    switch (chosen_status) {
        case "Available":
            life_cycle_status = "available";
            break;
        case "SSTC":
            life_cycle_status = "sold_subject_to_contract";
            break;
        case "Under Offer":
            life_cycle_status = "under_offer";
            break;
        case "Reserved":
            life_cycle_status = "under_offer";
            break;
        case "Sold":
            life_cycle_status = "sold";
            break;
        case "New Instruction":
            life_cycle_status = "available";
            break;
        case "Price Amended":
            life_cycle_status = "available";
            break;
    }



    var listing_reference = $("[name='referencenumber']").val().trim();
    listing_reference =  listing_reference.toString(); 

    // Location
    var property_number_or_name = "";
    var road_name = $("[name='roadname']").val().trim();
    var address = $("[name='address']").val().trim();
    var prop_name = $("[name='propertyname']").val().trim();
    property_number_or_name = address + ", " + road_name;



    var street_name = $("[name='roadname']").val().trim();
    var locality = "";
    var town_or_city = $("[name='city']").val().trim();
    var county = $("[name='area']").val().trim();
    var postal_code = $("[name='postcode']").val().trim();
    var country_code = "GB-BIR";
    var latitude = $("[name='lat']").val().trim();
    var longitude = $("[name='lng']").val().trim();


    var display_address = street_name + ", " + town_or_city + ", " + $("[name='city']").val().trim();
    //Pricing 
    var transaction_type = "sale";
    var currency_code = "GBP";
    var rent_frequency = "";

    var property_type = "";
    var chosen_property_type = $("[name='propertytype']").text();
    switch (chosen_property_type) {
        case "Flat":
            property_type = "flat";
            break;
        case "Triplex":
            property_type = "maisonette";
            break;
        case "Duplex":
            property_type = "maisonette";
            break;
        case "Maisonette":
            property_type = "maisonette";
            break;
        case "Garden Flat":
            property_type = "flat";
            break;
        case "House":
            property_type = "terraced";
            break;
        case "Town House":
            property_type = "town_house";
            break;
        case "Mews House":
            property_type = "mews";
            break;
        /*case "Canal House Boat":
            property_type = "houseboat";
            break;
        case "Studio":
            property_type = "studio";
            break;*/
    }

    var price_per_month = $("[name='price']").val().trim();
    price_per_month = price_per_month.replace ( /[^\d.]/g, '' ); 
    price_per_month = parseInt(price_per_month);


    var features = [];

    var feature1 = $("[name='feature_1']").val();
    var feature2 = $("[name='feature_2']").val();
    var feature3 = $("[name='feature_3']").val();
    var feature4 = $("[name='feature_4']").val();
    var feature5 = $("[name='feature_5']").val();
    var feature6 = $("[name='feature_6']").val();
    var feature7 = $("[name='feature_7']").val();
    var feature8 = $("[name='feature_8']").val();
    if(feature1 && feature1 != ''){
        features.push(feature1.trim());
    }
    if(feature2 && feature2 != ''){
        features.push(feature2.trim());
    }
    if(feature3 && feature3 != ''){
        features.push(feature3.trim());
    }
    if(feature4 && feature4 != ''){
        features.push(feature4.trim());
    }
    if(feature5 && feature5 != ''){
        features.push(feature5.trim());
    }
    if(feature6 && feature6 != ''){
        features.push(feature6.trim());
    }
    if(feature7 && feature7 != ''){
        features.push(feature7.trim());
    }
    if(feature8 && feature8 != ''){
        features.push(feature8.trim());
    }

    var bedrooms = $("[name='bedrooms']").val().split(' ');
    if (bedrooms == "Studio") {bedrooms = "1";} 
    var bathrooms = $("[name='bathrooms']").val().split(' ');

    var living_rooms = $("[name='receptions']").val().split(' ');

    addUpdatePropertyObj.branch_reference = branch_reference;
    addUpdatePropertyObj.category = category;



    addUpdatePropertyObj.detailed_description[0].text = detailed_description;
    //addUpdatePropertyObj.detailed_description = descriptions;
    addUpdatePropertyObj.life_cycle_status  = life_cycle_status;
    addUpdatePropertyObj.listing_reference  = listing_reference;
    addUpdatePropertyObj.location.property_number_or_name  = property_number_or_name;
    addUpdatePropertyObj.location.street_name  = street_name;
    //addUpdatePropertyObj.location.locality  = locality;
    addUpdatePropertyObj.location.town_or_city  = town_or_city;
    addUpdatePropertyObj.location.county  = county;
    addUpdatePropertyObj.location.postal_code  = postal_code;
    addUpdatePropertyObj.location.country_code  = country_code;
    addUpdatePropertyObj.location.coordinates.latitude  = parseFloat(latitude);
    addUpdatePropertyObj.location.coordinates.longitude  = parseFloat(longitude);
    addUpdatePropertyObj.pricing.transaction_type  = transaction_type;
    addUpdatePropertyObj.pricing.price = price_per_month;
    addUpdatePropertyObj.pricing.currency_code  = currency_code;
    //addUpdatePropertyObj.pricing.rent_frequency  = rent_frequency;
    addUpdatePropertyObj.property_type  = property_type;
    addUpdatePropertyObj.feature_list = features;

    addUpdatePropertyObj.total_bedrooms = parseInt(bedrooms[0]);
    addUpdatePropertyObj.bathrooms = parseInt(bathrooms[0]);
    addUpdatePropertyObj.living_rooms = parseInt(living_rooms[0]);

    addUpdatePropertyObj.google_street_view.coordinates.latitude  = parseFloat(latitude);
    addUpdatePropertyObj.google_street_view.coordinates.longitude  = parseFloat(longitude);

    //addUpdatePropertyObj.administration_fees = "<h1>Tenant Fees</h1><p>Once you have found a property that you would like rent we will put forward the terms of your offer to the Landlord. All offers following agreement of the terms remain Subject to Contract and Satisfactory References, until the signing and dating of the tenancy agreement by both Landlord and Tenant, and the receipt of satisfactory references.</p><p>If your offer is accepted you will be asked to pay a Reservation Fee which is the equivalent to one weeks rent and the Tenancy Set up Fee. The Reservation Fee will be refunded to you at the commencement of the tenancy but not including the Tenancy Set up Fee (by means of deduction from the monies due as stated on the tenant statement) or in the event that the Landlord decides for any reason not to proceed. Should you change your mind about moving into the property, or the tenancy cannot proceed because your references are not forthcoming or prove unsatisfactory, this sum will be retained by Paul Lee &amp; Company.</p><p>After negotiations have been completed and the terms of the tenancy are agreed the following payments will be required:</p><ul> <li>An initial rent payment in advance either calendar monthly or quarterly (based on the calculation of the agreed weekly rent multiplied by 52 weeks and divided by 12 months to equal the calendar monthly rent. The monthly rent if applicable is then multiplied by 3 to equal the quarterly rent)</li> <li>A tenancy deposit equal to six weeks if no pets or equal to eight weeks with pets of the agreed rent, i.e. £400.00 per week multiplied by 6 equals £2,400.00</li> <li>A Tenancy Set up Fee of £85.00, inclusive of VAT charged per Tenant, as a one-time cost for the entire term of the tenancy to include any tenancy renewals. The Tenancy Set up Fee includes the cost of referencing (indentity, immigration and visa confirmation, financial credit checks, obtaining references from current or previous employers /&nbsp; Landlords and any other relevant information to assess affordability) as well as contract negotiation (amending and agreeing terms), arranging the tenancy, the provision of the tenancy agreement, associated tenancy documents and the protection of the tenancy deposit with the TDS (please refer to the Deposit heading in our Tenants Guide). Please note, the tenancy deposit does not form part of the agent&#39;s fees.</li> <li>If the Landlord pays for and supplies you with a professional inventory report at the commencement of the tenancy, the Tenant agrees to then pay for the inventory check out at the end of the tenancy. The current cost for check outs, charged by the inventory company that we use is £102.00 inclusive of VAT for a one bedroom property, £114.00 inclusive of VAT for a two bedroom property, £126.00 inclusive of VAT for a three bedroom property, £180.00 inclusive of VAT for a four bedroom property and £234.00 inclusive of VAT for a five bedroom property.&nbsp; Please note, we do not request an additional agent fee on top of this charge.</li> <li>Please note, if the property we have found you is through another Letting Agent then they will confirm to you their Tenancy Set up Fee and charges.</li></ul><p>The initial monies paid must be in cleared funds, the first payment is payable by bank transfer BACS or CHAPS and thereafter payments should be made by bank standing order. Please note that VAT is charged at the prevailing rate. VAT Reg. No: 719 0206 57.</p><p>Please contact us for clarification on these fees.</p>";

    addUpdatePropertyObj.display_address = display_address;


    //addUpdatePropertyObj.content = media;

    /** CREATE JSON FILE FROM THAT OBJECT **/
    var JSONFile = JSON.stringify(addUpdatePropertyObj);
    
    //console.log(JSONFile);

    var published;
    if( $("#p_enabled").prop('checked') ){
        published = true;
    } else {
        published = false;
    }

    if (published){


        $("#zoopla_string").text(JSONFile);

        /*$.ajax({
            url:'https://www.serverfeed.co.uk/jbass/index.php',
            type:"GET",
            data:{"data":JSONFile},
            crossDomain : true,
            contentType: "application/json; charset=utf-8",
            success:function(res){
                console.log(res);
                console.log("Success from serverfeed.");
            },
            //error:function(xhr, ajaxOptions, thrownError){alert(xhr.responseText);}
        });*/

    } else if (!published){

       /* var removePropertyObj = { "listing_reference": "" };
        removePropertyObj.listing_reference  = listing_reference;


        JSONFile = JSON.stringify(removePropertyObj);

        $.ajax({
            url:'https://www.serverfeed.co.uk/jbass/index.php',
            type:"GET",
            data:{"data":JSONFile},
            crossDomain : true,
            contentType: "application/json; charset=utf-8",
            success:function(res){
                console.log(res);
                console.log("Success from serverfeed.");
            }
            
        });

        */

    }


});