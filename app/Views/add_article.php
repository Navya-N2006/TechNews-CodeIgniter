
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Article - TechNews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Add New Article</h2>
    <hr>

    <form action="<?= site_url('save-article') ?>" method="post" enctype="multipart/form-data">

        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Article Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Summary</label>
            <textarea name="summary" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
    <label class="form-label">Category</label>

    <select name="category_id" class="form-select" required>
        <option value="" disabled selected hidden>Select Category</option>

        <?php foreach ($categories as $category): ?>
            <option value="<?= esc($category['id']) ?>">
                <?= esc($category['name']) ?>
            </option>
        <?php endforeach; ?>

    </select>
</div>

        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Article Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Article Content</label>
            <textarea name="content" class="form-control" rows="6" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Publish Article</button>
        <a href="<?= site_url('admin') ?>" class="btn btn-secondary">Cancel</a>

    </form>
</div>

</body>
</html>
