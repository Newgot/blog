<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use app\Database\DB;

$pdo = DB::conn();

$sql = file_get_contents(__DIR__ . '/schema.sql');
$pdo->exec($sql);

function slugify(string $text): string
{
    $text = mb_strtolower($text, 'UTF-8');
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = trim($text, '-');
    return $text ?: uniqid();
}

$categories = [
    'PHP',
    'MySQL',
    'Web Development',
    'DevOps',
    'Frontend',
];

$catIds = [];

$stmt = $pdo->prepare("INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description)");

foreach ($categories as $name) {
    $slug = slugify($name);
    $stmt->execute([
        'name' => $name,
        'slug' => $slug,
        'description' => "Описание категории {$name}",
    ]);
    $catIds[] = $pdo->lastInsertId();
}

$postStmt = $pdo->prepare("
    INSERT INTO posts (title, slug, image, description, content, views, published_at)
    VALUES (:title, :slug, :image, :description, :content, :views, :published_at)
");

$linkStmt = $pdo->prepare("
    INSERT INTO post_category (post_id, category_id) VALUES (:post_id, :category_id)
");

for ($i = 1; $i <= 30; $i++) {
    $title = "Статья {$i}";
    $slug = slugify($title);
    $postStmt->execute([
        'title' => $title,
        'slug' => $slug,
        'image' => null,
        'description' => "Краткое описание статьи {$i}",
        'content' => "Полный текст статьи {$i}. Здесь может быть любой контент.",
        'views' => rand(0, 200),
        'published_at' => date('Y-m-d H:i:s', strtotime("-{$i} days")),
    ]);
    $postId = $pdo->lastInsertId();

    $used = [];
    $count = rand(1, 3);
    for ($j = 0; $j < $count; $j++) {
        $cid = $catIds[array_rand($catIds)];
        if (in_array($cid, $used, true)) {
            continue;
        }
        $used[] = $cid;
        $linkStmt->execute([
            'post_id' => $postId,
            'category_id' => $cid,
        ]);
    }
}

echo "Seed completed\n";
