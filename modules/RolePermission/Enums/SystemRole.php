<?php

namespace Modules\RolePermission\Enums;

enum SystemRole: int
{
    case ManagerSystem = 1; // مدیر سیستم
    case ManagerGeneral = 2; // مدیر کل
    case ManagerDepartment = 3;  // مدیر دپارتمان
    case TeamManager = 4; // مدیر تیم
    case ManagerDeputyGeneral = 5; // جانشین مدیر کل
    case SeniorDepartmentManager = 6; // مدیر ارشد دپارتمان

    public function label(): string
    {
        return match ($this) {
            self::ManagerSystem => 'مدیر سیستم',
            self::ManagerDeputyGeneral => 'جانشین مدیر کل',
            self::ManagerDepartment => 'مدیر دپارتمان',
            self::TeamManager => 'مدیر تیم',
            self::ManagerGeneral => 'مدیر کل',
            self::SeniorDepartmentManager => 'مدیر ارشد دپارتمان',
        };
    }

    public static function all(): array
    {
        return [
            self::ManagerSystem,
            self::ManagerDeputyGeneral,
            self::ManagerDepartment,
            self::TeamManager,
            self::ManagerGeneral,
        ];
    }

    public static function idWithLabels(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($role) => [$role->value => $role->label()])
            ->toArray();
    }

    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function uniqueInDepartment(): array
    {
        return [
            self::ManagerSystem->value,
            self::ManagerDeputyGeneral->value,
            self::ManagerDepartment->value,
            self::ManagerGeneral->value,
            self::SeniorDepartmentManager->value,
        ];
    }
}
