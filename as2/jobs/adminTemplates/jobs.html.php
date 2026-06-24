<?php
/**
 * adminTemplates/jobs.html.php
 *
 * Expects: $jobs (Job[]), $categories (Category[]), $selectedCategory, $flash
 * Jo's requirement #5: category column, date received column, filter
 * by category, latest-first ordering (all applied by the controller's
 * SQL - this fragment only displays it).
 */
use JosJobs\Job;
use JosJobs\Category;
use JosJobs\Csrf;

$flashMessages = [
    'created'  => 'Job added successfully.',
    'updated'  => 'Job updated successfully.',
    'archived' => 'Job archived.',
];
?>
<h1>Manage Jobs</h1>

<?php if ($flash && isset($flashMessages[$flash])): ?>
<div class="alert alert-success"><?= e($flashMessages[$flash]) ?></div>
<?php endif; ?>

<div class="admin-toolbar">
    <a href="/admin/index.php?page=jobForm" class="btn btn-primary">+ Add Job</a>
    <a href="/admin/index.php?page=archivedJobs" class="btn btn-secondary">View Archived</a>

    <form method="get" action="/admin/index.php" style="display:inline-flex;gap:.5rem;align-items:center;">
        <input type="hidden" name="page" value="jobs">
        <select name="category_id">
            <option value="">All Categories</option>
            <?php /** @var Category $cat */ foreach ($categories as $cat): ?>
            <option value="<?= $cat->id ?>" <?= $selectedCategory === $cat->id ? 'selected' : '' ?>>
                <?= e($cat->name) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>
</div>

<table class="admin-table">
    <thead>
        <tr><th>ID</th><th>Title</th><th>Category</th><th>Location</th><th>Date Received</th><th>Closing</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php if ($jobs): /** @var Job $job */ foreach ($jobs as $job): ?>
    <tr>
        <td><?= $job->id ?></td>
        <td><?= e($job->title) ?></td>
        <td><?= e((string) $job->categoryName) ?></td>
        <td><?= e($job->location) ?></td>
        <td><?= e(formatDate($job->createdAt)) ?></td>
        <td><?= e(formatDate($job->closingDate)) ?></td>
        <td>
            <a href="/admin/index.php?page=jobForm&id=<?= $job->id ?>" class="btn btn-small">Edit</a>
            <a href="/admin/index.php?page=jobApplicants&id=<?= $job->id ?>" class="btn btn-small">Applicants</a>
            <form method="post" action="/admin/index.php?page=archiveJob" style="display:inline">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= $job->id ?>">
                <button class="btn btn-small btn-warning">Archive</button>
            </form>
        </td>
    </tr>
    <?php endforeach; else: ?>
    <tr><td colspan="7">No active jobs found.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
