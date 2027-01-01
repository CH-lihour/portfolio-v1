<?php

namespace App\Controllers;

use App\Core\View;

class HomeController
{
    public function index(): void
    {
        View::render('pages/home', [
            'title' => 'Home',
        ]);
    }

    public function about(): void
    {
        View::render('pages/about', [
            'title' => 'About Me'
        ]);
    }

    public function projects(): void 
    {
        View::render('pages/projects', [
            'title' => 'Project'
        ]);
    }

    public function contacts(): void
    {
        View::render('pages/contacts', [
            'title' => 'Contacts'
        ]);
    }
}