<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../controllers/PaymentController.php';

$paymentController = new PaymentController();

if (
    !empty($_POST['invoice_id']) &&
    !empty($_POST['amount']) &&
    !empty($_POST['payment_method']) &&
    !empty($_POST['payment_name']) &&
    !empty($_POST['payment_number'])
) {
    echo $paymentController->create($_POST, $_FILES);
} else {
    echo json_encode(['message' => 'Incomplete data.']);
}
