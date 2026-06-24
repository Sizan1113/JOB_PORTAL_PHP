<?php
/**
 * templates/header.html.php
 *
 * Public site header/navigation. Contains no database logic itself -
 * the category list used for the nav dropdown is the only "lookup"
 * permitted in a template, and even that goes through the existing
 * CategoryController rather than a raw query.
 */

use JosJobs\CategoryController;
use JosJobs\Auth;

$navCategories = (new CategoryController())->findAll();
$pageTitle     = $pageTitle ?? "Jo's Jobs";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Jo's Jobs</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<header>
    <div class="header-inner">
        <div class="logo"><a href="/index.php">Jo's Jobs</a></div>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/it.php">IT</a></li>
                <li><a href="/hr.php">HR</a></li>
                <li><a href="/sales.php">Sales</a></li>
                <li><a href="/category.php">More Categories
                    <ul class="dropdown">
                        <?php foreach ($navCategories as $cat): ?>
                            <?php if (!in_array($cat->name, ['IT', 'Human Resources', 'Sales'], true)): ?>
                            <li><a href="/category.php?id=<?= (int) $cat->id ?>"><?= e($cat->name) ?></a></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </a></li>
                <li><a href="/about.html">Careers Advice</a></li>
                <li><a href="/contact.php">Contact Us</a></li>
                <?php if (Auth::isClientLoggedIn()): ?>
                <li><a href="/client/index.php?page=dashboard">My Account</a></li>
                <li><a href="/client/index.php?page=logout">Logout</a></li>
                <?php else: ?>
                <li><a href="/client/index.php?page=login">Client Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
<main class="container">
