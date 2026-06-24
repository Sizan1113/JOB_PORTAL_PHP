<?php
/**
 * adminTemplates/archivedJobs.html.php
 *
 * Expects: $jobs (Job[]), $flash
 * Jo's requirement #4: archive/restore old jobs without re-typing.
 */
use JosJobs\Job;
use JosJobs\Csrf;

$flashMessages = [
    'restored' => 'Job restored.',
    'deleted'  => 'Job permanently deleted.',
];
?>
<h1>Archived Jobs</h1>

<?php if ($flash && isset($flashMessages[$flash])): ?>
<div class="alert alert-success"><?= e($flashMessages[$flash]) ?></div>
<?php endif; ?>

<p><a href="/admin/index.php?page=jobs" class="btn btn-secondary">&larr; Active Jobs</a></p>

<?php if ($jobs): ?>
<table class="admin-table">
    <thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Location</th><th>Archived</th><th>Actions</th></tr></thead>
    <tbody>
    <?php /** @var Job $job */ foreach ($jobs as $job): ?>
    <tr>
        <td><?= $job->id ?></td>
        <td><?= e($job->title) ?></td>
        <td><?= e((string) $job->categoryName) ?></td>
        <td><?= e($job->location) ?></td>
        <td><?= e(formatDate($job->archivedAt)) ?></td>
        <td>
            <form method="post" action="/admin/index.php?page=restoreJob" style="display:inline">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= $job->id ?>">
                <button class="btn btn-small btn-primary">Restore</button>
            </form>
            <form method="post" action="/admin/index.php?page=deleteJob" style="display:inline"
                  onsubmit="return confirm('Permanently delete this job? This cannot be undone.')">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= $job->id ?>">
                <button class="btn btn-small btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No archived jobs.</p>
<?php endif; ?>
