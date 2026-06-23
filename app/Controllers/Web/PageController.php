<?php

namespace App\Controllers\Web;

use App\Core\Controller;

class PageController extends Controller
{
    public function __construct()
    {
        parent::__construct('Web');
    }

    public function about(): void
    {
        echo $this->view->render('about', [
            'title'       => 'About — Pedro Leandro',
            'currentPath' => '/sobre',
        ]);
    }
}