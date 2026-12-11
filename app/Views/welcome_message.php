
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechNews</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f8;
        }

        .news-img {
            height: 220px;
            width: 100%;
            object-fit: cover;
        }

        .navbar {
            background-color: #1e293b;
        }

        .card {
            border: none;
        }
    </style>
</head>

<body>

<header class="bg-dark text-white text-center p-4">
    <h1>TechNews</h1>
    <p>Your Daily Dose of Technology</p>
</header>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="<?= site_url('/') ?>">
            TechNews
        </a>

        <div class="navbar-nav">
            <a class="nav-link" href="<?= site_url('/') ?>">Home</a>

            <a class="nav-link" href="<?= site_url('category/3') ?>">
                AI
            </a>

            <a class="nav-link" href="<?= site_url('category/1') ?>">
                Technology
            </a>

            <a class="nav-link" href="<?= site_url('category') ?>">
                Categories
            </a>

            <a class="nav-link" href="<?= site_url('login') ?>">
                Login
            </a>
        </div>

    </div>
</nav>

<div class="container mt-4">

    <h2 class="mb-4">Latest News</h2>

    <div class="row">

        <?php if (!empty($articles)): ?>

            <?php foreach ($articles as $article): ?>

                <?php if (
                    !isset($article['publish_status']) ||
                    $article['publish_status'] === 'Published'
                ): ?>

                    <div class="col-md-4 mb-4">

                        <div class="card shadow-sm h-100">

                            <?php
                                $imageName = basename(
                                    str_replace('"', '', (string)($article['image'] ?? ''))
                                );
                            ?>

                            <?php if (!empty($imageName)): ?>

                                <img
                                    src="<?= base_url('uploads/' . $imageName) ?>"
                                    class="card-img-top news-img"
                                    alt="<?= esc($article['title']) ?>"
                                >

                            <?php else: ?>

                                <div class="news-img bg-secondary d-flex align-items-center justify-content-center text-white">
                                    No Image Available
                                </div>

                            <?php endif; ?>

                            <div class="card-body">

                                <h5 class="card-title">
                                    <?= esc($article['title']) ?>
                                </h5>

                                <p class="card-text">
                                    <?= esc($article['summary'] ?? '') ?>
                                </p>

                                <a
                                    href="<?= site_url('article/' . $article['id']) ?>"
                                    class="btn btn-primary">
                                    Read More
                                </a>

                            </div>

                        </div>

                    </div>

                <?php endif; ?>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No articles available.</p>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
