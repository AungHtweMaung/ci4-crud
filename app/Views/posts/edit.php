<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post - CI4 CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Edit Post</h1>
        <a href="<?= site_url('posts') ?>" class="btn btn-secondary mb-3">Back to Posts</a>

        <?php if (isset($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?= form_open("posts/{$post['id']}", ['class' => 'row g-3']) ?>
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            <div class="col-md-6">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" id="title" name="title" value="<?= esc($post['title']) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="status" class="form-label">Status</label>
                <select class="form-control" id="status" name="status">
                    <option value="draft" <?= $post['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= $post['status'] == 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>
            <div class="col-12">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control <?= isset($errors['content']) ? 'is-invalid' : '' ?>" id="content" name="content" rows="10" required><?= esc($post['content']) ?></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Update Post</button>
                <a href="<?= site_url('posts') ?>" class="btn btn-secondary">Cancel</a>
            </div>
        <?= form_close() ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
