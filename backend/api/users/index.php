<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../utils/auth.php';
require_auth();

include_once '../../controllers/UserController.php';

$userController = new UserController();

if (isset($_GET['id'])) {
    echo $userController->read_single($_GET['id']);
} else {
    echo $userController->read();
}
