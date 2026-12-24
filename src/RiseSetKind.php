<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum RiseSetKind: int
{
    /** Rising (or start of morning twilight). */
    case Rise = 0;

    /** Setting (or end of evening twilight). */
    case Set = 1;

    /** Upper transit (culmination on the meridian). */
    case UpperTransit = 2;

    /** Lower transit. */
    case LowerTransit = 3;
}
