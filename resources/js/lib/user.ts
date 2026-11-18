/** The initials shown in the avatar: the first letters of the first and the last word of the name. */
export function initials(name: string): string {
    const words = name.trim().split(/\s+/).filter(Boolean);
    const letters =
        words.length > 1 ? [words[0], words[words.length - 1]] : words;

    return letters
        .map((word) => word.charAt(0))
        .join('')
        .toUpperCase();
}
