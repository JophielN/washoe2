<?php
require_once __DIR__ . '/../config/app.php';

function getMidtransSnapUrl($orderId, $grossAmount, $customerDetails, $itemDetails) {
    if (!defined('MIDTRANS_SERVER_KEY') || empty(MIDTRANS_SERVER_KEY)) {
        return null;
    }

    $url = MIDTRANS_IS_PRODUCTION 
        ? 'https://app.midtrans.com/snap/v1/transactions' 
        : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

    $payload = [
        'transaction_details' => [
            'order_id' => 'WASHOE-' . $orderId,
            'gross_amount' => (int) $grossAmount
        ],
        'customer_details' => $customerDetails,
        'item_details' => $itemDetails,
        'callbacks' => [
            'finish' => 'http://localhost' . APP_URL . '/user/payment_finish.php'
        ]
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    
    $headers = [
        'Accept: application/json',
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode(MIDTRANS_SERVER_KEY . ':')
    ];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode == 201) {
        $response = json_decode($result, true);
        return $response['redirect_url'] ?? null;
    }

    return null;
}
