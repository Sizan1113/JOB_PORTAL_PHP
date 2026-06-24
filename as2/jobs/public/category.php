<?php
/**
 * public/category.php
 *
 * Generic category page - the fallback for any category the admin
 * adds beyond the three fixed pages (it.php/hr.php/sales.php). Fully
 * database-driven: a brand new category created in the admin area is
 * immediately reachable here with no code changes required, which is
 * what fixes Jo's bug #3 for any category beyond the original three.
 *
 * Usage: /category.php?id=5
 */

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../categoryPage.php';

use JosJobs\CategoryController;

$categoryId = (int) ($_GET['id'] ?? 0);
$category   = (new CategoryController())->find($categoryId);

if (!$category) {
    http_response_code(404);
    loadTemplate(
        __DIR__ . '/../templates/notFound.html.php',
        ['pageTitle' => 'Category Not Found'],
        __DIR__ . '/../templates/header.html.php',
        __DIR__ . '/../templates/footer.html.php'
    );
    exit;
}

renderCategoryPage($category->name, ['categoryId' => $category->id]);
