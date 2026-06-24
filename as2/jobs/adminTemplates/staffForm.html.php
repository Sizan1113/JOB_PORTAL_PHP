<?php
/**
 * adminTemplates/staffForm.html.php
 *
 * Single shared fragment for adding and editing a staff account.
 * Expects: $staffUser (StaffUser|null), $errors (string[]), $isEdit (bool)
 */
use JosJobs\Csrf;

$f = $staffUser;
?>
<h1><?= $isEdit ? 'Edit Staff Account' : 'Add Staff Account' ?></h1>

<?php if ($errors): ?>
<div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" action="/admin/index.php?page=staffForm<?= $isEdit ? '&id=' . $f->id : '' ?>" class="form-standard">
    <?= Csrf::field() ?>
    <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $f->id ?>"><?php endif; ?>

    <div class="form-group">
        <label for="username">Username <span class="req">*</span></label>
        <input type="text" id="username" name="username"
               value="<?= e(old('username', $f->username ?? '')) ?>"
               <?= $isEdit ? 'readonly' : 'required' ?>>
    </div>

    <div class="form-group">
        <label for="full_name">Full Name <span class="req">*</span></label>
        <input type="text" id="full_name" name="full_name" value="<?= e(old('full_name', $f->fullName ?? '')) ?>" required>
    </div>

    <div class="form-group">
        <label for="role">Role <span class="req">*</span></label>
        <select id="role" name="role">
            <option value="staff" <?= old('role', $f->role ?? '') === 'staff' ? 'selected' : '' ?>>Staff</option>
            <option value="admin" <?= old('role', $f->role ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
    </div>

    <div class="form-group">
        <label for="password"><?= $isEdit ? 'New Password' : 'Password' ?> <?= $isEdit ? '<small>(leave blank to keep current)</small>' : '<span class="req">*</span>' ?></label>
        <input type="password" id="password" name="password" minlength="8" <?= $isEdit ? '' : 'required' ?>>
    </div>

    <div class="form-group">
        <label for="password2">Confirm Password <?= $isEdit ? '' : '<span class="req">*</span>' ?></label>
        <input type="password" id="password2" name="password2" minlength="8" <?= $isEdit ? '' : 'required' ?>>
    </div>

    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Create Account' ?></button>
    <a href="/admin/index.php?page=staff" class="btn btn-secondary">Cancel</a>
</form>
