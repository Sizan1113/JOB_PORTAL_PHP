<?php
/**
 * adminTemplates/login.html.php
 *
 * Standalone page (own <html> chrome, no shared admin header/footer)
 * since the person isn't authenticated yet.
 * Expects: $error (string), $pageTitle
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
    <h1>Staff Login</h1>
    <?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="/admin/index.php?page=login">
        <?= Csrf::field() ?>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    <p><a href="/index.php">&larr; Back to site</a></p>
</div>
</body>
</html>
