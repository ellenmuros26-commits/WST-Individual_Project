<?php

namespace App\Exceptions;

use App\Traits\ApiResponses;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * Single place where every exception becomes the standard JSON error format.
 */
class Handler extends ExceptionHandler
{
    use ApiResponses;

    /**
     * Map: exception class => method that builds the error list.
     */
    protected array $handlers = [
        ValidationException::class => 'handleValidation',
        ModelNotFoundException::class => 'handleModelNotFound',
        NotFoundHttpException::class => 'handleRouteNotFound',
        AuthenticationException::class => 'handleUnauthenticated',
        AuthorizationException::class => 'handleForbidden',
    ];

    public function render($request, Throwable $e)
    {
        $class = get_class($e);

        if (isset($this->handlers[$class])) {
            return $this->error($this->{$this->handlers[$class]}($e));
        }

        return $this->error($this->handleGeneric($e));
    }

    // 422: one error object per problem
    protected function handleValidation(ValidationException $e): array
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

        return $errors;
    }

    // 404: the model does not exist (for example /products/999999)
    protected function handleModelNotFound(ModelNotFoundException $e): array
    {
        return [[
            'status' => 404,
            'message' => 'The resource cannot be found.',
            'source' => $e->getModel(),
        ]];
    }

    // 404: the URL does not exist (for example /api/v1/nothing)
    protected function handleRouteNotFound(NotFoundHttpException $e): array
    {
        return [[
            'status' => 404,
            'message' => 'The route cannot be found.',
            'source' => 'Route',
        ]];
    }

    // 401: no token or an invalid token
    protected function handleUnauthenticated(AuthenticationException $e): array
    {
        return [[
            'status' => 401,
            'message' => 'Unauthenticated.',
            'source' => '',
        ]];
    }

    // 403: a policy or gate said no
    protected function handleForbidden(AuthorizationException $e): array
    {
        return [[
            'status' => 403,
            'message' => $e->getMessage() ?: 'You are not authorized to do that.',
            'source' => '',
        ]];
    }

    // Anything else: the status comes from the exception (405, 429...) or 500
    protected function handleGeneric(Throwable $e): array
    {
        $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;

        // file and line are only shown while debugging
        $source = config('app.debug') ? $e->getFile() . ':' . $e->getLine() : '';

        return [[
            'status' => $status,
            'message' => config('app.debug') || $status < 500
                ? $e->getMessage()
                : 'Server error.',
            'source' => $source,
        ]];
    }
}