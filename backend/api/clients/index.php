<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../utils/auth.php';
require_auth();

include_once '../../controllers/ClientController.php';

$clientController = new ClientController();

if (isset($_GET['id'])) {
    echo $clientController->read_single($_GET['id']);
} else {
    echo $clientController->read();
}
