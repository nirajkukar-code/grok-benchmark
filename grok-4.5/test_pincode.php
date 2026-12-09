<?php

require_once __DIR__ . '/pincode.php';

$cases = [
    // valid
    ['110001', true],   // Delhi
    ['400001', true],   // Mumbai
    ['560001', true],   // Bangalore
    ['700001', true],   // Kolkata
    ['600001', true],   // Chennai
    ['123456', true],

    // invalid
    ['000000', false],  // starts with 0
    ['012345', false],  // starts with 0
    ['12345', false],   // too short
    ['1234567', false], // too long
    ['12345a', false],  // non-digit
    ['12 456', false],  // space
    ['', false],        // empty
    ['abcdef', false],  // letters
    ['1', false],       // single digit
];

$failed = 0;

foreach ($cases as [$pin, $expected]) {
    $actual = isValidIndianPinCode($pin);
    $ok = $actual === $expected;
    $label = $ok ? 'PASS' : 'FAIL';
    if (!$ok) {
        $failed++;
    }
    $display = $pin === '' ? '(empty)' : $pin;
    echo sprintf(
        "%s | pin=%s expected=%s actual=%s\n",
        $label,
        $display,
        $expected ? 'true' : 'false',
        $actual ? 'true' : 'false'
    );
}

echo $failed === 0 ? "\nAll tests passed.\n" : "\n{$failed} test(s) failed.\n";
exit($failed === 0 ? 0 : 1);
