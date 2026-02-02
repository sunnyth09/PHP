<?php

namespace Core;

use eftec\bladeone\BladeOne;

class Controller
{
    protected $blade;

    public function __construct()
    {
        $views = __DIR__ . '/../app/Views';
        $cache = __DIR__ . '/../storage/cache';

        // BladeOne::MODE_DEBUG = 1 (compile mỗi lần request, tốt cho dev)
        // BladeOne::MODE_AUTO = 0 (chỉ compile khi file view đổi, tốt cho production)
        $this->blade = new BladeOne($views, $cache, BladeOne::MODE_DEBUG);
    }

    protected function view($view, $data = [])
    {
        echo $this->blade->run($view, $data);
    }

    protected function redirect($url)
    {
        header("Location: " . $url);
        exit();
    }
}
