<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Kinds of error, as in AstroEphException::getCode(). */
final class ErrorCode
{
    /** An argument was NaN or infinite. */
    public const NotFinite = 1;

    /** The date or time of day does not exist. */
    public const InvalidDate = 2;

    /** UTC is only defined from 1961; before that use UT1. */
    public const UtcRange = 3;

    /** The data file is damaged or of another kind. */
    public const InvalidFile = 4;

    /** The NASA file uses a segment type that cannot be read. */
    public const Unsupported = 5;

    /** No loaded data covers this body at this time. */
    public const NoCoverage = 6;

    /** The calculation did not converge (damaged data). */
    public const NoConvergence = 7;

    /** The file could not be read. */
    public const Io = 8;

    /** An argument is outside its valid range. */
    public const OutOfRange = 9;

    /** No body, house system or ayanamsha has this name. */
    public const UnknownName = 10;

    /** Nothing matches: no such event in the period, no such star. */
    public const NotFound = 100;

    /** A required pointer was null. */
    public const Null = 101;

    /** A text was not valid UTF-8. */
    public const Utf8 = 102;

    /** A number does not name a body, system, ayanamsha or option. */
    public const BadCode = 103;

    /** Out of memory. */
    public const Memory = 104;

    /** An error inside the library; please report it. */
    public const Panic = 105;
}
