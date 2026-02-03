<!--<span id="siteseal"><script async type="text/javascript" src="https://seal.starfieldtech.com/getSeal?sealID=6qUIyoMSWfgMwovskkgOfzfady7yBkgF2771VlLFiYP1izPOJnR669gFAhg7"></script></span>-->

<?php
error_reporting(E_ALL);
/*
	CROSS ORIGION REQUEST PERMISSIONS
	the code below enables the cross origin request( from chrome extension) to the this server. 

	
*/
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
/*****************************/
$data = json_decode($_GET['data']); //this line of code get the data send by chrome extension and decode the data array to json object. 





$paulLeeAdminFeeDetails = '<h1>Tenant Fees</h1><p>Once you have found a property that you would like rent we will put forward the terms of your offer to the Landlord. All offers following agreement of the terms remain Subject to Contract and Satisfactory References, until the signing and dating of the tenancy agreement by both Landlord and Tenant, and the receipt of satisfactory references.</p><p>If your offer is accepted you will be asked to pay a Reservation Fee which is the equivalent to one weeks rent and the Tenancy Set up Fee. The Reservation Fee will be refunded to you at the commencement of the tenancy but not including the Tenancy Set up Fee (by means of deduction from the monies due as stated on the tenant statement) or in the event that the Landlord decides for any reason not to proceed. Should you change your mind about moving into the property, or the tenancy cannot proceed because your references are not forthcoming or prove unsatisfactory, this sum will be retained by Paul Lee &amp; Company.</p><p>After negotiations have been completed and the terms of the tenancy are agreed the following payments will be required:</p><ul> <li>An initial rent payment in advance either calendar monthly or quarterly (based on the calculation of the agreed weekly rent multiplied by 52 weeks and divided by 12 months to equal the calendar monthly rent. The monthly rent if applicable is then multiplied by 3 to equal the quarterly rent)</li> <li>A tenancy deposit equal to six weeks if no pets or equal to eight weeks with pets of the agreed rent, i.e. £400.00 per week multiplied by 6 equals £2,400.00</li> <li>A Tenancy Set up Fee of £85.00, inclusive of VAT charged per Tenant, as a one-time cost for the entire term of the tenancy to include any tenancy renewals. The Tenancy Set up Fee includes the cost of referencing (indentity, immigration and visa confirmation, financial credit checks, obtaining references from current or previous employers /&nbsp; Landlords and any other relevant information to assess affordability) as well as contract negotiation (amending and agreeing terms), arranging the tenancy, the provision of the tenancy agreement, associated tenancy documents and the protection of the tenancy deposit with the TDS (please refer to the Deposit heading in our Tenants Guide). Please note, the tenancy deposit does not form part of the agent&#39;s fees.</li> <li>If the Landlord pays for and supplies you with a professional inventory report at the commencement of the tenancy, the Tenant agrees to then pay for the inventory check out at the end of the tenancy. The current cost for check outs, charged by the inventory company that we use is £102.00 inclusive of VAT for a one bedroom property, £114.00 inclusive of VAT for a two bedroom property, £126.00 inclusive of VAT for a three bedroom property, £180.00 inclusive of VAT for a four bedroom property and £234.00 inclusive of VAT for a five bedroom property.&nbsp; Please note, we do not request an additional agent fee on top of this charge.</li> <li>Please note, if the property we have found you is through another Letting Agent then they will confirm to you their Tenancy Set up Fee and charges.</li></ul><p>The initial monies paid must be in cleared funds, the first payment is payable by bank transfer BACS or CHAPS and thereafter payments should be made by bank standing order. Please note that VAT is charged at the prevailing rate. VAT Reg. No: 719 0206 57.</p><p>Please contact us for clarification on these fees.</p>';

// // modify the json object to add the administration fee details for paul lee    
$data->property->price_information->administration_fee = $paulLeeAdminFeeDetails;





$strJSON = json_encode($data); //this line of code again encode the data to data array.

$strURL = 'https://adfapi.rightmove.co.uk/v1/property/sendpropertydetails'; //this is the url to which data to be send. 

$strCertFile =  __DIR__.'/streeten/streeten.pem'; // this the path of the certificate file provided by the rightmove and this files resides on this server and it must be. 
$strCertPass = 'TTdx4Ov4z0'; // this is the password of certificate file.

AddUpdateProperty($strJSON, $strURL, $strCertFile, $strCertPass); // call to the function below this call pass all the cridentials required by rightmove data feed api.


function AddUpdateProperty($strJSON, $strURL, $strCertFile, $strCertPass){
	//the code below is the simple curl request which consume all the required data we provide.

	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $strURL);
	curl_setopt($ch, CURLOPT_VERBOSE, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_SSLCERT, $strCertFile);
	curl_setopt($ch, CURLOPT_SSLCERTPASSWD, $strCertPass);
	// curl_setopt($ch, CURLOPT_SSLVERSION, 5); // let server decide
	// curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // this stops the data returning
	curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $strJSON);
	if($result = curl_exec($ch) === false) {
	die('Curl error: ' . curl_error($ch));
		}
	}
?>