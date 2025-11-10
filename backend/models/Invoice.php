<?php
class Invoice {
    private $conn;
    private $table = 'invoices';

    public $id;
    public $client_id;
    public $amount;
    public $due_date;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = 'SELECT i.id, i.client_id, c.name as client_name, i.amount, i.due_date, i.status, i.created_at FROM ' . $this->table . ' i LEFT JOIN clients c ON i.client_id = c.id';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function read_single() {
        $query = 'SELECT i.id, i.client_id, c.name as client_name, i.amount, i.due_date, i.status, i.created_at FROM ' . $this->table . ' i LEFT JOIN clients c ON i.client_id = c.id WHERE i.id = ? LIMIT 0,1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->client_id = $row['client_id'];
        $this->client_name = $row['client_name'];
        $this->amount = $row['amount'];
        $this->due_date = $row['due_date'];
        $this->status = $row['status'];
    }

    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' SET client_id = :client_id, amount = :amount, due_date = :due_date, status = :status';
        $stmt = $this->conn->prepare($query);

        $this->client_id = htmlspecialchars(strip_tags($this->client_id));
        $this->amount = htmlspecialchars(strip_tags($this->amount));
        $this->due_date = htmlspecialchars(strip_tags($this->due_date));
        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(':client_id', $this->client_id);
        $stmt->bindParam(':amount', $this->amount);
        $stmt->bindParam(':due_date', $this->due_date);
        $stmt->bindParam(':status', $this->status);

        if($stmt->execute()) {
            return true;
        }
        printf("Error: %s.\n", $stmt->error);
        return false;
    }

    public function update() {
        $query = 'UPDATE ' . $this->table . ' SET client_id = :client_id, amount = :amount, due_date = :due_date, status = :status WHERE id = :id';
        $stmt = $this->conn->prepare($query);

        $this->client_id = htmlspecialchars(strip_tags($this->client_id));
        $this->amount = htmlspecialchars(strip_tags($this->amount));
        $this->due_date = htmlspecialchars(strip_tags($this->due_date));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':client_id', $this->client_id);
        $stmt->bindParam(':amount', $this->amount);
        $stmt->bindParam(':due_date', $this->due_date);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        printf("Error: %s.\n", $stmt->error);
        return false;
    }

    public function delete() {
        $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);
        if($stmt->execute()) {
            return true;
        }
        printf("Error: %s.\n", $stmt->error);
        return false;
    }
}
