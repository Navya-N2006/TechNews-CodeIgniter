<?php

namespace App\Controllers;

use Config\Database;

class AdminController extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(site_url('login'));
        }

        $db = Database::connect();

        $articles = $db->table('articles')
            ->select('articles.*, categories.name AS category_name')
            ->join('categories', 'categories.id = articles.category_id', 'left')
            ->orderBy('articles.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin', [
            'articles' => $articles
        ]);
    }
}
