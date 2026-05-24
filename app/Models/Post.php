<?php

declare(strict_types=1);

namespace app\Models;

use app\Database\DB;
use PDO;

class Post
{
    public static function findBySlug(string $slug): ?array
    {
        $stmt = DB::conn()->prepare("SELECT * FROM posts WHERE slug = :slug");
        $stmt->execute(['slug' => $slug]);
        $post = $stmt->fetch();
        return $post ?: null;
    }

    public static function incrementViews(int $id): void
    {
        $stmt = DB::conn()->prepare("UPDATE posts SET views = views + 1 WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public static function getCategories(int $postId): array
    {
        $sql = "
            SELECT c.*
            FROM categories c
            JOIN post_category pc ON pc.category_id = c.id
            WHERE pc.post_id = :pid
        ";
        $stmt = DB::conn()->prepare($sql);
        $stmt->execute(['pid' => $postId]);
        return $stmt->fetchAll();
    }

    public static function similar(int $postId, int $limit = 3): array
    {
        $sql = "
            SELECT DISTINCT p.*
            FROM posts p
            JOIN post_category pc ON pc.post_id = p.id
            WHERE pc.category_id IN (
                SELECT category_id FROM post_category WHERE post_id = :pid
            )
            AND p.id != :pid
            ORDER BY p.published_at DESC
            LIMIT :limit
        ";
        $stmt = DB::conn()->prepare($sql);
        $stmt->bindValue(':pid', $postId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function latestByCategory(): array
    {
        // Для главной: категории + 3 последних поста
        $sql = "
            SELECT c.id as category_id, c.name as category_name, c.slug as category_slug,
                   c.description as category_description,
                   p.id as post_id, p.title, p.slug, p.description, p.published_at
            FROM categories c
            JOIN post_category pc ON pc.category_id = c.id
            JOIN posts p ON p.id = pc.post_id
            ORDER BY c.id, p.published_at DESC
        ";
        $rows = DB::conn()->query($sql)->fetchAll();

        $result = [];
        foreach ($rows as $row) {
            $cid = $row['category_id'];
            if (!isset($result[$cid])) {
                $result[$cid] = [
                    'id' => $cid,
                    'name' => $row['category_name'],
                    'slug' => $row['category_slug'],
                    'description' => $row['category_description'],
                    'posts' => [],
                ];
            }
            if (count($result[$cid]['posts']) < 3) {
                $result[$cid]['posts'][] = [
                    'id' => $row['post_id'],
                    'title' => $row['title'],
                    'slug' => $row['slug'],
                    'description' => $row['description'],
                    'published_at' => $row['published_at'],
                ];
            }
        }

        return array_values($result);
    }
}
