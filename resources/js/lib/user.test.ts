import { describe, expect, it } from 'vite-plus/test';

import { initials } from '@/lib/user';

describe('initials', () => {
    it.each([
        ['Alice Fox', 'AF'],
        ['Anna Maria Rossi', 'AR'],
        ['admin', 'A'],
        ['  marco   rossi ', 'MR'],
    ])('turns %j into %s', (name, expected) => {
        expect(initials(name)).toBe(expected);
    });
});
