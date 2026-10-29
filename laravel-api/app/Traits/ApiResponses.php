<?php

namespace App\Traits;

trait ApiResponses
{
    protected function ok(string $message, mixed $data = null)
    {
        return $this->success($message, $data, 200);
    }

    protected function success(string $message, mixed $data = null, int $status = 200)
    {
        return response()->json([
            'message' => $message,
            'data'    => $data,
            'status'  => $status,
        ], $status);
    }

    protected function error(string $message, int $status = 400)
    {
        return response()->json([
            'message' => $message,
            'status'  => $status,
        ], $status);
    }
}