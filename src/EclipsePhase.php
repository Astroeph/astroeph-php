<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Begin and end of a phase of an eclipse. */
final readonly class EclipsePhase
{
    public function __construct(
        /** Begin. */
        public EventTime $begin,
        /** End. */
        public EventTime $end,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->begin),
            EventTime::fromNative($n->end),
        );
    }
}
