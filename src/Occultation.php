<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** The Moon covering a planet or star, somewhere on Earth. */
final readonly class Occultation
{
    public function __construct(
        /** The Moon closest to the target, from the Earth's centre. */
        public EventTime $greatest,
        /**
         * Distance of the line from the Earth's centre, Earth radii: positive if it passes north,
         * negative if south.
         */
        public float $gamma,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->greatest),
            $n->gamma,
        );
    }
}
