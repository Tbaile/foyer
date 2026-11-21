<?php

namespace App\Enums;

/**
 * Each case is registered as a Gate ability named after its value.
 */
enum Permission: string
{
    case ManageUsers = 'users.manage';
    case ViewAttendees = 'attendees.view';
    case CreateAttendees = 'attendees.create';
    case ManageAttendees = 'attendees.manage';
    case ImportAttendees = 'attendees.import';
    case CheckIn = 'attendees.check-in';
}
