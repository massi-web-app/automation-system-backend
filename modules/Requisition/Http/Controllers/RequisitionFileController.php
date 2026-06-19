<?php

namespace Modules\Requisition\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Models\RequisitionFile;
use Modules\Requisition\Models\RequisitionFlow;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Modules\Requisition\Actions\RequisitionFile\CreateFileAction;
use Modules\Requisition\Http\Requests\RequisitionFile\StoreRequest;

class RequisitionFileController extends BaseController
{
    public function store(StoreRequest $request, CreateFileAction $action)
    {
        $flowId = $request->validated('requisition_flow_id');

        Gate::authorize(
            'uploadFile',
            [RequisitionFlow::class, $flowId]
        );

        $action->execute(
            $request->validated('requisition_id'),
            $flowId,
            $request->validated('files'),
        );

        return $this->success(null, 'upload file success');
    }

    public function download(RequisitionFile $file): StreamedResponse
    {
        Gate::authorize('download',  $file);

        return response()->streamDownload(function () use ($file) {
            echo $file->storage_disk->get($file->path);
        }, $file->name);
    }
}
