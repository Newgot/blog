<?php

declare(strict_types=1);

namespace app\Controllers;

use app\Models\Post;

class HomeController extends Controller
{
    public function index(): void
    {
        $smarty = $this->smarty();
        $categories = Post::latestByCategory();

        $smarty->assign('categories', $categories);
        $smarty->display('home.tpl');
    }
}
