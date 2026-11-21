export type User = {
    id: number;
    name: string;
    email: string;
    role: Role;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
};

// Mirrors app/Enums/Role.php and app/Enums/Permission.php
export type Role = 'super_admin' | 'admin' | 'staff';

export type Permission =
    | 'users.manage'
    | 'attendees.view'
    | 'attendees.create'
    | 'attendees.manage'
    | 'attendees.import'
    | 'attendees.check-in';

export type Auth = {
    user: User;
    permissions: Permission[];
};
