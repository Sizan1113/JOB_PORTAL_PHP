<?php
$pdo = new PDO('mysql:dbname=job;host=mysql', 'student', 'student');
session_start();
?>
<?php


if (isset($_POST['submit'])) {

    if ($_POST['password'] == 'letmein') {
        $_SESSION['loggedin'] = true;
    }
}

ob_start();

require '../../adminTemplates/adminHome.html.php';

$output = ob_get_clean();

$title = 'Jo\'s Jobs - Admin Home';

$foot = "2026";

require '../../admintemplates/index.html.php';