<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum MoonPhaseKind: int
{
    /** Moon − Sun longitude = 0°. */
    case New = 0;

    /** 90°. */
    case FirstQuarter = 1;

    /** 180°. */
    case Full = 2;

    /** 270°. */
    case LastQuarter = 3;
}
