<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum Limb: int
{
    /** Top edge (the usual almanac sunrise and moonrise). */
    case Upper = 0;

    /** Centre of the disc (used by some Hindu almanacs). */
    case Center = 1;

    /** Bottom edge. */
    case Lower = 2;
}
