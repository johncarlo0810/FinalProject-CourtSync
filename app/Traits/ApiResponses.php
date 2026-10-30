<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

/**
 * Reusable helpers that return JSON responses in one consistent format.
 */
trait ApiResponses
{
    /** Shortcut for a 200 OK response. */
    protected function ok(string $message, mixed $data = null): JsonResponse
    {
        return $this->success($message, $data, 200);
    }

    /** Generic success response. */
    protected function success(string $message, mixed $data = null, int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'data'    => $data,
            'message' => $message,
            'status'  => $statusCode,
        ], $statusCode);
    }

    /** Generic error response. */
    protected function error(string|array $errors = [], ?int $statusCode = null): JsonResponse
    {
    // A single message
    if (is_string($errors)) {
        return response()->json([
            'message' => $errors,
            'status' => $statusCode,
        ], $statusCode ?? 400);
    }

    // A list of errors: use the status of the first one unless told otherwise
    $status = $statusCode ?? ($errors[0]['status'] ?? 500);

    // Guard against invalid HTTP status codes
    if ($status < 100 || $status > 599) {
        $status = 500;
    }

    return response()->json(['errors' => $errors], $status);
    }


    protected function notAuthorized(string $message): JsonResponse
    {
    return $this->error([
        [
            'status' => 403,
            'message' => $message,
            'source' => '',
        ],
        ]);
    }
}