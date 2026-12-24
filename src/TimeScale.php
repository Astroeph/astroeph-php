<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum TimeScale: int
{
    /** Terrestrial Time. */
    case Tt = 0;

    /** Barycentric Dynamical Time (the JPL ephemeris time argument). */
    case Tdb = 1;

    /** Universal Time UT1 (Earth rotation). */
    case Ut1 = 2;
}
