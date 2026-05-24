<?php

declare(strict_types=1);

namespace app\Models;

use app\Database\DB;
use PDO;

class Category
{
    public static function allWithPosts(): array
    {
        $sql = "
            SELECT c.*, COUNT(pc.post_id) as posts_count
            FROM categories c
            JOIN post_category pc ON pc.category_id = c.id
            JOIN posts p ON p.id = pc.post_id
            GROUP BY c.id
        ";
        return DB::conn()->query($sql)->fetchAll();
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = DB::conn()->prepare("SELECT * FROM categories WHERE slug = :slug");
        $stmt->execute(['slug' => $slug]);
        $cat = $stmt->fetch();
        return $cat ?: null;
    }

    public static function getPosts(int $categoryId, string $sort = 'date', int $limit = 10, int $offset = 0): array
    {
        $orderBy = $sort === 'views' ? 'p.views DESC' : 'p.published_at DESC';

        $sql = "
            SELECT p.*
            FROM posts p
            JOIN post_category pc ON pc.post_id = p.id
            WHERE pc.category_id = :cid
            ORDER BY $orderBy
            LIMIT :limit OFFSET :offset
        ";

        $stmt = DB::conn()->prepare($sql);
        $stmt->bindValue(':cid', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function countPosts(int $categoryId): int
    {
        $stmt = DB::conn()->prepare("
            SELECT COUNT(*) as cnt
            FROM posts p
            JOIN post_category pc ON pc.post_id = p.id
            WHERE pc.category_id = :cid
        ");
        $stmt->execute(['cid' => $categoryId]);
        return (int)$stmt->fetch()['cnt'];
    }

    public static function latestPosts(int $categoryId, int $limit = 3): array
    {
        $sql = "
            SELECT p.*
            FROM posts p
            JOIN post_category pc ON pc.post_id = p.id
            WHERE pc.category_id = :cid
            ORDER BY p.published_at DESC
            LIMIT :limit
        ";
        $stmt = DB::conn()->prepare($sql);
        $stmt->bindValue(':cid', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
