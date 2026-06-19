<?php

namespace Modules\Requisition\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Requisition\Constants\TemplateStepConst;
use Modules\Requisition\Database\Factories\RequisitionTemplateFactory;

class RequisitionTemplate extends Model
{
    //region model config
    use HasFactory, SoftDeletes;

    protected $table = 'requisition_templates';

    protected $fillable = [
        'title',
        'description',
        'is_active',
        'requisition_type_id'
    ];
    //endregion


    //region model factory
    protected static function newFactory()
    {
        return RequisitionTemplateFactory::new();
    }
    //endregion model factory

    //region relation 

    public function requisitionType(): BelongsTo
    {
        return $this->belongsTo(RequisitionType::class);
    }

    public function steps(): BelongsToMany
    {
        return $this->belongsToMany(
            RequisitionStep::class,
            TemplateStepConst::TABLE,
            TemplateStepConst::TEMPLATE_ID,
            TemplateStepConst::STEP_ID,
        )
            ->withPivot(
                [
                    'step_order',
                    'is_active',
                    'skip_self_approval',
                    'signature_required',
                    'receipt_required',
                    'quote_form_required',
                    'id'
                ]
            )
            ->orderByPivot('step_order');
    }

    public function requisitions(): HasMany
    {
        return $this->hasMany(Requisition::class, 'requisition_template_id');
    }

    public function accesses(): MorphMany
    {
        return $this->morphMany(RequisitionAccess::class, 'resource');
    }

    //endregion relation

}
