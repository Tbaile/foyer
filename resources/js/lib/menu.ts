import type { IconDefinition } from '@fortawesome/fontawesome-svg-core';
import {
    faHouse,
    faIdBadge,
    faUserCheck,
    faUserGroup,
} from '@fortawesome/free-solid-svg-icons';

import { dashboard } from '@/routes';
import { index as attendeesIndex } from '@/routes/attendees';
import { index as checkInIndex } from '@/routes/check-in';
import { index as usersIndex } from '@/routes/users';
import type { Permission } from '@/types';

export type MenuItem = {
    labelKey:
        | 'dashboard.title'
        | 'check_in.title'
        | 'attendees.title'
        | 'users.title';
    icon: IconDefinition;
    url: string;
    /** Shown only to users with this permission; without it, to everyone. */
    permission?: Permission;
};

export const menuItems: MenuItem[] = [
    { labelKey: 'dashboard.title', icon: faHouse, url: dashboard().url },
    {
        labelKey: 'check_in.title',
        icon: faUserCheck,
        url: checkInIndex().url,
        permission: 'attendees.check-in',
    },
    {
        labelKey: 'attendees.title',
        icon: faIdBadge,
        url: attendeesIndex().url,
        permission: 'attendees.view',
    },
    {
        labelKey: 'users.title',
        icon: faUserGroup,
        url: usersIndex().url,
        permission: 'users.manage',
    },
];

export function visibleMenuItems(permissions: Permission[]): MenuItem[] {
    return menuItems.filter(
        (item) => !item.permission || permissions.includes(item.permission),
    );
}
