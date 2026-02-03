
function ValidatePropertyEnable(form){

}

function ValidatePropertySendFeeder(form){
    var cont = true;
    var txt = "";

    var el = document.getElementById("full_description_tiny");
    var el1 = document.getElementById("feature-table");


    form.referencenumber.classList.remove("field-error");
    el.classList.remove("field-error");
    form.typeofoffer.classList.remove("field-error");
    form.roadname.classList.remove("field-error");
    form.address.classList.remove("field-error");
    form.area.classList.remove("field-error");
    form.city.classList.remove("field-error");
    form.postcode.classList.remove("field-error");
    form.lat.classList.remove("field-error");
    form.lng.classList.remove("field-error");
    form.price.classList.remove("field-error");
    form.propertytype.classList.remove("field-error");
    //el1.classList.remove("field-error");
    form.bedrooms.classList.remove("field-error");
    form.bathrooms.classList.remove("field-error");
    form.receptions.classList.remove("field-error");

    if (form.referencenumber.value == "" || form.full_description.value == "" || form.typeofoffer.value == "" || 
        form.roadname.value ==  "" || form.address.value == "" || form.area.value == "" || form.city.value == "" || form.postcode.value == "" || form.lat.value == "" || form.lng.value == "" || 
        form.price.value == "" || form.propertytype.value == "" || (form.feature_1.value == "" && form.feature_2.value == "" && form.feature_3.value == "" && form.feature_4.value == "" && form.feature_5.value == "" 
            && form.feature_6.value == "" && form.feature_7.value == "" && form.feature_8.value == "") || form.bedrooms.value == "" || form.bathrooms.value == "" || form.receptions.value == ""){
        txt += 'You must provide all the requested details: \n';
        cont = false;
    }


    if (form.referencenumber.value == ''){
        txt += ' - Reference Number. \n'; 
        cont = false;
        form.referencenumber.classList.add("field-error");
    }

    if (form.full_description.value == ''){
        txt += ' - Description. \n'; 
        cont = false;

        
        el.classList.add("field-error");
    }

    if (form.typeofoffer.value == ''){
        txt += ' - Status. \n'; 
        cont = false;
        form.typeofoffer.classList.add("field-error");
    }

    if (form.roadname.value == ''){
        txt += ' - Road Name. \n'; 
        cont = false;
        form.roadname.classList.add("field-error");
    }

    if (form.address.value == ''){
        txt += ' - Address. \n'; 
        cont = false;
        form.address.classList.add("field-error");
    }

    if (form.area.value == ''){
        txt += ' - Area. \n'; 
        cont = false;
        form.area.classList.add("field-error");
    }

    if (form.city.value == ''){
        txt += ' - City. \n'; 
        cont = false;
        form.city.classList.add("field-error");
    }

    if (form.postcode.value == ''){
        txt += ' - Postcode. \n'; 
        cont = false;
        form.postcode.classList.add("field-error");
    }

    if (form.lat.value == ''){
        txt += ' - Lat. \n'; 
        cont = false;
        form.lat.classList.add("field-error");
    }

    if (form.lng.value == ''){
        txt += ' - Long. \n'; 
        cont = false;
        form.lng.classList.add("field-error");
    }

    if (form.price.value == '' || parseFloat(form.price.value) <= 0){
        txt += ' - Price. \n'; 
        cont = false;
        form.price.classList.add("field-error");
    }

    if (form.propertytype.value == ''){
        txt += ' - Property Type. \n'; 
        cont = false;
        form.propertytype.classList.add("field-error");
    }
/*
    if (form.feature_1.value == '' && form.feature_2.value == '' && form.feature_3.value == ''  && form.feature_4.value == ''  && form.feature_5.value == '' && form.feature_6.value == ''  && form.feature_7.value == ''  && form.feature_8.value == '' ){
        txt += ' - One or more features. \n'; 
        cont = false;

        
        el1.classList.add("field-error");     
    }
*/

    if (form.bedrooms.value == ''){
        txt += ' - Bedrooms. \n'; 
        cont = false;
        form.bedrooms.classList.add("field-error");
    }

    if (form.bathrooms.value == ''){
        txt += ' - Bathrooms. \n'; 
        cont = false;
        form.bathrooms.classList.add("field-error");
    }

    if (form.receptions.value == ''){
        txt += ' - Receptions. \n'; 
        cont = false;
        form.receptions.classList.add("field-error");
    }



    if (txt != ''){
        alert(txt);
    }


    return cont;
}



