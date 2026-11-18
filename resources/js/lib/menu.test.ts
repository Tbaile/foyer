import { describe, expect, it } from 'vite-plus/test';

import { visibleMenuItems } from '@/lib/menu';

describe('visibleMenuItems', () => {
    it('hides Users from staff', () => {
        const labels = visibleMenuItems([
            'attendees.view',
            'attendees.check-in',
        ]).map((item) => item.labelKey);

        expect(labels).toEqual(['dashboard.title']);
    });

    it('shows Users to users who can manage them', () => {
        const labels = visibleMenuItems(['users.manage']).map(
            (item) => item.labelKey,
        );

        expect(labels).toEqual(['dashboard.title', 'users.title']);
    });
});
