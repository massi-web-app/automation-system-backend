<?php

namespace Modules\Requisition\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequisitionFile extends Model
{

    protected $table = 'requisition_files';
    public static $disk = 'requisitions';

    protected $fillable = [
        'requisition_id',
        'requisition_flow_id',
        'uploaded_by',
        'path',
        'original_name',
        'mime_type',
        'extension',
        'size',
    ];

    public function storageDisk(): Attribute
    {
        return Attribute::make(
            get: fn() => Storage::disk(self::$disk)
        );
    }

    public function fullPath(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->storageDisk->path($this->path)
        );
    }

    public function name(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->original_name . '.' . $this->extension
        );
    }

    public function requisition(): BelongsTo
    {
        return $this->belongsTo(Requisition::class);
    }

    public function flow(): BelongsTo
    {
        return $this->belongsTo(RequisitionFlow::class, 'requisition_flow_id');
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(config('user_module.user_model'), 'user_id');
    }
}
