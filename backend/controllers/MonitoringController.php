<?php
include_once '../../config/database.php';
include_once '../../models/Monitoring.php';

class MonitoringController {
    public function read() {
        $database = new Database();
        $db = $database->connect();
        $monitoring = new Monitoring($db);
        $result = $monitoring->read();
        $num = $result->rowCount();

        if($num > 0) {
            $monitoring_arr = array();
            $monitoring_arr['data'] = array();
            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $monitoring_item = array(
                    'id' => $id,
                    'user_id' => $user_id,
                    'user_name' => $user_name,
                    'client_id' => $client_id,
                    'client_name' => $client_name,
                    'activity' => $activity,
                    'timestamp' => $timestamp
                );
                array_push($monitoring_arr['data'], $monitoring_item);
            }
            return json_encode($monitoring_arr);
        } else {
            return json_encode(['message' => 'No monitoring data found.']);
        }
    }

    public function create($data) {
        $database = new Database();
        $db = $database->connect();
        $monitoring = new Monitoring($db);

        $monitoring->user_id = $data['user_id'] ?? null;
        $monitoring->client_id = $data['client_id'] ?? null;
        $monitoring->activity = $data['activity'];

        if($monitoring->create()) {
            return json_encode(['message' => 'Monitoring data created successfully.']);
        } else {
            return json_encode(['message' => 'Monitoring data not created.']);
        }
    }
}
