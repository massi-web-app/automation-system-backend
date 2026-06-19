<?php

declare(strict_types=1);

namespace Modules\User\Http\Controllers\V1;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Modules\User\Models\Colleague;
use Illuminate\Support\Facades\Auth;
use Modules\User\Services\ColleagueService;
use Modules\Core\Controllers\BaseController;
use Illuminate\Validation\ValidationException;
use Modules\User\Actions\DestroyColleagueAction;
use Modules\User\Http\Requests\Colleague\UpdateColleagueRequest;
use Modules\User\Http\Resources\Colleague\ColleagueBasicResource;
use Modules\User\Http\Requests\Colleague\UploadMySignatureRequest;
use Modules\User\Http\Resources\Colleague\ColleagueDetailResource;
use Modules\User\Http\Requests\Colleague\CreateNewColleagueRequest;
use Modules\User\Http\Requests\Colleague\UploadSignatureUserRequest;


final class ColleagueController extends BaseController
{

    public function __construct(protected ColleagueService $colleagueService) {}

    public function list(Request $request): JsonResponse
    {
        $colleagues = $this->colleagueService->search($request->query('s'));

        $resourceCollection = ColleagueBasicResource::collection($colleagues);

        return $this->paginatedResource($resourceCollection, 'list receive successfully', 200);
    }

    public function create(CreateNewColleagueRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $createdColleague = $this->colleagueService->createNewColleague($data);

            return $this->success($createdColleague, 'new colleague created successfully', 201);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage());
        }
    }

    public function update(UpdateColleagueRequest $request, Colleague $colleague): JsonResponse
    {
        try {
            $data = $request->validated();

            $updatedColleague = $this->colleagueService->update($colleague, $data);

            return $this->success($updatedColleague, 'Colleague updated successfully', 200);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage());
        }
    }


    public function delete(Colleague $colleague, DestroyColleagueAction $action): JsonResponse
    {
        $action->execute($colleague);

        return $this->success(null, 'Colleague deleted successfully');
    }


    public function restore(Colleague $colleague): JsonResponse
    {
        try {
            $this->colleagueService->restore($colleague);

            return $this->success(null, 'Colleague restored successfully', 200);
        } catch (Exception $exception) {
            return $this->error($exception->getMessage());
        }
    }


    public function uploadSignatureUser(UploadSignatureUserRequest $request)
    {
        $colleague = $this->colleagueService->uploadSignatureForColleague(
            $request->integer('colleague_id'),
            $request->file('signature')
        );

        return $this->success(
            new ColleagueDetailResource($colleague),
            'assign signature success'
        );
    }

    public function uploadMySignature(UploadMySignatureRequest $request)
    {
        $colleague = $this->colleagueService->uploadSignatureForColleague(
            Auth::user()->colleague_id,
            $request->file('signature')
        );

        return $this->success(
            new ColleagueDetailResource($colleague),
            'assign signature success'
        );
    }

    public function loginUserSignature()
    {
        $colleague = Auth::user()->colleague;

        if (!$colleague?->existsSignature()) {
            throw ValidationException::withMessages([
                'signature' => 'امضایی ثبت نشده است'
            ]);
        }

        return response()->file(
            $colleague->signature_full_path,
            [
                'X-Filename' => $colleague->signature_path,
                'Access-Control-Expose-Headers' => 'X-Filename',
            ]
        );
    }

    public function getSignature(Colleague $colleague)
    {
        if (!$colleague->existsSignature()) {
            throw ValidationException::withMessages([
                'signature' => 'برای این کاربر امضایی ثبت نشده است'
            ]);
        }

        return response()->file(
            $colleague->signature_full_path,
        );
    }
}
