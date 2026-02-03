<?php
// Send the headers

function sendPOD(){


	$PAYLOADID = ""; // PAYLOADID is a Unique message value
	$TIMESTAMP = ""; // TIMESTAMP is the date/time the order is sent to CPI. YYYY-MM-DD HH:MM:SS

	$PUBLISHERCODE = ""; // PUBLISHERCODE will be provided to you by CPI.
	$SHAREDSECRET = ""; // SHAREDSECRET is a password that is used for authentication by CPI, this will be provided to you by CPI.

	$ORDERID = $PUBLISHERCODE."_"; // ORDERID is a Unique Purchase Order ID for each order. We request that this carries the provided PUBLISHERCODE as a prefix e.g. PUBLISHERCODE_00001
	$RequestDate = ""; // RequestDate is the date/time sent to CPI. YYYY-MM-DD
	$Expires = ""; // set this to be 1 month from the RequestDate. YYYY-MM-DD


	$BillingStreet = "";
	$BillingExtended = "";
	$BillingCity = "";
	$BillingRegion = "";
	$BillingCountrycode = "";
	$BillingPostalcode = "";
	$BillingContactName = "";
	$BillingPhoneNumber = "";

	$CustomerStreet = "";
	$CustomerExtended = "";
	$CustomerCity = "";
	$CustomerRegion = "";
	$CustomerCountrycode = "";
	$CustomerPostalcode = "";
	$CustomerContactName = "";
	$CustomerPhoneNumber = "";


	$SHIPMETHOD = "";
	$GIFTMESSAGE = "";
	$GIFTMESSAGEFROM = "";
	$GIFTMESSAGETO = "";
 

	header('Content-type: text/xml');
	header('Pragma: public');
	header('Cache-control: private');
	header('Expires: -1');
	/*echo "<?xml version=\"1.0\" encoding=\"utf-8\"?>";

	echo '<xml>';*/

	$xml = '';


	$xml .= '<PrintTalk xmlns="http://www.printtalk.org/schema"
			xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
			xsi:schemaLocation="http://www.printtalk.org/schema
			http://www.printtalk.org/schema/printTalk_1_1.xsd"
			version="1.1" payloadID="'.$PAYLOADID.'" timeStamp="'.$TIMESTAMP.'">';

	$xml .= '<Header>
			<From>
				<Credential domain="'.$PUBLISHERCODE.'">
					<Identity>'.$PUBLISHERCODE.'</Identity>
				</Credential>
			</From>
			<To>
				<Credential domain="CPIAntonyRowe">
					<Identity>Antony Rowe</Identity>
				</Credential>
			</To>
			<Sender>
				<Credential domain="'.$PUBLISHERCODE.'">
					<Identity>'.$PUBLISHERCODE.'</Identity>
					<SharedSecret>'.$SHAREDSECRET.'</SharedSecret>
				</Credential>
				<UserAgent>'.$PUBLISHERCODE.' User Agent</UserAgent>
			</Sender>
		</Header>';


	$xml .='<PurchaseOrder
			xmlns:jdf="http://www.CIP4.org/JDFSchema_1_1" AgentID="
			'.$PUBLISHERCODE.' 1.0" AgentDisplayName=" '.$PUBLISHERCODE.' Web
			Service" BusinessID="'.$ORDERID.'" RequestDate="RequestDate"
			Expires="'.$Expires.'" Currency="GBP">';

	$xml .='<Contact ID="Billing001" Class="Parameter"
				Status="Available" ContactTypes="Billing"
				ContactTypeDetails="">
				<Address Street="'.$BillingStreet.'"
				ExtendedAddress="'.$BillingExtended.'" City="'.$BillingCity.'" Region="'.$BillingRegion.'"
				CountryCode="'.$BillingCountrycode.'"
				PostalCode="'.$BillingPostalcode.'" />
				<Person FirstName="'.$BillingContactName.'">
				<ComChannel ChannelType="Phone"
				Locator="'.$BillingPhoneNumber.'" />
				</Person>
				<Company Class="Parameter" Status="Available"
				OrganizationName="" />
				</Contact>
				<Contact ID="Shipping001" Class="Parameter"
				Status="Available" ContactTypes="Shipping"
				ContactTypeDetails="">
				<Address Street="'.$CustomerStreet.'"
				ExtendedAddress="'.$CustomerExtended.'" City="'.$CustomerCity.'" Region="'.$CustomerRegion.'" CountryCode="'.$CustomerCountrycode.'"
				PostalCode="'.$CustomerPostalcode.'" />
				<Person FirstName="'.$CustomerContactName.'">
				<ComChannel ChannelType="Phone"
				Locator="'.$CustomerPhoneNumber.'" />
				</Person>
			</Contact>';

	$xml .= '<DeliveryIntent>
			<Method DataType="NameSpan"
			Preferred="'.$SHIPMETHOD.'" />
			<DeliveryNote Note="'.$GIFTMESSAGE.'"
			From="'.$GIFTMESSAGEFROM.'" To="'.$GIFTMESSAGETO.'" />'

	// echo some dynamically generated content here
	/*
	<track>
	    <path>song_path</path>
	    <title>track_number - track_title</title>
	</track>
	*/

	echo '</xml>';
}

?>