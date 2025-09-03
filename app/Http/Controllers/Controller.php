<?php

namespace App\Http\Controllers;

use App\Helpers\ErrorHandler;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\ApiResource;

abstract class Controller
{
    public function errorHandling($e, $route = null)
    {
        $error = ErrorHandler::handle($e);
        if ($route === null) {
            return redirect()->back()->with('error', $error['message']);
        }

        if (is_array($route)) {
            $name = array_shift($route);
            return redirect()->route($name, $route)->with('error', $error['message']);
        }

        return redirect()->route($route)->with('error', $error['message']);
    }

    protected function successResponse(mixed $data = null, string|null $message = "", int $code = 200): JsonResponse
    {
        // Validte the code.
        // Success response has code in range of 200 domain.
        if ($code < 200 && $code > 299) {
            return $this->errorResponseFromSuccess(null, "Invalid status code specified", 500);
        }

        return $this->generateResponse($data, $message, $code, true);
    }

    protected function errorResponse($err)
    {
        $error = ErrorHandler::handle($err);
        return $this->generateResponse(null, $error['message'], $error['code'], false, false);
    }

    protected function errorResponseFromSuccess(mixed $data = null, string|null $message = "", int|string $code = 400): JsonResponse
    {
        // Generate default code if the code specified on args are not valid code.
        // By default it is backend server fault.
        // So throw 500 error code if there was no valid error code.
        if (!array_key_exists($code, Response::$statusTexts)) {
            $code = 500;
        }

        return $this->generateResponse($data, $message, $code, false,);
    }

    private function generateResponse(mixed $data, string|null $message = "", int $code, bool $success): JsonResponse
    {
        // Generate default message if message is specified null
        // Default message are from default HTTPCode string.
        if (!$message) {
            $message = Response::$statusTexts[$code];
        }

        return response()->json(new ApiResource($success, $code, $message, $data), $code);
    }
}
