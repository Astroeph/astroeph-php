<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A phase of the Moon. */
final readonly class MoonPhase
{
    public function __construct(
        /** When. */
        public EventTime $at,
        public MoonPhaseKind $phase,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->at),
            MoonPhaseKind::from($n->phase),
        );
    }
}
