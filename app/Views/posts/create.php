<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post - CI4 CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Create New Post</h1>
        <a href="<?= site_url('posts') ?>" class="btn btn-secondary mb-3">Back to Posts</a>

<?php if ($errors = session('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach ((array)$errors as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?= form_open('posts', ['class' => 'row g-3']) ?>
            <?= csrf_field() ?>
            <div class="col-md-6">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" id="title" name="title" value="<?= old('title') ?>" >
                <?php if (isset($errors['title'])): ?>
                    <div class="invalid-feedback d-block"><?= esc($errors['title']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <label for="status" class="form-label">Status</label>
                <select class="form-control <?= isset($errors['status']) ? 'is-invalid' : '' ?>" id="status" name="status">
                    <option value="draft" <?= old('status', 'draft') == 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= old('status') == 'published' ? 'selected' : '' ?>>Published</option>
                </select>
                <?php if (isset($errors['status'])): ?>
                    <div class="invalid-feedback d-block"><?= esc($errors['status']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-12">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control <?= isset($errors['content']) ? 'is-invalid' : '' ?>" id="content" name="content" rows="10"><?= old('content') ?></textarea>
                <?php if (isset($errors['content'])): ?>
                    <div class="invalid-feedback d-block"><?= esc($errors['content']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Create Post</button>
            </div>
        <?= form_close() ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
