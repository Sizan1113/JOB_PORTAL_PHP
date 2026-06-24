<?php
/**
 * clientTemplates/jobForm.html.php
 *
 * Single shared fragment for both posting and editing a job.
 * Expects: $job (Job|null), $categories (Category[]), $errors (string[]), $isEdit (bool)
 */
use JosJobs\Category;
use JosJobs\Csrf;

$f = $job;
?>
<h1><?= $isEdit ? 'Edit Job' : 'Post a Job' ?></h1>

<?php if ($errors): ?>
<div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" action="/client/index.php?page=jobForm<?= $isEdit ? '&id=' . $f->id : '' ?>" class="form-standard">
    <?= Csrf::field() ?>
    <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $f->id ?>"><?php endif; ?>

    <div class="form-group">
        <label>Job Title <span class="req">*</span></label>
        <input type="text" name="title" value="<?= e(old('title', $f->title ?? '')) ?>" required>
    </div>

    <div class="form-group">
        <label>Category <span class="req">*</span></label>
        <select name="categoryId" required>
            <option value="">-- Select --</option>
            <?php
            $selectedCat = (int) old('categoryId', (string) ($f->categoryId ?? 0));
            /** @var Category $cat */ foreach ($categories as $cat): ?>
            <option value="<?= $cat->id ?>" <?= $selectedCat === $cat->id ? 'selected' : '' ?>>
                <?= e($cat->name) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Location <span class="req">*</span></label>
        <input type="text" name="location" value="<?= e(old('location', $f->location ?? '')) ?>" required>
    </div>

    <div class="form-group">
        <label>Salary (optional)</label>
        <input type="text" name="salary" value="<?= e(old('salary', $f->salary ?? '')) ?>">
    </div>

    <div class="form-group">
        <label>Closing Date <span class="req">*</span></label>
        <input type="date" name="closingDate" value="<?= e(old('closingDate', $f->closingDate ?? '')) ?>" required>
    </div>

    <div class="form-group">
        <label>Job Description <span class="req">*</span></label>
        <textarea name="description" rows="8" required><?= e(old('description', $f->description ?? '')) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Post Job' ?></button>
    <a href="/client/index.php?page=dashboard" class="btn btn-secondary">Cancel</a>
</form>
