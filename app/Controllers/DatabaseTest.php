<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class DatabaseTest extends Controller
{
    public function index()
    {
        $db = Database::connect();

        $query = $db->query("SELECT * FROM articles");

        $articles = $query->getResult();

        echo "<h2>Database Connection Successful!</h2>";
        echo "<h3>Articles Found: " . count($articles) . "</h3>";

        foreach ($articles as $article) {
            echo "<p>" . $article->title . "</p>";
        }
    }
}