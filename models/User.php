<?php

class User {
    private $conn;
    public $username;
    public $password;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($username, $password) {
        $query = "SELECT id, username, password FROM users WHERE username = ? LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $password === trim($user['password'])) {
            return $user;
        }

        return false;
    }

    public function create() {
        $sql = "INSERT INTO users (username, password) VALUES (:un, :pw)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':un' => $this->username,
            ':pw' => $this->password
        ]);
    }

    public function update($id) {
        $sql = "UPDATE users SET username = :un, password = :pw WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':un' => $this->username,
            ':pw' => $this->password,
            ':id' => $id
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([$id]);
    }

    public function getById($id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //  obtener todos
    public function getAll() {
        $sql = "SELECT * FROM users ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt;
    }

    // buscador
    public function searchUser($keyword) {
        $sql = "SELECT * FROM users 
                WHERE username LIKE :kw 
                ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':kw' => "%{$keyword}%"
        ]);

        return $stmt;
    }
}