<?php
spl_autoload_register(function($classname){
    require '../class/'. $classname . '.php';
});

$user = new \A\User();
$user ->display();

$u = new \B\User();
$u ->display();