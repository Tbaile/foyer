<?php

namespace App\Exceptions;

use Exception;

/**
 * The credentials are wrong or the sign in is locked out; the message is ready to show.
 */
class SignInFailedException extends Exception {}
