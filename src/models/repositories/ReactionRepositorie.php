<?php
abstract class ReactionRepositorie extends Bdd
{

    public static function getReaction(int $post_id, int $user_id)
    {
        $pdo = self::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM reactions WHERE post_id = ? AND user_id = ?");
        $stmt->execute([$post_id, $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function add(int $post_id, int $user_id, string $action): void
    {
        $pdo = self::getInstance();
        $pdo->prepare("INSERT INTO reactions (post_id, user_id, action) VALUES (?, ?, ?)")
            ->execute([$post_id, $user_id, $action]);
    }

    public static function update(int $post_id, int $user_id, string $action): void
    {
        $pdo = self::getInstance();
        $pdo->prepare("UPDATE reactions SET action = ? WHERE post_id = ? AND user_id = ?")
            ->execute([$action, $post_id, $user_id]);
    }

    public static function delete(int $post_id, int $user_id): void
    {
        $pdo = self::getInstance();
        $pdo->prepare("DELETE FROM reactions WHERE post_id = ? AND user_id = ?")
            ->execute([$post_id, $user_id]);
    }
    public static function getCounts(int $post_id): array
    {
        $pdo = self::getInstance();
        $stmt = $pdo->prepare("SELECT action, COUNT(*) as total FROM reactions WHERE post_id = ? GROUP BY action");
        $stmt->execute([$post_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
