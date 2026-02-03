<div id="overlay" style="display:none;">&nbsp;</div>
<div class="register-form-head" style="display:none;">
    
<form method="POST" action="" class="contact-form-head">
<h3>Contact Us</h3>

<img alt="Close Popup" title="Close Popup" class="register-close-head" src="/naylius/images/icons/menu-close-white.png" />
    <div id="name_row" class="form-row">
        <div class="form-label"><label for="cname">Your name *</label></div>
        <div class="form-field"><input id="cname" name="cname" type="text" placeholder="Name *" value="<?php echo $cname ?>" data-required="1">
        <i class="fm fm-user"><img alt="Contact Icon" title="Contact Icon" src="/naylius/images/icons/contact.png"></i></div>
        <div id="name_state" class="form-state"></div>
    </div>
    <div id="email_row" class="form-row">
        <div class="form-label"><label for="cemail">Email *</label></div>
        <div class="form-field"><input id="cemail" name="cemail" type="email" placeholder="Email *" value="<?php echo $cemail ?>" data-required="1">
        <i class="fm fm-envelope"><img alt="Contact Icon" title="Contact Icon" src="/naylius/images/icons/email.png"></i></div>
        <div id="email_state" class="form-state"></div>
    </div>
    <div id="email_row" class="form-row">
            <div class="form-label"><label for="cphone">Phone</label></div>
            <div class="form-field">
                <input type="text" name="cphone" id="cphone" maxlength="255" placeholder="Phone Number *"  value="<?php echo $cphone ?>">
                <i class="fm fm-user"><img alt="Contact Icon" title="Contact Icon" src="/naylius/images/icons/phone-contact.png"></i></div>
    </div>
    <div id="message_row" class="form-row">
        <div class="form-label"><label for="cmessage">Message *</label></div>
        <div class="form-field"><textarea id="cmessage" style="margin-top: 0px; margin-bottom: 0px; height: 150px !important;" cols="30" name="cmessage" rows="10" placeholder="Message *" data-required="1"><?php echo $cmessage ?></textarea>
        <i class="fm fm-pencil"><img alt="Contact Icon" title="Contact Icon" src="/naylius/images/icons/message.png"></i></div>
        <div id="message_state" class="w-form-state"></div>
    </div>
    <div id="message_row" class="form-row">
            <div class="form-label"><label for="cname">Prove you're not a robot</label></div>
                        <div class="form-field">
                <div class="captcha-area">
    <div class="g-recaptcha" data-sitekey="6Ld2mGAUAAAAAPniMDML_IPLDlr9hxEcz87h5d0o"></div>
    <img alt="Contact Icon" title="Contact Icon" class="captcha-img" src="/naylius/images/icons/captcha.jpg">

    </div>
    </div>
    </div>
    <input class="button home-btn" type="submit" name="submit" value="SUBMIT">
    <div class="contact-output" style="display: none;"></div>

<script type="text/javascript">
$(document).ready(function(){   
    //$('#star-rating').rating();


$(".contact-form-head").submit(function(e){
       $.ajax({
           type: "POST",
           //url: "/includes/send_mail_smtp.php",
           url: "/cont_functions.php",
           data: $(this).serialize(), // serializes the form's elements.
           success: function(data){
               data = JSON.parse(data);
               if(data.send != 'success'){
                   alert("Error: " + data.msg);
               }else{
                    $("#cname").val('');
                    $("#cemail").val('');
                    $("#cphone").val('');
                    $("#cmessage").val('');
                    
                    alert("Success: Message has been sent.");
               }
           }
         });

    e.preventDefault();
});



});

</script>

</form>
    
    
</div>

<div style="text-align: center; margin-top: 2em; margin-bottom:2em;"><img style="max-width: 250px; display: inline-block;" src="/naylius/images/property-icons/tpo.png"> <img style="max-width: 250px; display: inline-block;" src="/naylius/images/property-icons/tds.png"> <img style="max-width: 250px; display: inline-block;" src="/naylius/images/property-icons/naea.png"> <img style="max-width: 250px; display: inline-block;" src="/naylius/images/property-icons/ARLA-Propertymark-Protected.jpg"></div>


