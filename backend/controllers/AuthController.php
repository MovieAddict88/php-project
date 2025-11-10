<?php
include_once '../../config/database.php';
include_once '../../models/User.php';

class AuthController {
    public function register($data) {
        $database = new Database();
        $db = $database->connect();
        $user = new User($db);

        $user->username = $data['username'];
        $user->password = password_hash($data['password'], PASSWORD_BCRYPT);
        $user->email = $data['email'];
        $user->role = $data['role'] ?? 'user';

        if($user->create()) {
            return json_encode(['message' => 'User created successfully.']);
        } else {
            return json_encode(['message' => 'User not created.']);
        }
    }

    public function login($data) {
        $database = new Database();
        $db = $database->connect();
        $user = new User($db);
        $user->email = $data['email'];

        $result = $user->findByEmail();
        $num = $result->rowCount();

        if($num > 0) {
            $row = $result->fetch(PDO::FETCH_ASSOC);
            extract($row);
            if(password_verify($data['password'], $password)) {
                session_start();
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role;
                return json_encode(['message' => 'Login successful.']);
            } else {
                return json_encode(['message' => 'Login failed. Incorrect password.']);
            }
        } else {
            return json_encode(['message' => 'Login failed. User not found.']);
        }
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        return json_encode(['message' => 'Logout successful.']);
    }
}
