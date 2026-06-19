<?php

namespace Modules\Core\Traits;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

trait ApiResponse
{

    protected function success($data, string $message = null, int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], $code);
    }


    protected function error(string $message = null, int $code = 400, $data = null): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $data
        ], $code);
    }

    protected function validationError($exception): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => 'The given data was invalid.',
            'errors' => $exception->errors()
        ], 422);
    }


    protected function paginated(LengthAwarePaginator $paginator, string $message = null, int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total()
            ]
        ], $code);
    }


    protected function paginatedResource(AnonymousResourceCollection $resourceCollection, string $message = null, int $code = 200): JsonResponse
    {
        $paginator = $resourceCollection->resource;

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $resourceCollection->collection,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total()
            ]
        ], $code);
    }

}
