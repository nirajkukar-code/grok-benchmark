<?php

/**
 * Validate an Indian PIN code.
 *
 * Indian PIN codes are exactly 6 digits. The first digit is 1–9
 * (postal region; 0 is unused). Remaining digits may be 0–9.
 */
function isValidIndianPinCode(string $pin): bool
{
    return (bool) preg_match('/^[1-9][0-9]{5}$/', $pin);
}
