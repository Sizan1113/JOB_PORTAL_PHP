<?php
/**
 * adminTemplates/staff.html.php
 *
 * Expects: $staffUsers (StaffUser[]), $flash
 * Jo's requirement #7: per-staff accounts replacing the shared password.
 */
use JosJobs\StaffUser;
use JosJobs\Auth;
use JosJobs\Csrf;

$flashMessages = [
    'created'            => 'Staff account created.',
    'updated'            => 'Staff account updated.',
    'deleted'            => 'Staff account deleted.',
    'cannot_delete_self' => 'You cannot delete your own account while logged in.',
];
?>
<h1>Staff Accounts</h1>

<?php if ($flash && isset($flashMessages[$flash])): ?>
<div class="alert <?= $flash === 'cannot_delete_self' ? 'alert-error' : 'alert-success' ?>"><?= e($flashMessages[$flash]) ?></div>
<?php endif; ?>

<p><a href="/admin/index.php?page=staffForm" class="btn btn-primary">+ Add Staff Account</a></p>

<table class="admin-table">
    <thead><tr><th>ID</th><th>Username</th><th>Full Name</th><th>Role</th><th>Created</th><th>Actions</th></tr></thead>
    <tbody>
    <?php /** @var StaffUser $su */ foreach ($staffUsers as $su): ?>
    <tr>
        <td><?= $su->id ?></td>
        <td><?= e($su->username) ?></td>
        <td><?= e($su->fullName) ?></td>
        <td><span class="badge"><?= e($su->role) ?></span></td>
        <td><?= e(formatDate($su->createdAt)) ?></td>
        <td>
            <a href="/admin/index.php?page=staffForm&id=<?= $su->id ?>" class="btn btn-small">Edit</a>
            <?php if ($su->id !== Auth::currentStaffId()): ?>
            <form method="post" action="/admin/index.php?page=deleteStaff" style="display:inline"
                  onsubmit="return confirm('Delete this staff account?')">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= $su->id ?>">
                <button class="btn btn-small btn-danger">Delete</button>
            </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
