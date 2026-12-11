<?php

namespace App\Controllers;

use Config\Database;

class Home extends BaseController
{
    public function index(): string
    {
        $db = Database::connect();

        $articles = $db->table('articles')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('welcome_message', [
            'articles' => $articles
        ]);
    }

    public function show($id): string
    {
        $db = Database::connect();

        $article = $db->table('articles')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        return view('article', [
            'article' => $article
        ]);
    }

    public function category($id): string
    {
        $db = Database::connect();

        $articles = $db->table('articles')
            ->where('category_id', $id)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        $category = $db->table('categories')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        return view('category_articles', [
            'articles' => $articles,
            'category' => $category
        ]);
    }
}
