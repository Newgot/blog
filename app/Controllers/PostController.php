<?php

declare(strict_types=1);

namespace app\Controllers;

use app\Models\Post;

class PostController extends Controller
{
    public function show(string $slug): void
    {
        $post = Post::findBySlug($slug);
        if (!$post) {
            http_response_code(404);
            echo "Post not found";
            return;
        }

        Post::incrementViews($post['id']);
        $categories = Post::getCategories($post['id']);
        $similar = Post::similar($post['id'], 3);

        $smarty = $this->smarty();
        $smarty->assign('post', $post);
        $smarty->assign('categories', $categories);
        $smarty->assign('similar', $similar);
        $smarty->display('post.tpl');
    }
}
