<?php
/**
 * public/admin/index.php
 *
 * Single entry point for the entire staff admin area. Every admin URL
 * is `/admin/index.php?page=X`. This file reads $page, builds an
 * $output array for whichever action was requested, and hands it to
 * loadTemplate() to render the matching fragment from adminTemplates/.
 *
 * No other .php file under /admin/ is meant to be requested directly.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../bootstrap.php';

use JosJobs\Auth;
use JosJobs\Csrf;
use JosJobs\JobController;
use JosJobs\CategoryController;
use JosJobs\StaffController;
use JosJobs\ClientController;
use JosJobs\EnquiryController;
use JosJobs\ApplicantController;

$adminTemplates = __DIR__ . '/../../adminTemplates/';
$header         = $adminTemplates . 'header.html.php';
$footer         = $adminTemplates . 'footer.html.php';

$page = $_GET['page'] ?? 'home';

// ── LOGIN / LOGOUT are the only pages reachable while logged out ───
if ($page === 'login') {
    if (Auth::isStaffLoggedIn()) {
        header('Location: /admin/index.php?page=home');
        exit;
    }

    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        Csrf::verify();
        if (Auth::attemptStaffLogin(trim($_POST['username'] ?? ''), $_POST['password'] ?? '')) {
            header('Location: /admin/index.php?page=home');
            exit;
        }
        $error = 'Invalid username or password.';
    }

    loadTemplate($adminTemplates . 'login.html.php', [
        'pageTitle' => 'Staff Login',
        'error'     => $error,
    ]);
    exit;
}

if ($page === 'logout') {
    Auth::staffLogout();
    header('Location: /admin/index.php?page=login');
    exit;
}

// ── Every page below this point requires a logged-in staff member ──
Auth::requireStaff();

$jobs        = new JobController();
$categories  = new CategoryController();
$staff       = new StaffController();
$clients     = new ClientController();
$enquiries   = new EnquiryController();
$applicants  = new ApplicantController();

switch ($page) {

    // ── DASHBOARD ───────────────────────────────────────────
    case 'home':
        $output = [
            'pageTitle'     => 'Dashboard',
            'activeJobs'    => $jobs->count(['activeOnly' => true]),
            'archivedJobs'  => count($jobs->findAll(['archived' => true])),
            'categoryCount' => count($categories->findAll()),
            'newEnquiries'  => count($enquiries->findAll(['status' => 'new'])),
            'totalClients'  => count($clients->findAll()),
        ];
        loadTemplate($adminTemplates . 'adminHome.html.php', $output, $header, $footer);
        break;

    // ── JOBS ────────────────────────────────────────────────
    case 'jobs':
        $categoryId = (int) ($_GET['category_id'] ?? 0);
        $output = [
            'pageTitle'       => 'Manage Jobs',
            'jobs'            => $jobs->findAll([
                'archived'   => false,
                'categoryId' => $categoryId ?: null,
                'orderBy'    => 'j.createdAt DESC',
            ]),
            'categories'       => $categories->findAll(),
            'selectedCategory' => $categoryId,
            'flash'            => $_GET['msg'] ?? null,
        ];
        loadTemplate($adminTemplates . 'jobs.html.php', $output, $header, $footer);
        break;

    case 'archivedJobs':
        $output = [
            'pageTitle' => 'Archived Jobs',
            'jobs'      => $jobs->findAll(['archived' => true, 'orderBy' => 'j.archivedAt DESC']),
            'flash'     => $_GET['msg'] ?? null,
        ];
        loadTemplate($adminTemplates . 'archivedJobs.html.php', $output, $header, $footer);
        break;

    case 'jobForm':
        $jobId   = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
        $job     = $jobId ? $jobs->find($jobId) : null;
        $isEdit  = $job !== null;
        $errors  = [];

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
                    header('Location: /admin/index.php?page=jobs&msg=updated');
                } else {
                    $jobs->create($data);
                    header('Location: /admin/index.php?page=jobs&msg=created');
                }
                exit;
            }
        }

        loadTemplate($adminTemplates . 'jobForm.html.php', [
            'pageTitle' => $isEdit ? 'Edit Job' : 'Add Job',
            'job'       => $job,
            'categories'=> $categories->findAll(),
            'errors'    => $errors,
            'isEdit'    => $isEdit,
        ], $header, $footer);
        break;

    case 'archiveJob':
        Csrf::verify();
        $jobs->archive((int) ($_POST['id'] ?? 0));
        header('Location: /admin/index.php?page=jobs&msg=archived');
        exit;

    case 'restoreJob':
        Csrf::verify();
        $jobs->restore((int) ($_POST['id'] ?? 0));
        header('Location: /admin/index.php?page=archivedJobs&msg=restored');
        exit;

    case 'deleteJob':
        Csrf::verify();
        $jobs->delete((int) ($_POST['id'] ?? 0));
        header('Location: /admin/index.php?page=archivedJobs&msg=deleted');
        exit;

    case 'jobApplicants':
        $jobId = (int) ($_GET['id'] ?? 0);
        $job   = $jobs->find($jobId);
        if (!$job) {
            http_response_code(404);
            loadTemplate($adminTemplates . 'notFound.html.php', ['pageTitle' => 'Job Not Found'], $header, $footer);
            break;
        }
        loadTemplate($adminTemplates . 'jobApplicants.html.php', [
            'pageTitle'  => 'Applicants: ' . $job->title,
            'job'        => $job,
            'applicants' => $applicants->findAll(['jobId' => $jobId]),
        ], $header, $footer);
        break;

    // ── CATEGORIES ──────────────────────────────────────────
    case 'categories':
        $output = [
            'pageTitle'  => 'Manage Categories',
            'categories' => $categories->findAll(),
            'errors'     => $_SESSION['flash_errors'] ?? [],
            'flash'      => $_GET['msg'] ?? null,
        ];
        unset($_SESSION['flash_errors']);
        loadTemplate($adminTemplates . 'categories.html.php', $output, $header, $footer);
        break;

    case 'addCategories':
        Csrf::verify();

        $id   = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $errs = [];

        if ($name === '') {
            $errs[] = 'Category name cannot be empty.';
        } elseif ($categories->nameExists($name, $id ?: null)) {
            $errs[] = 'That category already exists.';
        }

        if ($errs) {
            $_SESSION['flash_errors'] = $errs;
            header('Location: /admin/index.php?page=categories');
            exit;
        }

        if ($id) {
            $categories->update($id, $name);
            header('Location: /admin/index.php?page=categories&msg=updated');
        } else {
            $categories->create($name);
            header('Location: /admin/index.php?page=categories&msg=created');
        }
        exit;

    case 'deleteCategory':
        Csrf::verify();
        $id = (int) ($_POST['id'] ?? 0);

        if ($categories->isInUse($id)) {
            $_SESSION['flash_errors'] = ['Cannot delete: one or more jobs still use this category.'];
            header('Location: /admin/index.php?page=categories');
            exit;
        }

        $categories->delete($id);
        header('Location: /admin/index.php?page=categories&msg=deleted');
        exit;

    // ── STAFF ACCOUNTS (admin role only) ───────────────────
    case 'staff':
        Auth::requireAdmin();
        loadTemplate($adminTemplates . 'staff.html.php', [
            'pageTitle'  => 'Staff Accounts',
            'staffUsers' => $staff->findAll(),
            'flash'      => $_GET['msg'] ?? null,
        ], $header, $footer);
        break;

    case 'staffForm':
        Auth::requireAdmin();

        $staffId = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
        $user    = $staffId ? $staff->find($staffId) : null;
        $isEdit  = $user !== null;
        $errors  = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();

            $username  = trim($_POST['username'] ?? '');
            $fullName  = trim($_POST['full_name'] ?? '');
            $role      = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'staff';
            $password  = $_POST['password'] ?? '';
            $password2 = $_POST['password2'] ?? '';

            if ($fullName === '') $errors[] = 'Full name is required.';
            if (!$isEdit && $username === '') $errors[] = 'Username is required.';
            if (!$isEdit && $staff->usernameExists($username)) $errors[] = 'That username is already taken.';
            if (!$isEdit && strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
            if ($isEdit && $password !== '' && strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
            if ($password !== $password2) $errors[] = 'Passwords do not match.';

            if (!$errors) {
                if ($isEdit) {
                    $staff->update($user->id, ['fullName' => $fullName, 'role' => $role, 'password' => $password]);
                    header('Location: /admin/index.php?page=staff&msg=updated');
                } else {
                    $staff->create(['username' => $username, 'fullName' => $fullName, 'role' => $role, 'password' => $password]);
                    header('Location: /admin/index.php?page=staff&msg=created');
                }
                exit;
            }
        }

        loadTemplate($adminTemplates . 'staffForm.html.php', [
            'pageTitle' => $isEdit ? 'Edit Staff Account' : 'Add Staff Account',
            'staffUser' => $user,
            'errors'    => $errors,
            'isEdit'    => $isEdit,
        ], $header, $footer);
        break;

    case 'deleteStaff':
        Auth::requireAdmin();
        Csrf::verify();

        $id = (int) ($_POST['id'] ?? 0);
        if ($id === Auth::currentStaffId()) {
            header('Location: /admin/index.php?page=staff&msg=cannot_delete_self');
            exit;
        }
        $staff->delete($id);
        header('Location: /admin/index.php?page=staff&msg=deleted');
        exit;

    // ── CLIENTS ─────────────────────────────────────────────
    case 'clients':
        loadTemplate($adminTemplates . 'clients.html.php', [
            'pageTitle' => 'Client Accounts',
            'clients'   => $clients->findAll(),
            'flash'     => $_GET['msg'] ?? null,
        ], $header, $footer);
        break;

    case 'clientForm':
        $errors = [];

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
            if ($clients->emailExists($email)) $errors[] = 'A client with that email already exists.';
            if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
            if ($password !== $password2) $errors[] = 'Passwords do not match.';

            if (!$errors) {
                $clients->create([
                    'companyName' => $companyName, 'contactName' => $contactName,
                    'email' => $email, 'phone' => $phone, 'password' => $password,
                ]);
                header('Location: /admin/index.php?page=clients&msg=created');
                exit;
            }
        }

        loadTemplate($adminTemplates . 'clientForm.html.php', [
            'pageTitle' => 'Add Client Account',
            'errors'    => $errors,
        ], $header, $footer);
        break;

    case 'deleteClient':
        Csrf::verify();
        $clients->delete((int) ($_POST['id'] ?? 0));
        header('Location: /admin/index.php?page=clients&msg=deleted');
        exit;

    // ── ENQUIRIES ───────────────────────────────────────────
    case 'enquiries':
        $status = $_GET['status'] ?? 'new';
        if (!in_array($status, ['new', 'open', 'completed'], true)) {
            $status = 'new';
        }
        loadTemplate($adminTemplates . 'enquiries.html.php', [
            'pageTitle'     => 'Enquiries',
            'enquiries'     => $enquiries->findAll(['status' => $status]),
            'currentStatus' => $status,
            'flash'         => $_GET['msg'] ?? null,
        ], $header, $footer);
        break;

    case 'openEnquiry':
        Csrf::verify();
        $enquiries->markOpen((int) ($_POST['id'] ?? 0), Auth::currentStaffId());
        header('Location: /admin/index.php?page=enquiries&status=open&msg=opened');
        exit;

    case 'completeEnquiry':
        Csrf::verify();
        $enquiries->markComplete((int) ($_POST['id'] ?? 0), Auth::currentStaffId());
        header('Location: /admin/index.php?page=enquiries&status=completed&msg=completed');
        exit;

    // ── 404 ─────────────────────────────────────────────────
    default:
        http_response_code(404);
        loadTemplate($adminTemplates . 'notFound.html.php', ['pageTitle' => 'Page Not Found'], $header, $footer);
        break;
}
