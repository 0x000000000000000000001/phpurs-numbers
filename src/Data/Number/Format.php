<?php
declare(strict_types=1);

namespace Data\Number\Format;

function toPrecisionNative(int $d, float $num): string
{
    return \sprintf("%.{$d}g", $num);
}

function toFixedNative(int $d, float $num): string
{
    return \sprintf("%.{$d}F", $num);
}

function toExponentialNative(int $d, float $num): string
{
    return \sprintf("%.{$d}e", $num);
}

function toString(float $num): string
{
    if (\is_nan($num)) {
        return 'NaN';
    }
    if (\is_infinite($num)) {
        return $num > 0 ? 'Infinity' : '-Infinity';
    }
    return (string) $num;
}
