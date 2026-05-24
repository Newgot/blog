<?php

declare(strict_types=1);

namespace app\Controllers;

use Smarty;

abstract class Controller
{
    protected function smarty(): Smarty
    {
        $smarty = new Smarty();
        $smarty->setTemplateDir(__DIR__ . '/../../templates/');
        $smarty->setCompileDir(__DIR__ . '/../../templates_c/');
        return $smarty;
    }
}