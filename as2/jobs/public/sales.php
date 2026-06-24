<?php
/**
 * public/sales.php
 *
 * Public listing of Sales jobs.
 */

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../categoryPage.php';

renderCategoryPage('Sales', ['categoryName' => 'Sales']);
