<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Delta T = TT - UT1. */
final readonly class DeltaT
{
    public function __construct(
        /** Delta T, seconds. */
        public float $seconds,
        /** Its 1-sigma uncertainty, seconds. */
        public float $uncertaintyS,
        public DeltaTSource $source,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->seconds,
            $n->uncertainty_s,
            DeltaTSource::from($n->source),
        );
    }
}
