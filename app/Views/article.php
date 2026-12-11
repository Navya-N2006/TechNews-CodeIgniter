
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechNews - Article</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f8;
        }

        .navbar {
            background-color: #1e293b;
        }

        .article-img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>">TechNews</a>
    </div>
</nav>

<div class="container mt-4 mb-5">

    <?php if (!empty($article)): ?>

        <h1 class="mt-3">
            <?= esc($article['title']) ?>
        </h1>

        <p class="text-muted">
            By <?= esc($article['author'] ?? 'TechNews') ?>
            |
            Published on <?= esc($article['created_at'] ?? '') ?>
        </p>

        <?php
            $imageName = basename(
                str_replace('"', '', (string)($article['image'] ?? ''))
            );
        ?>

        <?php if (!empty($imageName)): ?>
            <img
                src="<?= base_url('uploads/' . $imageName) ?>"
                class="article-img rounded mb-4"
                alt="<?= esc($article['title']) ?>"
            >
        <?php endif; ?>

        <div class="fs-5">
            <?= nl2br(esc($article['content'] ?? '')) ?>
        </div>

    <?php else: ?>

        <h2>Article not found.</h2>

    <?php endif; ?>

    <a href="<?= site_url('/') ?>" class="btn btn-dark mt-4">
        Back to Home
    </a>

</div>

</body>
</html>
