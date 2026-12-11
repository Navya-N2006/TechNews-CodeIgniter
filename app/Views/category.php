
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechNews - Categories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f8;
        }

        .navbar {
            background-color: #1e293b;
        }

        .category-card {
            border: none;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>">
            TechNews
        </a>
    </div>
</nav>

<div class="container mt-4">

    <h2>Explore Categories</h2>
    <p>Explore the latest news by category.</p>

    <div class="row mt-4">

        <?php if (!empty($categories)): ?>

            <?php foreach ($categories as $category): ?>

                <div class="col-md-4 mb-3">

                    <div class="card category-card p-3 shadow-sm h-100">

                        <h4><?= esc($category['name']) ?></h4>

                        <p>
                            Explore the latest
                            <?= esc($category['name']) ?>
                            news and updates.
                        </p>

                        <a href="<?= site_url('category/' . $category['id']) ?>"
                           class="btn btn-primary">
                            View Articles
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No categories found.</p>

        <?php endif; ?>

    </div>

    <a href="<?= site_url('/') ?>" class="btn btn-secondary mt-3">
        Back to Home
    </a>

</div>

</body>
</html>
