<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-control-allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../utils/auth.php';
require_auth();

include_once '../../controllers/ClientController.php';

$clientController = new ClientController();
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['id']) &&!empty($data['name']) && !empty($data['email']) && !empty($data['phone']) && !empty($data['address']) && !empty($data['status']) && !empty($data['due_date']) && !empty($data['user_id'])) {
    echo $clientController->update($data);
} else {
    echo json_encode(['message' => 'Incomplete data.']);
}
