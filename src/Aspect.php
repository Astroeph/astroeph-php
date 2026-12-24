<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Two bodies at one of the angles asked for. */
final readonly class Aspect
{
    public function __construct(
        /** When. */
        public EventTime $at,
        /** The body that comes first in the list asked for. */
        public Body|int $first,
        /** The other body. */
        public Body|int $second,
        /** The angle between their longitudes, as asked for, degrees (0-180). */
        public float $angleDeg,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->at),
            Body::tryFrom($n->first) ?? $n->first,
            Body::tryFrom($n->second) ?? $n->second,
            $n->angle_deg,
        );
    }
}
