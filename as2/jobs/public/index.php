<?php
/**
 * public/index.php
 *
 * Public homepage. Builds an $output array, then hands it to
 * loadTemplate() along with the shared header/footer fragments - no
 * database logic ever appears inside the template itself.
 */

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use JosJobs\JobController;
use JosJobs\Config;

$jobController = new JobController();

$latestJobs = $jobController->findAll([
    'activeOnly' => true,
    'orderBy'    => 'j.createdAt DESC',
    'limit'      => 5,
]);

$closingSoon = $jobController->findClosingSoon(Config::CLOSING_SOON_COUNT);

$output = [
    'pageTitle'   => 'Home',
    'latestJobs'  => $latestJobs,
    'closingSoon' => $closingSoon,
];

loadTemplate(
    __DIR__ . '/../templates/home.html.php',
    $output,
    __DIR__ . '/../templates/header.html.php',
    __DIR__ . '/../templates/footer.html.php'
);
