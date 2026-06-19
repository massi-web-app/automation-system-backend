<?php

namespace Modules\Product\Http\Controllers\Receipt;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Modules\Core\Controllers\BaseController;
use Modules\Core\Interfaces\Department\DepartmentGatewayInterface;
use Modules\Core\Interfaces\User\UserGatewayInterface;
use Modules\Product\Exceptions\DoestNotExistsReceiptItemsInReceipt;
use Modules\Product\Exceptions\InventoryException;
use Modules\Product\Exceptions\ReceiptException;
use Modules\Product\Exceptions\ReceiptItemExistException;
use Modules\Product\Http\Requests\Receipt\AddItemsReceiptItemsRequest;
use Modules\Product\Http\Requests\Receipt\CreateReceiptRequest;
use Modules\Product\Http\Requests\Receipt\DeliveredProductRequest;
use Modules\Product\Http\Requests\Receipt\RemoveReceiptItemsRequest;
use Modules\Product\Http\Requests\Receipt\SendReceiptRequest;
use Modules\Product\Http\Requests\Receipt\ShowItemReceiptRequest;
use Modules\Product\Http\Requests\Receipt\ShowListReceiptRequest;
use Modules\Product\Http\Requests\Receipt\UpdateReceiptItemsRequest;
use Modules\Product\Http\Resources\ColleagueResource;
use Modules\Product\Http\Resources\DepartmentResource;
use Modules\Product\Http\Resources\Receipt\DeliveredProductResource;
use Modules\Product\Http\Resources\Receipt\ExitReceiptRequest;
use Modules\Product\Http\Resources\Receipt\ReceiptInboxUserResource;
use Modules\Product\Http\Resources\Receipt\ShowAllUsersResource;
use Modules\Product\Http\Resources\Receipt\ShowItemByTypeResource;
use Modules\Product\Http\Resources\Receipt\ShowReceiptResource;
use Modules\Product\Models\Receipt;
use Modules\Product\Models\ReceiptItem;
use Modules\Product\Services\ReceiptService\ReceiptService;
use Modules\Product\TransformerData\ReceiptData\AddItemToReceiptItemsDTO;
use Modules\Product\TransformerData\ReceiptData\CreateReceiptDTO;
use Modules\Product\TransformerData\ReceiptData\RemoveReceiptItemsDTO;
use Modules\Product\TransformerData\ReceiptData\ShowItemByTypeDTO;
use Modules\Product\TransformerData\ReceiptData\UpdateQuantityDTO;
use Modules\User\Models\Colleague;
use Throwable;

class ReceiptController extends BaseController
{
    public function __construct(
        private readonly ReceiptService $receiptService,
    ) {}

    /**
     *show list of receipts
     */
    public function list(ShowListReceiptRequest $request)
    {
        $responseReceipt = $this->receiptService->getAll($request->validated());

        return $this->paginatedResource(
            ReceiptInboxUserResource::collection($responseReceipt),
            'response receipt list',
            200
        );
    }


    public function showAllUsersForManageRecipient(Request $request)
    {
        $showAllUsers = $this->receiptService->showAllUsersForManageRecipient($request->query('s'));

        return $this->paginatedResource(ShowAllUsersResource::collection($showAllUsers), 'response receipt list');
    }


    public function showItems(ShowItemReceiptRequest $request)
    {

        $dtoResultItems = ShowItemByTypeDTO::fromRequest($request->validated());

        $resultItems = $this->receiptService->listItemByType($dtoResultItems);


        return $this->success(ShowItemByTypeResource::collection($resultItems), 'response receipt list');
    }


    public function exitReceipt(ExitReceiptRequest $request)
    {

        try {
            DB::beginTransaction();
            $recipient_items = $request->get('recipient_items', []);

            $this->receiptService->exitReceiptItems($recipient_items);

            DB::commit();

            return $this->success([], 'create successfully receipt exit');
        } catch (ReceiptItemExistException $exception) {
            DB::rollBack();
            return $this->error($exception->getMessage(), 422, [
                'exit_receipts' => [
                    $exception->getMessage()
                ]
            ]);
        } catch (Throwable $exception) {
            DB::rollBack();
            return $this->error($exception->getMessage());
        }
    }


