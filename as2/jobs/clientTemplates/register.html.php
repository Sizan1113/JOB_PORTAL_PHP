<?php
/**
 * clientTemplates/register.html.php
 *
 * Standalone page. Expects: $errors (string[]), $pageTitle
 * Jo's requirement #8.1: client self-registration.
 */
use JosJobs\Csrf;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= e($pageTitle) ?> | Jo's Jobs</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body class="login-body">
<div class="login-box">
    <h1>Create Client Account</h1>
    <p><a href="/client/index.php?page=login">&larr; Already have an account? Login</a></p>

    <?php if ($errors): ?>
    <div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form method="post" action="/client/index.php?page=register" class="form-standard">
        <?= Csrf::field() ?>
        <div class="form-group">
            <label>Company Name <span class="req">*</span></label>
            <input type="text" name="company_name" value="<?= e(old('company_name')) ?>" required>
        </div>
        <div class="form-group">
            <label>Contact Name <span class="req">*</span></label>
            <input type="text" name="contact_name" value="<?= e(old('contact_name')) ?>" required>
        </div>
        <div class="form-group">
            <label>Email Address <span class="req">*</span></label>
            <input type="email" name="email" value="<?= e(old('email')) ?>" required>
        </div>
        <div class="form-group">
            <label>Phone (optional)</label>
            <input type="tel" name="phone" value="<?= e(old('phone')) ?>">
        </div>
        <div class="form-group">
            <label>Password <span class="req">*</span></label>
            <input type="password" name="password" minlength="8" required>
        </div>
        <div class="form-group">
            <label>Confirm Password <span class="req">*</span></label>
            <input type="password" name="password2" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-primary">Register</button>
    </form>
</div>
</body>
</html>
