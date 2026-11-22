// Mirrors what app/Actions/Attendees/ImportAttendeesAction.php returns
export type ImportResult = {
    created: number;
    updated: number;
    unchanged: number;
    errors: { row: number; message: string }[];
};
