<?php
/**
 * adminTemplates/clientForm.html.php
 *
 * Expects: $errors (string[])
 * Staff use this to set up a client account on the client's behalf
 * (Jo's requirement #8.1).
 */
use JosJobs\Csrf;
?>
<h1>Add Client Account</h1>

<?php if ($errors): ?>
<div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" action="/admin/index.php?page=clientForm" class="form-standard">
    <?= Csrf::field() ?>

    <div class="form-group">
        <label for="company_name">Company Name <span class="req">*</span></label>
        <input type="text" id="company_name" name="company_name" value="<?= e(old('company_name')) ?>" required>
    </div>

    <div class="form-group">
        <label for="contact_name">Contact Name <span class="req">*</span></label>
        <input type="text" id="contact_name" name="contact_name" value="<?= e(old('contact_name')) ?>" required>
    </div>

    <div class="form-group">
        <label for="email">Email Address <span class="req">*</span></label>
        <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" required>
    </div>

    <div class="form-group">
        <label for="phone">Phone (optional)</label>
        <input type="tel" id="phone" name="phone" value="<?= e(old('phone')) ?>">
    </div>

    <div class="form-group">
        <label for="password">Password <span class="req">*</span></label>
        <input type="password" id="password" name="password" minlength="8" required>
    </div>

    <div class="form-group">
        <label for="password2">Confirm Password <span class="req">*</span></label>
        <input type="password" id="password2" name="password2" minlength="8" required>
    </div>

    <button type="submit" class="btn btn-primary">Create Client Account</button>
    <a href="/admin/index.php?page=clients" class="btn btn-secondary">Cancel</a>
</form>
