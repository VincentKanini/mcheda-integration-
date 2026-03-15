<?php
//Include the access token file
include'access token.php';
date_default_timezone_set('Africa/Nairobi');
$processrequstUrl ='https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
$callbackurl = '';
$passkey = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";
$BusinessShortCode = '174379';
$Timestamp = date('YmdHis');


//Encrypting password
$password = base64_decode($BusinessShortCode . $passkey.$Timestamp);
$phone = '0111564946';
$money = '1';
$PartyA = $phone;
$PartyB = '0791747906';
$AccountReference = '';
$TransactionDesc = 'stkpush test';
$Amount = $money;
$stkpusheheader = ['Content-Type:application/json', 'Authorization:Bearer'. $access_token];


//Initiate curl

$curl = curl_init();
curl_setopt($curl,CURLOPT_URL, $processrequstUrl);
curl_setopt($curl, CURLOPT_HTTPHEADER, $stkpusheheader);  //setting custom header
$curl_post_data = array(
    //Fill in the request with valid valus
    'BusinessShortCode' => $BusinessShortCode,
    'Password' => $password,
    'Timestamp' => $Timestamp,
    'TransactionType' => '$CustomerPayBillOnline',
    'Amount' => $Amount,
);

$data_string = json_encode($curl_post_data);
curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl,CURLOPT_POST, true);
curl_setopt($curl,CURLOPT_POSTFIELDS, $data_string);
$cutrl_response = curl_exec($curl);

//Echo response

echo $cutrl_response;


?>