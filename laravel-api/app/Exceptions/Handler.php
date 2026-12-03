<?php

namespace App\Exceptions;

use App\Traits\ApiResponses;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * Turns every exception into the same JSON structure:
 * {"errors": [{"status": 422, "message": "...", "source": "..."}]}
 */
class Handler extends ExceptionHandler
{
    use ApiResponses;

    /**
     * Exception class => method that builds the error list for it.
     */
    private array $errorHandlers = [
        ValidationException::class     => 'validationError',
        ModelNotFoundException::class  => 'modelNotFoundError',
        NotFoundHttpException::class   => 'routeNotFoundError',
        AuthenticationException::class => 'authenticationError',
    ];

    public function render($request, Throwable $e): JsonResponse
    {
        foreach ($this->errorHandlers as $class => $method) {
            if ($e instanceof $class) {
                return $this->$method($e);
            }
        }

        return $this->genericError($e);
    }

    /** 422: one error object per problem */
    private function validationError(ValidationException $e): JsonResponse
    {
        $errors = [];

        foreach ($e->errors() as $field => $messages) {
            foreach ($messages as $message) {
                $errors[] = [
                    'status'  => 422,
                    'message' => $message,
                    'source'  => $field,
                ];
            }
        }

        return $this->error($errors);
    }

    /** 404: a model was not found (route model binding) */
    private function modelNotFoundError(ModelNotFoundException $e): JsonResponse
    {
        return $this->error([
            [
                'status'  => 404,
                'message' => 'The resource cannot be found.',
                'source'  => $e->getModel(),
            ],
        ]);
    }

    /** 404: the URL does not match any route */
    private function routeNotFoundError(NotFoundHttpException $e): JsonResponse
    {
        return $this->error([
            [
                'status'  => 404,
                'message' => 'The route cannot be found.',
                'source'  => 'Route',
            ],
        ]);
    }

    /** 401: no token or an invalid token */
    private function authenticationError(AuthenticationException $e): JsonResponse
    {
        return $this->error([
            [
                'status'  => 401,
                'message' => 'Unauthenticated',
                'source'  => '',
            ],
        ]);
    }

    /** Anything else: the status comes from the exception (e.g. 405) or is 500 */
    private function genericError(Throwable $e): JsonResponse
    {
        $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
        $debug = config('app.debug');

        $message = $e->getMessage();
        if ($message === '' || ($status === 500 && ! $debug)) {
            $message = 'Server Error';
        }

        return $this->error([
            [
                'status'  => $status,
                // file and line are only shown when APP_DEBUG is true
                'message' => $message,
                'source'  => $debug ? $e->getFile() . ':' . $e->getLine() : '',
            ],
        ]);
    }
}