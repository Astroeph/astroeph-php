<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A date (Gregorian calendar, unless another one was asked for) and clock time. */
final readonly class CivilTime
{
    public function __construct(
        /** Seconds, 0 to below 60 (up to 61 in a leap second). */
        public float $second,
        /** Year (0 = 1 BC). */
        public int $year,
        /** Month, 1-12. */
        public int $month,
        /** Day, 1-31. */
        public int $day,
        /** Hour, 0-23. */
        public int $hour,
        /** Minute, 0-59. */
        public int $minute,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->second,
            $n->year,
            $n->month,
            $n->day,
            $n->hour,
            $n->minute,
        );
    }
}
