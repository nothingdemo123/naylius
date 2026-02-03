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

function validateShipping(form){


    if (form.street_address_1.value.length <= 0){
        alert('Please enter street addres 1.');
        form.street_address_1.focus();
        return false;
    }
    if (form.street_address_2.value.length <= 0){
        alert('Please enter street addres 2.');
        form.street_address_2.focus();
        return false;
    }
    if (form.town_city.value.length <= 0){
        alert('Please enter town/city.');
        form.town_city.focus();
        return false;
    }
    if (form.county.value.length <= 0){
        alert('Please enter county.');
        form.county.focus();
        return false;
    }
    if (form.post_code.value.length <= 0){
        alert('Please enter postcode.');
        form.post_code.focus();
        return false;
    }
    if (form.country.value.length <= 0){
        alert('Please enter country.');
        form.country.focus();
        return false;
    }
    if (form.phone_number.value.length <= 0){
        alert('Please enter phone number.');
        form.phone_number.focus();
        return false;
    }

    return true;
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
 
function regformhash(form, firstname, lastname, email, password, conf, formName) {
     // Check each field has a value
    if (firstname.value == ''         || 
          lastname.value == ''     || 
          email.value == ''     || 
          password.value == ''  || 
          conf.value == '') {
 
        alert('You must provide all the requested details. Please try again');
        return false;
    }
 
    // Check the username
 
    //re = /^\w+$/; Username must contain only letters, numbers and underscores. Please try again

    re = /^[A-Za-z]+$/;  
    if(!re.test(form.firstname.value)) { 
        alert("First name must contain only letters. Please try again"); 
        form.firstname.focus();
        return false; 
    }

    if(!re.test(form.lastname.value)) { 
        alert("Last name must contain only letters. Please try again"); 
        form.lastname.focus();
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