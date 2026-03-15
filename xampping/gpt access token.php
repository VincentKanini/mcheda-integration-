<?php

$consumerKey = "IN7RbJZEofGunF66I413hwuYJHVNQglhPkbW5Nd7WfolUAyU";
$consumerSecret = "yG03GEg2iNfz1OKP626OphMkTAIUTFgpUT7gInioRX7mjgNhRRi4axsCJ3R2qifU";

// Sandbox URL (use production URL when live)
$url = "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials";


// Encode credentials
$credentials = base64_encode($consumerKey . ":" . $consumerSecret);

// Initialize cURL
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_HTTPHEADER, array(
    "Authorization: Basic " . $credentials
));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

// Execute request
$response = curl_exec($curl);
curl_close($curl);

// Decode JSON response
$result = json_decode($response, true);

// Access token
if (isset($result['access_token'])) {
    $accessToken = $result['access_token'];
    echo "Access Token: " . $accessToken;
} else {
    echo "Failed to generate access token";
}

?>
