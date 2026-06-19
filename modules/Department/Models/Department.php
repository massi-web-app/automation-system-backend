<?php

namespace Modules\Department\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Department\Database\Factories\DepartmentFactory;
use Modules\Department\Filters\Core\Filterable;
use Modules\Department\Filters\DepartmentFilter;

class Department extends Model
{
    use SoftDeletes, HasFactory, Filterable;

    protected string $filterClass = DepartmentFilter::class;

    protected $table = 'departments';

    protected $fillable = [
        'title',
        'created_by_id',
        'manager_id',
        'parent_id'
    ];

    protected static function newFactory()
    {
        return DepartmentFactory::new();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Department::class, 'parent_id');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(config('user_module.user_model'), 'manager_id');
    }

    public function allowedRoles(): HasManyThrough
    {
        return $this->hasManyThrough(
            config('role_permission_module.role_model'),
            config('role_permission_module.allowed_role_model'),
            'department_id',
            'id',
            'id',
            'role_id'
        );
    }

    public function userDepartments(): HasMany
    {
        return $this->hasMany(
            config('role_permission_module.user_department_role_model'),
            'department_id'
        );
    }

    public function rolesAllowed(): BelongsToMany
    {
        return $this->belongsToMany(
            config('role_permission_module.role_model'),
            "department_allowed_roles",
            "department_id",
            'role_id'
        );
    }

    public function displayName(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->title
        );
    }
}
