<?php
include_once '../../config/database.php';
include_once '../../models/Payment.php';

class PaymentController {
    public function read() {
        $database = new Database();
        $db = $database->connect();
        $payment = new Payment($db);
        $result = $payment->read();
        $num = $result->rowCount();

        if($num > 0) {
            $payments_arr = array();
            $payments_arr['data'] = array();
            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $payment_item = array(
                    'id' => $id,
                    'invoice_id' => $invoice_id,
                    'invoice_amount' => $invoice_amount,
                    'amount' => $amount,
                    'payment_method' => $payment_method,
                    'reference_number' => $reference_number,
                    'payment_name' => $payment_name,
                    'payment_number' => $payment_number,
                    'proof_attachment' => $proof_attachment,
                    'payment_date' => $payment_date
                );
                array_push($payments_arr['data'], $payment_item);
            }
            return json_encode($payments_arr);
        } else {
            return json_encode(['message' => 'No payments found.']);
        }
    }

    public function create($data, $file) {
        $database = new Database();
        $db = $database->connect();
        $payment = new Payment($db);

        $payment->invoice_id = $data['invoice_id'];
        $payment->amount = $data['amount'];
        $payment->payment_method = $data['payment_method'];
        $payment->reference_number = $data['reference_number'];
        $payment->payment_name = $data['payment_name'];
        $payment->payment_number = $data['payment_number'];

        if (isset($file['proof_attachment'])) {
            $target_dir = "../../uploads/proofs/";
            $target_file = $target_dir . basename($file["proof_attachment"]["name"]);
            if (move_uploaded_file($file["proof_attachment"]["tmp_name"], $target_file)) {
                $payment->proof_attachment = $target_file;
            }
        }

        if($payment->create()) {
            return json_encode(['message' => 'Payment created successfully.']);
        } else {
            return json_encode(['message' => 'Payment not created.']);
        }
    }
}
