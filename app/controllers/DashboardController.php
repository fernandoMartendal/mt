<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Page.php';

class DashboardController extends Controller
{
    public function index()
    {
        $userId = $this->requireAuth();

        $pageModel = new Page();
        $pages = $pageModel->getAllByUser($userId);

        $this->view('dashboard/home', [
            'pages' => $pages,
        ]);
    }
}