<footer>
    <section class="widgets">
        <article>

            <!--<h3><span>Contact Us</span></h3>-->
            <p><strong>Naylius McKenzie</strong>
                <br>74 Haverstock Hill, Belsize Park, London NW3 2BE
                <br> Phone: +44 (0)207 284 2266
                <br> E-mail: <a href="mailto:enquiries@naylius-mckenzie.co.uk">enquiries@naylius-mckenzie.co.uk</a> </p>
            
        </article>

        <article class="widget_links">
            <!-- <h3><span>Quick Links</span></h3> -->
            <ul>
                <li><a href="/naylius/terms-conditions">Terms & Conditions</a></li>
                <li><a href="/naylius/cookie-policy">Cookie Policy</a> </li>
                <li><a href="/naylius/privacy-policy">Privacy Policy</a> </li>
                <li><a href="/naylius/free-valuation">Free Valuation</a> </li>
                <li><a href="/naylius/sitemap">Sitemap</a> </li>
            </ul>
        </article>
        <article class="widget_photos">
            <!--<h3><span>...</span></h3> -->
            <div class="footer-logos">
                <img alt="Zoopla Logo" title="Zoopla Logo" src="/naylius/images/footer-icons/ft-logo-zoopla.png" />                
                <img alt="OnTheMarket Logo" title="OnTheMarket Logo" src="/naylius/images/footer-icons/ft-logo-OTM.png" />
            	<img alt="Rightmove Logo" title="Rightmove Logo" style="max-width: 100px;" src="/naylius/images/footer-icons/rightmove-wht.png" />
                
                <img alt="Prime Location Logo" title="Prime Location Logo" src="/naylius/images/footer-icons/ft-logo-primelocation.png" />
                <br>

                <!--
                <img alt="TDS Logo" title="TDS Logo" src="/naylius/images/footer-icons/ft-logo-tds.png" />
                <img alt="NAEA Logo" title="NAEA Logo" src="/naylius/images/footer-icons/ft-logo-naea.png" />
                <img alt="TPO Logo" title="TPO Logo" src="/naylius/images/footer-icons/ft-logo-tpo.png" />
            -->
				<img alt="TDS Logo" title="TDS Logo" style="max-width: 100px;" src="/naylius/images/property-icons/tds.png" />
                <img alt="NAEA Logo" title="NAEA Logo" style="max-width: 100px;" src="/naylius/images/property-icons/naea-2.png" />
                <img alt="TPO Logo" title="TPO Logo" style="max-width: 100px;" src="/naylius/images/property-icons/tpo.png" />
                <img alt="ARLA Logo" title="ARLA Logo" style="max-width: 100px;" src="/naylius/images/property-icons/ARLA-Propertymark-Protected.png" />
            </div>
 </article>

 <img alt="BPA Logo" title="BPA Logo" src="/naylius/images/BPA.png" style="max-width: 250px; height: auto;" />
    
    </section>
    <section class="bottom">
        
        <div class="social">
            <ul>
                <li><a class="facebook" href="https://www.facebook.com/Naylius-McKenzie-256181347726156/" target="_blank">Facebook</a> </li>
                <li><a target="_blank" class="twitter" href="https://twitter.com/nayliusm">Twitter</a> </li>
            </ul>
        </div>
        <p>Sanchin Ltd T/A Naylius McKenzie, company registration number 3454276, registered address 74 Haverstock Hill NW3 2BE, date of incorporation 23rd October 1997</p>
        <p>© 2025 Naylius McKenzie | <a href="https://www.streeten.co.uk/">streeten</a> </p>
    </section>
</footer>




<div class="back-to-top"> <img src="/naylius/images/icons/back-to-top.png">
</div>
            </div>
        </div>
    
        <script type="application/javascript" src="/naylius/javascript/fastclick.js"></script>
        <!--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>-->
        <script type="text/javascript" src="/naylius/javascript/jquery.fancybox.pack.js"></script>
        <script src="/naylius/javascript/javascript.js" type="text/javascript"></script>
    </body>
</html>