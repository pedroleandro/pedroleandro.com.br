<?php

namespace App\Controllers\Web;

use App\Core\Controller;

class HomeController extends Controller
{
    public function __construct()
    {
        parent::__construct('Web');
    }

    public function index(): void
    {
        echo $this->view->render('home', [
            'title'       => 'Pedro Leandro',
            'currentPath' => '/',
        ]);
    }
}