<?php
class User
{
    private $conn;
    private $table = "users";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->conn->prepare("SELECT id FROM $this->table WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    public function signup(string $fullname, string $email, string $password, int $age, string $profilePic): bool
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("INSERT INTO $this->table (full_name,email,password,age,profile_pic) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssis", $fullname, $email, $hash, $age, $profilePic);
        return $stmt->execute();
    }

    public function login(string $email, string $password): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id, full_name, email, age, profile_pic, created_at FROM $this->table WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function update($id, $data)
    {
        $fields = [];
        $params = [];

        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $params[] = $value;
        }

        $params[] = $id;
        $sql = "UPDATE users SET " . implode(',', $fields) . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
    }
}
