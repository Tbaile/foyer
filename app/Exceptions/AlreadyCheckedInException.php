<?php

namespace App\Exceptions;

use Exception;

/**
 * Someone else checked the attendee in first, such as another desk; the message is ready to show.
 */
class AlreadyCheckedInException extends Exception {}
