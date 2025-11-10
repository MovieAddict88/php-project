<?php
include_once '../../config/database.php';
include_once '../../models/User.php';

class UserController {
    public function read() {
        $database = new Database();
        $db = $database->connect();
        $user = new User($db);
        $result = $user->read();
        $num = $result->rowCount();

        if($num > 0) {
            $users_arr = array();
            $users_arr['data'] = array();
            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $user_item = array(
                    'id' => $id,
                    'username' => $username,
                    'email' => $email,
                    'role' => $role,
                );
                array_push($users_arr['data'], $user_item);
            }
            return json_encode($users_arr);
        } else {
            return json_encode(['message' => 'No users found.']);
        }
    }

    public function update($data) {
        $database = new Database();
        $db = $database->connect();
        $user = new User($db);

        $user->id = $data['id'];
        $user->username = $data['username'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        if($user->update_user()) {
            return json_encode(['message' => 'User updated successfully.']);
        } else {
            return json_encode(['message' => 'User not updated.']);
        }
    }

    public function delete($id) {
        $database = new Database();
        $db = $database->connect();
        $user = new User($db);
        $user->id = $id;

        if($user->delete()) {
            return json_encode(['message' => 'User deleted successfully.']);
        } else {
            return json_encode(['message' => 'User not deleted.']);
        }
    }

    public function read_single($id) {
        $database = new Database();
        $db = $database->connect();
        $user = new User($db);
        $user->id = $id;
        $user->read_single();

        $user_arr = array(
            'id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
        );

        return json_encode($user_arr);
    }
}
