<?php
/**
 * adminTemplates/clients.html.php
 *
 * Expects: $clients (Client[]), $flash
 * Jo's requirement #8.1: staff can set up client accounts.
 */
use JosJobs\Client;
use JosJobs\Csrf;

$flashMessages = [
    'created' => 'Client account created.',
    'deleted' => 'Client account deleted.',
];
?>
<h1>Client Accounts</h1>

<?php if ($flash && isset($flashMessages[$flash])): ?>
<div class="alert alert-success"><?= e($flashMessages[$flash]) ?></div>
<?php endif; ?>

<p><a href="/admin/index.php?page=clientForm" class="btn btn-primary">+ Add Client Account</a></p>

<?php if ($clients): ?>
<table class="admin-table">
    <thead><tr><th>ID</th><th>Company</th><th>Contact</th><th>Email</th><th>Phone</th><th>Jobs</th><th>Joined</th><th>Actions</th></tr></thead>
    <tbody>
    <?php /** @var Client $cl */ foreach ($clients as $cl): ?>
    <tr>
        <td><?= $cl->id ?></td>
        <td><?= e($cl->companyName) ?></td>
        <td><?= e($cl->contactName) ?></td>
        <td><a href="mailto:<?= e($cl->email) ?>"><?= e($cl->email) ?></a></td>
        <td><?= e($cl->phone ?: '—') ?></td>
        <td><?= $cl->jobCount ?></td>
        <td><?= e(formatDate($cl->createdAt)) ?></td>
        <td>
            <form method="post" action="/admin/index.php?page=deleteClient" style="display:inline"
                  onsubmit="return confirm('Delete this client and all their jobs?')">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= $cl->id ?>">
                <button class="btn btn-small btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No client accounts yet.</p>
<?php endif; ?>
