<?php
/**
 * adminTemplates/categories.html.php
 *
 * Expects: $categories (Category[]), $errors (string[]), $flash
 * Jo's requirement #3 fix: this is the single source of category
 * management - the nav bar and every category page read from the
 * same CategoryController::findAll(), so anything added here appears
 * everywhere immediately.
 */
use JosJobs\Category;
use JosJobs\Csrf;

$flashMessages = [
    'created' => 'Category added.',
    'updated' => 'Category updated.',
    'deleted' => 'Category deleted.',
];
?>
<h1>Manage Categories</h1>

<?php if ($flash && isset($flashMessages[$flash])): ?>
<div class="alert alert-success"><?= e($flashMessages[$flash]) ?></div>
<?php endif; ?>

<?php if ($errors): ?>
<div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<h2>Add New Category</h2>
<form method="post" action="/admin/index.php?page=addCategories" class="form-inline">
    <?= Csrf::field() ?>
    <input type="text" name="name" placeholder="Category name..." required>
    <button type="submit" class="btn btn-primary">Add</button>
</form>

<h2>Existing Categories</h2>
<table class="admin-table">
    <thead><tr><th>ID</th><th>Name</th><th>Jobs</th><th>Actions</th></tr></thead>
    <tbody>
    <?php /** @var Category $cat */ foreach ($categories as $cat): ?>
    <tr>
        <td><?= $cat->id ?></td>
        <td>
            <form method="post" action="/admin/index.php?page=addCategories" style="display:flex;gap:.5rem;">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= $cat->id ?>">
                <input type="text" name="name" value="<?= e($cat->name) ?>" required>
                <button type="submit" class="btn btn-small">Save</button>
            </form>
        </td>
        <td><?= $cat->jobCount ?></td>
        <td>
            <form method="post" action="/admin/index.php?page=deleteCategory"
                  onsubmit="return confirm('Delete this category?')">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= $cat->id ?>">
                <button type="submit" class="btn btn-small btn-danger"
                    <?= $cat->jobCount > 0 ? 'disabled title="In use by existing jobs"' : '' ?>>Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
