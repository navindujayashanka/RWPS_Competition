<?php

define('APP_NAME', "CONNEXION '26 POC");

$baseUrl = getenv('APP_BASE_URL');
define('APP_BASE_URL', $baseUrl === false ? '' : rtrim($baseUrl, '/'));

define('APP_TIMEZONE', 'Asia/Colombo');
date_default_timezone_set(APP_TIMEZONE);
