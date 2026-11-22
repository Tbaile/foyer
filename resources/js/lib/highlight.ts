export type HighlightPart = { text: string; isMatch: boolean };

/**
 * Splits text into the parts that match a word of the search and the parts that don't, ignoring case.
 */
export function highlightMatches(
    text: string,
    search: string,
): HighlightPart[] {
    const words = search.toLowerCase().split(/\s+/).filter(Boolean);
    const lower = text.toLowerCase();
    const isMatched = Array.from(text, () => false);

    for (const word of words) {
        for (
            let at = lower.indexOf(word);
            at !== -1;
            at = lower.indexOf(word, at + 1)
        ) {
            isMatched.fill(true, at, at + word.length);
        }
    }

    const parts: HighlightPart[] = [];
    Array.from(text).forEach((character, index) => {
        const last = parts.at(-1);
        if (last && last.isMatch === isMatched[index]) {
            last.text += character;
        } else {
            parts.push({ text: character, isMatch: isMatched[index] ?? false });
        }
    });

    return parts;
}
