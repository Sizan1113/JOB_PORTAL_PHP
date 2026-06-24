<?php
/**
 * public/client/index.php
 *
 * Single entry point for the client portal, mirroring the admin
 * area's pattern. Every client URL is `/client/index.php?page=X`.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../bootstrap.php';

use JosJobs\Auth;
use JosJobs\Csrf;
use JosJobs\JobController;
use JosJobs\CategoryController;
use JosJobs\ClientController;
use JosJobs\ApplicantController;

$clientTemplates = __DIR__ . '/../../clientTemplates/';
$header          = $clientTemplates . 'header.html.php';
$footer          = $clientTemplates . 'footer.html.php';

$page = $_GET['page'] ?? 'dashboard';

// ── LOGIN / REGISTER / LOGOUT reachable while logged out ───────────
if ($page === 'login') {
    if (Auth::isClientLoggedIn()) {
        header('Location: /client/index.php?page=dashboard');
        exit;
    }

    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        Csrf::verify();
        if (Auth::attemptClientLogin(trim($_POST['email'] ?? ''), $_POST['password'] ?? '')) {
            header('Location: /client/index.php?page=dashboard');
            exit;
        }
        $error = 'Invalid email or password.';
    }

    loadTemplate($clientTemplates . 'login.html.php', [
        'pageTitle' => 'Client Login',
        'error'     => $error,
    ]);
    exit;
}

if ($page === 'register') {
    if (Auth::isClientLoggedIn()) {
        header('Location: /client/index.php?page=dashboard');
        exit;
    }

    $errors  = [];
    $clients = new ClientController();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        Csrf::verify();

        $companyName = trim($_POST['company_name'] ?? '');
        $contactName = trim($_POST['contact_name'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $phone       = trim($_POST['phone'] ?? '');
        $password    = $_POST['password'] ?? '';
        $password2   = $_POST['password2'] ?? '';

        if ($companyName === '') $errors[] = 'Company name is required.';
        if ($contactName === '') $errors[] = 'Contact name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
        if ($clients->emailExists($email)) $errors[] = 'An account with that email already exists.';
        if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
        if ($password !== $password2) $errors[] = 'Passwords do not match.';

        if (!$errors) {
            $clients->create([
                'companyName' => $companyName, 'contactName' => $contactName,
                'email' => $email, 'phone' => $phone, 'password' => $password,
            ]);
            Auth::attemptClientLogin($email, $password);
            header('Location: /client/index.php?page=dashboard');
            exit;
        }
    }

    loadTemplate($clientTemplates . 'register.html.php', [
        'pageTitle' => 'Register',
        'errors'    => $errors,
    ]);
    exit;
}

if ($page === 'logout') {
    Auth::clientLogout();
    header('Location: /index.php');
    exit;
}

// ── Every page below this point requires a logged-in client ────────
Auth::requireClient();

$jobs       = new JobController();
$categories = new CategoryController();
$applicants = new ApplicantController();

switch ($page) {

    case 'dashboard':
        loadTemplate($clientTemplates . 'dashboard.html.php', [
            'pageTitle' => 'My Dashboard',
            'jobs'      => $jobs->findAll(['clientId' => Auth::currentClientId(), 'orderBy' => 'j.createdAt DESC']),
            'flash'     => $_GET['msg'] ?? null,
        ], $header, $footer);
        break;

    case 'jobForm':
        $jobId = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
        $job   = null;

        if ($jobId) {
            $job = $jobs->find($jobId);
            // Ownership check: a client may only edit their own jobs.
            if (!$job || !$job->isOwnedBy(Auth::currentClientId())) {
                http_response_code(403);
                loadTemplate($clientTemplates . 'accessDenied.html.php', ['pageTitle' => 'Access Denied'], $header, $footer);
                break;
            }
        }

        $isEdit = $job !== null;
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();

            $data = [
                'title'       => trim($_POST['title'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'salary'      => trim($_POST['salary'] ?? ''),
                'closingDate' => $_POST['closingDate'] ?? '',
                'categoryId'  => (int) ($_POST['categoryId'] ?? 0),
                'location'    => trim($_POST['location'] ?? ''),
            ];

            if ($data['title'] === '')       $errors[] = 'Job title is required.';
            if ($data['description'] === '') $errors[] = 'Description is required.';
            if ($data['location'] === '')    $errors[] = 'Location is required.';
            if (!$data['categoryId'])        $errors[] = 'Please select a category.';
            if (!strtotime($data['closingDate'])) $errors[] = 'A valid closing date is required.';

            if (!$errors) {
                if ($isEdit) {
                    $jobs->update($job->id, $data);
                    header('Location: /client/index.php?page=dashboard&msg=updated');
                } else {
                    $data['clientId'] = Auth::currentClientId();
                    $jobs->create($data);
                    header('Location: /client/index.php?page=dashboard&msg=created');
                }
                exit;
            }
        }

        loadTemplate($clientTemplates . 'jobForm.html.php', [
            'pageTitle'  => $isEdit ? 'Edit Job' : 'Post a Job',
            'job'        => $job,
            'categories' => $categories->findAll(),
            'errors'     => $errors,
            'isEdit'     => $isEdit,
        ], $header, $footer);
        break;

    case 'jobApplicants':
        $jobId = (int) ($_GET['id'] ?? 0);
        $job   = $jobs->find($jobId);

        if (!$job || !$job->isOwnedBy(Auth::currentClientId())) {
            http_response_code(403);
            loadTemplate($clientTemplates . 'accessDenied.html.php', ['pageTitle' => 'Access Denied'], $header, $footer);
            break;
        }

        loadTemplate($clientTemplates . 'jobApplicants.html.php', [
            'pageTitle'  => 'Applicants: ' . $job->title,
            'job'        => $job,
            'applicants' => $applicants->findAll(['jobId' => $jobId]),
        ], $header, $footer);
        break;

    default:
        http_response_code(404);
        loadTemplate($clientTemplates . 'notFound.html.php', ['pageTitle' => 'Page Not Found'], $header, $footer);
        break;
}
