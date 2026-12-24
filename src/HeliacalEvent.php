<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** First or last visibility of a planet or star. */
final readonly class HeliacalEvent
{
    public function __construct(
        /** The body's rising or setting on that day. */
        public EventTime $at,
        /** Sun's altitude then, degrees. */
        public float $sunAltitudeDeg,
        public HeliacalKind $kind,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->at),
            $n->sun_altitude_deg,
            HeliacalKind::from($n->kind),
        );
    }
}
