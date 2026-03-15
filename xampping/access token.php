<?php

//KEYS
$consumerKey = "IN7RbJZEofGunF66I413hwuYJHVNQglhPkbW5Nd7WfolUAyU";
$consumerSecret = "yG03GEg2iNfz1OKP626OphMkTAIUTFgpUT7gInioRX7mjgNhRRi4axsCJ3R2qifU";

//ACCESS TOKEN
$access_token_url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';
$headers = ['Content-type:application/json; chartset=utf8'];
$curl = curl_init($access_token_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
curl_setopt($curl, CURLOPT_HEADER, FALSE);
curl_setopt($curl, CURLOPT_USERPWD, $consumerKey.':'. $consumerSecret);

$result=curl_exec($curl);
$result=curl_getinfo($curl, CURLINFO_HTTP_CODE);
$result=json_decode($result);
  echo $access_token=$result;
curl_close($curl);
?>