<?php
/**
 * clientTemplates/dashboard.html.php
 *
 * Expects: $jobs (Job[], client's own jobs only), $flash
 */
use JosJobs\Job;

$flashMessages = [
    'created' => 'Job posted successfully.',
    'updated' => 'Job updated successfully.',
];
?>
<h1>Welcome, <?= e((string) $_SESSION['client_contact']) ?></h1>
<p class="subheading"><?= e((string) $_SESSION['client_company']) ?></p>

<?php if ($flash && isset($flashMessages[$flash])): ?>
<div class="alert alert-success"><?= e($flashMessages[$flash]) ?></div>
<?php endif; ?>

<div class="admin-toolbar">
    <a href="/client/index.php?page=jobForm" class="btn btn-primary">+ Post a Job</a>
</div>

<h2>Your Job Listings</h2>

<?php if ($jobs): ?>
<table class="admin-table">
    <thead><tr><th>Title</th><th>Category</th><th>Location</th><th>Status</th><th>Closing</th><th>Actions</th></tr></thead>
    <tbody>
    <?php /** @var Job $job */ foreach ($jobs as $job): ?>
    <tr>
        <td><?= e($job->title) ?></td>
        <td><?= e((string) $job->categoryName) ?></td>
        <td><?= e($job->location) ?></td>
        <td><?= $job->isArchived ? '<span class="badge badge-warning">Archived</span>' : '<span class="badge badge-success">Active</span>' ?></td>
        <td><?= e(formatDate($job->closingDate)) ?></td>
        <td>
            <a href="/client/index.php?page=jobForm&id=<?= $job->id ?>" class="btn btn-small">Edit</a>
            <a href="/client/index.php?page=jobApplicants&id=<?= $job->id ?>" class="btn btn-small">Applicants</a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>You haven't posted any jobs yet. <a href="/client/index.php?page=jobForm">Post your first job</a></p>
<?php endif; ?>
