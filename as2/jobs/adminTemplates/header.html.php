<?php
/**
 * adminTemplates/header.html.php
 *
 * Header/navigation for the staff admin area, kept in its own folder
 * separate from the public and client templates. Pure presentation -
 * the only "logic" here is reading already-set Auth session values.
 */

use JosJobs\Auth;

$pageTitle = $pageTitle ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Jo's Jobs Admin</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body class="admin-body">
<header class="admin-header">
    <div class="header-inner">
        <div class="logo"><a href="/admin/index.php?page=home">Jo's Jobs &mdash; Admin</a></div>
        <nav>
            <ul>
                <li><a href="/admin/index.php?page=home">Dashboard</a></li>
                <li><a href="/admin/index.php?page=jobs">Jobs</a></li>
                <li><a href="/admin/index.php?page=categories">Categories</a></li>
                <li><a href="/admin/index.php?page=enquiries">Enquiries</a></li>
                <li><a href="/admin/index.php?page=clients">Clients</a></li>
                <?php if (Auth::isAdmin()): ?>
                <li><a href="/admin/index.php?page=staff">Staff Accounts</a></li>
                <?php endif; ?>
                <li><a href="/admin/index.php?page=logout">Logout (<?= e((string) Auth::currentStaffName()) ?>)</a></li>
            </ul>
        </nav>
    </div>
</header>
<main class="admin-main container">
