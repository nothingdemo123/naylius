<?php 


function read_email_footer(){

$actual_link = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]";


	echo '<footer style="font-size: 1rem; background: #3a3a3a; padding: 2%;">
    <div class="footer-inner" style="width: 100%; max-width: 1280px; margin: 0 auto; position: relative;">
        <div class="social-icons" style=" text-align: center; margin-bottom: 1em;"> 
            <a class="facebook" style="width: 35px; height: 35px; display: inline-block; padding: 0 .4em; margin: 0; text-align: Center; margin-right: 0.7em; background: url('.$actual_link.'/images/icons/facebook-white.png); background-position: center; background-repeat: no-repeat; background-size: contain;" href="/naylius/" target="_blank"></a> 
            <a class="twitter" style="width: 35px; height: 35px; display: inline-block; padding: 0 .4em; margin: 0; text-align: Center; margin-right: 0.7em; background: url('.$actual_link.'/images/icons/twitter-white.png); background-position: center; background-repeat: no-repeat; background-size: contain;" href="/naylius/" target="_blank"> </a> 
            <a class="linkedin" style="width: 35px; height: 35px; display: inline-block; padding: 0 .4em; margin: 0; text-align: Center; margin-right: 0.7em; background: url('.$actual_link.'/images/icons/linkedin-white.png); background-position: center; background-repeat: no-repeat; background-size: contain;" href="/naylius/" target="_blank"> </a> 
            <a class="youtube" style="width: 35px; height: 35px; display: inline-block; padding: 0 .4em; margin: 0; text-align: Center; margin-right: 0.7em; background: url('.$actual_link.'/images/icons/youtube-white.png); background-position: center; background-repeat: no-repeat; background-size: contain;" href="/naylius/" target="_blank"> </a>
        </div>
        <p class="copyright" style="font-size: .8em; color: #fff; text-align: center; clear: both;">© PPC - Pay Per Chapter 2017</p> 
        <a class="ourwebsite" style="text-align: center; display: block; margin: 0 auto;" href="http://www.streeten.co.uk" target="_blank" title="Website design by streeten" style="display: block; margin-top: 1em; font-size: 0.9em;">site by streeten</a> 
    </div>
</footer>';

}

?>