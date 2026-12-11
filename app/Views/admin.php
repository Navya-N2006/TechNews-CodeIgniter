
<!DOCTYPE html>
<html>
<head>
    <title>TechNews - Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>">TechNews Admin</a>
        <a class="btn btn-outline-light btn-sm" href="<?= site_url('logout') ?>">Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <h2>Admin Dashboard</h2>
    <p class="text-muted">Manage your news articles</p>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <a href="<?= site_url('/') ?>" class="btn btn-outline-dark mb-3">
        Back to Home
    </a>

    <a href="<?= site_url('add-article') ?>" class="btn btn-success mb-3">
        + Add New Article
    </a>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($articles)): ?>

                            <?php foreach ($articles as $article): ?>

                                <tr>
                                    <td><?= esc($article['id']) ?></td>
                                    <td><?= esc($article['title']) ?></td>

                                    <td>
                                        <?= esc($article['category_name'] ?? 'Uncategorized') ?>
                                    </td>

                                    <td>
                                        <?php if (($article['publish_status'] ?? '') === 'Published'): ?>
                                            <span class="badge bg-success">Published</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                <?= esc($article['publish_status'] ?? 'Draft') ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-nowrap">
                                        <a href="<?= site_url('article/' . $article['id']) ?>"
                                           class="btn btn-sm btn-primary">
                                            View
                                        </a>

                                        <a href="<?= site_url('edit-article/' . $article['id']) ?>"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="<?= site_url('delete-article/' . $article['id']) ?>"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this article?');">

                                            <?= csrf_field() ?>

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Delete
                                            </button>

                                        </form>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="text-center">
                                    No articles found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>
