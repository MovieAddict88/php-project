<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../controllers/ClientController.php';

$clientController = new ClientController();
echo $clientController->read_status_counts();
