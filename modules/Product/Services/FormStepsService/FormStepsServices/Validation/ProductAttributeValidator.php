<?php

namespace Modules\Product\Services\FormStepsService\FormStepsServices\Validation;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Services\ProductCategoryService\ProductCategoryService;
use Modules\Product\Services\FormStepsService\FormStepsServices\Validation\Checkers\StepDataChecker;

class ProductAttributeValidator
{
     private ?int $productCategoryId;
     private array $inputSerialAttr;
     private array $inputGeneralAttr;
     private Collection $productAttrSerial;
     private Collection $productAttrGeneral;
     private ?int $quantity;
     private Model $productCategoryModel;

     public function __construct(
          protected StepDataChecker $stepDataChecker,
          protected ProductCategoryService $productCategoryService,
          protected GeneralValidator $generalValidator,
          protected SerialValidator $serialValidator,
     ) {}

     public function validate(array $input, array $stepData): array
     {
          $this->prepareData($input, $stepData);

          $this->stepDataChecker->check($this->productCategoryId, $this->quantity);

          $this->setProductCategory();

          $generalValidateData = $this->generalValidator
               ->validate($this->inputGeneralAttr, $this->productAttrGeneral);

          $serialValidateData = $this->serialValidator
               ->validate(
                    $this->inputSerialAttr,
                    $this->productAttrSerial,
                    $this->quantity
               );

          return [
               'general_attributes' => $generalValidateData,
               'specification_attributes' => $serialValidateData,
          ];
     }

     private function prepareData(array $input, array $stepData): void
     {
          $this->productCategoryId = data_get($stepData, 'product_registration.product_category_id');
          $this->quantity = data_get($stepData, 'product_batches.quantity');
          $this->inputSerialAttr = data_get($input, 'specification_attributes', []);
          $this->inputGeneralAttr = data_get($input, 'general_attributes', []);
     }

     private function setProductCategory(): void
     {
          $this->productCategoryModel = $this->productCategoryService
               ->findWithSerialAttributeAndOptions($this->productCategoryId);

          $this->productAttrSerial = $this->productCategoryModel->serialAttributes;
          $this->productAttrGeneral = $this->productCategoryModel->generalAttributes;
     }
}
