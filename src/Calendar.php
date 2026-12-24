<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum Calendar: int
{
    /**
     * Julian calendar before 1582-10-15 and Gregorian from then on, as used in most historical
     * astronomy. (Julian 1582-10-04 is followed by Gregorian 1582-10-15; the dates in between do
     * not exist.)
     */
    case Standard = 0;

    /** Proleptic Gregorian calendar for all dates (ISO 8601 style). */
    case Gregorian = 1;

    /** Proleptic Julian calendar for all dates. */
    case Julian = 2;
}
