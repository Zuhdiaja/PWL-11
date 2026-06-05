<?php

namespace App\Traits;

trait ApiResponse
{
    protected function apiSuccess($data, $code = 200, $message = 'Success')
    {
        return response()->json([
            'data' => $data,
            'message' => $message,
        ], $code);
    }

    protected function apiError($message = 'Error', $errors = null, $code = 400)
    {
        return response()->json([
            'errors' => $errors,
            'message' => $message,
        ], $code);
    }
}