<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../utils/auth.php';
require_auth();

include_once '../../controllers/PaymentController.php';

$paymentController = new PaymentController();
echo $paymentController->read();
