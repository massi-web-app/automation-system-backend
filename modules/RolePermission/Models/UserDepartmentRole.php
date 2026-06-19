<?php

namespace Modules\RolePermission\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\RolePermission\Database\Factories\UserDepartmentRoleFactory;

class UserDepartmentRole extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'user_department_roles';

    protected $fillable = [
        'id',
        'department_id',
        'user_id',
        'role_id',
        'manager_id',
        'is_main_department'
    ];

    protected static function newFactory()
    {
        return UserDepartmentRoleFactory::new();
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('user_module.user_model'), 'user_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(config('department_module.department_model'), 'department_id');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(config('user_module.user_model'), 'manager_id');
    }
}
