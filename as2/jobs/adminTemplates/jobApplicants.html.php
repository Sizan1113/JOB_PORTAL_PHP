<?php
/**
 * adminTemplates/jobApplicants.html.php
 *
 * Expects: $job (Job), $applicants (Applicant[])
 */
use JosJobs\Applicant;
?>
<h1>Applicants: <?= e($job->title) ?></h1>
<p><a href="/admin/index.php?page=jobs" class="btn btn-secondary">&larr; Back to Jobs</a></p>

<?php if ($applicants): ?>
<table class="admin-table">
    <thead><tr><th>Name</th><th>Email</th><th>Details</th><th>CV</th></tr></thead>
    <tbody>
    <?php /** @var Applicant $app */ foreach ($applicants as $app): ?>
    <tr>
        <td><?= e((string) $app->name) ?></td>
        <td><a href="mailto:<?= e((string) $app->email) ?>"><?= e((string) $app->email) ?></a></td>
        <td><?= e(substr((string) $app->details, 0, 120)) ?><?= strlen((string) $app->details) > 120 ? '...' : '' ?></td>
        <td>
            <?php if ($app->cv): ?>
            <a href="/cvs/<?= e($app->cv) ?>" target="_blank">Download</a>
            <?php else: ?>
            &mdash;
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No applicants yet for this job.</p>
<?php endif; ?>
