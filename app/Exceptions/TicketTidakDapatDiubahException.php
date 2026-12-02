<?php

namespace App\Exceptions;

use RuntimeException;

/** Dilempar saat ticket sudah tidak berstatus Open atau bukan milik pengguna. */
class TicketTidakDapatDiubahException extends RuntimeException
{
}
