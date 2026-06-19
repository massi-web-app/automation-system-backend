<?php

namespace Modules\RolePermission\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\RolePermission\Database\Factories\DepartmentAllowedRoleFactory;

class DepartmentAllowedRole extends Model
{
    use HasFactory;
    protected $table = 'department_allowed_roles';

    protected $fillable = [
        'id',
        'department_id',
        'role_id'
    ];

    protected static function newFactory()
    {
        return DepartmentAllowedRoleFactory::new();
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
}