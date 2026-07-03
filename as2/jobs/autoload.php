<?php
/**
 * autoload.php
 *
 * Single autoloader for the whole project. Registered once (from
 * index.php) and used everywhere after that — no file in this project
 * ever contains a manual `require '../classes/Job.php'` style include.

 */

spl_autoload_register(function (string $class): void {
    // Strip the JosJobs\ namespace prefix - everything in this
    // project lives under one namespace.
    $prefix = 'JosJobs\\';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $shortName = substr($class, strlen($prefix));

    // Controllers are named lowerCamelCase on disk (jobController.php)
    // to match the file-naming style already used in this project,
    // while the class name itself stays PascalCase (JobController).
    // DatabaseTable.php is the one class that lives at the project
    // root (it's the shared base every table controller extends),
    // so the root is checked too.
    $candidates = [
        __DIR__ . '/classes/' . $shortName . '.php',
        __DIR__ . '/controller/' . lcfirst($shortName) . '.php',
        __DIR__ . '/' . $shortName . '.php',
    ];

    foreach ($candidates as $file) {
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});
