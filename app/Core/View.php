<?php

namespace App\Core;

class View
{
    public static function render(
        string $view,
        array $data = []
    ): void {
        $basePath = dirname(__DIR__, 2);

        $site = require $basePath . '/config/site.php';

        extract($data, EXTR_SKIP);

        ob_start();

        require $basePath . "/resources/views/{$view}.php";

        $content = ob_get_clean();

        require $basePath . '/resources/views/layouts/app.php';
    }
}