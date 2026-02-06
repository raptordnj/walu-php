<?php

declare(strict_types=1);

namespace App\Controllers;

use Walu\Core\Controller;
use Walu\Core\Response;

final class HomeController extends Controller
{
    public function index(): Response
    {
        return $this->render('home/index', [
            'title' => 'Welcome',
        ]);
    }

    public function maintenance(): Response
    {
        return $this->render('home/maintenance', [
            'title' => 'Maintenance',
        ]);
    }
}
