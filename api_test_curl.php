<?php
$payload = [
    'merchant_id' => '80016332',
    'unique_user_id' => 'TEST_' . time(),
    'registered_name' => 'Verify Fix',
    'email' => 'verifyfix@mailinator.com',
    'mobile_number' => '0123456789',
    'description' => 'Test',
    'frequency' => 'monthly',
    'recurrence' => '3',
    'charging_date' => '27',
    'start_date' => '2026-03-27',
    'amount' => '10.00',
    'return_url' => 'http://127.0.0.1:8000/payment/return',
    'type' => 'MPGS-OCB'
];

$ch = curl_init('https://gw.webcash.com.my/v1/recurring/generate');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'x-api-key: K0h80zruEa0163F06332zVC4sAJl132x',
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
$response = curl_exec($ch);
echo "RESPONSE with type string 'MPGS-OCB':\n" . $response . "\n\n";

$payload['type'] = 'MPGS';
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
$response = curl_exec($ch);
echo "RESPONSE with type 'MPGS':\n" . $response . "\n\n";

$payload['type'] = null;
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
$response = curl_exec($ch);
echo "RESPONSE with type null:\n" . $response . "\n\n";

unset($payload['type']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
$response = curl_exec($ch);
echo "RESPONSE without type entirely:\n" . $response . "\n\n";
