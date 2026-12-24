<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum DeltaTSource: int
{
    /** Interpolated from IERS measurements (1962 to the end of the bundled table). */
    case Measured = 0;

    /** Espenak–Meeus / Morrison–Stephenson model of historical observations. */
    case HistoricalModel = 1;

    /** Extrapolation beyond the last measurement. */
    case Prediction = 2;

    /** A fixed value, from fixed. */
    case User = 3;
}
