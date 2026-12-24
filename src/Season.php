<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** An equinox or solstice. */
final readonly class Season
{
    public function __construct(
        /** When. */
        public EventTime $at,
        public SeasonKind $season,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->at),
            SeasonKind::from($n->season),
        );
    }
}
