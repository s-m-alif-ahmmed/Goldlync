<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{

    public function ok($message, $statusCode = 200): JsonResponse
    {
        return response()->json([
            "success" => true,
            "message" => $message,
            "status" => $statusCode,
        ], $statusCode);
    }

    public function success($message, $data = [], $statusCode = 200): JsonResponse
    {
        return response()->json([
            "success" => true,
            "message" => $message,
            "status" => $statusCode,
            "data" => $data,
        ], $statusCode);
    }

    public function error($message, $data = [], $statusCode = 401)
    {
        return response()->json([
            "data" => $data,
            "success" => false,
            "message" => $message
        ], $statusCode);
    }

    public function pagination(string $message, $data = null, $paginateData = null, int $statusCode = 200): JsonResponse
    {
        $response = [
            'status' => $statusCode,
            'message' => $message,
        ];

        $pagination = $paginateData ?? $data;

        if ($pagination instanceof \Illuminate\Contracts\Pagination\Paginator) {
            $response['data'] = $pagination->items();
            $response['pagination'] = [
                'current_page' => $pagination->currentPage(),
                'last_page' => $pagination->lastPage(),
                'per_page' => $pagination->perPage(),
                'total' => $pagination->total(),
                'first_page_url' => $pagination->url(1),
                'last_page_url' => $pagination->url($pagination->lastPage()),
                'next_page_url' => $pagination->nextPageUrl(),
                'prev_page_url' => $pagination->previousPageUrl(),
                'from' => $pagination->firstItem(),
                'to' => $pagination->lastItem(),
                'path' => $pagination->path(),
            ];
        } elseif ($data !== null) {
            $response['data'] = $data;
        }
        return response()->json($response, $statusCode);
    }
}
