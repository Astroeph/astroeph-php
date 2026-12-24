<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A rising, setting or transit. */
final readonly class RiseSetEvent
{
    public function __construct(
        /** When. */
        public Time $time,
        /** Where the body is then. */
        public Horizontal $horizontal,
        public RiseSetKind $kind,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            Time::fromNative($n->time),
            Horizontal::fromNative($n->horizontal),
            RiseSetKind::from($n->kind),
        );
    }
}
