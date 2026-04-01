<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts - CI4 CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Posts</h1>
            <a href="<?= site_url('posts/new') ?>" class="btn btn-primary">Create New Post</a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?= esc($post['id']) ?></td>
                        <td><?= esc($post['title']) ?></td>
                        <td><?= esc($post['slug']) ?></td>
                        <td><span class="badge <?= $post['status'] == 'published' ? 'bg-success' : 'bg-warning' ?>"><?= esc($post['status']) ?></span></td>
                        <td><?= date('Y-m-d', strtotime($post['created_at'])) ?></td>
                        <td>
                            <a href="<?= site_url("posts/{$post['id']}") ?>" class="btn btn-sm btn-info">View</a>
                            <a href="<?= site_url("posts/{$post['id']}/edit") ?>" class="btn btn-sm btn-warning">Edit</a>
                            <form action="<?= site_url("posts/{$post['id']}/delete") ?>" method="post" style="display: inline;" onsubmit="return confirm('Are you sure?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= $pager->links() ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
