<?php

namespace Modules\SimCharge\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

trait ApiResponse
{
     protected function respond(string $status, $data = null, ?string $message = null, ?array $meta = null, ?array $errors = null, int $code = 200): JsonResponse
     {
          $response = [
               'status' => $status,
               'message' => $message,
          ];

          if (!is_null($data)) {
               $response['data'] = $data;
          }

          if (!is_null($meta)) {
               $response['meta'] = $meta;
          }

          if (!is_null($errors)) {
               $response['errors'] = $errors;
          }

          return response()->json($response, $code);
     }


     protected function success($data = null, ?string $message = null, int $code = 200): JsonResponse
     {
          return $this->respond('success', $data, $message, code: $code);
     }


     protected function error(?string $message = null, int $code = 400, $errors = null): JsonResponse
     {
          return $this->respond('error', null, $message, errors: $errors, code: $code);
     }


     protected function validationError($exception): JsonResponse
     {
          return $this->respond(
               status: 'error',
               message: 'The given data was invalid.',
               errors: $exception->errors(),
               code: 422
          );
     }


     protected function paginated(
          LengthAwarePaginator $paginator,
          ?string $message = null,
          int $code = 200
     ): JsonResponse {

          $data = $paginator->items();

          $meta = [
               'current_page' => $paginator->currentPage(),
               'last_page' => $paginator->lastPage(),
               'per_page' => $paginator->perPage(),
               'total' => $paginator->total()
          ];

          return $this->respond('success', $data, $message, $meta, code: $code);
     }


     protected function paginatedResource(
          AnonymousResourceCollection $resourceCollection,
          ?string $message = null,
          int $code = 200
     ): JsonResponse {

          $paginator = $resourceCollection->resource;

          $data = $resourceCollection->collection;

          $meta = [
               'current_page' => $paginator->currentPage(),
               'last_page' => $paginator->lastPage(),
               'per_page' => $paginator->perPage(),
               'total' => $paginator->total()
          ];

          return $this->respond('success', $data, $message, $meta, code: $code);
     }

     protected function paginatedResourceWithExtra(
          AnonymousResourceCollection $resourceCollection,
          array $extra,
          ?string $message = null,
          int $code = 200
     ) {
          $paginator = $resourceCollection->resource;

          $data = array_merge($extra, [
               'items' => $resourceCollection->collection
          ]);

          $meta = [
               'current_page' => $paginator->currentPage(),
               'last_page' => $paginator->lastPage(),
               'per_page' => $paginator->perPage(),
               'total' => $paginator->total()
          ];

          return $this->respond('success', $data, $message, $meta, code: $code);
     }
}
