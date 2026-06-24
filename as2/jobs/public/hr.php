<?php
/**
 * public/hr.php
 *
 * Public listing of Human Resources jobs.
 */

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../categoryPage.php';

renderCategoryPage('Human Resources', ['categoryName' => 'Human Resources']);
