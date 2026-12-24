<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum CrescentSession: int
{
    /** After sunset. */
    case Evening = 0;

    /** Before sunrise. */
    case Morning = 1;
}