function ValidatePublication(form, title, category, genre, intro, desc){

    var cont = true;

    var txt = "";

    title.classList.remove("field-error");
    category.classList.remove("field-error");
    genre.classList.remove("field-error");
    intro.classList.remove("field-error");
    desc.classList.remove("field-error");

    if (title.value == ''|| category.value == '' || genre.value == '' || intro.value == '' || desc.value == '') {
 
        txt += 'You must provide all the requested details: \n';
        cont = false;
        


    }

    if (title.value == ''){
        txt += ' - Please enter a publication title. \n'; 
        cont = false;
        title.classList.add("field-error");
    }

    if (category.value == ''){
        txt += ' - Please select a publication category. \n'; 
        cont = false;
        category.classList.add("field-error");
    }else{

        if (genre.value == ''){
            txt += ' - Please select up to four publication genres. \n'; 
            cont = false;
            genre.classList.add("field-error");
        }

    }

    if (intro.value == ''){
        txt += ' - Please enter a publication intro description. \n'; 
        cont = false;
        intro.classList.add("field-error");
    }

    if (desc.value == ''){
        txt += ' - Please enter a publication description. \n'; 
        cont = false;
        desc.classList.add("field-error");
    }

    if (txt != ''){
        alert(txt);
    }


    return cont;
}


function OpenConversionConfig(){

    $(".screen-overlay").css("display", "");
    $(".submit-pub-popup").css("display", "");

    return false;
}

function CloseConversionConfig(){

    $(".screen-overlay").css("display", "none");
    $(".submit-pub-popup").css("display", "none");

    return false;
}

function sendConversion(){
    if ($("input[name='print-format']:checked").length > 0){
        return confirm("Are you sure you want to submit? Please ensure that the documents are correct before submitting.");
    }
    else{
       alert("Please select a format.");
       return false;
    }
}

function deleteItem(){
    return confirm("Are you sure you want to delete? This item will be permanently deleted.");
}

function isPriceKey(evt){
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
}

function enablePublishPublication(form, author, category, genre, cover, title, isbn, intro, desc, publication){




}


function validateuser(form, firstname, lastname, email) {
     // Check each field has a value
    if (firstname.value == ''|| lastname.value == '' || email.value == '') {
 
        alert('You must provide all the requested details. Please try again');
        return false;
    }
 
    // Check the username
 
    re = /^\w+$/; 
    if(!re.test(form.firstname.value)) { 
        alert("First name must contain only letters, numbers and underscores. Please try again"); 
        form.username.focus();
        return false; 
    }
    if(!re.test(form.lastname.value)) { 
        alert("Last name must contain only letters, numbers and underscores. Please try again"); 
        form.username.focus();
        return false; 
    }

    re = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/

    if(!re.test(form.email.value)) { 
        alert("Please enter a valid email address."); 
        form.email.focus();
        return false; 
    }


    return true;
}

function validateaccountsettings(form, firstname, lastname, email, password, conf){
         // Check each field has a value
    if (firstname.value == '' ||  lastname.value == '' || email.value == '') {
 
        alert('You must provide all the requested details. Please try again');
        return false;
    }
 
    // Check the username
 
    re = /^\w+$/; 
    if(!re.test(form.firstname.value)) { 
        alert("First name must contain only letters, numbers and underscores. Please try again"); 
        form.username.focus();
        return false; 
    }
    if(!re.test(form.lastname.value)) { 
        alert("Last name must contain only letters, numbers and underscores. Please try again"); 
        form.username.focus();
        return false; 
    }

    re = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/

    if(!re.test(form.email.value)) { 
        alert("Please enter a valid email address."); 
        form.email.focus();
        return false; 
    }

    if (password.value.length > 0 || conf.value.length > 0){
        // Check that the password is sufficiently long (min 6 chars)
        // The check is duplicated below, but this is included to give more
        // specific guidance to the user
        if (password.value.length < 6) {
            alert('Passwords must be at least 6 characters long.  Please try again');
            form.password.focus();
            return false;
        }
     
        // At least one number, one lowercase and one uppercase letter 
        // At least six characters 
     
        var re = /(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}/; 
        if (!re.test(password.value)) {
            alert('Passwords must contain at least one number, one lowercase and one uppercase letter.  Please try again');
            return false;
        }
     
        // Check password and confirmation are the same
        if (password.value != conf.value) {
            alert('Your password and confirmation do not match. Please try again');
            form.password.focus();
            return false;
        }
     
        // Create a new element input, this will be our hashed password field. 
        var p = document.createElement("input");
     
        // Add the new element to our form. 
        form.appendChild(p);
        p.name = "p";
        p.type = "hidden";
        password.value = hex_sha512(password.value);
     
        // Make sure the plaintext password doesn't get sent. 
        //password.value = ""; 

        
        //conf.value = "";
     
        // Finally submit the form. 


    }

        //form.submit();
        return true;
}

