<?php
/**
 * public/contact.php
 *
 * Public contact/enquiry form. Replaces the old static contact-details
 * page (Jo's requirement #10). Validates input and stores the
 * enquiry via EnquiryController - no database logic in the template.
 */

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use JosJobs\EnquiryController;
use JosJobs\Csrf;

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verify();

    $firstName = trim($_POST['first_name'] ?? '');
    $surname   = trim($_POST['surname'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $enquiry   = trim($_POST['enquiry'] ?? '');

    if ($firstName === '') {
        $errors[] = 'First name is required.';
    }
    if ($surname === '') {
        $errors[] = 'Surname is required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }
    if ($enquiry === '') {
        $errors[] = 'Please enter your enquiry.';
    }

    if (!$errors) {
        (new EnquiryController())->create([
            'firstName'   => $firstName,
            'surname'     => $surname,
            'email'       => $email,
            'telephone'   => $telephone,
            'enquiryText' => $enquiry,
        ]);
        $success = true;
    }
}

loadTemplate(
    __DIR__ . '/../templates/contact.html.php',
    [
        'pageTitle' => 'Contact Us',
        'errors'    => $errors,
        'success'   => $success,
    ],
    __DIR__ . '/../templates/header.html.php',
    __DIR__ . '/../templates/footer.html.php'
);
