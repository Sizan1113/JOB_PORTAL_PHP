<?php
/**
 * templates/jobDetail.html.php
 *
 * Expects: $job (Job)
 */
?>
<article class="job-detail">
    <h1><?= e($job->title) ?></h1>
    <table class="job-info-table">
        <tr><th>Category</th><td><?= e((string) $job->categoryName) ?></td></tr>
        <tr><th>Location</th><td><?= e($job->location) ?></td></tr>
        <?php if ($job->salary): ?>
        <tr><th>Salary</th><td><?= e($job->salary) ?></td></tr>
        <?php endif; ?>
        <tr><th>Closing Date</th><td><?= e(formatDate($job->closingDate)) ?></td></tr>
    </table>
    <div class="job-description">
        <h2>Job Description</h2>
        <p><?= nl2br(e($job->description)) ?></p>
    </div>
    <a href="/apply.php?id=<?= $job->id ?>" class="btn btn-primary">Apply For This Role</a>
    <a href="javascript:history.back()" class="btn btn-secondary">Back to Jobs</a>
</article>
