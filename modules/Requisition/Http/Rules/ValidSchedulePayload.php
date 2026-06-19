<?php

namespace Modules\Requisition\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Carbon;
use Modules\Requisition\Enums\ScheduleTypeEnum;
use Modules\Requisition\Repositories\RequisitionSetting\RequisitionSettingRepository;

class ValidSchedulePayload implements ValidationRule
{
     private ?string $message = null;
     private mixed $start;
     private mixed $end;
     private ?ScheduleTypeEnum $scheduleType;
     private $repository;

     public function __construct(
          private string $type,
     ) {
          $this->repository = app(RequisitionSettingRepository::class);
     }


     public function validate(string $attribute, mixed $value, Closure $fail): void
     {

          $this->setData($value);

          if (is_null($this->scheduleType)) {
               $fail($this->makeMessage('invalid_type'));
               return;
          }

          if ($this->existsSetting()) {
               $fail($this->makeMessage('exists_setting'));
               return;
          }

          $this->validateSchedule();

          if (is_null($this->message)) return;

          $fail($this->makeMessage($this->message));
     }

     private function setData(array $payload)
     {
          $this->start = data_get($payload, 'start');
          $this->end = data_get($payload, 'end');
          $this->scheduleType = ScheduleTypeEnum::tryFrom($this->type);
     }

     private function existsSetting(): bool
     {
          return $this->repository
               ->whereScheduleType($this->scheduleType)
               ->wherePayload($this->start, $this->end)
               ->exists();
     }

     private function validateSchedule(): void
     {
          match ($this->scheduleType) {
               ScheduleTypeEnum::DATE_RANGE => $this->validateDateRange(),
               ScheduleTypeEnum::DAY_OF_MONTH => $this->validateDateOfMonth(),
          };
     }

     private function makeMessage(string $type): string
     {
          return trans('requisitions::validation.schedule.' . $type);
     }

     private function validateDateRange(): void
     {
          if (!$this->start || !$this->end) {
               $this->message = 'date_required';
               return;
          }

          $start = Carbon::createFromTimestampMs($this->start);
          $end = Carbon::createFromTimestampMs($this->end);

          if ($start->isBefore(Carbon::today())) {
               $this->message = 'start_before_now';
               return;
          }

          if ($end->isBefore(Carbon::today())) {
               $this->message = 'end_before_now';
               return;
          }

          if ($end->lessThanOrEqualTo($start)) {
               $this->message = 'date_order';
               return;
          }
     }

     private function validateDateOfMonth(): void
     {
          if (!$this->start || !$this->end) {
               $this->message = 'date_required';
               return;
          }

          if (!$this->isValidDay($this->start)) {
               $this->message = 'start_invalid';
               return;
          }

          if (!$this->isValidDay($this->end)) {
               $this->message = 'end_invalid';
               return;
          }

          if ($this->start > $this->end) {
               $this->message = 'date_order';
               return;
          }
     }

     private function isValidDay($day): bool
     {
          return preg_match("/^(?:[1-9]|[12][0-9]|3[01])$/", $day);
     }
}
