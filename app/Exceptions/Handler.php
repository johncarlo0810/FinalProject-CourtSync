<?php

namespace App\Exceptions;

use App\Traits\ApiResponses;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * Turns every exception of the API into the same JSON error structure:
 * { "errors": [ { "status": 422, "message": "...", "source": "..." } ] }
 */
class Handler extends ExceptionHandler
{
    use ApiResponses;

    /**
     * Exception class => method that builds the list of errors.
     */
    protected array $apiHandlers = [
        ValidationException::class => 'handleValidationException',
        ModelNotFoundException::class => 'handleModelNotFoundException',
        NotFoundHttpException::class => 'handleNotFoundHttpException',
        AuthenticationException::class => 'handleAuthenticationException',
    ];

    public function render($request, Throwable $e)
    {
        // Only API requests get the JSON error format
        if (! $request->is('api/*') && ! $request->expectsJson()) {
            return parent::render($request, $e);
        }

        $class = get_class($e);

        if (isset($this->apiHandlers[$class])) {
            $method = $this->apiHandlers[$class];

            return $this->{$method}($e, $request);
        }

        return $this->handleGenericException($e);
    }

    // 422: one error per failed rule, source = the invalid field
    private function handleValidationException(ValidationException $e, Request $request)
    {
        $errors = [];

        foreach ($e->errors() as $field => $messages) {
            foreach ($messages as $message) {
                $errors[] = [
                    'status' => 422,
                    'message' => $message,
                    'source' => $field,
                ];
            }
        }

        return $this->error($errors);
    }

    // 404: a model was not found, source = the model
    private function handleModelNotFoundException(ModelNotFoundException $e, Request $request)
    {
        return $this->error([[
            'status' => 404,
            'message' => 'The resource cannot be found.',
            'source' => class_basename($e->getModel()),
        ]]);
    }

    // 404: unknown URL
    private function handleNotFoundHttpException(NotFoundHttpException $e, Request $request)
    {
        return $this->error([[
            'status' => 404,
            'message' => 'The resource cannot be found.',
            'source' => $this->debugSource($e),
        ]]);
    }

    // 401: missing or invalid token
    private function handleAuthenticationException(AuthenticationException $e, Request $request)
    {
        return $this->error([[
            'status' => 401,
            'message' => 'Unauthenticated.',
            'source' => $this->debugSource($e),
        ]]);
    }

    // Anything else: 405, 403, 500 and so on
    private function handleGenericException(Throwable $e)
    {
        $status = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;

        return $this->error([[
            'status' => $status,
            'message' => ($status === 500 && ! config('app.debug')) ? 'Server error.' : $e->getMessage(),
            'source' => $this->debugSource($e),
        ]]);
    }

    // File and line, only when APP_DEBUG is true
    private function debugSource(Throwable $e): string
    {
        return config('app.debug') ? $e->getFile() . ':' . $e->getLine() : '';
    }
}