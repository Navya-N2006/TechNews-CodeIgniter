
<!DOCTYPE html>
<html>
<head>
    <title>TechNews - Edit Article</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>">TechNews Admin</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h2 class="mb-4">Edit Article</h2>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('update-article/' . $article['id']) ?>"
                  method="post"
                  enctype="multipart/form-data">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Article Title</label>
                    <input type="text" name="title" class="form-control"
                           value="<?= esc($article['title']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Summary</label>
                    <textarea name="summary" class="form-control" rows="3" required><?= esc($article['summary']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= esc($category['id']) ?>"
                                <?= $category['id'] == $article['category_id'] ? 'selected' : '' ?>>
                                <?= esc($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" class="form-control"
                           value="<?= esc($article['author']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>

                    <?php if (!empty($article['image'])): ?>
                        <img src="<?= base_url('uploads/' . basename($article['image'])) ?>"
                             alt="Current article image"
                             style="max-width: 200px; height: auto;"
                             class="mb-2">
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Replace Image (Optional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="form-label">Article Content</label>
                    <textarea name="content" class="form-control" rows="8" required><?= esc($article['content']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    Save Changes
                </button>

                <a href="<?= site_url('admin') ?>" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
