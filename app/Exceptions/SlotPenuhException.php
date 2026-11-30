<?php

namespace App\Exceptions;

use RuntimeException;

/** Dilempar ketika jam yang dipilih sudah penuh, sudah lewat, atau melewati jam tutup. */
class SlotPenuhException extends RuntimeException
{
}
