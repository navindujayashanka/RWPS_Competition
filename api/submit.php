<?php

require_once __DIR__ . '/response.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    json_response(['error' => 'Method not allowed.'], 405);
}

json_response(['error' => 'Submission handling is not implemented yet.'], 501);
