<?php
// app/core/autoload.php
spl_autoload_register(function ($className) {
    $className = str_replace('App\\', '', $className);
    $file = APP_PATH . '/' . str_replace('\\', '/', $className) . '.php';
    
    if (file_exists($file)) {
        require_once $file;
    }
});