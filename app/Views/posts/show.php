<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($post['title']) ?> - CI4 CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1><?= esc($post['title']) ?></h1>
                <p class="text-muted">Slug: <?= esc($post['slug']) ?></p>
                <span class="badge <?= $post['status'] == 'published' ? 'bg-success' : 'bg-warning' ?>"><?= esc($post['status']) ?></span>
                <p class="text-muted">Created: <?= date('Y-m-d H:i', strtotime($post['created_at'])) ?></p>
            </div>
            <div>
                <a href="<?= site_url("posts/{$post['id']}/edit") ?>" class="btn btn-warning me-2">Edit</a>
                <form action="<?= site_url("posts/{$post['id']}/delete") ?>" method="post" style="display: inline;" onsubmit="return confirm('Are you sure?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">

                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <?= $post['content'] ?>
            </div>
        </div>

        <a href="/posts" class="btn btn-secondary mt-3">Back to Posts</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
