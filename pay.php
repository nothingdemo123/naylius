<?php
    include_once 'includes/header.php';
    /*include_once 'includes/functions.php';

    sec_session_start();*/

    session_start();

if (login_check($mysqli) == true && $_SESSION['user_level'] == 4 && isset($_SESSION["products"]) && count($_SESSION["products"])>0) {
        
  //session_start();
  require('includes/paypal-config.php');
  require('includes/paypal/adaptive-payments.php');

  $paypal = new PayPal($config);


  $parent = array();



  $child1 = array(
            'amount'  => '100.00',
            'email'  => 'elliott-facilitator@streeten.com',
          );

  array_push($parent, $child1);

  /*$child2 = array(
            'amount'  => '45.00',
            'email'  => 'elliott@streeten.com',
          );

  array_push($parent, $child2);*/

  $child3 = array(
            'amount'  => '45.00',
            'email'  => 'elliott-buyer@streeten.com',
          );

  array_push($parent, $child3);

  $child4 = array(
            'amount'  => '145.00',
            'email'  => 'elliott123-buyer@streeten.com',
          );

  array_push($parent, $child4);

  $child5 = array(
            'amount'  => '14.00',
            'email'  => 'elli43-buyer@streeten.com',
          );

  array_push($parent, $child5);

  $child6 = array(
            'amount'  => '104.00',
            'email'  => 'ef1223432buyer@streeten.com',
          );

  array_push($parent, $child6);

  $child7 = array(
            'amount'  => '14.99',
            'email'  => 'ellyer@streeten.com',
          );

  array_push($parent, $child7);

  $child8 = array(
            'amount'  => '18.99',
            'email'  => 'el45lyer@streeten.com',
          );

  array_push($parent, $child8);

  $child9 = array(
            'amount'  => '19.99',
            'email'  => 'eladlyer@streeten.com',
          );

  array_push($parent, $child9);

  $child10 = array(
            'amount'  => '14.45',
            'email'  => 'ellssyer@streeten.com',
          );

  array_push($parent, $child10);

  $result = $paypal->call(
    array(
      'actionType'  => 'PAY',
      'currencyCode'  => 'GBP',
      'feesPayer'  => 'EACHRECEIVER',
      'memo'  => 'Order number #123',

      'cancelUrl' => 'cancelled-payment',
      'returnUrl' => 'successful-payment',

      'receiverList' => array(
        'receiver' => $parent/*array(
          array(
            'amount'  => '100.00',
            'email'  => 'elliott-facilitator@streeten.com',
          ),
          array(
            'amount'  => '45.00',
            'email'  => 'elliott@streeten.com',
          ),
          array(
            'amount'  => '45.00',
            'email'  => 'elliott-buyer@streeten.com',
          ),
        )*/,
      ),
    ), 'Pay'
  );

  if ($result['responseEnvelope']['ack'] == 'Success') {
    $_SESSION['payKey'] = $result["payKey"];
    $paypal->redirect($result);
  } else {
    echo 'Handle the payment creation failure';
  }

}
else{
  header('Location: /');
}
?>