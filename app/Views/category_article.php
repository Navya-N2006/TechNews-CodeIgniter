
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechNews - Category Articles</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f8;
        }

        .navbar {
            background-color: #1e293b;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="/">TechNews</a>
    </div>
</nav>

<div class="container mt-4">

    <h2><?= esc($category['name'] ?? 'Category') ?> News</h2>
    <p>Latest articles in this category</p>

    <div class="row mt-4">

        <?php if (!empty($articles)): ?>

            <?php foreach ($articles as $article): ?>

                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <h5 class="card-title">
                                <?= esc($article['title']) ?>
                            </h5>

                            <p class="card-text">
                                <?= esc($article['summary']) ?>
                            </p>

                            <a href="<?= site_url('article/' . $article['id']) ?>"
                               class="btn btn-primary">
                                Read More
                            </a>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No articles found in this category.</p>

        <?php endif; ?>

    </div>

    <a href="<?= site_url('category') ?>" class="btn btn-secondary">
        Back to Categories
    </a>

</div>

</body>
</html>
