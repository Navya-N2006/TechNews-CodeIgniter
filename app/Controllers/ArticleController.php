<?php

namespace App\Controllers;

use Config\Database;

class ArticleController extends BaseController
{
    // Display Add Article page
    public function create(): string
    {
        $db = Database::connect();

        $categories = $db->table('categories')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return view('add_article', [
            'categories' => $categories
        ]);
    }

    // Save a new article
    public function save()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(site_url('login'));
        }

        $db = Database::connect();

        $categoryId = $this->request->getPost('category_id');

        $category = $db->table('categories')
            ->where('id', $categoryId)
            ->get()
            ->getRowArray();

        if (!$category) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please select a valid category.');
        }

        $image = $this->request->getFile('image');

        if (!$image || !$image->isValid()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please select a valid image.');
        }

        $newName = $image->getRandomName();
        $image->move(FCPATH . 'uploads', $newName);

        $data = [
            'title'          => $this->request->getPost('title'),
            'summary'        => $this->request->getPost('summary'),
            'content'        => $this->request->getPost('content'),
            'image'          => $newName,
            'category_id'    => $categoryId,
            'author'         => $this->request->getPost('author'),
            'publish_status' => 'Published',
            'created_at'     => date('Y-m-d H:i:s')
        ];

        $db->table('articles')->insert($data);

        return redirect()->to(site_url('admin'))
            ->with('success', 'Article published successfully!');
    }

    // Display existing article in Edit form
    public function edit($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(site_url('login'));
        }

        $db = Database::connect();

        $article = $db->table('articles')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Article not found.');
        }

        $categories = $db->table('categories')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return view('edit_article', [
            'article' => $article,
            'categories' => $categories
        ]);
    }

    // Update existing article
    public function update($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(site_url('login'));
        }

        $db = Database::connect();

        $article = $db->table('articles')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Article not found.');
        }

        $categoryId = $this->request->getPost('category_id');

        $category = $db->table('categories')
            ->where('id', $categoryId)
            ->get()
            ->getRowArray();

        if (!$category) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please select a valid category.');
        }

        $data = [
            'title'       => $this->request->getPost('title'),
            'summary'     => $this->request->getPost('summary'),
            'content'     => $this->request->getPost('content'),
            'category_id' => $categoryId,
            'author'      => $this->request->getPost('author')
        ];

        // Replace image only if a new one was selected
        $image = $this->request->getFile('image');

        if ($image && $image->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$image->isValid()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Please select a valid image.');
            }

            $newName = $image->getRandomName();
            $image->move(FCPATH . 'uploads', $newName);
            $data['image'] = $newName;
        }

        $db->table('articles')
            ->where('id', $id)
            ->update($data);

        return redirect()->to(site_url('admin'))
            ->with('success', 'Article updated successfully!');
    }

    // Delete an existing article
    public function delete($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(site_url('login'));
        }

        if ($this->request->getMethod() !== 'POST') {
            return redirect()->to(site_url('admin'));
        }

        $db = Database::connect();

        $article = $db->table('articles')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$article) {
            return redirect()->to(site_url('admin'))
                ->with('error', 'Article not found.');
        }

        $db->table('articles')
            ->where('id', $id)
            ->delete();

        if (!empty($article['image'])) {
            $imageName = basename($article['image']);
            $imagePath = FCPATH . 'uploads/' . $imageName;

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        return redirect()->to(site_url('admin'))
            ->with('success', 'Article deleted successfully!');
    }
}
