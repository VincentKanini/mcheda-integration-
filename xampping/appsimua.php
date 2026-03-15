
<?php
include'access token.php';
$payload = {
  "Password": "MTc0Mzc5YmZiMjc5ZjlhYTliZGJjZjE1OGU5N2RkNzFhNDY3Y2QyZTBjODkzMDU5YjEwZjc4ZTZiNzJhZGExZWQyYzkxOTIwMjYwMTIzMjM1NzI5",
  "BusinessShortCode": "174379",
  "Timestamp": "20260123235729",
  "Amount": "1",
  "PartyA": "254111564946",
  "PartyB": "174379",
  "TransactionType": "CustomerPayBillOnline",
  "PhoneNumber": "254719747906",
  "TransactionDesc": "Testing",
  "AccountReference": "Test",
  "CallBackURL": "https://mydomain.com/mpesa-express-simulate/"
};

$ch = curl_init("https://api.safaricom.co.ke/YOUR_ENDPOINT");

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer <ACCESS_TOKEN>"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
echo $response;
?>
