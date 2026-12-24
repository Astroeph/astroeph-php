<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum Refraction: int
{
    /** The almanac convention: 34 arcminutes at the horizon. */
    case Standard = 0;

    /** No refraction. */
    case None = 1;

    /** Bennett's formula, from the pressure and temperature given. */
    case Bennett = 2;
}
