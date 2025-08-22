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

    public function delete(int $userId, int $postId): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM $this->table WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $postId, $userId);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public function listAll(): array
    {
        $sql = "SELECT p.*, u.fullname, u.profile_pic,
                   COALESCE(SUM(r.reaction='like'),0) AS likes,
                   COALESCE(SUM(r.reaction='dislike'),0) AS dislikes
            FROM posts p
            JOIN users u ON u.id=p.user_id
            LEFT JOIN post_reactions r ON r.post_id=p.id
            GROUP BY p.id
            ORDER BY p.created_at DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function react(int $userId, int $postId, string $reaction): array
    {
        $reaction = $reaction === 'dislike' ? 'dislike' : 'like';
        $stmt = $this->conn->prepare("INSERT INTO post_reactions (post_id, user_id, reaction) VALUES (?,?,?)
            ON DUPLICATE KEY UPDATE reaction=VALUES(reaction)");
        $stmt->bind_param("iis", $postId, $userId, $reaction);
        $stmt->execute();

        $sql = "SELECT 
                  COALESCE(SUM(reaction='like'),0) AS likes,
                  COALESCE(SUM(reaction='dislike'),0) AS dislikes
                FROM post_reactions WHERE post_id=?";
        $stmt2 = $this->conn->prepare($sql);
        $stmt2->bind_param("i", $postId);
        $stmt2->execute();
        $result = $stmt2->get_result()->fetch_assoc();
        return ['likes' => (int)$result['likes'], 'dislikes' => (int)$result['dislikes']];
    }
}
