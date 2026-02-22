<?php
// Simple PHP test - no dependencies
header('Content-Type: application/json; charset=utf-8');
echo json_encode(array(
    'success' => true,
    'php_version' => phpversion(),
    'mysqli_available' => extension_loaded('mysqli'),
    'pdo_available' => extension_loaded('pdo_mysql'),
    'server_time' => date('Y-m-d H:i:s'),
    'document_root' => $_SERVER['DOCUMENT_ROOT'],
    'script_filename' => $_SERVER['SCRIPT_FILENAME']
));
