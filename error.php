<?php
$error = filter_input(INPUT_GET, 'err', $filter = FILTER_SANITIZE_STRING);

$title = "";
 
if (!$error) {
    $status = $_SERVER['REDIRECT_STATUS'];
$codes = array(
	   400 => array('400 Bad Request', 'The request cannot be fulfilled due to bad syntax.'),
	   401 => array('401 Unauthorized', 'The request was a legal request, but the server is refusing to respond to it. For use when authentication is possible but has failed or not yet been provided.'),
	   402 => array('402 Payment Required', 'Reserved for future use.'),
       403 => array('403 Forbidden', 'The server has refused to fulfill your request.'),
       404 => array('404 Not Found', 'The document/file requested was not found on this server.'),
       405 => array('405 Method Not Allowed', 'The method specified in the Request-Line is not allowed for the specified resource.'),
       406 => array('406 Not Acceptable', 'The server can only generate a response that is not accepted by the client.'),
       407 => array('407 Proxy Authentication Required', 'The client must first authenticate itself with the proxy.'),
       408 => array('408 Request Timeout', 'Your browser failed to send a request in the time allowed by the server.'),
       409 => array('409 Conflict', 'The request could not be completed because of a conflict in the request.'),
       410 => array('410 Gone', 'The requested page is no longer available.'),
       411 => array('411 Length Required', 'The "Content-Length" is not defined. The server will not accept the request without it.'),
       412 => array('412 Precondition Failed', 'The precondition given in the request evaluated to false by the server.'),
       413 => array('413 Request Entity Too Large', 'The server will not accept the request, because the request entity is too large.'),
       414 => array('414 Request-URI Too Long', 'The server will not accept the request, because the URL is too long. Occurs when you convert a POST request to a GET request with a long query information.'),
       415 => array('415 Unsupported Media Type', 'The server will not accept the request, because the media type is not supported.'),
       416 => array('416 Requested Range Not Satisfiable', 'The client has asked for a portion of the file, but the server cannot supply that portion.'),
       417 => array('417 Expectation Failed', 'The server cannot meet the requirements of the Expect request-header field.'),

       500 => array('500 Internal Server Error', 'The request was unsuccessful due to an unexpected condition encountered by the server.'),
       501 => array('501 Not Implemented', 'The server either does not recognize the request method, or it lacks the ability to fulfill the request.'),
       502 => array('502 Bad Gateway', 'The server was acting as a gateway or proxy and received an invalid response from the upstream server.'),
       503 => array('503 Service Unavailable', 'The server is currently unavailable (overloaded or down)'),
       504 => array('504 Gateway Timeout', 'The upstream server failed to send a request in the time allowed by the server.'),
       505 => array('505 HTTP Version Not Supported', 'The server does not support the HTTP protocol version used in the request.'),
       511 => array('511 Network Authentication Required', 'The client needs to authenticate to gain network access.'),
);

$title = $codes[$status][0];
$message = $codes[$status][1];
if ($title == false || strlen($status) != 3) {
       $message = 'Please supply a valid status code.';
}
// Insert headers here
$error = '<h1>'.$title.'</h1><p>'.$message.'</p>';
}
else{
	$error = '<h1>There was a problem</h1><p>'.$error.'</p>';
}








?>
<?php include 'includes/header.php';?>
    <head>
        <meta charset="UTF-8">
        <title>Error <?php echo $title . " | " . SITE_NAME; ?></title>
        <link rel="stylesheet" href="styles/main.css" />
    </head>
<div class="page-content">
        <?php echo $error; ?>
</div>

<?php include 'includes/footer.php';?>