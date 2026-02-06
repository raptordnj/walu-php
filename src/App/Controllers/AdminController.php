<?php

declare(strict_types=1);

namespace App\Controllers;

use Walu\Core\Controller;
use Walu\Core\Response;

final class AdminController extends Controller
{
    public function index(): Response
    {
        return $this->render('admin/index', [
            'title' => 'Admin',
        ]);
    }
}
