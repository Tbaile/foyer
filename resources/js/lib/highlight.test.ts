import { describe, expect, it } from 'vite-plus/test';

import { highlightMatches } from '@/lib/highlight';

describe('highlightMatches', () => {
    it('marks every word of the search, ignoring case', () => {
        expect(highlightMatches('Rossi Mario', 'mar ROS')).toEqual([
            { text: 'Ros', isMatch: true },
            { text: 'si ', isMatch: false },
            { text: 'Mar', isMatch: true },
            { text: 'io', isMatch: false },
        ]);
    });

    it('leaves the text whole when nothing matches', () => {
        expect(highlightMatches('Bianchi', 'ros')).toEqual([
            { text: 'Bianchi', isMatch: false },
        ]);
    });
});
