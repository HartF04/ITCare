<?php

namespace App\Exceptions;

use RuntimeException;

/** Dilempar saat suatu tindakan tidak sesuai alur status ticket atau hak pelakunya. */
class AlurTicketException extends RuntimeException
{
}
