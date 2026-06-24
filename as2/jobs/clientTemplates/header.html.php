<?php
/**
 * clientTemplates/header.html.php
 *
 * Header/navigation for the logged-in client portal, separate from
 * both the public and admin headers.
 */
$pageTitle = $pageTitle ?? 'Client Portal';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Jo's Jobs</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body class="admin-body">
<header class="admin-header">
    <div class="header-inner">
        <div class="logo"><a href="/client/index.php?page=dashboard">Jo's Jobs &mdash; Client Portal</a></div>
        <nav>
            <ul>
                <li><a href="/client/index.php?page=dashboard">My Jobs</a></li>
                <li><a href="/client/index.php?page=jobForm">+ Post a Job</a></li>
                <li><a href="/index.php">View Public Site</a></li>
                <li><a href="/client/index.php?page=logout">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>
<main class="admin-main container">
