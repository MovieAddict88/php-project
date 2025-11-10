<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../controllers/AuthController.php';

$authController = new AuthController();

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['username']) && !empty($data['password']) && !empty($data['email'])) {
    echo $authController->register($data);
} else {
    echo json_encode(['message' => 'Incomplete data.']);
}
