<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** When something happens. */
final readonly class EventTime
{
    public function __construct(
        /** The moment. */
        public Time $time,
        /** 1-sigma uncertainty on a civil clock, from Delta T, seconds. */
        public float $utUncertaintyS,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            Time::fromNative($n->time),
            $n->ut_uncertainty_s,
        );
    }
}
