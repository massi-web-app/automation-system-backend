<?php

namespace Modules\User\Services;

use Illuminate\Http\UploadedFile;
use Modules\User\Models\Colleague;
use Modules\User\Helper\FileHelper;
use Illuminate\Support\Facades\Auth;
use Modules\User\Helper\ImageHelper;
use Modules\User\Helper\FileHashHelper;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\User\Repositories\ColleagueRepository;

class ColleagueService
{
    public function __construct(
        protected ColleagueRepository $colleagueRepository,
        private FileHashHelper        $hashHelper,
        private FileHelper            $fileHelper,
        private ImageHelper           $imageHelper,
    )
    {
        $hashHelper->setDisk('signatures');
        $fileHelper->setDisk('signatures');
    }

    public function listOnlyColleagues(): LengthAwarePaginator
    {
        return $this->colleagueRepository->listOnlyColleagues();
    }

    public function search(mixed $search)
    {
        return $this->colleagueRepository->searchOnlyColleagues($search);
    }

    public function listWithFilter(array $filterData): LengthAwarePaginator
    {
        return $this->colleagueRepository->paginateWithFilter($filterData);
    }

    public function createNewColleague(array $data): Colleague
    {
        return $this->colleagueRepository->create($data);
    }

    public function update(Colleague $colleague, array $data): Colleague
    {
        return $this->colleagueRepository->update($colleague, $data);
    }

    public function delete(Colleague $colleague, bool $forceDelete): bool
    {
        return $this->colleagueRepository->delete($colleague, $forceDelete);
    }

    public function restore(Colleague $colleague): bool
    {
        return $this->colleagueRepository->restore($colleague);
    }

    public function uploadSignatureForColleague(int $colleagueId, UploadedFile $file): Colleague
    {
        $colleague = $this->colleagueRepository->findById($colleagueId);

        $image = $this->imageHelper->read($file)->resize()->getImage();

        $path = $file->hashName();

        $this->fileHelper->put($image, $path);

        if ($colleague->signature_path) {
            $this->fileHelper->delete($colleague->signature_path);
        }

        $colleague->signature_path = $path;
        $colleague->signature_hash = $this->hashHelper->makeHash($path);
        $colleague->save();

        return $colleague;
    }

    public function checkValidSignature(string $signatureFilename): bool
    {
        $colleague = Auth::user()->colleague;

        if ($colleague->signature_path !== $signatureFilename) return false;

        if (!$this->fileHelper->exists($signatureFilename)) return false;

        return $this->hashHelper->checkHash(
            $signatureFilename,
            $colleague->signature_hash
        );
    }


    public function listAllUsers(): LengthAwarePaginator
    {
        return $this->colleagueRepository
            ->listAllUsers();
    }

    public function all(): Collection
    {
        return $this->colleagueRepository->all();
    }

    public function searchAndPaginate($search): LengthAwarePaginator
    {
        return $this->colleagueRepository->searchAndPaginate($search);
    }


    public function checkUserIsColleague(int $colleagueId): bool
    {
        return  $this->colleagueRepository->checkUserIsColleague($colleagueId);
    }

}
