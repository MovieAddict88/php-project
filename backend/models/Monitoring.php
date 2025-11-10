<?php
class Monitoring {
    private $conn;
    private $table = 'monitoring';

    public $id;
    public $user_id;
    public $client_id;
    public $activity;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = 'SELECT m.id, m.user_id, u.username as user_name, m.client_id, c.name as client_name, m.activity, m.timestamp FROM ' . $this->table . ' m LEFT JOIN users u ON m.user_id = u.id LEFT JOIN clients c ON m.client_id = c.id';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' SET user_id = :user_id, client_id = :client_id, activity = :activity';
        $stmt = $this->conn->prepare($query);

        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->client_id = htmlspecialchars(strip_tags($this->client_id));
        $this->activity = htmlspecialchars(strip_tags($this->activity));

        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':client_id', $this->client_id);
        $stmt->bindParam(':activity', $this->activity);

        if($stmt->execute()) {
            return true;
        }
        printf("Error: %s.\n", $stmt->error);
        return false;
    }
}
