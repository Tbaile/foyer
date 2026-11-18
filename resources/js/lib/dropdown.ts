import type { IconDefinition } from '@fortawesome/fontawesome-svg-core';
import type { NeDropdownItem } from '@nethesis/vue-components';

/**
 * shortcut: the project's Font Awesome 7 icon types don't match the 6.x types bundled with
 * vue-components, delete this cast once vue-components moves to Font Awesome 7
 */
export function dropdownIcon(icon: IconDefinition): NeDropdownItem['icon'] {
    return icon as unknown as NeDropdownItem['icon'];
}
