<?php
include_once '../../config/database.php';
include_once '../../models/Client.php';

class ClientController {
    public function read() {
        $database = new Database();
        $db = $database->connect();
        $client = new Client($db);
        $result = $client->read();
        $num = $result->rowCount();

        if($num > 0) {
            $clients_arr = array();
            $clients_arr['data'] = array();
            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $client_item = array(
                    'id' => $id,
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address,
                    'status' => $status,
                    'due_date' => $due_date,
                    'user_name' => $user_name
                );
                array_push($clients_arr['data'], $client_item);
            }
            return json_encode($clients_arr);
        } else {
            return json_encode(['message' => 'No clients found.']);
        }
    }

    public function create($data) {
        $database = new Database();
        $db = $database->connect();
        $client = new Client($db);

        $client->name = $data['name'];
        $client->email = $data['email'];
        $client->phone = $data['phone'];
        $client->address = $data['address'];
        $client->status = $data['status'] ?? 'PENDING';
        $client->due_date = $data['due_date'];
        $client->user_id = $data['user_id'];

        if($client->create()) {
            return json_encode(['message' => 'Client created successfully.']);
        } else {
            return json_encode(['message' => 'Client not created.']);
        }
    }

    public function update($data) {
        $database = new Database();
        $db = $database->connect();
        $client = new Client($db);

        $client->id = $data['id'];
        $client->name = $data['name'];
        $client->email = $data['email'];
        $client->phone = $data['phone'];
        $client->address = $data['address'];
        $client->status = $data['status'];
        $client->due_date = $data['due_date'];
        $client->user_id = $data['user_id'];

        if($client->update()) {
            return json_encode(['message' => 'Client updated successfully.']);
        } else {
            return json_encode(['message' => 'Client not updated.']);
        }
    }

    public function delete($id) {
        $database = new Database();
        $db = $database->connect();
        $client = new Client($db);
        $client->id = $id;

        if($client->delete()) {
            return json_encode(['message' => 'Client deleted successfully.']);
        } else {
            return json_encode(['message' => 'Client not deleted.']);
        }
    }

    public function read_single($id) {
        $database = new Database();
        $db = $database->connect();
        $client = new Client($db);
        $client->id = $id;
        $client->read_single();

        $client_arr = array(
            'id' => $client->id,
            'name' => $client->name,
            'email' => $client->email,
            'phone' => $client->phone,
            'address' => $client->address,
            'status' => $client->status,
            'due_date' => $client->due_date,
            'user_name' => $client->user_id
        );

        return json_encode($client_arr);
    }

    public function read_status_counts() {
        $database = new Database();
        $db = $database->connect();
        $query = 'SELECT status, COUNT(*) as count FROM clients GROUP BY status';
        $stmt = $db->prepare($query);
        $stmt->execute();

        $counts = array(
            'PAID' => 0,
            'UNPAID' => 0,
            'PENDING' => 0,
            'DISCONNECTED' => 0
        );

        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $counts[$row['status']] = (int)$row['count'];
        }

        return json_encode($counts);
    }
}