function formhash(form, password) {
    // Create a new element input, this will be our hashed password field. 
    var p = document.createElement("input");
 
    // Add the new element to our form. 
    form.appendChild(p);
    p.name = "p";
    p.type = "hidden";
    p.value = hex_sha512(password.value);
 
    // Make sure the plaintext password doesn't get sent. 
    password.value = "";
 
    // Finally submit the form. 
    form.submit();
}




function passwordreset(form, password, conf, token) {
    // Check that the password is sufficiently long (min 6 chars)
    // The check is duplicated below, but this is included to give more
    // specific guidance to the user
    if (password.value.length < 6) {
        alert('Passwords must be at least 6 characters long.  Please try again');
        form.password.focus();
        return false;
    }
 
    // At least one number, one lowercase and one uppercase letter 
    // At least six characters 
 
    var re = /(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}/; 
    if (!re.test(password.value)) {
        alert('Passwords must contain at least one number, one lowercase and one uppercase letter.  Please try again');
        return false;
    }
 
    // Check password and confirmation are the same
    if (password.value != conf.value) {
        alert('Your password and confirmation do not match. Please try again');
        form.password.focus();
        return false;
    }
 
    // Create a new element input, this will be our hashed password field. 
    var p = document.createElement("input");
 
    // Add the new element to our form. 
    form.appendChild(p);
    p.name = "p";
    p.type = "hidden";
    p.value = hex_sha512(password.value);
 
    // Make sure the plaintext password doesn't get sent. 
    password.value = "";
    conf.value = "";
 
    // Finally submit the form. 
    form.submit();
    return true;
}

function passwordrequest(form, email) {

    re = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/

    if(!re.test(form.email.value)) { 
        alert("Please enter a valid email address."); 
        form.email.focus();
        return false; 
    }

    // Finally submit the form. 
    form.submit();
    return true;
}
 
function regformhash(form, uid, email, password, conf, formName) {
     // Check each field has a value
    if (uid.value == ''         || 
          email.value == ''     || 
          password.value == ''  || 
          conf.value == '') {
 
        alert('You must provide all the requested details. Please try again');
        return false;
    }
 
    // Check the username
 
    re = /^\w+$/; 
    if(!re.test(form.username.value)) { 
        alert("Username must contain only letters, numbers and underscores. Please try again"); 
        form.username.focus();
        return false; 
    }

    re = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/

    if(!re.test(form.email.value)) { 
        alert("Please enter a valid email address."); 
        form.email.focus();
        return false; 
    }
 
    // Check that the password is sufficiently long (min 6 chars)
    // The check is duplicated below, but this is included to give more
    // specific guidance to the user
    if (password.value.length < 6) {
        alert('Passwords must be at least 6 characters long.  Please try again');
        form.password.focus();
        return false;
    }
 
    // At least one number, one lowercase and one uppercase letter 
    // At least six characters 
 
    var re = /(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}/; 
    if (!re.test(password.value)) {
        alert('Passwords must contain at least one number, one lowercase and one uppercase letter.  Please try again');
        return false;
    }
 
    // Check password and confirmation are the same
    if (password.value != conf.value) {
        alert('Your password and confirmation do not match. Please try again');
        form.password.focus();
        return false;
    }
 
    // Create a new element input, this will be our hashed password field. 
    var p = document.createElement("input");
 
    // Add the new element to our form. 
    form.appendChild(p);
    p.name = "p";
    p.type = "hidden";
    p.value = hex_sha512(password.value);
 
    // Make sure the plaintext password doesn't get sent. 
    password.value = "";
    conf.value = "";
 
    // Finally submit the form. 
    form.submit();
    return true;
}