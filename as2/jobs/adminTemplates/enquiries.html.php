<?php
/**
 * adminTemplates/enquiries.html.php
 *
 * Expects: $enquiries (Enquiry[]), $currentStatus, $flash
 * Jo's requirement #10: enquiry workflow with staff handling and
 * completion tracking.
 */
use JosJobs\Enquiry;
use JosJobs\Csrf;

$flashMessages = [
    'opened'    => 'Enquiry marked as open.',
    'completed' => 'Enquiry marked as completed.',
];
?>
<h1>Enquiries</h1>

<?php if ($flash && isset($flashMessages[$flash])): ?>
<div class="alert alert-success"><?= e($flashMessages[$flash]) ?></div>
<?php endif; ?>

<nav class="tab-nav">
    <a href="/admin/index.php?page=enquiries&status=new"       class="<?= $currentStatus === 'new'       ? 'active' : '' ?>">New</a>
    <a href="/admin/index.php?page=enquiries&status=open"      class="<?= $currentStatus === 'open'      ? 'active' : '' ?>">Open</a>
    <a href="/admin/index.php?page=enquiries&status=completed" class="<?= $currentStatus === 'completed' ? 'active' : '' ?>">Completed</a>
</nav>

<?php if ($enquiries): ?>
<table class="admin-table">
    <thead>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Telephone</th><th>Enquiry</th><th>Received</th><th>Handled By</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php /** @var Enquiry $enq */ foreach ($enquiries as $enq): ?>
    <tr>
        <td><?= $enq->id ?></td>
        <td><?= e($enq->fullName()) ?></td>
        <td><a href="mailto:<?= e($enq->email) ?>"><?= e($enq->email) ?></a></td>
        <td><?= e($enq->telephone ?: '—') ?></td>
        <td><?= e(substr($enq->enquiryText, 0, 80)) ?><?= strlen($enq->enquiryText) > 80 ? '...' : '' ?></td>
        <td><?= e(formatDate($enq->createdAt)) ?></td>
        <td><?= e($enq->assignedStaffName ?: '—') ?></td>
        <td>
            <?php if ($enq->status === 'new'): ?>
            <form method="post" action="/admin/index.php?page=openEnquiry" style="display:inline">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= $enq->id ?>">
                <button class="btn btn-small">Open</button>
            </form>
            <?php endif; ?>
            <?php if ($enq->status !== 'completed'): ?>
            <form method="post" action="/admin/index.php?page=completeEnquiry" style="display:inline">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= $enq->id ?>">
                <button class="btn btn-small btn-primary">Mark Complete</button>
            </form>
            <?php else: ?>
            <span class="badge badge-success">Done</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No <?= e($currentStatus) ?> enquiries.</p>
<?php endif; ?>
