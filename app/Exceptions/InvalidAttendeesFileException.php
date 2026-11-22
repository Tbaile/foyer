<?php

namespace App\Exceptions;

use Exception;

/**
 * The attendees file can't be imported at all, such as when a column is missing; the message is ready to show.
 */
class InvalidAttendeesFileException extends Exception {}
