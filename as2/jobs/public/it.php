<?php
/**
 * public/it.php
 *
 * Public listing of IT jobs. All the actual search/pagination logic
 * lives in categoryPage.php - this file just says which category to
 * show.
 */

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../categoryPage.php';

renderCategoryPage('IT', ['categoryName' => 'IT']);
