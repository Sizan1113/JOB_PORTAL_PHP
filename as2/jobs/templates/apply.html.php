<?php
/**
 * templates/apply.html.php
 *
 * Expects: $job (Job), $errors (string[]), $success (bool)
 */
use JosJobs\Csrf;
?>

<h1>Apply: <?= e($job->title) ?></h1>

<?php if ($success): ?>
<div class="alert alert-success">
    <strong>Thank you!</strong> Your application has been received. We will be in touch if you are shortlisted.
</div>
<a href="/job-detail.php?id=<?= $job->id ?>" class="btn btn-secondary">Back to Job</a>

<?php else: ?>

<?php if ($errors): ?>
<div class="alert alert-error">
    <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<form method="post" action="/apply.php?id=<?= $job->id ?>" class="form-standard" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="hidden" name="job_id" value="<?= $job->id ?>">

    <div class="form-group">
        <label for="name">Full Name <span class="req">*</span></label>
        <input type="text" id="name" name="name" value="<?= e(old('name')) ?>" required>
    </div>

    <div class="form-group">
        <label for="email">Email Address <span class="req">*</span></label>
        <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" required>
    </div>

    <div class="form-group">
        <label for="details">Tell us about yourself <span class="req">*</span></label>
        <textarea id="details" name="details" rows="6" required><?= e(old('details')) ?></textarea>
    </div>

    <div class="form-group">
        <label for="cv">Upload CV (PDF or Word, max 5MB)</label>
        <input type="file" id="cv" name="cv" accept=".pdf,.doc,.docx">
    </div>

    <button type="submit" class="btn btn-primary">Submit Application</button>
    <a href="/job-detail.php?id=<?= $job->id ?>" class="btn btn-secondary">Cancel</a>
</form>
<?php endif; ?>
