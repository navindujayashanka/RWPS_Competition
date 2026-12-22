<?php

function json_response(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_request_data(): array
{
    $body = file_get_contents('php://input');

    if ($body === false) {
        json_response(['error' => 'Unable to read the request body.'], 400);
    }

    try {
        $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        json_response(['error' => 'Request body must contain valid JSON.'], 400);
    }

    if (!is_array($data)) {
        json_response(['error' => 'Request body must be a JSON object or array.'], 400);
    }

    return $data;
}

function require_non_empty_string(array $input, string $field): string
{
    $value = $input[$field] ?? null;

    if (!is_string($value) || trim($value) === '') {
        json_response(['error' => "Missing or invalid field: {$field}."], 422);
    }

    return trim($value);
}
