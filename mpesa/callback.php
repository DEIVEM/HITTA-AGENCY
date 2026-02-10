<?php
require_once '../config/config.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['Body']['stkCallback'])) {
    http_response_code(400);
    exit;
}

$callback = $data['Body']['stkCallback'];
$resultCode = $callback['ResultCode'];

if ($resultCode != 0) {
    exit; // Payment failed or cancelled
}

/* ======================
   EXTRACT METADATA
====================== */
$receipt = $amount = $phone = $tripId = null;

foreach ($callback['CallbackMetadata']['Item'] as $item) {
    if ($item['Name'] === 'MpesaReceiptNumber') $receipt = $item['Value'];
    if ($item['Name'] === 'Amount') $amount = $item['Value'];
    if ($item['Name'] === 'PhoneNumber') $phone = $item['Value'];
}

$reference = $callback['MerchantRequestID'] ?? '';
preg_match('/HITTA-(\d+)/', json_encode($data), $match);
$tripId = $match[1] ?? null;

if (!$tripId) exit;

/* ======================
   UPDATE PAYMENT
====================== */
$stmt = $conn->prepare("
    UPDATE payments
    SET status='success', mpesa_receipt=?
    WHERE trip_id=? AND status='pending'
");
$stmt->bind_param("si", $receipt, $tripId);
$stmt->execute();

/* ======================
   MARK TRIP PAID
====================== */
$stmt = $conn->prepare("
    UPDATE trips
    SET payment_status='paid'
    WHERE id=?
");
$stmt->bind_param("i", $tripId);
$stmt->execute();
