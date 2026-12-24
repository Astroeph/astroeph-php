<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum Twilight: int
{
    /** Sun's centre 6° below the horizon. */
    case Civil = 0;

    /** 12° below. */
    case Nautical = 1;

    /** 18° below. */
    case Astronomical = 2;
}
