<?php
/**
 * public/job-detail.php
 *
 * Individual job detail page, linked from every category listing.
 */

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use JosJobs\JobController;

$jobId = (int) ($_GET['id'] ?? 0);
$job   = (new JobController())->find($jobId);

if (!$job || !$job->isOpen()) {
    http_response_code(404);
    loadTemplate(
        __DIR__ . '/../templates/notFound.html.php',
        ['pageTitle' => 'Job Not Found'],
        __DIR__ . '/../templates/header.html.php',
        __DIR__ . '/../templates/footer.html.php'
    );
    exit;
}

loadTemplate(
    __DIR__ . '/../templates/jobDetail.html.php',
    ['pageTitle' => $job->title, 'job' => $job],
    __DIR__ . '/../templates/header.html.php',
    __DIR__ . '/../templates/footer.html.php'
);
