<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../utils/auth.php';
require_auth();

include_once '../../controllers/InvoiceController.php';

$invoiceController = new InvoiceController();
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['id']) && !empty($data['client_id']) && !empty($data['amount']) && !empty($data['due_date']) && !empty($data['status'])) {
    echo $invoiceController->update($data);
} else {
    echo json_encode(['message' => 'Incomplete data.']);
}
