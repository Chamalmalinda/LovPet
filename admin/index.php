<?php
if (substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), -6) === '/admin') {
    header('Location: admin/', true, 307);
    exit;
}
define('LOVPET_ADMIN', true);
require dirname(__DIR__) . '/login.php';
