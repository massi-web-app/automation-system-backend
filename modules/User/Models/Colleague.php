<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Modules\User\Database\Factories\ColleagueFactory;

class Colleague extends Model
{

    //region model Traits
    use SoftDeletes, HasFactory;
    //endregion


    //region model config
    public static $signatureDisk = 'signatures';
    protected $table = 'colleagues';
    protected $fillable = ['first_name', 'last_name', 'email', 'national_code', 'phone', 'user_id', 'signature_path'];
    //endregion


    //region model methods
    public function resolveRouteBinding($value, $field = null)
    {
        return Colleague::withTrashed()->where($field ?? $this->getRouteKeyName(), $value)->firstOrFail();
    }

    public function getSignatureUrlAttribute(): ?string
    {
        if (!$this->signature_path) {
            return null;
        }

        return Storage::disk('signatures')->url($this->signature_path);
    }

    //endregion

    //region factory
    protected static function newFactory(): ColleagueFactory
    {
        return ColleagueFactory::new();
    }

    //endregion

    public function scopeIsSystem(Builder $query)
    {
        $query->whereNotNull('user_id');
    }

    //region Attribute

    public function signatureFullPath(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->signatureStorageDisk()->path($this->signature_path)
        );
    }

    public function fullName(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->first_name . ' ' . $this->last_name;
            }
        );
    }

    public function timestampCreatedAt(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->created_at?->timestamp
        );
    }

    public function timestampUpdatedAt(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->updated_at?->timestamp
        );
    }
    // end region

    //region method relations

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(
            config('product_module.receipt_model'),
            'recipient_id'
        )->where('recipient_type', 'colleague');
    }

    public function signatureStorageDisk()
    {
        return Storage::disk(self::$signatureDisk);
    }

    public function existsSignature(): bool
    {
        if (is_null($this->signature_path)) return false;

        return $this->signatureStorageDisk()->exists($this->signature_path);
    }

    public function isSystem(): bool
    {
        return !is_null($this->user_id);
    }

    //endregion
}
