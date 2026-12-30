<?php

namespace App\Controllers;

use App\Core\View;

class HomeController
{
    public function index(): void
    {
        View::render('pages/home', [
            'title' => 'Home',
            'name' => 'Your Name'
        ]);
    }

    public function about(): void
    {
        View::render('pages/about', [
            'title' => 'About Me'
        ]);
    }
}