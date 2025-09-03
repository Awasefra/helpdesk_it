<?php

namespace App\Helpers;

use Exception;
use BadMethodCallException;
use Illuminate\Database\QueryException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

class ErrorHandler
{
    public static function handle(Exception $exception)
    {
        // Handling Model Not Found
        if ($exception instanceof ModelNotFoundException) {
            $message = 'Resource not found';
            if (config('app.env') !== 'production') {
                $message .= ' - ' . $exception->getMessage();
            }
            return [
                'message' => $message,
                'code' => 404
            ];
        }

        // Handling Query Exception
        if ($exception instanceof QueryException) {
            $message = 'Database query error';
            if (config('app.env') !== 'production') {
                $message .= ' - ' . $exception->getMessage();
            }
            return [
                'message' => $message,
                'code' => 500
            ];
        }

        // Handling Query Exception
        if ($exception instanceof ConnectionException ) {
            $message = 'Error Failed connect to server';
            if (config('app.env') !== 'production') {
                $message .= ' - ' . $exception->getMessage();
            }
            return [
                'message' => $message,
                'code' => 500
            ];
        }

        // Handling Not Found HTTP Exception
        if ($exception instanceof MethodNotAllowedHttpException) {
            $message = 'Method not allowed';
            if (config('app.env') !== 'production') {
                $message .= ' - ' . $exception->getMessage();
            }
            return [
                'message' => $message,
                'code' => 404
            ];
        }

        // Handling Authentication Exception
        if ($exception instanceof AuthenticationException) {
            $message = 'Access Denied : Unauthenticated';
            if (config('app.env') !== 'production') {
                $message .= ' - ' . $exception->getMessage();
            }
            return [
                'message' => $message,
                'code' => 403
            ];
        }

        // Handling Authorization Exception
        if ($exception instanceof AuthorizationException) {
            $message = 'This action is unauthorized.';
            if (config('app.env') !== 'production') {
                $message .= ' - ' . $exception->getMessage();
            }
            return [
                'message' => $message,
                'code' => 403
            ];
        }

        // Handling Bad Method Call (non-existing relationship)
        if ($exception instanceof BadMethodCallException || strpos($exception->getMessage(), 'Call to undefined relationship') !== false) {
            return [
                'message' => 'Invalid relationship method or relationship does not exist.',
                'code' => 400
            ];
        }

        if ($exception instanceof ValidationException) {
            $firstErrorMessage = $exception->getMessage(); // Ini adalah pesan pertama yang dilemparkan

            // Kembalikan error pertama sebagai message
            return [
                'message' => $firstErrorMessage, // Pesan pertama
                'code' => 422,
            ];
        }

        if ($exception instanceof BadMethodCallException || strpos($exception->getMessage(), 'Call to undefined method') !== false) {
            return [
                'message' => 'Undefined method called.',
                'code' => 400
            ];
        }

        // Handling Other Errors
        return [
            'message' => $exception->getMessage(),
            'code' => 500
        ];
    }
}
