<?php
/**
 * categoryPage.php
 *
 * Shared logic used by every category-listing entry file
 * (it.php, hr.php, sales.php, category.php). Each of those files is
 * only a few lines long - they just call renderCategoryPage() with
 * the right filter - so the search/pagination logic that drives all
 * four pages lives in exactly one place instead of being copy-pasted
 * four times.
 */

declare(strict_types=1);

use JosJobs\JobController;
use JosJobs\Config;

/**
 * @param array{categoryName?:string, excludeCategoryNames?:string[]} $categoryFilter
 */
function renderCategoryPage(string $categoryLabel, array $categoryFilter): void
{
    $jobController = new JobController();

    $titleSearch    = trim($_GET['title'] ?? '');
    $locationSearch = trim($_GET['location'] ?? '');
    $page           = max(1, (int) ($_GET['p'] ?? 1));

    $baseFilters = array_merge($categoryFilter, [
        'activeOnly'     => true,
        'titleSearch'    => $titleSearch,
        'locationSearch' => $locationSearch,
    ]);

    $total      = $jobController->count($baseFilters);
    $totalPages = max(1, (int) ceil($total / Config::JOBS_PER_PAGE));
    $page       = min($page, $totalPages);
    $offset     = ($page - 1) * Config::JOBS_PER_PAGE;

    $jobs = $jobController->findAll(array_merge($baseFilters, [
        'orderBy' => 'j.createdAt DESC',
        'limit'   => Config::JOBS_PER_PAGE,
        'offset'  => $offset,
    ]));

    $output = [
        'pageTitle'      => $categoryLabel . ' Jobs',
        'categoryLabel'  => $categoryLabel,
        'jobs'           => $jobs,
        'titleSearch'    => $titleSearch,
        'locationSearch' => $locationSearch,
        'currentPage'    => $page,
        'totalPages'     => $totalPages,
        'totalResults'   => $total,
    ];

    loadTemplate(
        __DIR__ . '/templates/categoryJobs.html.php',
        $output,
        __DIR__ . '/templates/header.html.php',
        __DIR__ . '/templates/footer.html.php'
    );
}
