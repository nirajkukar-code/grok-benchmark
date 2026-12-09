<?php

/**
 * Return true when $pin is a valid Indian PIN code.
 *
 * A PIN is exactly six digits and the first digit is 1–9.
 */
function isValidIndianPinCode(string $pin): bool
{
    return preg_match('/^[1-9][0-9]{5}$/', $pin) === 1;
}
