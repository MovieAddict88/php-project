<?php
include_once '../../config/database.php';
include_once '../../models/Invoice.php';

class InvoiceController {
    public function read() {
        $database = new Database();
        $db = $database->connect();
        $invoice = new Invoice($db);
        $result = $invoice->read();
        $num = $result->rowCount();

        if($num > 0) {
            $invoices_arr = array();
            $invoices_arr['data'] = array();
            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $invoice_item = array(
                    'id' => $id,
                    'client_id' => $client_id,
                    'client_name' => $client_name,
                    'amount' => $amount,
                    'due_date' => $due_date,
                    'status' => $status,
                    'created_at' => $created_at
                );
                array_push($invoices_arr['data'], $invoice_item);
            }
            return json_encode($invoices_arr);
        } else {
            return json_encode(['message' => 'No invoices found.']);
        }
    }

    public function create($data) {
        $database = new Database();
        $db = $database->connect();
        $invoice = new Invoice($db);

        $invoice->client_id = $data['client_id'];
        $invoice->amount = $data['amount'];
        $invoice->due_date = $data['due_date'];
        $invoice->status = $data['status'] ?? 'UNPAID';

        if($invoice->create()) {
            return json_encode(['message' => 'Invoice created successfully.']);
        } else {
            return json_encode(['message' => 'Invoice not created.']);
        }
    }

    public function update($data) {
        $database = new Database();
        $db = $database->connect();
        $invoice = new Invoice($db);

        $invoice->id = $data['id'];
        $invoice->client_id = $data['client_id'];
        $invoice->amount = $data['amount'];
        $invoice->due_date = $data['due_date'];
        $invoice->status = $data['status'];

        if($invoice->update()) {
            return json_encode(['message' => 'Invoice updated successfully.']);
        } else {
            return json_encode(['message' => 'Invoice not updated.']);
        }
    }

    public function delete($id) {
        $database = new Database();
        $db = $database->connect();
        $invoice = new Invoice($db);
        $invoice->id = $id;

        if($invoice->delete()) {
            return json_encode(['message' => 'Invoice deleted successfully.']);
        } else {
            return json_encode(['message' => 'Invoice not deleted.']);
        }
    }

    public function read_single($id) {
        $database = new Database();
        $db = $database->connect();
        $invoice = new Invoice($db);
        $invoice->id = $id;
        $invoice->read_single();

        $invoice_arr = array(
            'id' => $invoice->id,
            'client_id' => $invoice->client_id,
            'client_name' => $invoice->client_name,
            'amount' => $invoice->amount,
            'due_date' => $invoice->due_date,
            'status' => $invoice->status,
        );

        return json_encode($invoice_arr);
    }
}
