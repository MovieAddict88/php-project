<?php
include_once '../../config/database.php';
include_once '../../models/DisconnectedClient.php';

class DisconnectedClientController {
    public function read() {
        $database = new Database();
        $db = $database->connect();
        $disconnected_client = new DisconnectedClient($db);
        $result = $disconnected_client->read();
        $num = $result->rowCount();

        if($num > 0) {
            $disconnected_clients_arr = array();
            $disconnected_clients_arr['data'] = array();
            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $disconnected_client_item = array(
                    'id' => $id,
                    'client_id' => $client_id,
                    'client_name' => $client_name,
                    'reason' => $reason,
                    'disconnection_date' => $disconnection_date
                );
                array_push($disconnected_clients_arr['data'], $disconnected_client_item);
            }
            return json_encode($disconnected_clients_arr);
        } else {
            return json_encode(['message' => 'No disconnected clients found.']);
        }
    }

    public function create($data) {
        $database = new Database();
        $db = $database->connect();
        $disconnected_client = new DisconnectedClient($db);

        $disconnected_client->client_id = $data['client_id'];
        $disconnected_client->reason = $data['reason'];

        if($disconnected_client->create()) {
            return json_encode(['message' => 'Client disconnected successfully.']);
        } else {
            return json_encode(['message' => 'Client not disconnected.']);
        }
    }

    public function reconnect($data) {
        $database = new Database();
        $db = $database->connect();
        $disconnected_client = new DisconnectedClient($db);

        $disconnected_client->client_id = $data['client_id'];

        if($disconnected_client->reconnect()) {
            return json_encode(['message' => 'Client reconnected successfully.']);
        } else {
            return json_encode(['message' => 'Client not reconnected.']);
        }
    }
}
