<?php
class Post
{
    private $conn;
    private $table = "posts";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function add(int $userId, ?string $description, ?string $image): int
    {
        $stmt = $this->conn->prepare("INSERT INTO $this->table (user_id, description, image) VALUES (?,?,?)");
        $stmt->bind_param("iss", $userId, $description, $image);
        $stmt->execute();
        return $this->conn->insert_id;
    }

    public function listAll()
    {
        $sql = "SELECT p.*, u.full_name, u.profile_pic,
                (SELECT COUNT(*) FROM post_reactions WHERE post_id=p.id AND reaction='like') AS likes,
                (SELECT COUNT(*) FROM post_reactions WHERE post_id=p.id AND reaction='dislike') AS dislikes
                FROM posts p
                JOIN users u ON p.user_id = u.id
                ORDER BY p.created_at DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
