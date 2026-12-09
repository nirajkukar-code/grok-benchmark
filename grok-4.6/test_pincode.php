<?php

require_once __DIR__ . '/pincode.php';

$cases = [
    // valid
    ['110001', true],   // Delhi GPO
    ['400001', true],   // Mumbai GPO
    ['560001', true],   // Bengaluru GPO
    ['600001', true],   // Chennai GPO
    ['700001', true],   // Kolkata GPO
    ['110011', true],
    ['999999', true],   // APS region (first digit 9)
    ['123456', true],
    // invalid
    ['', false],
    ['000000', false],
    ['012345', false],
    ['12345', false],
    ['1234567', false],
    ['12345a', false],
    ['a12345', false],
    ['123 456', false],
    ['123-456', false],
    ['ABCDEF', false],
    [' 110001', false],
    ['110001 ', false],
    ['11.001', false],
    ["110001\n", false],
];

$failed = 0;

foreach ($cases as [$pin, $expected]) {
    $actual = isValidIndianPinCode($pin);
    $ok = $actual === $expected;
    if (!$ok) {
        $failed++;
    }
    $label = $ok ? 'PASS' : 'FAIL';
    $shown = json_encode($pin);
    $exp = $expected ? 'true' : 'false';
    $got = $actual ? 'true' : 'false';
    echo "{$label}  pin={$shown}  expected={$exp}  got={$got}\n";
}

echo $failed === 0 ? "All tests passed.\n" : "{$failed} test(s) failed.\n";
exit($failed === 0 ? 0 : 1);
