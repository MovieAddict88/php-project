<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../utils/auth.php';
require_auth();

include_once '../../controllers/DisconnectedClientController.php';

$disconnectedClientController = new DisconnectedClientController();
echo $disconnectedClientController->read();
