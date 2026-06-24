<?php
/**
 * adminTemplates/jobForm.html.php
 *
 * Single shared fragment for BOTH adding and editing a job - avoids
 * the "separate add/edit pages" anti-pattern.
 * Expects: $job (Job|null), $categories (Category[]), $errors (string[]), $isEdit (bool)
 */
use JosJobs\Category;
use JosJobs\Csrf;

$f = $job;
?>
<h1><?= $isEdit ? 'Edit Job' : 'Add New Job' ?></h1>

<?php if ($errors): ?>
<div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" action="/admin/index.php?page=jobForm<?= $isEdit ? '&id=' . $f->id : '' ?>" class="form-standard">
    <?= Csrf::field() ?>
    <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $f->id ?>"><?php endif; ?>

    <div class="form-group">
        <label for="title">Job Title <span class="req">*</span></label>
        <input type="text" id="title" name="title" value="<?= e(old('title', $f->title ?? '')) ?>" required>
    </div>

    <div class="form-group">
        <label for="categoryId">Category <span class="req">*</span></label>
        <select id="categoryId" name="categoryId" required>
            <option value="">-- Select Category --</option>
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
        <label for="location">Location <span class="req">*</span></label>
        <input type="text" id="location" name="location" value="<?= e(old('location', $f->location ?? '')) ?>" required>
    </div>

    <div class="form-group">
        <label for="salary">Salary (optional)</label>
        <input type="text" id="salary" name="salary" value="<?= e(old('salary', $f->salary ?? '')) ?>">
    </div>

    <div class="form-group">
        <label for="closingDate">Closing Date <span class="req">*</span></label>
        <input type="date" id="closingDate" name="closingDate" value="<?= e(old('closingDate', $f->closingDate ?? '')) ?>" required>
    </div>

    <div class="form-group">
        <label for="description">Job Description <span class="req">*</span></label>
        <textarea id="description" name="description" rows="8" required><?= e(old('description', $f->description ?? '')) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Add Job' ?></button>
    <a href="/admin/index.php?page=jobs" class="btn btn-secondary">Cancel</a>
</form>
