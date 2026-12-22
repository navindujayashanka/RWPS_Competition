<?php

require_once __DIR__ . '/response.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');
    json_response(['error' => 'Method not allowed.'], 405);
}

json_response(['error' => 'Fetch handling is not implemented yet.'], 501);
