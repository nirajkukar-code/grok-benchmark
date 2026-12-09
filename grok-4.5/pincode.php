<?php

/**
 * Validates an Indian PIN code.
 *
 * Rules:
 * - Exactly 6 digits
 * - First digit must be 1-9 (cannot be 0)
 * - Remaining five digits can be 0-9
 */
function isValidIndianPinCode(string $pin): bool
{
    return (bool) preg_match('/^[1-9][0-9]{5}$/', $pin);
}
