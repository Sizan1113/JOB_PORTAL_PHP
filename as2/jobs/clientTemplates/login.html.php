<?php
/**
 * clientTemplates/login.html.php
 *
 * Standalone page. Expects: $error (string), $pageTitle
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
    <h1>Client Login</h1>
    <p><a href="/index.php">&larr; Back to site</a></p>
    <?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="/client/index.php?page=login">
        <?= Csrf::field() ?>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    <p>Don't have an account? <a href="/client/index.php?page=register">Register here</a></p>
</div>
</body>
</html>
