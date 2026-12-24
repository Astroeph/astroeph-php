<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** An ayanamsha at a moment. */
final readonly class AyanamshaValue
{
    public function __construct(
        /** From the mean equinox of date, degrees. */
        public float $meanDeg,
        /** With nutation, degrees: the one subtracted from apparent longitudes. */
        public float $trueDeg,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->mean_deg,
            $n->true_deg,
        );
    }
}
