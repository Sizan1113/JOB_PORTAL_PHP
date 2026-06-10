<!-- <?php
$pdo = new PDO('mysql:dbname=job;host=mysql', 'student', 'student');
session_start();
?> -->
<?php
// $art = $pdo ->prepare('SELECT * FROM categories');
// $art->execute();

// require 'as2\jobs\public\admin\categories.php';
function loadTemplate($filename,$categories){
    extract($categories);
    ob_start();
    require __DIR__.'/adminTemplates/'.$filename;
    $contents = ob_get_clean();
    return $contents;
}