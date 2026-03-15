<?php

include'gpt access token.php';


$shortCode = "174379"; // Sandbox shortcode
$passKey = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";

// Transaction details
$phone = "254113834922";
$amount = 1;
$callbackUrl = "https://yourdomain.com/callback.php";
$accountReference = "To purchase rts engine 3.6LXM for penetration.";
$transactionDesc = "Payment Test";

// Generate timestamp
$timestamp = date("YmdHis");

// Generate password
$password = base64_encode($shortCode . $passKey . $timestamp);

// STK Push URL
$processrequstUrl ='https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

// Request payload
$data = array(
    "BusinessShortCode" => $shortCode,
    "Password" => $password,
    "Timestamp" => $timestamp,
    "TransactionType" => "CustomerPayBillOnline",
    "Amount" => $amount,
    "PartyA" => $phone,
    "PartyB" => $shortCode,
    "PhoneNumber" => $phone,
    "CallBackURL" => $callbackUrl,
    "AccountReference" => $accountReference,
    "TransactionDesc" => $transactionDesc
);

// Initialize cURL
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $processrequstUrl);
curl_setopt($curl, CURLOPT_HTTPHEADER, array(
    "Authorization: Bearer " . $accessToken,
    "Content-Type: application/json"
));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

// Execute request
$response = curl_exec($curl);
curl_close($curl);

// Output response
echo $response;

?>
