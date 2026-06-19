<?php

namespace Modules\RolePermission\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\RolePermission\Database\Factories\RoleFactory;
use Modules\RolePermission\Enums\SystemRole;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{

    use HasFactory;

    protected static function newFactory()
    {
        return RoleFactory::new();
    }

    public function userDepartmentRoles(): HasMany
    {
        return $this->hasMany(UserDepartmentRole::class, 'role_id');
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'role_has_permissions',
            'role_id',
            'permission_id'
        );
    }

    public function isManagerSystem(): bool
    {
        return $this->name === SystemRole::ManagerSystem->label();
    }

    public function isDepartmentManager(): bool
    {
        return $this->name === SystemRole::ManagerDepartment->label();
    }

    public function steps(): HasMany
    {
        return $this->hasMany(
            config('requisition_module.step_model'),
            'approver_id'
        )->where('approver_type', 'role');
    }

    public function scopeUniqueManagerRole(Builder $query): void
    {
        $query->whereIn(
            'name',
            [
                SystemRole::ManagerSystem->label(),
                SystemRole::ManagerGeneral->label(),
                SystemRole::ManagerDepartment->label(),
                SystemRole::ManagerDeputyGeneral->label(),
                SystemRole::SeniorDepartmentManager->label(),
            ]
        );
    }

    public function displayName(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->name
        );
    }
}
