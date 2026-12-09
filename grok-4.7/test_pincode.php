<?php

require_once __DIR__ . '/pincode.php';

$cases = [
    ['110001', true],
    ['400001', true],
    ['560001', true],
    ['700001', true],
    ['600001', true],
    ['100000', true],
    ['999999', true],
    ['000000', false],
    ['012345', false],
    ['12345', false],
    ['1234567', false],
    ['', false],
    ['abcdef', false],
    ['11000A', false],
    ['110 001', false],
    ['11-0001', false],
];

foreach ($cases as [$pin, $expected]) {
    $actual = isValidIndianPinCode($pin);
    $status = $actual === $expected ? 'PASS' : 'FAIL';
    $label = $pin === '' ? '(empty)' : $pin;
    echo $status . '  ' . $label . PHP_EOL;
}
