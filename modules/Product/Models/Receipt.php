<?php

namespace Modules\Product\Models;

use Modules\User\Models\User;
use Modules\User\Models\Colleague;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Filters\Filterable;
use Modules\Product\Filters\ReceiptFilter;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Receipt extends Model
{
    use Filterable, SoftDeletes;

    protected string $filterClass = ReceiptFilter::class;

    protected $fillable = [
        'receipt_number',
        'recipient_generation_type',
        'recipient_type',
        'recipient_id',
        'issuer_user_id',
        'signer_user_id',
        'status',
        'requisition_id',
        'description',
        'issued_at',
        'signed_at',
    ];



    protected $casts = [
        'issued_at' => 'datetime',
        'signed_at' => 'datetime',
    ];
    //endregion

    //region Constants for status
    const STATUS_DRAFT = 'draft';
    const STATUS_PENDING = 'pending';

    const STATUS_SIGNED = 'signed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_REJECT = 'reject';


    const  STATUES = [self::STATUS_DRAFT, self::STATUS_PENDING, self::STATUS_SIGNED, self::STATUS_CANCELLED, self::STATUS_REJECT];


    // Constants for status
    const RECIPIENT_TYPE_COLLEAGUE = 'colleague';
    const RECIPIENT_TYPE_DEPARTMENT = 'department';
    //endregion

    //region constants for generations
    const RECIPIENT_GENERATE_TYPE = 'generate_receipt';
    const RECIPIENT_EXIT_TYPE = 'exit_receipt';

    const RECIPIENT_GENERATION = [self::RECIPIENT_GENERATE_TYPE, self::RECIPIENT_EXIT_TYPE];
    const RECIPIENT_TYPE = [self::RECIPIENT_TYPE_COLLEAGUE, self::RECIPIENT_TYPE_DEPARTMENT];

    //endregion

    //region relation

    /**
     * Relationships
     */

    public function items(): HasMany
    {
        return $this->hasMany(ReceiptItem::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issuer_user_id');
    }

    public function signer(): BelongsTo
    {
        return $this->belongsTo(Colleague::class, 'signer_user_id');
    }

    public function colleague()
    {
        return $this->belongsTo(Colleague::class, 'recipient_id');
    }


    public function statusHistory(): HasMany
    {
        return $this->hasMany(ReceiptStatusHistory::class);
    }

    public function activePrimaryReceiptItems()
    {
        return $this->hasMany(ReceiptItem::class)
            ->whereNot('quantity', 0)
            ->whereNull('exit_receipt_id');
    }

    //endregion

    // Scopes


    public function recipient(): MorphTo
    {
        return $this->morphTo('recipient', 'recipient_type', 'recipient_id');
    }


    /**
     * Scopes
     */
    public function scopeDraft($query)
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeGenerateReceipt($query)
    {
        return $query->where('recipient_generation_type', 'generate_receipt');
    }

    public function scopeSigned($query)
    {
        return $query->where('status', Receipt::STATUS_SIGNED);
    }

    // Methods
    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function canBeEdited(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT]);
    }

    public function generateReceiptNumber(): string
    {
        $year = now()->year;
        $lastReceipt = self::withTrashed()->whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastReceipt ? intval(substr($lastReceipt->receipt_number, -6)) + 1 : 1;

        return sprintf('RCP-%d-%06d', $year, $sequence);
    }

    public static function receiptStatusLabel(string $status): string
    {
        return match ($status) {
            Receipt::STATUS_DRAFT => "پیش نویس",
            Receipt::STATUS_PENDING => 'در انتظار امضاء الکترونیکی',
            Receipt::STATUS_SIGNED => 'امضاء شده',
            Receipt::STATUS_CANCELLED => 'انصراف رسید',
            Receipt::STATUS_REJECT => 'رد رسید'
        };
    }

    public function isTypeColleague(): bool
    {
        return $this->recipient_type === 'colleague';
    }

    public function isSystemColleague(): ?bool
    {
        if (!$this->isTypeColleague()) return null;

        return is_null($this->recipient) ?
            $this->recipient()->isSystem()->exists() :
            $this->recipient->isSystem();
    }

    public function isStatusPending(?string $status = null)
    {
        $status = $status ?? $this->status;

        return self::STATUS_PENDING === $status;
    }
}
