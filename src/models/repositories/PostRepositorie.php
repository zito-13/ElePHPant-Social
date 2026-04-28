<?php
abstract class PostRepositorie extends Bdd
{

    private static function request($request)
    {
        $result = self::getInstance()->query($request);
        return $result;
    }

    public static function create(Post $post): bool
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $titre = $post->getTitre();
        $mess = $post->getMessage();
        $userId = $_SESSION['userid'] ?? null;
        $pdo = self::getInstance();
        $stmt = $pdo->prepare("INSERT INTO posts (titre, message, user_id) VALUES (:titre, :message, :user_id)");
        return $stmt->execute([':titre' => $titre, ':message' => $mess, ':user_id' => $userId]);
    }

    public static function getAll(): array
    {
        $pdo = self::getInstance();
        $stmt = $pdo->query("SELECT posts.id, posts.titre, posts.message, posts.user_id, posts.created_at, users.firstName FROM posts LEFT JOIN users ON posts.user_id = users.id ORDER BY posts.id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function delete(int $id): void
    {
        $pdo = self::getInstance();
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
    }

    public static function update($id, $titre, $message)
    {
        $pdo = self::getInstance();
        $sql = "UPDATE posts SET titre = :titre, message = :message WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':titre' => $titre, ':message' => $message, ':id' => $id]);
    }
}
