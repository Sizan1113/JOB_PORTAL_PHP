<?php
/**
 * public/apply.php
 *
 * Public "Apply for this job" form. Validates input, handles the CV
 * upload, and persists to the `applicants` table via
 * ApplicantController - no database logic lives in the template.
 *
 * Usage: /apply.php?id=3
 */

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use JosJobs\JobController;
use JosJobs\ApplicantController;
use JosJobs\Csrf;

$jobId = (int) ($_GET['id'] ?? $_POST['job_id'] ?? 0);
$job   = (new JobController())->find($jobId);

if (!$job || $job->isArchived) {
    http_response_code(404);
    loadTemplate(
        __DIR__ . '/../templates/notFound.html.php',
        ['pageTitle' => 'Job Not Found'],
        __DIR__ . '/../templates/header.html.php',
        __DIR__ . '/../templates/footer.html.php'
    );
    exit;
}

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verify();

    [$success, $errors] = (new ApplicantController())->submitApplication($jobId, $_POST, $_FILES);
}

loadTemplate(
    __DIR__ . '/../templates/apply.html.php',
    [
        'pageTitle' => 'Apply: ' . $job->title,
        'job'       => $job,
        'errors'    => $errors,
        'success'   => $success,
    ],
    __DIR__ . '/../templates/header.html.php',
    __DIR__ . '/../templates/footer.html.php'
);
