<?php
spl_autoload_register(function($classname){
    require '../classes/'. $classname . '.php';
});

$user = new A/User();
$user ->display();

$u = new B/User();
$u ->display();