    public function showDetails(Receipt $receipt)
    {
        Gate::authorize('viewDetail', $receipt);

        $receipt
            ->loadCount('activePrimaryReceiptItems as items_count')
            ->load([
                'recipient',
                'issuer',
                'signer',
                'activePrimaryReceiptItems' => function ($query) {
                    $query
                        ->withProduct()
                        ->withVisibleAttributeValues();
                },
            ]);

        return $this->success(
            new ShowReceiptResource($receipt),
            'list of receipt details successfully',
            200
        );
    }


    /**
     * Store a newly created receipt
     */
    public function store(CreateReceiptRequest $request): JsonResponse
    {

        try {

            $dto = CreateReceiptDTO::fromRequest($request->validated());

            $this->receiptService->createReceipt($dto, auth()->user()->id);

            return $this->success([
                'success' => true,
                'message' => 'Receipt created successfully',
            ], 201);
        } catch (InventoryException | ReceiptException $exception) {
            return $this->error($exception->getMessage(), 422, [
                'recipient_id' => [
                    $exception->getMessage()
                ]
            ]);
        } catch (Throwable $exception) {
            return $this->error('Error Validation Create New Receipt', 422, [
                'success' => false,
                'message' => $exception->getMessage()
            ]);
        }
    }

    public function addItems(AddItemsReceiptItemsRequest $request, Receipt $receipt): JsonResponse
    {

        try {

            $dto = AddItemToReceiptItemsDTO::fromRequest($request->validated());

            $this->receiptService->AddItemToReceipt($receipt, $dto);

            return $this->success([
                'message' => 'Receipt created successfully',
            ], 'added successfully to the receipt');
        } catch (Throwable $exception) {
            return $this->error('error', 500, [
                'errors' => ['server' => $exception->getMessage()]
            ]);
        }
    }

    public function updateItems(UpdateReceiptItemsRequest $request, ReceiptItem $receiptItem): JsonResponse
    {
        try {

            $dto = UpdateQuantityDTO::fromRequest($request->validated());

            $receiptItem = $receiptItem->load(['batch', 'product']);

            $this->receiptService->updateQuantity($receiptItem, $dto);

            return $this->success([
                'message' => 'Receipt updated successfully',
            ]);
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage(), 500, [
                'errors' => ['server' => 'server has got an error']
            ]);
        }
    }


    public function removeItems(RemoveReceiptItemsRequest $request, Receipt $receipt)
    {
        try {

            $receiptItemsIds = RemoveReceiptItemsDTO::fromRequest($request->validated());


            $this->receiptService->removeReceiptItems($receiptItemsIds, $receipt);


            return $this->success('Receipt removed successfully');
        } catch (ReceiptException | DoestNotExistsReceiptItemsInReceipt $exception) {
            return $this->error($exception->getMessage(), 422);
        } catch (Throwable $exception) {
            return $this->error('server fail', 500);
        }
    }


    public function changeStatus(SendReceiptRequest $request, Receipt $receipt): JsonResponse
    {
        try {
            $this->receiptService->changeStatus($request->validated(), $receipt);

            return $this->success(
                [],
                'Receipt updated successfully',
                200
            );
        } catch (Throwable $exception) {
            return $this->error('server fail', 500);
        }
    }

    public function allowColleague(UserGatewayInterface $userGateway): JsonResponse
    {
        $colleagues = $userGateway->getColleagues();

        return $this->success(
            ColleagueResource::collection($colleagues)
        );
    }

    public function allowDepartments(DepartmentGatewayInterface $departmentGateway)
    {
        $department = $departmentGateway->getAll();

        return $this->success(
            DepartmentResource::collection($department)
        );
    }

    public function getSignature(Colleague $colleague)
    {
        Gate::authorize('signature', [Receipt::class, $colleague]);

        if (!$colleague->existsSignature()) {
            throw ValidationException::withMessages([
                'signature' => 'برای این کاربر امضایی ثبت نشده است'
            ]);
        }

        return response()->file(
            $colleague->signature_full_path,
        );
    }

    public function deliveredProducts(DeliveredProductRequest $request)
    {
        $receipts = $this->receiptService->receiptValues(
            $request->validated('recipient_type'),
            $request->validated('recipient_id')
        );

        return $this->success(DeliveredProductResource::collection($receipts));
    }
}
