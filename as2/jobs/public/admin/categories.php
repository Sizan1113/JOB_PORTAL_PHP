<?php
$pdo = new PDO('mysql:dbname=job;host=mysql', 'student', 'student');
session_start();
?>

 <?php
 require '../../loadTemplate.php';
 $categories = $pdo->query('SELECT * FROM category');
 $title = 'Jo Job Category';

 $foot = "2026";

 $output = loadTemplate('categories.html.php',['categories' => $categories]);
//  echo $output ;

 require '../../admintemplates/index.html.php';



