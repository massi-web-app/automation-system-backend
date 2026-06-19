<?php

namespace Modules\Requisition\Service\RequisitionFile;

use Illuminate\Support\Arr;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Modules\Requisition\Helpers\FileHelper;
use Modules\Requisition\Repositories\RequisitionFile\RequisitionFileRepository;


class RequisitionFileService
{
    private $uploadedData = [];

    public function __construct(
        protected RequisitionFileRepository $repo,
        private FileHelper $fileHelper,
    ) {
        $this->fileHelper->setDisk('requisitions');
    }


    public function createManyFile(int $requisitionId, array $files, ?int $flowId = null): void
    {
        try {
            $this->uploadManyFiles($files, $requisitionId);

            $this->insertFiles($requisitionId, $flowId);
        } catch (\Throwable $e) {
            $this->rollbackUploadedFile();
            throw $e;
        }
    }

    public function insertFiles(int $requisitionId, ?int $flowId)
    {
        if (empty($this->uploadedData)) throw new \Exception("There are no uploaded files");

        $generalData = [
            'requisition_id' => $requisitionId,
            'requisition_flow_id' => $flowId,
            'uploaded_by' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now()
        ];

        $data = [];

        foreach ($this->uploadedData as $item) {
            $data[] = array_merge($generalData, $item);
        }

        return $this->repo->insert($data);
    }

    public function uploadManyFiles(array $files, string $folder = '')
    {
        foreach ($files as $item) {
            $file = $item['file'];
            $isVisible = $item['is_visible'] ?? false;
            $this->uploadedData[] = $this->upload($file, $folder, $isVisible);
        }

        return $this->uploadedData;
    }

    private function upload(UploadedFile $file, string $folder = '', bool $isVisible = false)
    {
        $path = $this->fileHelper->upload($file, $folder);

        return [
            'path' => $path,
            'original_name' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'extension' => $file->extension(),
            'size' => $file->getSize(),
            'is_visible_to_requester' => $isVisible
        ];
    }

    public function rollbackUploadedFile()
    {
        $paths = Arr::pluck($this->uploadedData, 'path');
        $this->fileHelper->deleteMany($paths);
    }
}
