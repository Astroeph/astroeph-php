<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A body entering a sign or another equal division of the zodiac. */
final readonly class Ingress
{
    public function __construct(
        /** When. */
        public EventTime $at,
        /** The division entered, from 0 (for signs: 0 = Aries, 11 = Pisces). */
        public int $division,
        /** True moving forward, false moving back (retrograde). */
        public bool $isDirect,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->at),
            $n->division,
            $n->is_direct !== 0,
        );
    }
}
