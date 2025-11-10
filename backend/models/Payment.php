<?php
class Payment {
    private $conn;
    private $table = 'payments';

    public $id;
    public $invoice_id;
    public $amount;
    public $payment_method;
    public $reference_number;
    public $payment_name;
    public $payment_number;
    public $proof_attachment;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = 'SELECT p.id, p.invoice_id, i.amount as invoice_amount, p.amount, p.payment_method, p.reference_number, p.payment_name, p.payment_number, p.proof_attachment, p.payment_date FROM ' . $this->table . ' p LEFT JOIN invoices i ON p.invoice_id = i.id';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' SET invoice_id = :invoice_id, amount = :amount, payment_method = :payment_method, reference_number = :reference_number, payment_name = :payment_name, payment_number = :payment_number, proof_attachment = :proof_attachment';
        $stmt = $this->conn->prepare($query);

        $this->invoice_id = htmlspecialchars(strip_tags($this->invoice_id));
        $this->amount = htmlspecialchars(strip_tags($this->amount));
        $this->payment_method = htmlspecialchars(strip_tags($this->payment_method));
        $this->reference_number = htmlspecialchars(strip_tags($this->reference_number));
        $this->payment_name = htmlspecialchars(strip_tags($this->payment_name));
        $this->payment_number = htmlspecialchars(strip_tags($this->payment_number));
        $this->proof_attachment = htmlspecialchars(strip_tags($this->proof_attachment));

        $stmt->bindParam(':invoice_id', $this->invoice_id);
        $stmt->bindParam(':amount', $this->amount);
        $stmt->bindParam(':payment_method', $this->payment_method);
        $stmt->bindParam(':reference_number', $this->reference_number);
        $stmt->bindParam(':payment_name', $this->payment_name);
        $stmt->bindParam(':payment_number', $this->payment_number);
        $stmt->bindParam(':proof_attachment', $this->proof_attachment);

        if($stmt->execute()) {
            return true;
        }
        printf("Error: %s.\n", $stmt->error);
        return false;
    }
}
