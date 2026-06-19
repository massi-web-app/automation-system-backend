<?php

namespace Modules\User\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\User\Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Modules\User\Traits\HasPermission;

class User extends Authenticatable
{
    //Region Load All Traits
    use HasFactory, SoftDeletes, HasApiTokens, HasPermission;

    //endregion


    //region model config
    protected $table = 'users';
    protected $fillable = ['personal_code', 'password', 'status'];

    protected $hidden = [
        'password',
    ];

    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';

    const STATUES = [self::STATUS_ACTIVE, self::STATUS_INACTIVE];
    //endregion


    //region cast
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    //endregion


    //region attribute
    public function fullName(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->relationLoaded('colleague')
                ? optional($this->colleague)->full_name
                : null,
        );
    }

    public function displayName(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->colleague?->full_name
        );
    }
    //endregion

    //region model factory
    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    //endregion


    //region method relations

    public function colleague(): HasOne
    {
        return $this->hasOne(Colleague::class, 'user_id', 'id');
    }

    public function departmentRoles(): HasMany
    {
        return $this->hasMany(config('user_department.model'), 'user_id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            config('role_permission_module.role_model'),
            'user_department_roles',
            'user_id',
            'role_id'
        );
    }

    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(
            config('department_module.department_model'),
            'user_department_roles',
            'user_id',
            'department_id'
        );
    }

    public function requisitions(): HasMany
    {
        return $this->hasMany(
            config('requisition_module.requisition_model'),
            'user_id',
        );
    }

    public function managers(): HasManyThrough
    {
        return $this->hasManyThrough(
            User::class,
            config('user_department.model'),
            'user_id',
            'id',
            'id',
            'manager_id'
        );
    }

    public function mainManager(): HasOneThrough
    {
        return $this->hasOneThrough(
            User::class,
            config('user_department.model'),
            'user_id',
            'id',
            'id',
            'manager_id'
        )->where('is_main_department', true);
    }

    public function subordinate(): HasManyThrough
    {
        return $this->hasManyThrough(
            User::class,
            config('user_department.model'),
            'manager_id',
            'id',
            'id',
            'user_id'
        );
    }

    public function roleIds(): Attribute
    {
        return Attribute::make(
            get: fn(): array => $this->departmentRoles->pluck('role_id')->all()
        );
    }

    public function departmentIds(): Attribute
    {
        return Attribute::make(
            get: fn(): array => $this->departmentRoles->whereNotNull('department_id')->pluck('department_id')->all()
        );
    }

    public function isRoleManagerSystem(): bool
    {
        return $this->roles->contains('name', 'مدیر سیستم');
    }

    public function timestampCreatedAt(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->created_at?->getTimestampMs()
        );
    }

    public function timestampUpdatedAt(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->updated_at?->getTimestampMs()
        );
    }

    public function timestampDeletedAt(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->deleted_at?->getTimestampMs()
        );
    }

    public function colleagueId(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->colleague?->id
        );
    }

    public function getRoleIdForDepartment($departmentId): ?int
    {
        $departmentRole = $this->departmentRoles->firstWhere('department_id', $departmentId);
        return $departmentRole?->role_id;
    }

    public function firstUserDepartmentRole($departmentId)
    {
        return $this->departmentRoles->firstWhere('department_id', $departmentId);
    }

    public function notActive(): bool
    {
        return $this->status === "inactive";
    }

    //endregion
}
