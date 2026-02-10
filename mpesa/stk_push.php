<?php
require_once __DIR__ . '/../config/config.php';
header('Content-Type: application/json');

/* ======================
   MPESA CONFIG (SANDBOX)
====================== */
$consumerKey    = "ftlSDUwJuVSNKO06uT3D7sUadclLX1tnfVxmtbi0zcdETAgv";
$consumerSecret = "26bfddg0UO554enALAGmKx01xVdSrVI1U3S1Fkx1Emxa90S7eQMf4T9txDzBtyzy";
$shortcode      = "174379";
$passkey        = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";
$callbackURL    = "https://YOUR_PUBLIC_DOMAIN/mpesa/callback.php";

/* ======================
   INPUT VALIDATION
====================== */
$phone  = $_POST['phone'] ?? '';
$amount = $_POST['amount'] ?? '';
$tripId = $_POST['trip_id'] ?? '';

if (!$phone || !$amount || !$tripId) {
    echo json_encode(['error' => 'Missing payment data']);
    exit;
}

/* ======================
   PHONE NORMALIZATION
====================== */
$phone = preg_replace('/\D/', '', $phone);

if (strlen($phone) === 10 && str_starts_with($phone, '07')) {
    $phone = '254' . substr($phone, 1);
}

if (!preg_match('/^2547\d{8}$/', $phone)) {
    echo json_encode(['error' => 'Invalid phone number']);
    exit;
}

/* ======================
   ACCESS TOKEN
====================== */
$credentials = base64_encode($consumerKey . ':' . $consumerSecret);

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials',
    CURLOPT_HTTPHEADER => ['Authorization: Basic ' . $credentials],
    CURLOPT_RETURNTRANSFER => true
]);

$tokenResponse = curl_exec($ch);
curl_close($ch);

$tokenData = json_decode($tokenResponse, true);

if (!isset($tokenData['access_token'])) {
    echo json_encode(['error' => 'Failed to obtain access token']);
    exit;
}

$token = $tokenData['access_token'];

/* ======================
   STK PASSWORD
====================== */
$timestamp = date('YmdHis');
$password  = base64_encode($shortcode . $passkey . $timestamp);

/* ======================
   STK PUSH REQUEST
====================== */
$payload = [
    "BusinessShortCode" => $shortcode,
    "Password" => $password,
    "Timestamp" => $timestamp,
    "TransactionType" => "CustomerPayBillOnline",
    "Amount" => (int)$amount,
    "PartyA" => $phone,
    "PartyB" => $shortcode,
    "PhoneNumber" => $phone,
    "CallBackURL" => $callbackURL,
    "AccountReference" => "HITTA-$tripId",
    "TransactionDesc" => "Trip Payment"
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest',
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json'
    ],
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_RETURNTRANSFER => true
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

/* ======================
   SAVE ONLY IF ACCEPTED
====================== */
if (isset($result['ResponseCode']) && $result['ResponseCode'] === '0') {

    $stmt = $conn->prepare("
        INSERT INTO payments 
        (trip_id, phone, amount, checkout_request_id, status)
        VALUES (?, ?, ?, ?, 'pending')
    ");

    $stmt->bind_param(
        "isds",
        $tripId,
        $phone,
        $amount,
        $result['CheckoutRequestID']
    );

    $stmt->execute();

    echo json_encode([
        'success' => true,
        'message' => 'STK Push sent. Enter PIN on your phone.'
    ]);
} else {
    echo json_encode([
        'error' => 'STK Push failed',
        'response' => $result
    ]);
}
