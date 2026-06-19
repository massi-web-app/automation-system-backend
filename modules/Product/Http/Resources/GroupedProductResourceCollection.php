<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class GroupedProductResourceCollection extends ResourceCollection
{
    private $paginationData;

    public function __construct($resource)
    {
        if (is_array($resource) && isset($resource['data'])) {
            $this->paginationData = $resource;
            parent::__construct($resource['data']);
        } else {
            parent::__construct($resource);
        }
    }

    public function toArray(Request $request): array
    {
        return [
            'result' => GroupedProductResource::collection($this->collection),
        ];
    }

    public function toResponse($request)
    {
        $data = [
            'result' => GroupedProductResource::collection($this->collection),
        ];

        if ($this->paginationData) {
            $data['meta'] = [
                'total' => $this->paginationData['total'],
                'per_page' => $this->paginationData['per_page'],
                'current_page' => $this->paginationData['current_page'],
                'last_page' => $this->paginationData['last_page'],
                'total_batches' => collect($this->collection)->sum('batches_count'),
            ];
        }

        return response()->json($data);
    }
}
