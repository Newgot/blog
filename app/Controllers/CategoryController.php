<?php

declare(strict_types=1);

namespace app\Controllers;

use app\Models\Category;

class CategoryController extends Controller
{
    public function show(string $slug): void
    {
        $category = Category::findBySlug($slug);
        if (!$category) {
            http_response_code(404);
            echo "Category not found";
            return;
        }

        $sort = $_GET['sort'] ?? 'date';
        if (!in_array($sort, ['date', 'views'], true)) {
            $sort = 'date';
        }

        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;
        $total = Category::countPosts($category['id']);
        $offset = ($page - 1) * $perPage;

        $posts = Category::getPosts($category['id'], $sort, $perPage, $offset);
        $pages = (int)ceil($total / $perPage);

        $smarty = $this->smarty();
        $smarty->assign('category', $category);
        $smarty->assign('posts', $posts);
        $smarty->assign('page', $page);
        $smarty->assign('pages', $pages);
        $smarty->assign('sort', $sort);
        $smarty->display('category.tpl');
    }
}
