<?php
class DisconnectedClient {
    private $conn;
    private $table = 'disconnected_clients';

    public $id;
    public $client_id;
    public $reason;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = 'SELECT d.id, d.client_id, c.name as client_name, d.reason, d.disconnection_date FROM ' . $this->table . ' d LEFT JOIN clients c ON d.client_id = c.id';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' SET client_id = :client_id, reason = :reason';
        $stmt = $this->conn->prepare($query);

        $this->client_id = htmlspecialchars(strip_tags($this->client_id));
        $this->reason = htmlspecialchars(strip_tags($this->reason));

        $stmt->bindParam(':client_id', $this->client_id);
        $stmt->bindParam(':reason', $this->reason);

        if($stmt->execute()) {
            // Update client status to DISCONNECTED
            $update_query = 'UPDATE clients SET status = "DISCONNECTED" WHERE id = :client_id';
            $update_stmt = $this->conn->prepare($update_query);
            $update_stmt->bindParam(':client_id', $this->client_id);
            $update_stmt->execute();
            return true;
        }
        printf("Error: %s.\n", $stmt->error);
        return false;
    }

    public function reconnect() {
        $query = 'DELETE FROM ' . $this->table . ' WHERE client_id = :client_id';
        $stmt = $this->conn->prepare($query);
        $this->client_id = htmlspecialchars(strip_tags($this->client_id));
        $stmt->bindParam(':client_id', $this->client_id);

        if($stmt->execute()) {
            // Update client status to PENDING
            $update_query = 'UPDATE clients SET status = "PENDING" WHERE id = :client_id';
            $update_stmt = $this->conn->prepare($update_query);
            $update_stmt->bindParam(':client_id', $this->client_id);
            $update_stmt->execute();
            return true;
        }
        printf("Error: %s.\n", $stmt->error);
        return false;
    }
}
