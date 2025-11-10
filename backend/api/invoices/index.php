<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../utils/auth.php';
require_auth();

include_once '../../controllers/InvoiceController.php';

$invoiceController = new InvoiceController();

if (isset($_GET['id'])) {
    echo $invoiceController->read_single($_GET['id']);
} else {
    echo $invoiceController->read();
}
