<?php

namespace App\Enums;

enum Role: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Staff = 'staff';

    /**
     * @return list<Permission>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::SuperAdmin, self::Admin => Permission::cases(),
            self::Staff => [Permission::ViewAttendees, Permission::CreateAttendees, Permission::CheckIn],
        };
    }

    public function grants(Permission $permission): bool
    {
        return in_array($permission, $this->permissions(), true);
    }

    /**
     * The roles this role can give, and whose users it can edit and delete.
     * Super-admin is never assignable: the seeder gives it to the configured admin.
     *
     * @return list<Role>
     */
    public function assignableRoles(): array
    {
        return match ($this) {
            self::SuperAdmin => [self::Admin, self::Staff],
            self::Admin => [self::Staff],
            self::Staff => [],
        };
    }

    public function canManage(Role $role): bool
    {
        return in_array($role, $this->assignableRoles(), true);
    }
}
